<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

function buatFormKategori($action, $submit, array $values = [], array $errors = [])
{
    $form = new Form($action, $submit);
    $form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "maxlength" => 60]);
    $form->addField("deskripsi", "Deskripsi", "textarea", [], ["rows" => 3, "maxlength" => 255]);
    $form->setCsrf(Helper::csrfToken());
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

/** Validasi kategori; $idSaatIni = id yang sedang diubah (agar nama unik tidak bentrok dengan diri sendiri). */
function validasiKategori(Database $db, $idSaatIni = null)
{
    $data = ["nama" => Helper::post("nama"), "deskripsi" => Helper::post("deskripsi")];
    $err = [];

    if ($data["nama"] === "")                  $err["nama"] = "Nama kategori wajib diisi.";
    elseif (mb_strlen($data["nama"]) > 60)     $err["nama"] = "Nama maksimal 60 karakter.";
    else {
        $ada = $db->query("SELECT id FROM kategori WHERE nama = ? AND id <> ?", [$data["nama"], (int)$idSaatIni]);
        if ($ada) $err["nama"] = "Nama kategori sudah digunakan.";
    }
    if (mb_strlen($data["deskripsi"]) > 255)   $err["deskripsi"] = "Deskripsi maksimal 255 karakter.";

    return [$data, $err];
}
