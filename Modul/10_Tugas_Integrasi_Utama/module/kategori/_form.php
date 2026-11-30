<?php
function buildKategoriForm($action, $submitLabel)
{
    $form = new Form($action, $submitLabel);
    $form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
    return $form;
}

function validasiKategori($nama)
{
    if ($nama === "") return ["nama" => "Nama kategori wajib diisi."];
    if (mb_strlen($nama) > 100) return ["nama" => "Maksimal 100 karakter."];
    return [];
}
