<?php
class Database {
    private $host     = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname   = "db_faktur_penjualan";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);
        if ($this->conn->connect_error) {
            die("<div style='font-family:Arial;padding:20px;background:#f8d7da;color:#721c24;'>
                <b>Koneksi Gagal!</b> " . $this->conn->connect_error . "
                <br>Pastikan Laragon/MySQL sudah ON.</div>");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection() {
        return $this->conn;
    }
}
