<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

// Pilihan tag dan status (whitelist untuk validasi server-side)
const ARTIKEL_TAG    = ["PHP" => "PHP", "OOP" => "OOP", "Web" => "Web", "Database" => "Database", "Framework" => "Framework"];
const ARTIKEL_STATUS = ["draft" => "Draft", "terbit" => "Terbit"];

/** Daftar kategori untuk select: id => nama */
function opsiKategori(Database $db)
{
    $opsi = [];
    foreach ($db->get("kategori", [], "nama ASC") as $k) {
        $opsi[$k["id"]] = $k["nama"];
    }
    return $opsi;
}

/** Membangun form artikel (dipakai tambah & ubah). */
function buatFormArtikel(Database $db, $action, $submit, array $values = [], array $errors = [])
{
    $form = new Form($action, $submit);
    $form->addField("judul", "Judul", "text", [], ["required" => true, "maxlength" => 150]);
    $form->addField("kategori_id", "Kategori", "select", opsiKategori($db), ["required" => true]);
    $form->addField("status", "Status", "radio", ARTIKEL_STATUS, ["required" => true, "default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", ARTIKEL_TAG);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true, "rows" => 6]);
    $form->setCsrf(Helper::csrfToken());
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

/** Mengambil input POST + validasi server-side. Return [$data, $errors]. */
function validasiArtikel(Database $db)
{
    $tag = $_POST["tag"] ?? [];
    $tag = is_array($tag) ? array_values(array_filter($tag, "is_string")) : [];

    $data = [
        "judul"       => Helper::post("judul"),
        "kategori_id" => Helper::post("kategori_id"),
        "status"      => Helper::post("status"),
        "tag"         => $tag,
        "isi"         => Helper::post("isi"),
    ];
    $err = [];

    if ($data["judul"] === "")                    $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($data["judul"]) > 150)      $err["judul"] = "Judul maksimal 150 karakter.";

    if ($data["kategori_id"] === "")              $err["kategori_id"] = "Kategori wajib dipilih.";
    elseif (!array_key_exists($data["kategori_id"], opsiKategori($db))) $err["kategori_id"] = "Kategori tidak valid.";

    if (!array_key_exists($data["status"], ARTIKEL_STATUS)) $err["status"] = "Status wajib dipilih.";

    foreach ($tag as $t) {
        if (!array_key_exists($t, ARTIKEL_TAG)) { $err["tag"] = "Tag tidak valid."; break; }
    }

    if ($data["isi"] === "")                      $err["isi"] = "Isi artikel wajib diisi.";

    return [$data, $err];
}

/** Data siap simpan ke tabel artikel. */
function dataSimpanArtikel(array $d)
{
    return [
        "judul"       => $d["judul"],
        "kategori_id" => (int)$d["kategori_id"],
        "status"      => $d["status"],
        "tag"         => $d["tag"] ? implode(",", $d["tag"]) : null,
        "isi"         => $d["isi"],
    ];
}
