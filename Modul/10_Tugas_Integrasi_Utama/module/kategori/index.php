<h2>Daftar Kategori</h2>
<a href="<?= BASE_URL ?>kategori/tambah">Tambah Kategori</a>
<br><br>
<?php
try {
    $db = new Database();
    $list = $db->getAllKategori();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo "<p>Terjadi kesalahan saat mengambil data.</p>";
    return;
}
?>
<table border="1">
    <tr><th>ID</th><th>Nama</th><th>Aksi</th></tr>
    <?php if (!$list): ?><tr><td colspan="3">Belum ada kategori.</td></tr><?php endif; ?>
    <?php foreach ($list as $k): ?>
    <tr>
        <td><?= (int)$k["id"] ?></td>
        <td><?= e($k["nama"]) ?></td>
        <td>
            <a href="<?= BASE_URL ?>kategori/ubah?id=<?= (int)$k["id"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>kategori/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus kategori ini?')">
                <input type="hidden" name="id" value="<?= (int)$k["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
