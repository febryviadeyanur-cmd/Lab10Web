<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    Helper::setFlash("error", "Penghapusan hanya dapat dilakukan melalui tombol Hapus.");
    Helper::redirect("user/index");
}
if (!Helper::csrfValid()) {
    http_response_code(403);
    Helper::setFlash("error", "Token keamanan tidak valid. Data tidak dihapus.");
    Helper::redirect("user/index");
}

$id = Helper::intParam($_POST, "id");
if ($id === null) {
    Helper::setFlash("error", "Parameter id tidak valid.");
} elseif ($db->deleteUser($id) && $db->affectedRows() > 0) {
    Helper::setFlash("success", "Pengguna berhasil dihapus.");
} else {
    Helper::setFlash("error", "Pengguna tidak ditemukan.");
}
Helper::redirect("user/index");
