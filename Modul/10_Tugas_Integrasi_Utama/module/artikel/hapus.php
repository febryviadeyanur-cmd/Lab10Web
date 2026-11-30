<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("artikel/index");
}
try {
    $db = new Database();
    $db->deleteArtikel((int)($_POST["id"] ?? 0));
    $_SESSION["flash"] = "Artikel berhasil dihapus.";
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $_SESSION["flash"] = "Artikel gagal dihapus.";
}
redirect("artikel/index");
