<?php
/**
 * Class Faktur - CRUD Faktur Penjualan + Detail
 * 
 * Menangani: Faktur utama + detail item
 * Kalkulasi: PPN, Diskon, DP, Grand Total
 * 
 * @file classes/Faktur.php
 */

require_once __DIR__ . '/../config/Database.php';

class Faktur {
    // Atribut
    private $conn;
    private $table        = "faktur";
    private $tableDetail  = "detail_faktur";

    // Variabel properti faktur
    public $no_faktur;
    public $tgl_faktur;
    public $due_date;
    public $metode_bayar;
    public $ppn;
    public $dp;
    public $grand_total;
    public $user;
    public $id_customer;
    public $id_perusahaan;

    private $errors = [];

    // Array metode pembayaran
    public $metode_list = ['Tunai', 'Transfer', 'Kredit'];

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /**
     * READ: Ambil semua faktur dengan JOIN ke customer & perusahaan
     */
    public function getAll() {
        $query = "SELECT f.*, 
                         c.nama_customer, 
                         p.nama_perusahaan,
                         COUNT(df.id_detail) as jumlah_item
                  FROM {$this->table} f
                  LEFT JOIN customer c ON f.id_customer = c.id_customer
                  LEFT JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
                  LEFT JOIN {$this->tableDetail} df ON f.no_faktur = df.no_faktur
                  GROUP BY f.no_faktur
                  ORDER BY f.tgl_faktur DESC";

        $result = $this->conn->query($query);

        // Array untuk tampung semua faktur
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    /**
     * READ: Ambil faktur by no_faktur lengkap dengan detail
     */
    public function getByNomor($no_faktur) {
        $stmt = $this->conn->prepare(
            "SELECT f.*, 
                    c.nama_customer, c.perusahaan_cust, c.alamat as alamat_customer, c.no_telp,
                    p.nama_perusahaan, p.alamat as alamat_perusahaan, p.no_telp as telp_perusahaan, p.fax
             FROM {$this->table} f
             LEFT JOIN customer c ON f.id_customer = c.id_customer
             LEFT JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
             WHERE f.no_faktur = ? LIMIT 1"
        );
        $stmt->bind_param("s", $no_faktur);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $faktur = $result->fetch_assoc();
            $stmt->close();

            // Ambil detail items (array)
            $faktur['items'] = $this->getDetail($no_faktur);
            return $faktur;
        }

        $stmt->close();
        return null;
    }

    /**
     * READ: Ambil detail faktur (array item-item)
     */
    public function getDetail($no_faktur) {
        $stmt = $this->conn->prepare(
            "SELECT df.*, pr.nama_produk, pr.jenis
             FROM {$this->tableDetail} df
             LEFT JOIN produk pr ON df.id_produk = pr.id_produk
             WHERE df.no_faktur = ?
             ORDER BY df.id_detail ASC"
        );
        $stmt->bind_param("s", $no_faktur);
        $stmt->execute();
        $result = $stmt->get_result();

        // Array detail items
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $stmt->close();
        return $items;
    }

