<?php
// Latihan 3 - Class Database: koneksi, baca, insert, delete (prepared statement)
require_once __DIR__ . '/../class/Database.php';
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

$log = [];   // [pesan, berhasil?]
try {
    // 2. Instansiasi class Database dan uji koneksi
    $db = new Database();
    $log[] = ["Koneksi database berhasil.", true];

    // 3. Baca seluruh data user
    $before = $db->getAllUsers();
    $log[] = ["Membaca data: " . count($before) . " user ditemukan.", true];

    // 4. Insert menggunakan prepared statement (input berisi tanda kutip -> tetap aman)
    $emailUji = "uji_" . uniqid() . "@example.com";
    $namaUji  = "Anne O'Brien \"Uji\"";
    $ok = $db->insertUser($namaUji, $emailUji, "Alamat uji; DROP TABLE users;--");
    $log[] = [$ok ? "Insert berhasil (data dengan tanda kutip tersimpan apa adanya)." : "Insert gagal.", $ok];
    $idBaru = $db->insertId();

    $after = $db->getAllUsers();
    $log[] = ["Setelah insert: " . count($after) . " user.", true];

    // Delete user yang barusan ditambahkan
    $ok = $db->deleteUser($idBaru);
    $log[] = [$ok && $db->affectedRows() === 1 ? "Delete berhasil (id $idBaru)." : "Delete gagal.", $ok];

    $final = $db->getAllUsers();
    $log[] = ["Setelah delete: " . count($final) . " user (kembali seperti semula).", count($final) === count($before)];

    // Demo method generik: get() dengan filter + update()
    $one = $db->getOne("users", ["email" => "febryvia@example.com"]);
    $log[] = ["getOne(users, email=febryvia@example.com): " . ($one ? $one["nama"] : "tidak ditemukan"), (bool)$one];

    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $log[] = ["Terjadi kesalahan: " . $e->getMessage(), false];
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Database</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="polos">
<h2>Latihan 3 — Class Database</h2>

<h3>Hasil pengujian</h3>
<ul class="log">
<?php foreach ($log as [$pesan, $ok]): ?>
    <li class="<?= $ok ? 'ok' : 'gagal' ?>"><?= $ok ? '✔' : '✘' ?> <?= e($pesan) ?></li>
<?php endforeach; ?>
</ul>

<h3>Data users saat ini</h3>
<table>
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Alamat</th></tr></thead>
    <tbody>
    <?php foreach (($final ?? []) as $u): ?>
        <tr><td><?= (int)$u["id"] ?></td><td><?= e($u["nama"]) ?></td><td><?= e($u["email"]) ?></td><td><?= e($u["alamat"]) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3>6. Mengapa input tidak boleh langsung digabungkan ke string SQL?</h3>
<p>Jika input digabungkan langsung, penyerang dapat menyisipkan potongan SQL (SQL injection):</p>
<pre>// RENTAN
$sql = "SELECT * FROM users WHERE email = '" . $_POST['email'] . "'";
// input:  ' OR '1'='1
// hasil:  SELECT * FROM users WHERE email = '' OR '1'='1'   -> semua baris terbaca</pre>
<p>Dengan prepared statement, struktur SQL dikirim lebih dulu dan nilai dikirim terpisah sebagai
<em>data</em> (<code>bind_param</code>), sehingga input apa pun tidak pernah ditafsirkan sebagai perintah SQL.
Contoh pada percobaan di atas: nama berisi tanda kutip dan alamat berisi <code>DROP TABLE users;--</code>
tersimpan sebagai teks biasa dan tabel <code>users</code> tetap aman.</p>
</body>
</html>
