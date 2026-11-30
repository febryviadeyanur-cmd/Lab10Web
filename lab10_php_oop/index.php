<?php
// Front controller + router (whitelist route) untuk aplikasi modular.
define("APP_RUN", true);
session_start();
ob_start();   // memungkinkan redirect setelah template header dimuat

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Helper.php";

// ---- Routing: PATH_INFO -> modul/halaman ----
$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

// Whitelist: hanya route terdaftar yang boleh dijalankan
$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",
    "user/index"  => __DIR__ . "/module/user/index.php",
    "user/tambah" => __DIR__ . "/module/user/tambah.php",
    "user/ubah"   => __DIR__ . "/module/user/ubah.php",
    "user/hapus"  => __DIR__ . "/module/user/hapus.php",
];

$titles = [
    "artikel" => "Artikel", "kategori" => "Kategori", "user" => "Pengguna",
];
$routeKey = $module . "/" . $page;

// Koneksi database dipakai bersama oleh semua modul
$db = null;
$dbError = null;
try {
    $db = new Database();
} catch (RuntimeException $e) {
    $dbError = $e->getMessage();
}

$found = count($segments) <= 2 && isset($routes[$routeKey]);
$pageTitle = $found ? ($titles[$module] ?? "Aplikasi") : "404";

include __DIR__ . "/template/header.php";

if ($dbError !== null) {
    http_response_code(500);
    echo "<h2>Kesalahan</h2><p>" . Helper::e($dbError) . " Periksa config.php dan layanan MySQL.</p>";
} elseif ($found) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a href="' . Helper::e(Helper::url("artikel/index")) . '">Kembali ke beranda</a></p>';
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
