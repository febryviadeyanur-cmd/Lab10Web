<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

// Sudah login: langsung ke dashboard
if (Auth::check()) {
    Helper::redirect("dashboard/index");
}

$pesan  = "";
$values = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = Helper::post("email");
    $password = is_string($_POST["password"] ?? "") ? ($_POST["password"] ?? "") : "";
    $values   = ["email" => $email];

    if (!Helper::csrfValid()) {
        http_response_code(403);
        $pesan = "Sesi form tidak valid. Muat ulang halaman.";
    } else {
        try {
            $user = $db->findUserByEmail($email);

            if ($user && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true);                 // cegah session fixation
                $_SESSION["user"] = [                        // tanpa password / hash
                    "id"    => (int) $user["id"],
                    "nama"  => $user["nama"],
                    "email" => $user["email"],
                    "role"  => $user["role"]
                ];
                Helper::redirect("dashboard/index");
            }
            $pesan = "Email atau password tidak sesuai.";    // pesan umum
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat login.";
        }
    }
}

$form = new Form(Helper::url("auth/login"), "Login");
$form->addField("email", "Email", "email", [], ["required" => true, "maxlength" => 120]);
$form->addField("password", "Password", "password", [], ["required" => true]);
$form->setCsrf(Helper::csrfToken());
$form->setValues($values);
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
    <div class="alert alert-error"><?= Helper::e($pesan) ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p>Belum punya akun? <a href="<?= Helper::e(Helper::url("auth/register")) ?>">Registrasi</a></p>
