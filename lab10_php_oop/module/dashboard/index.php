<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");
$user = Auth::user();
?>
<h2>Dashboard</h2>
<div class="alert alert-success">Selamat datang, <strong><?= Helper::e($user["nama"]) ?></strong>.</div>
<table class="form-table">
    <tr><td>Nama</td><td><?= Helper::e($user["nama"]) ?></td></tr>
    <tr><td>Email</td><td><?= Helper::e($user["email"]) ?></td></tr>
    <tr><td>Role</td><td><span class="badge terbit"><?= Helper::e($user["role"]) ?></span></td></tr>
</table>
<p>
    <a class="btn" href="<?= Helper::e(Helper::url("artikel/index")) ?>">Lihat Artikel</a>
    <a class="btn btn-light" href="<?= Helper::e(Helper::url("profil/index")) ?>">Profil Saya</a>
    <a class="btn btn-danger" href="<?= Helper::e(Helper::url("auth/logout")) ?>">Logout</a>
</p>
