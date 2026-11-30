<?php
// File pembantu (bukan route) untuk form artikel
const ARTIKEL_STATUS = ["draft" => "Draft", "publish" => "Publish"];
const ARTIKEL_TAG    = ["PHP" => "PHP", "MySQL" => "MySQL", "OOP" => "OOP", "Web" => "Web"];

function kategoriOptions(Database $db)
{
    $opt = ["" => "-- Pilih Kategori --"];
    foreach ($db->getAllKategori() as $k) {
        $opt[$k["id"]] = $k["nama"];
    }
    return $opt;
}

function buildArtikelForm(Database $db, $action, $submitLabel)
{
    $form = new Form($action, $submitLabel);
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori_id", "Kategori", "select", kategoriOptions($db), ["required" => true]);
    $form->addField("status", "Status", "radio", ARTIKEL_STATUS, ["required" => true, "default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", ARTIKEL_TAG);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    return $form;
}

function ambilInputArtikel()
{
    $tag = $_POST["tag"] ?? [];
    return [
        "judul"       => trim($_POST["judul"] ?? ""),
        "kategori_id" => trim($_POST["kategori_id"] ?? ""),
        "status"      => $_POST["status"] ?? "",
        "tag"         => is_array($tag) ? $tag : [],
        "isi"         => trim($_POST["isi"] ?? "")
    ];
}

function validasiArtikel(array $d, Database $db)
{
    $err = [];
    if ($d["judul"] === "") $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($d["judul"]) > 150) $err["judul"] = "Judul maksimal 150 karakter.";

    if ($d["kategori_id"] === "" || !array_key_exists($d["kategori_id"], kategoriOptions($db))) {
        $err["kategori_id"] = "Kategori wajib dipilih.";
    }
    if (!array_key_exists($d["status"], ARTIKEL_STATUS)) $err["status"] = "Status tidak valid.";
    foreach ($d["tag"] as $t) {
        if (!array_key_exists($t, ARTIKEL_TAG)) { $err["tag"] = "Tag tidak valid."; break; }
    }
    if ($d["isi"] === "") $err["isi"] = "Isi wajib diisi.";
    return $err;
}
