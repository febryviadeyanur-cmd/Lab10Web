<?php
/**
 * Class Database - pembungkus koneksi dan operasi data berbasis MySQLi.
 * Semua nilai dari pengguna dikirim lewat prepared statement (bind_param),
 * sehingga tidak digabungkan langsung ke string SQL.
 * Nama tabel/kolom tidak bisa di-bind, jadi dibatasi dengan pola identifier yang aman.
 */
class Database
{
    protected $conn;
    protected $affected = 0;   // baris terpengaruh pada statement terakhir
    protected $lastId = 0;     // id AUTO_INCREMENT terakhir

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        // Laporkan error MySQLi sebagai exception agar mudah ditangani.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            // Detail error hanya ke log, tidak ditampilkan ke pengguna.
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /** Validasi nama tabel/kolom (identifier tidak dapat dijadikan parameter). */
    private function ident($name)
    {
        if (!is_string($name) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama tabel/kolom tidak valid.");
        }
        return "`" . $name . "`";
    }

    /** Menentukan tipe bind_param untuk tiap nilai. */
    private function types(array $values)
    {
        $t = "";
        foreach ($values as $v) {
            $t .= is_int($v) ? "i" : (is_float($v) ? "d" : "s");
        }
        return $t;
    }

    /**
     * Menjalankan SQL dengan prepared statement.
     * SELECT  -> array hasil (assoc); INSERT/UPDATE/DELETE -> true.
     */
    public function query($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $params = array_values($params);
            $stmt->bind_param($this->types($params), ...$params);
        }
        $stmt->execute();
        $this->affected = $stmt->affected_rows;
        $this->lastId   = $stmt->insert_id;
        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $rows = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $rows;
        }
        $stmt->close();
        return true;
    }

    /** Membaca data: get('users', ['id' => 1], 'nama ASC'). */
    public function get($table, array $where = [], $orderBy = null)
    {
        $sql = "SELECT * FROM " . $this->ident($table);
        $params = [];
        if ($where) {
            $cond = [];
            foreach ($where as $col => $val) {
                $cond[] = $this->ident($col) . " = ?";
                $params[] = $val;
            }
            $sql .= " WHERE " . implode(" AND ", $cond);
        }
        if ($orderBy !== null) {
            if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*( (ASC|DESC))?$/i', $orderBy)) {
                throw new InvalidArgumentException("ORDER BY tidak valid.");
            }
            $sql .= " ORDER BY " . $orderBy;
        }
        return $this->query($sql, $params);
    }

    /** Mengambil satu baris (atau null). */
    public function getOne($table, array $where)
    {
        $rows = $this->get($table, $where);
        return $rows ? $rows[0] : null;
    }

    public function insert($table, array $data)
    {
        $cols = array_map([$this, "ident"], array_keys($data));
        $ph = implode(", ", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO " . $this->ident($table) . " (" . implode(", ", $cols) . ") VALUES ($ph)";
        return $this->query($sql, array_values($data));
    }

    public function update($table, array $data, array $where)
    {
        if (!$where) {
            throw new InvalidArgumentException("Klausa WHERE wajib untuk update.");
        }
        $set = [];
        $params = [];
        foreach ($data as $col => $val) {
            $set[] = $this->ident($col) . " = ?";
            $params[] = $val;
        }
        $cond = [];
        foreach ($where as $col => $val) {
            $cond[] = $this->ident($col) . " = ?";
            $params[] = $val;
        }
        $sql = "UPDATE " . $this->ident($table) . " SET " . implode(", ", $set)
             . " WHERE " . implode(" AND ", $cond);
        return $this->query($sql, $params);
    }

    public function delete($table, array $where)
    {
        if (!$where) {
            throw new InvalidArgumentException("Klausa WHERE wajib untuk delete.");
        }
        $cond = [];
        $params = [];
        foreach ($where as $col => $val) {
            $cond[] = $this->ident($col) . " = ?";
            $params[] = $val;
        }
        $sql = "DELETE FROM " . $this->ident($table) . " WHERE " . implode(" AND ", $cond);
        return $this->query($sql, $params);
    }

    public function insertId()     { return $this->lastId; }
    public function affectedRows() { return $this->affected; }

    // ---- Method sesuai contoh modul (versi prepared statement) ----

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, alamat FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email, $alamat = null)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email, alamat) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $email, $alamat);
        $ok = $stmt->execute();
        $this->affected = $stmt->affected_rows;
        $this->lastId   = $stmt->insert_id;
        $stmt->close();
        return $ok;
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $this->affected = $stmt->affected_rows;
        $stmt->close();
        return $ok;
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
