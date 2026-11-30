<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

$daftar = $db->query(
    "SELECT k.id, k.nama, k.deskripsi, COUNT(a.id) AS jumlah
       FROM kategori k LEFT JOIN artikel a ON a.kategori_id = k.id
      GROUP BY k.id, k.nama, k.deskripsi ORDER BY k.nama"
);
?>
<h2>Daftar Kategori</h2>
<p><a class="btn" href="<?= Helper::e(Helper::url("kategori/tambah")) ?>">Tambah Kategori</a></p>
<table>
    <thead><tr><th>No</th><th>Nama</th><th>Deskripsi</th><th>Jumlah Artikel</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php if (!$daftar): ?><tr><td colspan="5">Belum ada kategori.</td></tr><?php endif; ?>
    <?php foreach ($daftar as $no => $k): ?>
        <tr>
            <td><?= $no + 1 ?></td>
            <td><?= Helper::e($k["nama"]) ?></td>
            <td><?= Helper::e($k["deskripsi"] ?? "-") ?></td>
            <td><?= (int)$k["jumlah"] ?></td>
            <td class="aksi">
                <a class="btn btn-small" href="<?= Helper::e(Helper::url("kategori/ubah", ["id" => $k["id"]])) ?>">Ubah</a>
                <form method="post" action="<?= Helper::e(Helper::url("kategori/hapus")) ?>" data-confirm="Hapus kategori ini? Artikel di dalamnya menjadi tanpa kategori.">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int)$k["id"] ?>">
                    <button type="submit" class="btn-small btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
