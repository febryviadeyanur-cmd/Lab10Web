<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

// Lapis kedua: modul ini sendiri juga memeriksa role (selain aturan di router)
Auth::requireRole("admin");

$total = $db->query("SELECT role, COUNT(*) AS jumlah FROM users GROUP BY role ORDER BY role");
?>
<h2>Kelola Pengguna (Admin)</h2>
<p>Halaman ini hanya bisa dibuka oleh role <strong>admin</strong>.</p>
<table>
    <thead><tr><th>Role</th><th>Jumlah Akun</th></tr></thead>
    <tbody>
    <?php foreach ($total as $t): ?>
        <tr><td><?= Helper::e($t["role"]) ?></td><td><?= (int)$t["jumlah"] ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p><a class="btn" href="<?= Helper::e(Helper::url("user/index")) ?>">Kelola Data Pengguna</a></p>
