# Sistem Informasi Faktur dan Manajemen Penjualan

Aplikasi Pengelolaan Transaksi Penjualan dan Penerbitan Faktur  
Skema Sertifikasi: Programmer (LSP Informatika / BNSP)  
Pengembang: Dian Tri Yuniarti

---

## Deskripsi Sistem

Sistem Informasi Faktur Penjualan adalah aplikasi web yang dibangun untuk mengelola siklus transaksi perdagangan, mencakup pencatatan data pelanggan, master produk dan stok, penerbitan faktur penjualan, kalkulasi perpajakan (PPN), pembayaran uang muka (DP), dan cetak invoice.

Aplikasi ini mengimplementasikan prinsip Pemrograman Berorientasi Objek (OOP) dengan pemisahan logika bisnis dan antarmuka, penerapan parameterized queries untuk mencegah SQL Injection, serta pengelolaan transaksi basis data (Database Transactions) untuk menjamin konsistensi data.

---

## Fitur Utama

1. Manajemen Pengguna dan Hak Akses
   * Autentikasi pengguna berbasis password hash (Bcrypt)
   * Validasi sesi dan otorisasi halaman

2. Master Data Perusahaan dan Pelanggan
   * Pengaturan profil perusahaan (identitas, alamat, NPWP, syarat pembayaran)
   * Manajemen data pelanggan (CRUD) dan riwayat transaksi

3. Master Produk dan Pengendalian Stok
   * Pencatatan produk, harga beli, harga jual, dan kuantitas stok
   * Pengurangan stok otomatis saat faktur diterbitkan dan pengembalian stok saat pembatalan transaksi

4. Transaksi Faktur Penjualan
   * Penomoran faktur otomatis berbasis tanggal dan nomor urut
   * Input transaksi multi-item dengan kalkulasi subtotal, diskon item, diskon faktur, PPN 11%, dan DP
   * Implementasi database transactions (begin_transaction, commit, rollback) pada proses simpan faktur dan pembaruan stok

5. Pencetakan Faktur dan Pelaporan
   * Layout faktur standar bisnis siap cetak (print-friendly)
   * Laporan rekapitulasi penjualan berkala berdasarkan rentang tanggal

---

## Arsitektur Teknis

* Bahasa Pemrograman: PHP (Object-Oriented Programming)
* Basis Data: MySQL (MySQLi extension)
* Frontend: HTML5, CSS3, JavaScript, Bootstrap
* Pengamanan: Prepared statements, output escaping (htmlspecialchars), password_hash

---

## Struktur Direktori

```text
sistem-faktur-penjualan/
├── assets/                       # File statis CSS dan JavaScript
├── classes/                      # Kelas logika bisnis OOP
│   ├── Auth.php                  # Pengendali autentikasi dan session
│   ├── Customer.php              # Pengendali data pelanggan
│   ├── Faktur.php                # Engine transaksi faktur dan perhitungan
│   ├── Perusahaan.php            # Profil perusahaan
│   └── Produk.php                # Pengendali produk dan stok
├── config/
│   └── Database.php              # Konfigurasi koneksi MySQL
├── customer/                     # Antarmuka modul pelanggan
├── includes/                     # Komponen tata letak (header, footer, sidebar)
├── laporan/                      # Modul laporan transaksi
├── penjualan/                    # Modul transaksi dan cetak faktur
├── perusahaan/                   # Modul profil perusahaan
├── produk/                       # Modul katalog produk
├── sql/
│   └── db_faktur.sql             # Skema DDL dan DML database
├── LAPORAN_UJI_KOMPETENSI.md     # Dokumen bukti uji kompetensi LSP
├── index.php                     # Dashboard utama
├── login.php                     # Halaman login
├── register.php                  # Halaman pendaftaran
└── README.md
```

---

## Panduan Instalasi Lokal

1. Clone repositori ke direktori web server (htdocs):
   ```bash
   git clone git@github.com:diantriyuniarti/sistem-faktur-penjualan.git C:/xampp/htdocs/sistem-faktur-penjualan
   ```

2. Impor Database:
   * Buka phpMyAdmin di `http://localhost/phpmyadmin`
   * Buat database baru dengan nama `db_faktur_dian`
   * Impor file SQL dari direktori `sql/db_faktur.sql`

3. Konfigurasi Koneksi:
   * Periksa file `config/Database.php` dan pastikan konfigurasi host, user, password, dan nama database sesuai dengan server lokal.

4. Jalankan Aplikasi:
   * Akses melalui browser di alamat `http://localhost/sistem-faktur-penjualan`.
