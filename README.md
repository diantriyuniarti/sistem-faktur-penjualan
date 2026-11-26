# 🧾 Sistem Informasi Faktur & Manajemen Penjualan (Invoicing System)

[![BNSP / LSP Certified](https://img.shields.io/badge/Certification-LSP%20%2F%20BNSP%20Programmer-blue.svg)](LAPORAN_UJI_KOMPETENSI.md)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.x%20%7C%20OOP-777BB4?logo=php&logoColor=white)](https://php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-Relational_DB-4479A1?logo=mysql&logoColor=white)](https://mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)

> **Aplikasi Web Pengelolaan Faktur Penjualan, Master Data Pelanggan, Inventaris Produk, dan Cetak Invoice Siap Pakai.**  
> Proyek Uji Kompetensi Sertifikasi Profesi Skema **Programmer** (Badan Nasional Sertifikasi Profesi / LSP Informatika).  
> Dikembangkan oleh **Dian Tri Yuniarti** menggunakan arsitektur **Object-Oriented Programming (OOP)**, **Separation of Concerns**, serta **Database Transactions (ACID)**.

---

## 🎯 Ringkasan Proyek

Sistem ini dirancang untuk menyelesaikan tantangan administrasi penjualan pada skala UMKM dan perusahaan dagang:
1. **Automasi Pembuatan Nomor Faktur**: Penomoran faktur unik otomatis berdasarkan tanggal dan urutan transaksi (`INV-YYYYMMDD-XXXX`).
2. **Kalkulasi Akurat**: Perhitungan subtotal, diskon item, diskon faktur, PPN 11%, dan Uang Muka (DP) dengan kalkulasi presisi sisi server (*server-side calculation*).
3. **Integritas Stok & Transaksi (ACID)**: Memanfaatkan `begin_transaction()`, `commit()`, dan `rollback()` sehingga jika transaksi gagal, pengurangan kuantitas stok otomatis dibatalkan.
4. **Cetak Faktur Standar Bisnis**: Format invoice profesional siap cetak langsung dari browser ke PDF/printer.

---

## 🌟 Fitur Utama

- **🔐 Autentikasi Pengguna & Sesi**:
  - Registrasi akun dan login terenkripsi menggunakan algoritma `password_hash()` (Bcrypt).
  - Proteksi session timeout dan validasi hak akses per halaman.
- **🏢 Master Profil Perusahaan**:
  - Konfigurasi nama perusahaan, alamat, logo, NPWP, kontak, dan syarat pembayaran yang muncul pada faktur penjualan.
- **👥 Master Data Pelanggan (Customer Management)**:
  - Manajemen data customer lengkap (Nama, Alamat Pengiriman, No. Telepon, Email, Status Aktif).
- **📦 Master Data Produk & Stok Real-Time**:
  - Input produk, satuan (Pcs, Box, Pack), harga modal, harga jual, dan stok awal.
  - Pembaruan stok otomatis berkurang saat faktur diterbitkan dan kembali bertambah jika faktur dibatalkan.
- **📄 Transaksi Faktur Penjualan (Multi-Item Invoicing)**:
  - Form penjualan dinamis multi-barang dengan input kuantitas, harga satuan, dan diskon.
  - Perhitungan otomatis subtotal, PPN, DP, dan Sisa Pembayaran / Pelunasan.
- **🖨️ Cetak Invoice & Laporan Penjualan**:
  - Halaman cetak faktur rapi ramah cetak (*print-friendly styling*).
  - Laporan rekapitulasi penjualan berkala berdasarkan periode tanggal.

---

## 🏛️ Arsitektur & Prinsip Rekayasa Perangkat Lunak

Aplikasi ini menerapkan standar industri sesuai standar kompetensi SKKNI:
* **Separation of Concerns (SoC)**: Logika bisnis dan query database dipisahkan secara murni ke dalam model kelas OOP (`classes/`), sedangkan antarmuka UI berada pada folder fitur view.
* **Prepared Statements & Parameterized Queries**: Mengeliminasi celah kerentanan SQL Injection pada seluruh interaksi basis data.
* **XSS Sanitization**: Penggunaan `htmlspecialchars()` secara konsisten pada setiap data yang dirender ke tampilan.
* **Database Transactions**: Mencegah data *orphan* atau stok corrupt saat transaksi gagal di tengah proses.

```text
aistem-faktur-penjualan/
├── assets/                       # File aset statis (CSS, JS kustom, Icons)
├── classes/                      # Kelas OOP logika bisnis terpusat
│   ├── Auth.php                  # Manajemen autentikasi & session
│   ├── Customer.php              # Logika CRUD pelanggan
│   ├── Faktur.php                # Engine transaksi, kalkulasi PPN & DP
│   ├── Perusahaan.php            # Profil & identitas bisnis
│   └── Produk.php                # Logika CRUD produk & mutasi stok
├── config/
│   └── Database.php              # Koneksi MySQL terpusat (MySQLi)
├── customer/                     # Antarmuka manajemen pelanggan
├── includes/                     # Header, Footer, & Navbar modular
├── laporan/                      # Rekapitulasi penjualan & cetak PDF
├── penjualan/                    # Modul form transaksi faktur & cetak
├── perusahaan/                   # Pengaturan profil perusahaan
├── produk/                       # Modul katalog produk & stok
├── sql/
│   └── db_faktur.sql             # Skema DDL dan DML database MySQL
├── LAPORAN_UJI_KOMPETENSI.md     # Dokumentasi resmi Uji Kompetensi LSP
├── index.php                     # Dashboard utama sistem
├── login.php                     # Halaman login
├── register.php                  # Halaman pendaftaran user
└── README.md
```

---

## 🚀 Panduan Instalasi Lokal

### 1. Prasyarat
- XAMPP / Laragon (Apache + MySQL / MariaDB + PHP 7.4 / 8.x)
- Web Browser modern (Chrome, Edge, Firefox)

### 2. Cara Menjalankan

1. **Clone repository ini ke folder `htdocs`:**
   ```bash
   git clone git@github.com:diantriyuniarti/aistem-faktur-penjualan.git C:/xampp/htdocs/sistem-faktur-penjualan
   ```

2. **Impor Basis Data:**
   - Buka phpMyAdmin di `http://localhost/phpmyadmin`.
   - Buat database baru bernama `db_faktur_dian` (atau sesuaikan dengan konfigurasi di `config/Database.php`).
   - Impor file SQL yang berada di [`sql/db_faktur.sql`](sql/db_faktur.sql).

3. **Konfigurasi Database (Jika Diperlukan):**
   - Buka file `config/Database.php`.
   - Pastikan kredensial database sesuai dengan server lokal Anda:
     ```php
     private $host = "localhost";
     private $user = "root";
     private $pass = "";
     private $db   = "db_faktur_dian";
     ```

4. **Buka Aplikasi di Browser:**
   Akses `http://localhost/sistem-faktur-penjualan` atau `http://localhost/DIAN_ujikom`.

---

## 👩‍💻 Pengembang

**Dian Tri Yuniarti**  
- Lulusan S1 Teknik Informatika — Universitas Pamulang (IPK: 3.65)  
- Portofolio Resmi: [diantriyuniarti.github.io](https://diantriyuniarti.github.io)  
- LinkedIn: [Dian Tri Yuniarti](https://linkedin.com/in/diantriyuniarti)  
- Email: `diantriyuniarti025@gmail.com`

---

## 📄 Lisensi
Hak Cipta © 2026 Dian Tri Yuniarti. Lisensi MIT.
