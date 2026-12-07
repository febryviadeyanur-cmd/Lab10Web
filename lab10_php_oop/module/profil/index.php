<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");
$user = Auth::user();
?>
<h2>Profil Saya</h2>
<table class="form-table">
    <tr><td>Nama</td><td><?= Helper::e($user["nama"]) ?></td></tr>
    <tr><td>Email</td><td><?= Helper::e($user["email"]) ?></td></tr>
    <tr><td>Role</td><td><span class="badge terbit"><?= Helper::e($user["role"]) ?></span></td></tr>
</table>
<p><a class="btn btn-light" href="<?= Helper::e(Helper::url("dashboard/index")) ?>">Kembali ke Dashboard</a></p>
