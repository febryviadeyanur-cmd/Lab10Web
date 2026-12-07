<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

$daftar = $db->query(
    "SELECT a.id, a.judul, a.status, a.tag, a.created_at, k.nama AS kategori
       FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
      ORDER BY a.id DESC"
);
?>
<?php $login = Auth::check(); ?>
<h2>Daftar Artikel</h2>
<?php if ($login): ?>
<p><a class="btn" href="<?= Helper::e(Helper::url("artikel/tambah")) ?>">Tambah Artikel</a></p>
<?php endif; ?>

<table>
    <thead><tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><?php if ($login): ?><th>Aksi</th><?php endif; ?></tr></thead>
    <tbody>
    <?php if (!$daftar): ?>
        <tr><td colspan="<?= $login ? 7 : 6 ?>">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $no => $a): ?>
        <tr>
            <td><?= $no + 1 ?></td>
            <td><?= Helper::e($a["judul"]) ?></td>
            <td><?= Helper::e($a["kategori"] ?? "-") ?></td>
            <td><span class="badge <?= Helper::e($a["status"]) ?>"><?= Helper::e($a["status"]) ?></span></td>
            <td><?= Helper::e($a["tag"] ?? "-") ?></td>
            <td><?= Helper::e(substr($a["created_at"], 0, 10)) ?></td>
            <?php if ($login): ?>
            <td class="aksi">
                <a class="btn btn-small" href="<?= Helper::e(Helper::url("artikel/ubah", ["id" => $a["id"]])) ?>">Ubah</a>
                <form method="post" action="<?= Helper::e(Helper::url("artikel/hapus")) ?>" data-confirm="Hapus artikel ini?">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                    <button type="submit" class="btn-small btn-danger">Hapus</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
