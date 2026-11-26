<?php
/**
 * Class Customer - CRUD Data Customer
 * 
 * @file classes/Customer.php
 */

require_once __DIR__ . '/../config/Database.php';

class Customer {
    // Atribut
    private $db;
    private $conn;
    private $table = "customer";

    // Properti data customer
    public $id_customer;
    public $nama_customer;
    public $perusahaan_cust;
    public $alamat;
    public $no_telp;

    private $errors = [];

    public function __construct() {
        $this->db   = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * READ: Ambil semua customer
     * Mengembalikan array (multi-data, beda dengan variabel tunggal)
     */
    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY nama_customer ASC";
        $result = $this->conn->query($query);

        // Array menampung banyak baris data
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    /**
     * READ: Ambil customer by ID
     */
    public function getById($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE id_customer = ? LIMIT 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            $stmt->close();
            return $data;
        }

        $stmt->close();
        return null;
    }

    /**
     * READ: Cari customer berdasarkan nama
     */
    public function search($keyword) {
        $like = "%" . $keyword . "%";
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} 
             WHERE nama_customer LIKE ? OR perusahaan_cust LIKE ? 
             ORDER BY nama_customer ASC"
        );
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }

    /**
     * CREATE: Tambah customer
     */
    public function create($data) {
        // Validasi di dalam class
        if (empty($data['nama_customer'])) {
            $this->errors[] = "Nama customer wajib diisi!";
            return false;
        }

        $nama      = trim($data['nama_customer']);
        $perusahaan = trim($data['perusahaan_cust']);
        $alamat    = trim($data['alamat']);
        $no_telp   = trim($data['no_telp']);

        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (nama_customer, perusahaan_cust, alamat, no_telp) 
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $perusahaan, $alamat, $no_telp);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }

        $this->errors[] = "Gagal menambah customer: " . $this->conn->error;
        $stmt->close();
        return false;
    }

    /**
     * UPDATE: Ubah data customer
     */
    public function update($id, $data) {
        if (empty($data['nama_customer'])) {
            $this->errors[] = "Nama customer wajib diisi!";
            return false;
        }

        $nama       = trim($data['nama_customer']);
        $perusahaan = trim($data['perusahaan_cust']);
        $alamat     = trim($data['alamat']);
        $no_telp    = trim($data['no_telp']);

        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} 
             SET nama_customer=?, perusahaan_cust=?, alamat=?, no_telp=? 
             WHERE id_customer=?"
        );
        $stmt->bind_param("ssssi", $nama, $perusahaan, $alamat, $no_telp, $id);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }

        $this->errors[] = "Gagal mengubah customer!";
        $stmt->close();
        return false;
    }

    /**
     * DELETE: Hapus customer
     */
    public function delete($id) {
        // Cek apakah customer masih digunakan di faktur
        $cek = $this->conn->prepare(
            "SELECT COUNT(*) as total FROM faktur WHERE id_customer = ?"
        );
        $cek->bind_param("i", $id);
        $cek->execute();
        $res = $cek->get_result()->fetch_assoc();
        $cek->close();

        if ($res['total'] > 0) {
            $this->errors[] = "Customer tidak bisa dihapus karena masih memiliki data faktur!";
            return false;
        }

        $stmt = $this->conn->prepare(
            "DELETE FROM {$this->table} WHERE id_customer = ?"
        );
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }

        $this->errors[] = "Gagal menghapus customer!";
        $stmt->close();
        return false;
    }

    public function getErrors() {
        return $this->errors;
    }
}
