<h2>Daftar Artikel</h2>
<a href="<?= BASE_URL ?>artikel/tambah">Tambah Artikel</a>
<br><br>
<?php
try {
    $db = new Database();
    $list = $db->getAllArtikel();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo "<p>Terjadi kesalahan saat mengambil data.</p>";
    return;
}
?>
<table border="1">
    <tr><th>ID</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
    <?php if (!$list): ?>
        <tr><td colspan="6">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($list as $a): ?>
    <tr>
        <td><?= (int)$a["id"] ?></td>
        <td><?= e($a["judul"]) ?></td>
        <td><?= e($a["kategori"] ?? "-") ?></td>
        <td><?= e($a["status"]) ?></td>
        <td><?= e($a["tag"]) ?></td>
        <td>
            <a href="<?= BASE_URL ?>artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
