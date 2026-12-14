<?php

define("APP_RUN", true);
session_start();
ob_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Helper.php";
require_once __DIR__ . "/class/Auth.php";   // BARU

$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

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
    // BARU (Praktikum 11)
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
    // BARU (Praktikum 12): halaman pemanggil API (Fetch)
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
];

$titles = [
    "artikel" => "Artikel", "kategori" => "Kategori", "user" => "Pengguna",
    "auth" => "Autentikasi", "dashboard" => "Dashboard", "profil" => "Profil", "admin" => "Admin",
];
$routeKey = $module . "/" . $page;

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index", "profil/index",
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "kategori/tambah", "kategori/ubah", "kategori/hapus",
];

// Route khusus admin
$adminRoutes = [
    "user/index", "user/tambah", "user/ubah", "user/hapus",
    "admin/kelola",
];

$found = count($segments) <= 2 && isset($routes[$routeKey]);

// Pemeriksaan akses di sisi server
if ($found) {
    if (in_array($routeKey, $adminRoutes, true)) {
        Auth::requireRole("admin");
    } elseif (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();
    }
}

// Koneksi database
$db = null;
$dbError = null;
try {
    $db = new Database();
} catch (RuntimeException $e) {
    $dbError = $e->getMessage();
}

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