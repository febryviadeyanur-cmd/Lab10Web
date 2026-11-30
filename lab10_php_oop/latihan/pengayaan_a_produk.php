<?php
// Pengayaan A - Pengembangan class: Produk
class Produk
{
    // private: perubahan hanya lewat method (terkontrol/tervalidasi)
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok = 0)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = max(0, (float)$harga);
        $this->stok  = max(0, (int)$stok);
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru < 0) {
            return false;               // harga negatif ditolak
        }
        $this->harga = (float)$hargaBaru;
        return true;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah <= 0) {
            return false;               // jumlah harus positif
        }
        $this->stok += (int)$jumlah;
        return true;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . "<br>";
    }
}

$p = new Produk("P001", "Keyboard Mekanik", 450000, 10);
echo "<h3>Data awal</h3>";
$p->tampilkanInfo();

$p->ubahHarga(425000);
$p->tambahStok(5);
echo "<h3>Setelah ubahHarga(425000) dan tambahStok(5)</h3>";
$p->tampilkanInfo();

echo "<h3>Percobaan tidak valid</h3>";
echo "ubahHarga(-1): " . ($p->ubahHarga(-1) ? "diterima" : "ditolak") . "<br>";
echo "tambahStok(0): " . ($p->tambahStok(0) ? "diterima" : "ditolak") . "<br>";
// echo $p->harga;  // Error: Cannot access private property Produk::$harga
$p->tampilkanInfo();
?>
