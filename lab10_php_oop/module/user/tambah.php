<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

$values = ["nama" => "", "email" => "", "alamat" => "", "role" => "user"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!Helper::csrfValid()) {
        http_response_code(403);
        $errors["umum"] = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        $values["nama"]   = Helper::post("nama");
        $values["email"]  = Helper::post("email");
        $values["alamat"] = Helper::post("alamat");
        $values["role"]   = Helper::post("role");
        $password         = $_POST["password"] ?? "";
        $password         = is_string($password) ? $password : "";

        // Validasi
        if ($values["nama"] === "") {
            $errors["nama"] = "Nama wajib diisi.";
        }
        if (!filter_var($values["email"], FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Email tidak valid.";
        } elseif ($db->getOne("users", ["email" => $values["email"]])) {
            $errors["email"] = "Email sudah terdaftar.";
        }
        if (strlen($password) < 8) {
            $errors["password"] = "Password minimal 8 karakter.";
        }
        if (!in_array($values["role"], ["user", "admin"], true)) {
            $errors["role"] = "Role tidak valid.";
        }

        // Simpan
        if (!$errors) {
            $ok = $db->insert("users", [
                "nama"          => $values["nama"],
                "email"         => $values["email"],
                "alamat"        => $values["alamat"] !== "" ? $values["alamat"] : null,
                "password_hash" => password_hash($password, PASSWORD_DEFAULT),
                "role"          => $values["role"],
            ]);
            Helper::setFlash(
                $ok ? "success" : "error",
                $ok ? 'Pengguna "' . $values["nama"] . '" berhasil ditambahkan.' : "Data gagal disimpan."
            );
            Helper::redirect("user/index");
        }
    }
}
?>
<h2>Tambah Pengguna</h2>

<?php if (isset($errors["umum"])): ?>
    <div class="alert alert-error"><?= Helper::e($errors["umum"]) ?></div>
<?php endif; ?>

<form method="post" action="<?= Helper::e(Helper::url('user/tambah')) ?>">
    <?= Helper::csrfField() ?>

    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="<?= Helper::e($values["nama"]) ?>" required>
    <?php if (isset($errors["nama"])): ?><small class="error"><?= Helper::e($errors["nama"]) ?></small><?php endif; ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= Helper::e($values["email"]) ?>" required>
    <?php if (isset($errors["email"])): ?><small class="error"><?= Helper::e($errors["email"]) ?></small><?php endif; ?>

    <label for="alamat">Alamat</label>
    <input type="text" id="alamat" name="alamat" value="<?= Helper::e($values["alamat"]) ?>">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="8" required>
    <?php if (isset($errors["password"])): ?><small class="error"><?= Helper::e($errors["password"]) ?></small><?php endif; ?>

    <label for="role">Role</label>
    <select id="role" name="role">
        <option value="user"  <?= $values["role"] === "user"  ? "selected" : "" ?>>user</option>
        <option value="admin" <?= $values["role"] === "admin" ? "selected" : "" ?>>admin</option>
    </select>
    <?php if (isset($errors["role"])): ?><small class="error"><?= Helper::e($errors["role"]) ?></small><?php endif; ?>

    <button type="submit">Simpan Pengguna</button>
</form>
