<?php

require_once __DIR__ . '/class/Database.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

echo "<h2>Uji Class Database</h2>";
try {
    $db = new Database();
    echo "<p style='color:green'>Koneksi database berhasil.</p>";

    // Insert uji
    try {
        echo $db->insertUser("Tester O'Reilly", "tester" . rand(100, 999) . "@mail.com")
            ? "<p>Insert: berhasil.</p>" : "<p>Insert: gagal.</p>";
    } catch (Throwable $e) {
        echo "<p>Insert: gagal.</p>";
    }

    // Delete user
    if (isset($_GET["hapus"])) {
        echo $db->deleteUser((int)$_GET["hapus"])
            ? "<p>Delete: berhasil.</p>" : "<p>Delete: gagal.</p>";
    }

    // Read
    echo "<table border='1' cellpadding='6'><tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>";
    foreach ($db->getAllUsers() as $u) {
        echo "<tr><td>" . e($u["id"]) . "</td><td>" . e($u["nama"]) . "</td><td>" . e($u["email"])
            . "</td><td><a href='?hapus=" . (int)$u["id"] . "'>Hapus</a></td></tr>";
    }
    echo "</table>";
    $db->close();
} catch (Throwable $e) {
    echo "<p style='color:red'>" . e($e->getMessage()) . "</p>";
}
