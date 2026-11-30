<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

function buatFormUser($action, $submit, array $values = [], array $errors = [])
{
    $form = new Form($action, $submit);
    $form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "maxlength" => 100]);
    $form->addField("email", "Email", "email", [], ["required" => true, "maxlength" => 120]);
    $form->addField("alamat", "Alamat", "textarea", [], ["rows" => 3, "maxlength" => 255]);
    $form->setCsrf(Helper::csrfToken());
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

function validasiUser(Database $db, $idSaatIni = null)
{
    $data = ["nama" => Helper::post("nama"), "email" => Helper::post("email"), "alamat" => Helper::post("alamat")];
    $err = [];

    if ($data["nama"] === "" || mb_strlen($data["nama"]) > 100) $err["nama"] = "Nama wajib diisi (maksimal 100 karakter).";

    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL) || mb_strlen($data["email"]) > 120) {
        $err["email"] = "Format email tidak valid.";
    } elseif ($db->query("SELECT id FROM users WHERE email = ? AND id <> ?", [$data["email"], (int)$idSaatIni])) {
        $err["email"] = "Email sudah terdaftar.";
    }
    if (mb_strlen($data["alamat"]) > 255) $err["alamat"] = "Alamat maksimal 255 karakter.";

    return [$data, $err];
}
