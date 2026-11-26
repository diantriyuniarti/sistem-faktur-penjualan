<?php
/**
 * Class Produk - CRUD Data Produk
 * 
 * @file classes/Produk.php
 */

require_once __DIR__ . '/../config/Database.php';

class Produk {
    // Atribut
    private $db;
    private $conn;
    private $table = "produk";

    // Properti (variabel = 1 tipe data, 1 nilai)
    public $id_produk;
    public $nama_produk;
    public $price;
    public $jenis;
    public $stock;

    private $errors = [];

    // Array jenis produk untuk dropdown (array = 1 kolom multi baris)
    public $jenis_list = ['Tablet', 'Kapsul', 'Strip', 'Pcs', 'Botol', 'Sachet', 'Ampul'];

    public function __construct() {
        $this->db   = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * READ: Ambil semua produk
     */
    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY nama_produk ASC";
        $result = $this->conn->query($query);

        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    /**
     * READ: Ambil produk by ID
     */
    public function getById($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE id_produk = ? LIMIT 1"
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
     * READ: Clustering/Grouping produk berdasarkan jenis
     * Return: array asosiatif 2 dimensi - cluster per jenis
     */
    public function getGroupedByJenis() {
        $query = "SELECT * FROM {$this->table} ORDER BY jenis, nama_produk ASC";
        $result = $this->conn->query($query);

        // Array 2 dimensi = cluster / pengelompokan
        $cluster = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $jenis = $row['jenis']; // variabel tunggal
                $cluster[$jenis][] = $row; // dimasukkan ke array berdasarkan jenis
            }
        }
        return $cluster;
    }

    /**
     * READ: Hitung statistik stok menggunakan fungsi matematika
     */
    public function getStokStatistik() {
        $query = "SELECT 
                    COUNT(*) as total_produk,
                    SUM(stock) as total_stok,
                    AVG(price) as rata_harga,
                    MAX(price) as harga_tertinggi,
                    MIN(price) as harga_terendah,
                    SUM(stock * price) as nilai_stok
                  FROM {$this->table}";
        $result = $this->conn->query($query);

        // Return: satu baris data statistik (variabel = 1 data)
        if ($result) {
            return $result->fetch_assoc();
        }
        return [];
    }

    /**
     * CREATE: Tambah produk baru
     */
    public function create($data) {
        // Validasi di dalam class
        if (empty($data['nama_produk'])) {
            $this->errors[] = "Nama produk wajib diisi!";
            return false;
        }

        if (!is_numeric($data['price']) || $data['price'] < 0) {
            $this->errors[] = "Harga harus berupa angka positif!";
            return false;
        }

        if (!is_numeric($data['stock']) || $data['stock'] < 0) {
            $this->errors[] = "Stok harus berupa angka positif!";
            return false;
        }

        // Variabel tunggal
        $nama   = trim($data['nama_produk']);
        $price  = (float)$data['price'];
        $jenis  = trim($data['jenis']);
        $stock  = (int)$data['stock'];

        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (nama_produk, price, jenis, stock) 
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("sdsi", $nama, $price, $jenis, $stock);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }

        $this->errors[] = "Gagal menambah produk: " . $this->conn->error;
        $stmt->close();
        return false;
    }

    /**
     * UPDATE: Ubah data produk
     */
    public function update($id, $data) {
        if (empty($data['nama_produk'])) {
            $this->errors[] = "Nama produk wajib diisi!";
            return false;
        }

        $nama  = trim($data['nama_produk']);
        $price = (float)$data['price'];
        $jenis = trim($data['jenis']);
        $stock = (int)$data['stock'];

        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} 
             SET nama_produk=?, price=?, jenis=?, stock=? 
             WHERE id_produk=?"
        );
        $stmt->bind_param("sdsii", $nama, $price, $jenis, $stock, $id);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }

        $this->errors[] = "Gagal mengubah produk!";
        $stmt->close();
        return false;
    }

    /**
     * DELETE: Hapus produk
     */
    public function delete($id) {
        // Cek apakah produk masih ada di detail faktur
        $cek = $this->conn->prepare(
            "SELECT COUNT(*) as total FROM detail_faktur WHERE id_produk = ?"
        );
        $cek->bind_param("i", $id);
        $cek->execute();
        $res = $cek->get_result()->fetch_assoc();
        $cek->close();

        if ($res['total'] > 0) {
            $this->errors[] = "Produk tidak bisa dihapus karena sudah ada di data penjualan!";
            return false;
        }

        $stmt = $this->conn->prepare(
            "DELETE FROM {$this->table} WHERE id_produk = ?"
        );
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }

        $this->errors[] = "Gagal menghapus produk!";
        $stmt->close();
        return false;
    }

    /**
     * UPDATE STOK setelah ada transaksi
     */
    public function updateStok($id_produk, $qty, $tipe = 'kurang') {
        if ($tipe === 'kurang') {
            $sql = "UPDATE {$this->table} SET stock = stock - ? WHERE id_produk = ?";
        } else {
            $sql = "UPDATE {$this->table} SET stock = stock + ? WHERE id_produk = ?";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $qty, $id_produk);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getErrors() {
        return $this->errors;
    }
}
