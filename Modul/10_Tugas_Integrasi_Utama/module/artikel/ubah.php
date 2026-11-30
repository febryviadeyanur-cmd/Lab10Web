<?php
require_once __DIR__ . "/_form.php";

echo "<h2>Ubah Artikel</h2>";
try {
    $db = new Database();
    $id = (int)($_GET["id"] ?? 0);
    $artikel = $db->getArtikel($id);

    if (!$artikel) {
        http_response_code(404);
        echo "<p>Artikel tidak ditemukan.</p>";
        return;
    }

    $form = buildArtikelForm($db, BASE_URL . "artikel/ubah?id=" . $id, "Update Artikel");
    $errors = [];
    $values = [
        "judul"       => $artikel["judul"],
        "kategori_id" => (string)$artikel["kategori_id"],
        "status"      => $artikel["status"],
        "tag"         => $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]),
        "isi"         => $artikel["isi"]
    ];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $values = ambilInputArtikel();
        $errors = validasiArtikel($values, $db);
        if (!$errors) {
            $db->updateArtikel(
                $id, $values["judul"], (int)$values["kategori_id"], $values["status"],
                implode(",", $values["tag"]), $values["isi"]
            );
            $_SESSION["flash"] = "Artikel berhasil diperbarui.";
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
