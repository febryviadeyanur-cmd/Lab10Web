<?php
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

$pesan = "";
$users = [];
try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus_id"])) {
            $pesan = $db->deleteUser((int)$_POST["hapus_id"]) ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                try {
                    $pesan = $db->insertUser($nama, $email) ? "Data berhasil disimpan." : "Data gagal disimpan.";
                } catch (Throwable $e) {
                    $pesan = "Data gagal disimpan (email mungkin sudah terdaftar).";
                }
            }
        }
    }
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan pada database.";
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email", "email");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Pengguna</title></head>
<body>
<h2>Form Input User (OOP)</h2>
<p><?= e($pesan) ?></p>
<?php $form->displayForm(); ?>

<h3>Daftar User</h3>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= e($u["id"]) ?></td><td><?= e($u["nama"]) ?></td><td><?= e($u["email"]) ?></td>
        <td>
            <form method="post" onsubmit="return confirm('Hapus data ini?')">
                <input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
