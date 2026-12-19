<?php
// Mode exception: kegagalan koneksi dan query dapat ditangkap dengan try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class Database
{
    protected $conn;

    // Hanya tabel dalam daftar ini yang boleh dipakai method get/insert/update/delete
    private $allowedTables = ['data_barang', 'users', 'artikel'];

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            // Detail error hanya dicatat di log
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    // Nama tabel/kolom tidak dapat dijadikan parameter prepared statement,
    // sehingga harus divalidasi ketat sebelum dimasukkan ke SQL.
    private function identifier($name)
    {
        if (!is_string($name) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama tabel/kolom tidak valid.");
        }
        return '`' . $name . '`';
    }

    private function table($table)
    {
        if (!in_array($table, $this->allowedTables, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        return $this->identifier($table);
    }

    // Menentukan tipe bind_param (i, d, s) dari tipe nilai PHP
    private function types(array $values)
    {
        $types = '';
        foreach ($values as $v) {
            if (is_int($v)) {
                $types .= 'i';
            } elseif (is_float($v)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        return $types;
    }

    // Menjalankan SQL dengan prepared statement. Gunakan tanda ? untuk nilai input.
    public function query($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $params = array_values($params);
            $stmt->bind_param($this->types($params), ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    // Membaca semua baris dari tabel
    public function getAll($table, $orderBy, $arah = 'DESC')
    {
        $arah = (strtoupper($arah) === 'ASC') ? 'ASC' : 'DESC';
        $sql = "SELECT * FROM " . $this->table($table)
            . " ORDER BY " . $this->identifier($orderBy) . " " . $arah;
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Membaca satu baris berdasarkan kolom, return array atau null
    public function get($table, $kolom, $nilai)
    {
        $sql = "SELECT * FROM " . $this->table($table)
            . " WHERE " . $this->identifier($kolom) . " = ? LIMIT 1";
        $row = $this->query($sql, [$nilai])->get_result()->fetch_assoc();
        return $row ?: null;
    }

    // Menyimpan data, return id baris baru
    public function insert($table, array $data)
    {
        $kolom = [];
        foreach (array_keys($data) as $k) {
            $kolom[] = $this->identifier($k);
        }
        $placeholder = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO " . $this->table($table)
            . " (" . implode(', ', $kolom) . ") VALUES (" . $placeholder . ")";
        $this->query($sql, array_values($data));
        return $this->conn->insert_id;
    }

    // Mengubah data berdasarkan kolom id
    public function update($table, array $data, $kolomId, $id)
    {
        $set = [];
        foreach (array_keys($data) as $k) {
            $set[] = $this->identifier($k) . " = ?";
        }
        $sql = "UPDATE " . $this->table($table)
            . " SET " . implode(', ', $set)
            . " WHERE " . $this->identifier($kolomId) . " = ?";
        $params = array_values($data);
        $params[] = $id;
        $this->query($sql, $params);
        return true;
    }

    // Menghapus data berdasarkan kolom id, return true jika ada baris terhapus
    public function delete($table, $kolomId, $id)
    {
        $sql = "DELETE FROM " . $this->table($table)
            . " WHERE " . $this->identifier($kolomId) . " = ?";
        return $this->query($sql, [$id])->affected_rows > 0;
    }

    // ---------- Autentikasi (Praktikum 11) ----------

    // Mencari pengguna berdasarkan email, return array atau null
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    // Menyimpan pengguna baru. Role selalu "user" dan tidak berasal dari input.
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // Daftar pengguna tanpa password_hash (untuk halaman admin)
    public function getUsers()
    {
        return $this->conn
            ->query("SELECT id, nama, email, role FROM users ORDER BY id ASC")
            ->fetch_all(MYSQLI_ASSOC);
    }

    // ---------- Artikel ----------

    // Daftar artikel beserta nama penulis. Tamu hanya melihat yang berstatus publish.
    public function getArtikelList($hanyaPublish = true)
    {
        $sql = "SELECT a.id, a.user_id, a.judul, a.kategori, a.status, a.tag,
                       a.isi, a.created_at, u.nama AS penulis
                FROM artikel a
                LEFT JOIN users u ON u.id = a.user_id";
        if ($hanyaPublish) {
            $sql .= " WHERE a.status = 'publish'";
        }
        $sql .= " ORDER BY a.id DESC";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Satu artikel beserta nama penulis (dipakai endpoint API)
    public function getArtikelDetail($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT a.id, a.user_id, a.judul, a.kategori, a.status, a.tag,
                    a.isi, a.created_at, u.nama AS penulis
             FROM artikel a
             LEFT JOIN users u ON u.id = a.user_id
             WHERE a.id = ? LIMIT 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function close()
    {
        $this->conn->close();
    }
}
