<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("kategori/index");
}
try {
    $db = new Database();
    $db->deleteKategori((int)($_POST["id"] ?? 0));
    $_SESSION["flash"] = "Kategori berhasil dihapus.";
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $_SESSION["flash"] = "Kategori gagal dihapus.";
}
redirect("kategori/index");
