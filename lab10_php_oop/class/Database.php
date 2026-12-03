<?php
class Database {
    protected $conn;

    public function __construct() {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli($config["host"], $config["username"], $config["password"], $config["db_name"]);
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal. Periksa config.php dan pastikan MySQL aktif.");
        }
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function getAllUsers() {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email) {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id) {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAllArticles() {
        $result = $this->conn->query("SELECT id, judul, kategori, status, tag, isi, created_at FROM artikel ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArticle($id) {
        $stmt = $this->conn->prepare("SELECT id, judul, kategori, status, tag, isi FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArticle($judul, $kategori, $status, $tag, $isi) {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArticle($id, $judul, $kategori, $status, $tag, $isi) {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul=?, kategori=?, status=?, tag=?, isi=? WHERE id=?");
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArticle($id) {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close() {
        if ($this->conn) $this->conn->close();
    }
}
