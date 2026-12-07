<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

$users = $db->getAllUsers();
?>
<h2>Data Pengguna</h2>
<p><a class="btn" href="<?= Helper::e(Helper::url("user/tambah")) ?>">Tambah Pengguna</a></p>
<table>
    <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Alamat</th><th>Role</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$users): ?><tr><td colspan="6">Belum ada data pengguna.</td></tr><?php endif; ?>
    <?php foreach ($users as $no => $u): ?>
        <tr>
            <td><?= $no + 1 ?></td>
            <td><?= Helper::e($u["nama"]) ?></td>
            <td><?= Helper::e($u["email"]) ?></td>
            <td><?= Helper::e($u["alamat"] ?? "-") ?></td>
            <td><?= Helper::e($u["role"]) ?></td>
            <td class="aksi">
                <a class="btn btn-small" href="<?= Helper::e(Helper::url("user/ubah", ["id" => $u["id"]])) ?>">Ubah</a>
                <form method="post" action="<?= Helper::e(Helper::url("user/hapus")) ?>" data-confirm="Hapus pengguna ini?">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int)$u["id"] ?>">
                    <button type="submit" class="btn-small btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
