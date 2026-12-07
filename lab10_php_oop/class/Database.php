<?php

class Database
{
    protected $conn;
    protected $affected = 0;  
    protected $lastId = 0;     

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
           
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    private function ident($name)
    {
        if (!is_string($name) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama tabel/kolom tidak valid.");
        }
        return "`" . $name . "`";
    }

    private function types(array $values)
    {
        $t = "";
        foreach ($values as $v) {
            $t .= is_int($v) ? "i" : (is_float($v) ? "d" : "s");
        }
        return $t;
    }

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

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, alamat, role FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Sejak Praktikum 11 kolom password_hash wajib terisi. Jika tidak diberi hash,
    // dibuat hash dari string acak sehingga akun tidak bisa dipakai login.
    public function insertUser($nama, $email, $alamat = null, $passwordHash = null)
    {
        $passwordHash = $passwordHash ?? password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, alamat, password_hash) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $alamat, $passwordHash);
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

    //Praktikum 11: autentikasi

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc() ?: null;
        $stmt->close();
        return $row;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>