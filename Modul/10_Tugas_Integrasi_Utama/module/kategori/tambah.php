<?php
require_once __DIR__ . "/_form.php";

echo "<h2>Tambah Kategori</h2>";
$form = buildKategoriForm(BASE_URL . "kategori/tambah", "Simpan Kategori");
$values = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ["nama" => trim($_POST["nama"] ?? "")];
    $errors = validasiKategori($values["nama"]);
    if (!$errors) {
        try {
            $db = new Database();
            $db->insertKategori($values["nama"]);
            $_SESSION["flash"] = "Kategori berhasil ditambahkan.";
            redirect("kategori/index");
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $errors["nama"] = "Gagal menyimpan kategori.";
        }
    }
}
$form->setValues($values);
$form->setErrors($errors);
$form->displayForm();
