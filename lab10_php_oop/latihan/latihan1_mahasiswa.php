<?php
// Latihan 1 - Class dan Object: class Mahasiswa
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Tiga object dengan data berbeda
$mhs1 = new Mahasiswa("312510194", "Febryvia Deya", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510001", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510002", "Siti Aminah", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Mahasiswa</title>
<style>body{font-family:Arial,sans-serif;margin:24px} .box{border:1px solid #ccd;padding:10px 16px;margin:10px 0;border-radius:6px;max-width:420px}</style>
</head>
<body>
<h2>Latihan 1 — Class Mahasiswa</h2>

<h3>Kondisi awal (3 object)</h3>
<div class="box"><b>$mhs1</b><br><?php $mhs1->tampilkanData(); ?></div>
<div class="box"><b>$mhs2</b><br><?php $mhs2->tampilkanData(); ?></div>
<div class="box"><b>$mhs3</b><br><?php $mhs3->tampilkanData(); ?></div>

<?php $mhs2->ubahProgramStudi("Teknik Informatika"); ?>
<h3>Setelah <code>$mhs2->ubahProgramStudi("Teknik Informatika")</code></h3>
<div class="box"><b>$mhs1</b> (tidak berubah)<br><?php $mhs1->tampilkanData(); ?></div>
<div class="box"><b>$mhs2</b> (berubah)<br><?php $mhs2->tampilkanData(); ?></div>
<div class="box"><b>$mhs3</b> (tidak berubah)<br><?php $mhs3->tampilkanData(); ?></div>

<p><b>Kesimpulan:</b> hanya <code>$mhs2</code> yang berubah, sehingga terbukti setiap object bersifat independen
(punya salinan property sendiri) walaupun dibuat dari class yang sama.</p>
</body>
</html>
