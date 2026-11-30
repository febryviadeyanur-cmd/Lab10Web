<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    Helper::setFlash("error", "Penghapusan hanya dapat dilakukan melalui tombol Hapus.");
    Helper::redirect("kategori/index");
}
if (!Helper::csrfValid()) {
    http_response_code(403);
    Helper::setFlash("error", "Token keamanan tidak valid. Data tidak dihapus.");
    Helper::redirect("kategori/index");
}

$id = Helper::intParam($_POST, "id");
if ($id === null) {
    Helper::setFlash("error", "Parameter id tidak valid.");
} else {
    $db->delete("kategori", ["id" => $id]);
    if ($db->affectedRows() > 0) Helper::setFlash("success", "Kategori berhasil dihapus.");
    else                          Helper::setFlash("error", "Kategori tidak ditemukan.");
}
Helper::redirect("kategori/index");
