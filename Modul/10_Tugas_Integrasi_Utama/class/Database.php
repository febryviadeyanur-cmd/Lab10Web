<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    // Hanya untuk SQL statis (tanpa input user)
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // ---------- Helper prepared statement ----------
    private function run($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log($this->conn->error);
            throw new RuntimeException("Query tidak valid.");
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        if (!$stmt->execute()) {
            error_log($stmt->error);
            throw new RuntimeException("Query gagal dijalankan.");
        }
        return $stmt;
    }

    public function fetchAll($sql, $types = "", $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function fetchOne($sql, $types = "", $params = [])
    {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows[0] ?? null;
    }

    public function execute($sql, $types = "", $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        $stmt->close();
        return true;
    }

    // ---------- Users ----------
    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email FROM users ORDER BY id DESC");
    }

    public function insertUser($nama, $email)
    {
        return $this->execute("INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]);
    }

    public function deleteUser($id)
    {
        return $this->execute("DELETE FROM users WHERE id = ?", "i", [$id]);
    }

    // ---------- Artikel ----------
    public function getAllArtikel()
    {
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.status, a.tag, a.created_at, k.nama AS kategori
             FROM artikel a LEFT JOIN kategori k ON a.kategori_id = k.id
             ORDER BY a.id DESC"
        );
    }

    public function getArtikel($id)
    {
        return $this->fetchOne("SELECT * FROM artikel WHERE id = ?", "i", [$id]);
    }

    public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        return $this->execute(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sisss", [$judul, $kategoriId, $status, $tag, $isi]
        );
    }

    public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
    {
        return $this->execute(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            "sisssi", [$judul, $kategoriId, $status, $tag, $isi, $id]
        );
    }

    public function deleteArtikel($id)
    {
        return $this->execute("DELETE FROM artikel WHERE id = ?", "i", [$id]);
    }

    // ---------- Kategori ----------
    public function getAllKategori()
    {
        return $this->fetchAll("SELECT id, nama FROM kategori ORDER BY nama");
    }

    public function getKategori($id)
    {
        return $this->fetchOne("SELECT id, nama FROM kategori WHERE id = ?", "i", [$id]);
    }

    public function insertKategori($nama)
    {
        return $this->execute("INSERT INTO kategori (nama) VALUES (?)", "s", [$nama]);
    }

    public function updateKategori($id, $nama)
    {
        return $this->execute("UPDATE kategori SET nama = ? WHERE id = ?", "si", [$nama, $id]);
    }

    public function deleteKategori($id)
    {
        return $this->execute("DELETE FROM kategori WHERE id = ?", "i", [$id]);
    }

    public function close()
    {
        $this->conn->close();
    }
}
