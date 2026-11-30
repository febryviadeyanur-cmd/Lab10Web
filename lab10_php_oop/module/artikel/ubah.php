<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");
require_once __DIR__ . "/_shared.php";

$id = Helper::intParam($_GET, "id");
$artikel = $id ? $db->getOne("artikel", ["id" => $id]) : null;
if (!$artikel) {
    Helper::setFlash("error", "Artikel tidak ditemukan atau parameter id tidak valid.");
    Helper::redirect("artikel/index");
}

// Nilai awal dari database
$values = [
    "judul"       => $artikel["judul"],
    "kategori_id" => (string)$artikel["kategori_id"],
    "status"      => $artikel["status"],
    "tag"         => $artikel["tag"] ? explode(",", $artikel["tag"]) : [],
    "isi"         => $artikel["isi"],
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Helper::csrfValid()) {
        http_response_code(403);
        $errors["umum"] = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        [$values, $errors] = validasiArtikel($db);
        if (!$errors) {
            try {
                $db->update("artikel", dataSimpanArtikel($values), ["id" => $id]);
                Helper::setFlash("success", "Artikel berhasil diubah.");
                Helper::redirect("artikel/index");
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $errors["umum"] = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}

$form = buatFormArtikel($db, Helper::url("artikel/ubah", ["id" => $id]), "Simpan Perubahan", $values, $errors);
?>
<h2>Ubah Artikel</h2>
<?php if (isset($errors["umum"])): ?><div class="alert alert-error"><?= Helper::e($errors["umum"]) ?></div><?php endif; ?>
<?php if ($errors && !isset($errors["umum"])): ?><div class="alert alert-error">Data belum valid. Periksa kembali isian di bawah.</div><?php endif; ?>
<?php $form->displayForm(); ?>
