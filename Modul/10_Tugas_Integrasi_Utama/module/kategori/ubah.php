<?php
require_once __DIR__ . "/_form.php";

echo "<h2>Ubah Kategori</h2>";
try {
    $db = new Database();
    $id = (int)($_GET["id"] ?? 0);
    $kategori = $db->getKategori($id);

    if (!$kategori) {
        http_response_code(404);
        echo "<p>Kategori tidak ditemukan.</p>";
        return;
    }

    $form = buildKategoriForm(BASE_URL . "kategori/ubah?id=" . $id, "Update Kategori");
    $values = ["nama" => $kategori["nama"]];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $values = ["nama" => trim($_POST["nama"] ?? "")];
        $errors = validasiKategori($values["nama"]);
        if (!$errors) {
            $db->updateKategori($id, $values["nama"]);
            $_SESSION["flash"] = "Kategori berhasil diperbarui.";
            redirect("kategori/index");
        }
    }
    $form->setValues($values);
    $form->setErrors($errors);
    $form->displayForm();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo "<p>Terjadi kesalahan pada server.</p>";
}
