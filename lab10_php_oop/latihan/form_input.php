<?php
// 4.2 Menggunakan class Form + Latihan 2 (tanggal lahir, required, nilai default)
require_once __DIR__ . '/../class/Form.php';

$form = new Form("terima.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "placeholder" => "Nama sesuai KTP"]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);          // Latihan 2.1
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], ["required" => true, "default" => "L"]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
], ["default" => "Islam"]);                                                                // Latihan 2.3 (select)
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
], ["default" => ["Coding"]]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Bekasi, Jawa Barat"]); // Latihan 2.3 (textarea)
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="polos">
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>
