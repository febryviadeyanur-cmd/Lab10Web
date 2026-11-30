<?php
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
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }
}

$m1 = new Mahasiswa("20260103", "Febryvia", "Teknik Informatika");
$m2 = new Mahasiswa("20290104", "Kayla", "Bahasa Jepang");
$m3 = new Mahasiswa("20280108", "Aisha", "PGSD");

echo "<h3>Data awal</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();

// Ubah prodi m2 saja -> m1 dan m3 tidak berubah (object independen)
$m2->ubahProgramStudi("Teknik Elektro");

echo "<h3>Setelah m2 pindah prodi (m1 &amp; m3 tetap)</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
