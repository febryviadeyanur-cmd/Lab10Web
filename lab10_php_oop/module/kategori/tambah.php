<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");
require_once __DIR__ . "/_shared.php";

$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Helper::csrfValid()) {
        http_response_code(403);
        $errors["umum"] = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        [$values, $errors] = validasiKategori($db);
        if (!$errors) {
            $db->insert("kategori", ["nama" => $values["nama"], "deskripsi" => $values["deskripsi"] ?: null]);
            Helper::setFlash("success", 'Kategori "' . $values["nama"] . '" berhasil ditambahkan.');
            Helper::redirect("kategori/index");
        }
    }
}
$form = buatFormKategori(Helper::url("kategori/tambah"), "Simpan", $values, $errors);
?>
<h2>Tambah Kategori</h2>
<?php if (isset($errors["umum"])): ?><div class="alert alert-error"><?= Helper::e($errors["umum"]) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