    /**
     * Generate nomor faktur otomatis
     * Format: PJYYMMDDxxxxx (contoh: PJ2110070001)
     */
    public function generateNomor() {
        $tanggal = date('ymd'); // variabel tanggal
        $prefix  = 'PJ' . $tanggal;

        // Cari nomor urut terakhir hari ini
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) as total FROM {$this->table} 
             WHERE no_faktur LIKE ?"
        );
        $like = $prefix . '%';
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // Hitung urutan (matematika)
        $urutan = $result['total'] + 1;
        return $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Hitung Grand Total (algoritma/matematika)
     * 
     * @param array $items - array berisi item-item faktur
     * @param float $ppn   - persentase PPN
     * @param float $dp    - down payment / uang muka
     * @return array       - array hasil kalkulasi
     */
    public function hitungTotal($items, $ppn = 0, $dp = 0) {
        // Hitung subtotal per item (looping array)
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['qty'] * $item['price']; // Math: perkalian qty x harga
        }

        // Hitung PPN (persentase)
        $nilai_ppn = ($ppn / 100) * $subtotal;

        // Hitung total setelah PPN
        $total_setelah_ppn = $subtotal + $nilai_ppn;

        // Hitung grand total setelah DP
        $grand_total = $total_setelah_ppn - $dp;

        // Return array hasil kalkulasi
        return [
            'subtotal'       => round($subtotal, 2),
            'nilai_ppn'      => round($nilai_ppn, 2),
            'total_ppn'      => round($total_setelah_ppn, 2),
            'grand_total'    => round($grand_total, 2)
        ];
    }

    /**
     * CREATE: Simpan faktur baru + detail item
     */
    public function create($data, $items) {
        // Validasi di dalam class
        if (empty($data['id_customer'])) {
            $this->errors[] = "Customer wajib dipilih!";
            return false;
        }
        if (empty($data['id_perusahaan'])) {
            $this->errors[] = "Perusahaan wajib dipilih!";
            return false;
        }
        if (empty($items) || count($items) === 0) {
            $this->errors[] = "Minimal harus ada 1 item produk!";
            return false;
        }

        // Generate no faktur
        $no_faktur = $this->generateNomor();

        // Variabel data faktur
        $tgl_faktur    = $data['tgl_faktur'];
        $due_date      = !empty($data['due_date']) ? $data['due_date'] : null;
        $metode_bayar  = $data['metode_bayar'];
        $ppn           = (float)($data['ppn'] ?? 0);
        $dp            = (float)($data['dp'] ?? 0);
        $user          = $_SESSION['username'];
        $id_customer   = (int)$data['id_customer'];
        $id_perusahaan = (int)$data['id_perusahaan'];

        // Hitung grand total (algoritma)
        $kalkulasi  = $this->hitungTotal($items, $ppn, $dp);
        $grand_total = $kalkulasi['grand_total'];

        // Mulai transaksi database
        $this->conn->begin_transaction();

        try {
            // Insert faktur utama
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->table} 
                 (no_faktur, tgl_faktur, due_date, metode_bayar, ppn, dp, grand_total, user, id_customer, id_perusahaan)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "ssssdddsii",
                $no_faktur, $tgl_faktur, $due_date, $metode_bayar,
                $ppn, $dp, $grand_total, $user, $id_customer, $id_perusahaan
            );
            $stmt->execute();
            $stmt->close();

            // Insert detail items (looping array)
            foreach ($items as $item) {
                $id_produk = (int)$item['id_produk'];
                $qty       = (int)$item['qty'];
                $price     = (float)$item['price'];
                $subtotal  = $qty * $price; // Math

                $stmtDetail = $this->conn->prepare(
                    "INSERT INTO {$this->tableDetail} (id_produk, no_faktur, qty, price, subtotal)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmtDetail->bind_param("isidd", $id_produk, $no_faktur, $qty, $price, $subtotal);
                $stmtDetail->execute();
                $stmtDetail->close();

                // Update stok produk (kurangi stok)
                $stmtStok = $this->conn->prepare(
                    "UPDATE produk SET stock = stock - ? WHERE id_produk = ?"
                );
                $stmtStok->bind_param("ii", $qty, $id_produk);
                $stmtStok->execute();
                $stmtStok->close();
            }

            // Commit transaksi
            $this->conn->commit();
            return $no_faktur;

        } catch (Exception $e) {
            // Rollback jika ada error
            $this->conn->rollback();
            $this->errors[] = "Terjadi kesalahan: " . $e->getMessage();
            return false;
        }
    }

    /**
     * DELETE: Hapus faktur + detail
     */
    public function delete($no_faktur) {
        // Ambil detail dulu untuk kembalikan stok
        $items = $this->getDetail($no_faktur);

        $this->conn->begin_transaction();

        try {
            // Kembalikan stok produk
            foreach ($items as $item) {
                $stmtStok = $this->conn->prepare(
                    "UPDATE produk SET stock = stock + ? WHERE id_produk = ?"
                );
                $stmtStok->bind_param("ii", $item['qty'], $item['id_produk']);
                $stmtStok->execute();
                $stmtStok->close();
            }

            // Hapus detail (ON DELETE CASCADE sudah handle ini, tapi eksplisit lebih baik)
            $stmtDetail = $this->conn->prepare(
                "DELETE FROM {$this->tableDetail} WHERE no_faktur = ?"
            );
            $stmtDetail->bind_param("s", $no_faktur);
            $stmtDetail->execute();
            $stmtDetail->close();

            // Hapus faktur utama
            $stmt = $this->conn->prepare(
                "DELETE FROM {$this->table} WHERE no_faktur = ?"
            );
            $stmt->bind_param("s", $no_faktur);
            $stmt->execute();
            $stmt->close();

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollback();
            $this->errors[] = "Gagal menghapus faktur: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Statistik penjualan untuk dashboard
     */
    public function getStatistik() {
        $query = "SELECT 
                    COUNT(*) as total_faktur,
                    SUM(grand_total) as total_pendapatan,
                    AVG(grand_total) as rata_transaksi,
                    MAX(grand_total) as transaksi_terbesar
                  FROM {$this->table}";
        $result = $this->conn->query($query);
        if ($result) {
            return $result->fetch_assoc();
        }
        return [];
    }

    /**
     * Faktur bulan ini
     */
    public function getFakturBulanIni() {
        $bulan = date('Y-m');
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) as total, SUM(grand_total) as pendapatan
             FROM {$this->table}
             WHERE DATE_FORMAT(tgl_faktur, '%Y-%m') = ?"
        );
        $stmt->bind_param("s", $bulan);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $result;
    }

    /**
     * READ: Ambil laporan penjualan berdasarkan filter tanggal
     */
    public function getLaporanPenjualan($start_date = '', $end_date = '') {
        $query = "SELECT f.*, 
                         c.nama_customer, 
                         p.nama_perusahaan,
                         COUNT(df.id_detail) as jumlah_item
                  FROM {$this->table} f
                  LEFT JOIN customer c ON f.id_customer = c.id_customer
                  LEFT JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
                  LEFT JOIN {$this->tableDetail} df ON f.no_faktur = df.no_faktur";
        
        $where = [];
        $params = [];
        $types = "";

        if (!empty($start_date)) {
            $where[] = "f.tgl_faktur >= ?";
            $params[] = $start_date;
            $types .= "s";
        }
        if (!empty($end_date)) {
            $where[] = "f.tgl_faktur <= ?";
            $params[] = $end_date;
            $types .= "s";
        }

        if (count($where) > 0) {
            $query .= " WHERE " . implode(" AND ", $where);
        }

        $query .= " GROUP BY f.no_faktur ORDER BY f.tgl_faktur ASC";

        if (count($where) > 0) {
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $this->conn->query($query);
        }

        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        if (count($where) > 0) {
            $stmt->close();
        }
        return $data;
    }

    public function getErrors() {
        return $this->errors;
    }
}
