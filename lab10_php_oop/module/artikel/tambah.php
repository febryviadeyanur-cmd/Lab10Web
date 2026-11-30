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
        [$values, $errors] = validasiArtikel($db);
        if (!$errors) {
            try {
                $db->insert("artikel", dataSimpanArtikel($values));
                Helper::setFlash("success", 'Artikel "' . $values["judul"] . '" berhasil disimpan.');
                Helper::redirect("artikel/index");
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $errors["umum"] = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}

$form = buatFormArtikel($db, Helper::url("artikel/tambah"), "Simpan", $values, $errors);
?>
<h2>Tambah Artikel</h2>
<?php if (isset($errors["umum"])): ?><div class="alert alert-error"><?= Helper::e($errors["umum"]) ?></div><?php endif; ?>
<?php if ($errors && !isset($errors["umum"])): ?><div class="alert alert-error">Data belum valid. Periksa kembali isian di bawah.</div><?php endif; ?>
<?php $form->displayForm(); ?>
