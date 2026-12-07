<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

$pesan  = "";
$sukses = false;
$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = Helper::post("nama");
    $email      = Helper::post("email");
    $password   = is_string($_POST["password"] ?? "") ? ($_POST["password"] ?? "") : "";
    $konfirmasi = is_string($_POST["konfirmasi"] ?? "") ? ($_POST["konfirmasi"] ?? "") : "";
    $values     = ["nama" => $nama, "email" => $email];   // password tidak diisi ulang

    if (!Helper::csrfValid()) {
        http_response_code(403);
        $pesan = "Sesi form tidak valid. Muat ulang halaman.";
    } elseif ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password minimal 8 karakter.";
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $errors["konfirmasi"] = "Konfirmasi password tidak sama.";
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            if ($db->findUserByEmail($email)) {
                $errors["email"] = "Email sudah terdaftar.";
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash   = password_hash($password, PASSWORD_DEFAULT);
                $sukses = $db->registerUser($nama, $email, $hash);   // role selalu "user"
                $pesan  = $sukses ? "Registrasi berhasil. Silakan login." : "Registrasi gagal.";
                if ($sukses) $values = [];
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}

$form = new Form(Helper::url("auth/register"), "Daftar");
$form->addField("nama", "Nama", "text", [], ["required" => true, "maxlength" => 100]);
$form->addField("email", "Email", "email", [], ["required" => true, "maxlength" => 120]);
$form->addField("password", "Password", "password", [], ["required" => true]);
$form->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true]);
$form->setCsrf(Helper::csrfToken());
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?>
    <div class="alert <?= $sukses ? "alert-success" : "alert-error" ?>"><?= Helper::e($pesan) ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p>Sudah punya akun? <a href="<?= Helper::e(Helper::url("auth/login")) ?>">Login</a></p>
