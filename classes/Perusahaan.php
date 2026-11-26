<?php
/**
 * Class Perusahaan - CRUD Data Perusahaan
 * 
 * Menangani operasi: Create, Read, Update, Delete
 * Menggunakan MySQLi prepared statements
 * 
 * @file classes/Perusahaan.php
 */

require_once __DIR__ . '/../config/Database.php';

class Perusahaan {
    // Atribut / Properties
    private $db;
    private $conn;
    private $table = "perusahaan";

    // Atribut data perusahaan (variabel per kolom)
    public $id_perusahaan;
    public $nama_perusahaan;
    public $alamat;
    public $no_telp;
    public $fax;

    // Array untuk menampung error
    private $errors = [];

    /**
     * Constructor
     */
    public function __construct() {
        $this->db   = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * READ: Tampil semua perusahaan
     * Return: array asosiatif (array = multi data)
     */
    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY nama_perusahaan ASC";
        $result = $this->conn->query($query);

        // Tampung hasil query ke dalam array
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row; // push ke array
            }
        }
        return $data;
    }

    /**
     * READ: Cari perusahaan berdasarkan ID
     * Return: array asosiatif satu data
     */
    public function getById($id) {
        // Prepared statement
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE id_perusahaan = ? LIMIT 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        // If di dalam class: cek apakah data ada
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            $stmt->close();
            return $data;
        }

        $stmt->close();
        return null;
    }

    /**
     * CREATE: Tambah data perusahaan baru
     */
    public function create($data) {
        // Validasi di dalam class
        if (empty($data['nama_perusahaan'])) {
            $this->errors[] = "Nama perusahaan wajib diisi!";
            return false;
        }

        // Variabel tunggal untuk setiap field
        $nama    = trim($data['nama_perusahaan']);
        $alamat  = trim($data['alamat']);
        $no_telp = trim($data['no_telp']);
        $fax     = trim($data['fax']);

        // Prepared statement insert
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (nama_perusahaan, alamat, no_telp, fax) 
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $alamat, $no_telp, $fax);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $this->errors[] = "Gagal menambah data: " . $this->conn->error;
            $stmt->close();
            return false;
        }
    }

    /**
     * UPDATE: Ubah data perusahaan
     */
    public function update($id, $data) {
        // Validasi
        if (empty($data['nama_perusahaan'])) {
            $this->errors[] = "Nama perusahaan wajib diisi!";
            return false;
        }

        $nama    = trim($data['nama_perusahaan']);
        $alamat  = trim($data['alamat']);
        $no_telp = trim($data['no_telp']);
        $fax     = trim($data['fax']);

        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} 
             SET nama_perusahaan=?, alamat=?, no_telp=?, fax=? 
             WHERE id_perusahaan=?"
        );
        $stmt->bind_param("ssssi", $nama, $alamat, $no_telp, $fax, $id);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $this->errors[] = "Gagal mengubah data: " . $this->conn->error;
            $stmt->close();
            return false;
        }
    }

    /**
     * DELETE: Hapus data perusahaan
     */
    public function delete($id) {
        // Cek dulu apakah masih dipakai di faktur
        $cek = $this->conn->prepare(
            "SELECT COUNT(*) as total FROM faktur WHERE id_perusahaan = ?"
        );
        $cek->bind_param("i", $id);
        $cek->execute();
        $res = $cek->get_result()->fetch_assoc();
        $cek->close();

        if ($res['total'] > 0) {
            $this->errors[] = "Perusahaan tidak bisa dihapus karena masih digunakan di data faktur!";
            return false;
        }

        $stmt = $this->conn->prepare(
            "DELETE FROM {$this->table} WHERE id_perusahaan = ?"
        );
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $this->errors[] = "Gagal menghapus data!";
            $stmt->close();
            return false;
        }
    }

    /**
     * Getter errors
     */
    public function getErrors() {
        return $this->errors;
    }
}
