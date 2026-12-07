<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

// Tautan menu; kelas "aktif" diberikan pada route yang sedang dibuka
$aktif = $routeKey ?? "";
$menu = function ($route, $label) use ($aktif) {
    $kelas = ($route === $aktif) ? ' class="aktif"' : "";
    echo '<a href="' . Helper::e(Helper::url($route)) . '"' . $kelas . '>' . Helper::e($label) . '</a>' . "\n";
};
$admin = Auth::check() && ((Auth::user()["role"] ?? "") === "admin");
?>
<nav>
<?php if (Auth::check()): ?>
    <h3>Akun</h3>
    <?php $menu("dashboard/index", "Dashboard"); $menu("profil/index", "Profil Saya"); ?>
<?php endif; ?>

    <h3>Artikel</h3>
    <?php $menu("artikel/index", "Daftar Artikel"); ?>
    <?php if (Auth::check()) $menu("artikel/tambah", "Tambah Artikel"); ?>

    <h3>Kategori</h3>
    <?php $menu("kategori/index", "Daftar Kategori"); ?>
    <?php if (Auth::check()) $menu("kategori/tambah", "Tambah Kategori"); ?>

<?php if ($admin): ?>
    <h3>Pengguna (Admin)</h3>
    <?php $menu("user/index", "Daftar Pengguna"); $menu("user/tambah", "Tambah Pengguna"); $menu("admin/kelola", "Kelola Admin"); ?>
<?php endif; ?>

    <h3>Sesi</h3>
<?php if (Auth::check()): ?>
    <?php $menu("auth/logout", "Logout (" . (Auth::user()["nama"] ?? "") . ")"); ?>
<?php else: ?>
    <?php $menu("auth/login", "Login"); $menu("auth/register", "Registrasi"); ?>
<?php endif; ?>
</nav>
