<?php
require_once __DIR__ . "/_form.php";

echo "<h2>Tambah Artikel</h2>";
try {
    $db = new Database();
    $form = buildArtikelForm($db, BASE_URL . "artikel/tambah", "Simpan Artikel");
    $values = [];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $values = ambilInputArtikel();
        $errors = validasiArtikel($values, $db);
        if (!$errors) {
            $db->insertArtikel(
                $values["judul"], (int)$values["kategori_id"], $values["status"],
                implode(",", $values["tag"]), $values["isi"]
            );
            $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
            redirect("artikel/index");
        }
    }
    $form->setValues($values);
    $form->setErrors($errors);
    $form->displayForm();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo "<p>Terjadi kesalahan pada server.</p>";
}
