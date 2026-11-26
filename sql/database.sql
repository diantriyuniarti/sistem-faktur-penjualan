-- ============================================================
-- DATABASE: db_faktur_penjualan
-- Sistem Informasi Faktur Penjualan
-- LSP Skema Programmer - J.620100.009.01
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_faktur_penjualan
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_faktur_penjualan;

-- ============================================================
-- TABEL: users (untuk login & register)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id_user     INT(11) AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    nama        VARCHAR(100) NOT NULL,
    role        ENUM('admin','kasir') DEFAULT 'kasir',
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal: admin default
INSERT INTO users (username, password, nama, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin'),
('kasir1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kasir Satu', 'kasir');
-- password default: password

-- ============================================================
-- TABEL: perusahaan
-- ============================================================
CREATE TABLE IF NOT EXISTS perusahaan (
    id_perusahaan   INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_perusahaan VARCHAR(150) NOT NULL,
    alamat          TEXT,
    no_telp         VARCHAR(20),
    fax             VARCHAR(20),
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO perusahaan (nama_perusahaan, alamat, no_telp, fax) VALUES
('PT. Maju Sejahtera', 'Jl. Raya No. 10, Jakarta', '021-5551234', '021-5554321'),
('CV. Berkah Jaya', 'Jl. Sudirman No. 45, Bandung', '022-7776543', '022-7779876');

-- ============================================================
-- TABEL: customer
-- ============================================================
CREATE TABLE IF NOT EXISTS customer (
    id_customer     INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_customer   VARCHAR(150) NOT NULL,
    perusahaan_cust VARCHAR(150),
    alamat          TEXT,
    no_telp         VARCHAR(20),
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO customer (nama_customer, perusahaan_cust, alamat, no_telp) VALUES
('Firman Syah', 'PT. Apotek Demo', 'Jl. Tambak Medokan Ayu 3c No.23', '08212134557843'),
('Budi Santoso', 'CV. Sehat Selalu', 'Jl. Pemuda No. 7, Surabaya', '0812345678'),
('Siti Rahayu', 'Apotek Sehat', 'Jl. Diponegoro No. 15, Malang', '0895678901');

-- ============================================================
-- TABEL: produk
-- ============================================================
CREATE TABLE IF NOT EXISTS produk (
    id_produk   INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(150) NOT NULL,
    price       DECIMAL(12,2) NOT NULL DEFAULT 0,
    jenis       VARCHAR(50),
    stock       INT(11) DEFAULT 0,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO produk (nama_produk, price, jenis, stock) VALUES
('Bodrex Flu', 1000.00, 'Tablet', 500),
('Vitamin C 50MG KF 10 Tablet', 2500.00, 'Strip', 300),
('Paracetamol Ekstra 20mg', 12000.00, 'Pcs', 200),
('Amoxicilin 500mg', 5000.00, 'Kapsul', 150),
('Antasida Tablet', 3500.00, 'Tablet', 250);

-- ============================================================
-- TABEL: faktur
-- ============================================================
CREATE TABLE IF NOT EXISTS faktur (
    no_faktur       VARCHAR(20) PRIMARY KEY,
    tgl_faktur      DATE NOT NULL,
    due_date        DATE,
    metode_bayar    ENUM('Tunai','Transfer','Kredit') DEFAULT 'Tunai',
    ppn             DECIMAL(5,2) DEFAULT 0,
    dp              DECIMAL(12,2) DEFAULT 0,
    grand_total     DECIMAL(15,2) DEFAULT 0,
    user            VARCHAR(50),
    id_customer     INT(11),
    id_perusahaan   INT(11),
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_faktur_customer FOREIGN KEY (id_customer) REFERENCES customer(id_customer) ON DELETE SET NULL,
    CONSTRAINT fk_faktur_perusahaan FOREIGN KEY (id_perusahaan) REFERENCES perusahaan(id_perusahaan) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABEL: detail_faktur
-- ============================================================
CREATE TABLE IF NOT EXISTS detail_faktur (
    id_detail   INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_produk   INT(11),
    no_faktur   VARCHAR(20),
    qty         INT(11) DEFAULT 1,
    price       DECIMAL(12,2) DEFAULT 0,
    subtotal    DECIMAL(15,2) DEFAULT 0,
    CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE SET NULL,
    CONSTRAINT fk_detail_faktur FOREIGN KEY (no_faktur) REFERENCES faktur(no_faktur) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SAMPLE DATA FAKTUR
-- ============================================================
INSERT INTO faktur (no_faktur, tgl_faktur, due_date, metode_bayar, ppn, dp, grand_total, user, id_customer, id_perusahaan)
VALUES ('PJ21100700001', '2021-10-07', '2021-10-21', 'Tunai', 15.00, 0.00, 76450.00, 'kasir1', 1, 1);

INSERT INTO detail_faktur (id_produk, no_faktur, qty, price, subtotal) VALUES
(1, 'PJ21100700001', 2, 1000.00, 2000.00),
(2, 'PJ21100700001', 3, 2500.00, 7500.00),
(3, 'PJ21100700001', 5, 12000.00, 60000.00);
