<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");
require_once __DIR__ . "/_shared.php";

$id = Helper::intParam($_GET, "id");
$user = $id ? $db->getOne("users", ["id" => $id]) : null;
if (!$user) {
    Helper::setFlash("error", "Pengguna tidak ditemukan atau parameter id tidak valid.");
    Helper::redirect("user/index");
}

$values = ["nama" => $user["nama"], "email" => $user["email"], "alamat" => (string)$user["alamat"]];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Helper::csrfValid()) {
        http_response_code(403);
        $errors["umum"] = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        [$values, $errors] = validasiUser($db, $id);
        if (!$errors) {
            $db->update("users", ["nama" => $values["nama"], "email" => $values["email"], "alamat" => $values["alamat"] ?: null], ["id" => $id]);
            Helper::setFlash("success", "Data pengguna berhasil diubah.");
            Helper::redirect("user/index");
        }
    }
}
$form = buatFormUser(Helper::url("user/ubah", ["id" => $id]), "Simpan Perubahan", $values, $errors);
?>
<h2>Ubah Pengguna</h2>
<?php if (isset($errors["umum"])): ?><div class="alert alert-error"><?= Helper::e($errors["umum"]) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
