<?php

define("APP_RUN", true);
ini_set("display_errors", "0");

require_once __DIR__ . "/../class/Database.php";
require_once __DIR__ . "/../class/Helper.php";
require_once __DIR__ . "/../class/Auth.php";
require_once __DIR__ . "/../module/artikel/_shared.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");
header("Cache-Control: no-store");

function kirim($status, array $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function gagal($status, $pesan, array $errors = [])
{
    $body = ["success" => false, "message" => $pesan];

    if ($errors) {
        $body["errors"] = $errors;
    }

    kirim($status, $body);
}

function rapikan(array $r)
{
    return [
        "id"          => (int)$r["id"],
        "judul"       => $r["judul"],
        "kategori_id" => $r["kategori_id"] === null ? null : (int)$r["kategori_id"],
        "kategori"    => $r["kategori"] ?? null,
        "status"      => $r["status"],
        "tag"         => ($r["tag"] === null || $r["tag"] === "") ? [] : explode(",", $r["tag"]),
        "isi"         => $r["isi"],
        "created_at"  => $r["created_at"],
    ];
}

const SQL_ARTIKEL = "SELECT a.id, a.judul, a.kategori_id, k.nama AS kategori, a.status, a.tag, a.isi, a.created_at
                       FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id";

function ambilSatu(Database $db, $id)
{
    $rows = $db->query(SQL_ARTIKEL . " WHERE a.id = ?", [$id]);
    return $rows ? rapikan($rows[0]) : null;
}

function wajibLogin()
{
    if (!Auth::check()) {
        gagal(401, "Silakan login terlebih dahulu");
    }
}

function wajibCsrf()
{
    $kirim = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";

    if (!is_string($kirim) || !hash_equals(Helper::csrfToken(), $kirim)) {
        gagal(403, "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.");
    }
}

function bacaJson()
{
    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        gagal(400, "Body request harus berupa JSON yang valid");
    }

    return $data;
}

function idDariQuery()
{
    $id = Helper::intParam($_GET, "id");

    if ($id === null) {
        gagal(400, "ID tidak valid");
    }

    return $id;
}

function validasi(array $in, Database $db, $parsial)
{
    $data = [];
    $err  = [];

    // Judul dan isi
    foreach (["judul" => 150, "isi" => 0] as $f => $maks) {

        if (!array_key_exists($f, $in)) {
            if (!$parsial) {
                $err[$f] = ucfirst($f) . " wajib diisi.";
            }
            continue;
        }

        $v = is_string($in[$f]) ? trim($in[$f]) : "";

        if ($v === "") {
            $err[$f] = ucfirst($f) . " wajib diisi.";
        } elseif ($maks && mb_strlen($v) > $maks) {
            $err[$f] = ucfirst($f) . " maksimal $maks karakter.";
        } else {
            $data[$f] = $v;
        }
    }

    // Kategori ID
    if (array_key_exists("kategori_id", $in)) {

        $k = $in["kategori_id"];

        if ($k === null || $k === "") {
            $data["kategori_id"] = null;
        } else {

            $k = filter_var(
                $k,
                FILTER_VALIDATE_INT,
                ["options" => ["min_range" => 1]]
            );

            if ($k === false || !array_key_exists($k, opsiKategori($db))) {
                $err["kategori_id"] = "Kategori tidak valid.";
            } else {
                $data["kategori_id"] = $k;
            }
        }

    } elseif (!$parsial) {
        $data["kategori_id"] = null;
    }

    // Status
    if (array_key_exists("status", $in)) {

        if (
            !is_string($in["status"]) ||
            !array_key_exists($in["status"], ARTIKEL_STATUS)
        ) {
            $err["status"] = "Status harus draft atau terbit.";
        } else {
            $data["status"] = $in["status"];
        }

    } elseif (!$parsial) {
        $data["status"] = "draft";
    }

    // Tag
    if (array_key_exists("tag", $in)) {

        $t = $in["tag"];

        if (is_string($t)) {
            $t = $t === "" ? [] : explode(",", $t);
        }

        if (!is_array($t)) {
            $err["tag"] = "Tag harus berupa array.";
        } else {

            $t = array_values(
                array_unique(
                    array_map("trim", array_filter($t, "is_string"))
                )
            );

            foreach ($t as $x) {
                if (!array_key_exists($x, ARTIKEL_TAG)) {
                    $err["tag"] = "Tag tidak valid.";
                    break;
                }
            }

            if (!isset($err["tag"])) {
                $data["tag"] = $t ? implode(",", $t) : null;
            }
        }

    } elseif (!$parsial) {
        $data["tag"] = null;
    }

    return [$data, $err];
}

// Menentukan HTTP method
$method = $_SERVER["REQUEST_METHOD"] ?? "GET";

$didukung = ["GET", "POST", "PUT", "PATCH", "DELETE"];

if (!in_array($method, $didukung, true)) {

    header("Allow: " . implode(", ", $didukung));

    gagal(405, "Method tidak diizinkan");
}

// Memulai session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

try {

    $db = new Database();

    switch ($method) {

        // GET: Mengambil data artikel
        case "GET":

            if (isset($_GET["id"])) {

                $a = ambilSatu($db, idDariQuery());

                if ($a === null) {
                    gagal(404, "Artikel tidak ditemukan");
                }

                kirim(200, [
                    "success" => true,
                    "data" => $a
                ]);
            }

            $rows = $db->query(SQL_ARTIKEL . " ORDER BY a.id DESC");

            kirim(200, [
                "success" => true,
                "data" => array_map("rapikan", $rows)
            ]);


        // POST: Menambahkan artikel
        case "POST":

            wajibLogin();
            wajibCsrf();

            [$data, $err] = validasi(bacaJson(), $db, false);

            if ($err) {
                gagal(400, "Judul dan isi wajib diisi dengan benar", $err);
            }

            $db->insert("artikel", $data);

            $baru = ambilSatu($db, $db->insertId());

            header("Location: " . $_SERVER["SCRIPT_NAME"] . "?id=" . (int)$baru["id"]);

            kirim(201, [
                "success" => true,
                "message" => "Artikel berhasil ditambahkan",
                "id" => $baru["id"],
                "data" => $baru
            ]);


        // PUT dan PATCH: Memperbarui artikel
        case "PUT":
        case "PATCH":

            wajibLogin();
            wajibCsrf();

            $id = idDariQuery();

            if (ambilSatu($db, $id) === null) {
                gagal(404, "Artikel tidak ditemukan");
            }

            [$data, $err] = validasi(
                bacaJson(),
                $db,
                $method === "PATCH"
            );

            if ($err) {
                gagal(400, "Data tidak valid", $err);
            }

            if (!$data) {
                gagal(400, "Tidak ada field yang diubah");
            }

            $db->update("artikel", $data, ["id" => $id]);

            kirim(200, [
                "success" => true,
                "message" => "Artikel berhasil diperbarui",
                "data" => ambilSatu($db, $id)
            ]);


        // DELETE: Menghapus artikel
        case "DELETE":

            wajibLogin();
            wajibCsrf();

            $id = idDariQuery();

            $db->delete("artikel", ["id" => $id]);

            if ($db->affectedRows() < 1) {
                gagal(404, "Artikel tidak ditemukan");
            }

            kirim(200, [
                "success" => true,
                "message" => "Artikel berhasil dihapus"
            ]);
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    gagal(500, "Terjadi kesalahan pada server");
}
