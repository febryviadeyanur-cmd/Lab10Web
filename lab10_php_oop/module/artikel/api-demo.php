<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");
require_once __DIR__ . "/_shared.php";   // opsiKategori()

$kategori = opsiKategori($db);
$apiUrl   = Helper::base() . "/api/artikel.php";   // otomatis mengikuti nama folder / virtual host
$login    = Auth::check();
?>
<h2>Daftar Artikel dari API</h2>
<p>Halaman ini mengambil data dari <a href="<?= Helper::e($apiUrl) ?>" target="_blank" rel="noopener"><code>api/artikel.php</code></a>
   memakai Fetch API, tanpa memuat ulang halaman.</p>

<div id="artikel-app"
     data-api="<?= Helper::e($apiUrl) ?>"
     data-csrf="<?= Helper::e(Helper::csrfToken()) ?>"
     data-login="<?= $login ? "1" : "0" ?>">

    <p class="info-login">
        <?php if ($login): ?>
            Login sebagai <strong><?= Helper::e(Auth::user()["nama"] ?? "") ?></strong> &mdash; Anda dapat menambah, mengubah, dan menghapus artikel.
        <?php else: ?>
            Anda belum login. Daftar artikel tetap bisa dibaca, tetapi menyimpan data akan ditolak server (401).
            <a href="<?= Helper::e(Helper::url("auth/login")) ?>">Login</a>
        <?php endif; ?>
    </p>

    <div id="daftar-artikel" aria-live="polite">
        Data akan dimuat...
    </div>

    <h3 id="judul-form">Tambah Artikel (tanpa reload)</h3>
    <!-- novalidate: sengaja, agar validasi di server (status 400) bisa diuji dari halaman ini -->
    <form id="form-artikel" novalidate>
        <table class="form-table">
            <tr>
                <td><label for="judul">Judul</label></td>
                <td><input type="text" id="judul" maxlength="150"></td>
            </tr>
            <tr>
                <td><label for="kategori_id">Kategori</label></td>
                <td>
                    <select id="kategori_id">
                        <option value="">-- Tanpa kategori --</option>
                        <?php foreach ($kategori as $id => $nama): ?>
                            <option value="<?= (int)$id ?>"><?= Helper::e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="status">Status</label></td>
                <td>
                    <select id="status">
                        <?php foreach (ARTIKEL_STATUS as $v => $label): ?>
                            <option value="<?= Helper::e($v) ?>"><?= Helper::e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="isi">Isi</label></td>
                <td><textarea id="isi" rows="5"></textarea></td>
            </tr>
        </table>
        <button type="submit" id="tombol-simpan">Simpan Artikel</button>
        <button type="button" id="tombol-batal" class="btn-light" hidden>Batal</button>
    </form>
    <p id="pesan-api" class="pesan-api" aria-live="polite"></p>
</div>

<script src="<?= Helper::e(Helper::asset("js/artikel-api.js")) ?>" defer></script>
