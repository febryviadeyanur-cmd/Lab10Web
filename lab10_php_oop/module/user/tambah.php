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
        [$values, $errors] = validasiUser($db);
        if (!$errors) {
            $ok = $db->insertUser($values["nama"], $values["email"], $values["alamat"] ?: null);
            Helper::setFlash($ok ? "success" : "error", $ok ? 'Pengguna "' . $values["nama"] . '" berhasil ditambahkan.' : "Data gagal disimpan.");
            Helper::redirect("user/index");
        }
    }
}
$form = buatFormUser(Helper::url("user/tambah"), "Simpan Pengguna", $values, $errors);
?>
<h2>Tambah Pengguna</h2>
<?php if (isset($errors["umum"])): ?><div class="alert alert-error"><?= Helper::e($errors["umum"]) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
