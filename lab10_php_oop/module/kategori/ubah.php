<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");
require_once __DIR__ . "/_shared.php";

$id = Helper::intParam($_GET, "id");
$kategori = $id ? $db->getOne("kategori", ["id" => $id]) : null;
if (!$kategori) {
    Helper::setFlash("error", "Kategori tidak ditemukan atau parameter id tidak valid.");
    Helper::redirect("kategori/index");
}

$values = ["nama" => $kategori["nama"], "deskripsi" => (string)$kategori["deskripsi"]];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Helper::csrfValid()) {
        http_response_code(403);
        $errors["umum"] = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        [$values, $errors] = validasiKategori($db, $id);
        if (!$errors) {
            $db->update("kategori", ["nama" => $values["nama"], "deskripsi" => $values["deskripsi"] ?: null], ["id" => $id]);
            Helper::setFlash("success", "Kategori berhasil diubah.");
            Helper::redirect("kategori/index");
        }
    }
}
$form = buatFormKategori(Helper::url("kategori/ubah", ["id" => $id]), "Simpan Perubahan", $values, $errors);
?>
<h2>Ubah Kategori</h2>
<?php if (isset($errors["umum"])): ?><div class="alert alert-error"><?= Helper::e($errors["umum"]) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
