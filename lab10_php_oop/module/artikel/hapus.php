<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

// Hapus hanya lewat POST + token CSRF
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    Helper::setFlash("error", "Penghapusan hanya dapat dilakukan melalui tombol Hapus.");
    Helper::redirect("artikel/index");
}
if (!Helper::csrfValid()) {
    http_response_code(403);
    Helper::setFlash("error", "Token keamanan tidak valid. Data tidak dihapus.");
    Helper::redirect("artikel/index");
}

$id = Helper::intParam($_POST, "id");
if ($id === null) {
    Helper::setFlash("error", "Parameter id tidak valid.");
} else {
    $db->delete("artikel", ["id" => $id]);
    if ($db->affectedRows() > 0) Helper::setFlash("success", "Artikel berhasil dihapus.");
    else                          Helper::setFlash("error", "Artikel tidak ditemukan.");
}
Helper::redirect("artikel/index");
