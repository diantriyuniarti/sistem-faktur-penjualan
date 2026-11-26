# LAPORAN SERTIFIKASI UJI KOMPETENSI
## SKEMA: PROGRAMMER (LSP)
### SISTEM INFORMASI FAKTUR PENJUALAN (DIAN_ujikom)

---

# KELOMPOK PEKERJAAN 2: MENULIS DAN MENGIMPLEMENTASIKAN KODE PROGRAM

## UNIT KOMPETENSI 2
* **Kode Unit:** J.620100.016.01
* **Judul Unit:** Menulis Kode dengan Prinsip Sesuai Guidelines dan Best Practices

### Hal yang Disiapkan/Dilakukan/Dihasilkan
Pada unit ini, saya menulis kode PHP yang terstruktur secara bersih, aman, mudah dibaca, dan dipelihara. Arsitektur aplikasi dipisahkan secara modular untuk memisahkan tanggung jawab (Separation of Concerns):
1. **Konfigurasi Database:** Dikelola secara terpusat di `config/Database.php`.
2. **Model/Class:** Logika CRUD dan manipulasi data diisolasi ke dalam kelas OOP di folder `classes/` (`Auth.php`, `Customer.php`, `Faktur.php`, `Perusahaan.php`, `Produk.php`).
3. **Proses & Antarmuka Halaman:** File aksi/view diletakkan di root (`index.php`, `login.php`, `register.php`) serta subfolder fitur (`perusahaan/`, `customer/`, `produk/`, `penjualan/`).
4. **Layout/Template:** Dikelola bersama di `includes/header.php` dan `includes/footer.php`.
5. **Assets:** CSS styling eksternal di `assets/css/style.css`.

### Penerapan Coding Guidelines
* **Indentasi:** Menggunakan empat spasi secara konsisten untuk menjaga kerapian lekukan kode.
* **Prinsip Single Responsibility:** Satu fungsi/metode hanya mengurus satu proses utama. Contoh: `Auth::cekLogin()` hanya memvalidasi sesi aktif, dan `Faktur::hitungTotal()` hanya menghitung matematika PPN, DP, dan Grand Total.
* **Query Terpusat:** Tidak menulis raw query MySQL secara berulang di file view, melainkan melalui objek model yang dipanggil dari kelas.
* **Komentar Informatif:** Menggunakan DocBlock standar untuk mendokumentasikan kegunaan fungsi, parameter, return value, dan proses database.
* **Output Escaping:** Menggunakan fungsi `htmlspecialchars()` untuk mengamankan data dinamis sebelum dicetak ke browser guna mencegah XSS (Cross-Site Scripting).

### Penanganan Error dan Validasi
* **Validasi Backend:** Validasi dilakukan secara ketat sebelum query dijalankan. Misalnya pada `classes/Produk.php`, harga dan stok divalidasi harus berupa angka positif menggunakan `is_numeric()`.
* **Database Transaction:** Menggunakan transaction (`begin_transaction()`, `commit()`, `rollback()`) saat menyimpan transaksi penjualan baru di kelas `Faktur.php` untuk memastikan atomisitas data faktur, detail faktur, dan pembaruan stok produk.
* **Exception Handling:** Error ditangkap menggunakan blok `try-catch` dan disimpan ke dalam array `$errors` yang ramah bagi pengguna.
  ```php
  // Contoh penerapan pada classes/Faktur.php
  $this->conn->begin_transaction();
  try {
      // Insert faktur utama
      // Looping insert detail_faktur & update stock produk
      $this->conn->commit();
      return $no_faktur;
  } catch (Exception $e) {
      $this->conn->rollback();
      $this->errors[] = "Terjadi kesalahan: " . $e->getMessage();
      return false;
  }
  ```

---

## UNIT KOMPETENSI 3
* **Kode Unit:** J.620100.017.02
* **Judul Unit:** Mengimplementasikan Pemrograman Terstruktur

### Hal yang Disiapkan/Dilakukan/Dihasilkan
Menerapkan konsep dasar pemrograman prosedural/terstruktur seperti variabel, tipe data, array (satu dimensi dan multi dimensi), struktur kontrol (kondisional & perulangan), fungsi parameter, serta pengurutan data.

### Variabel, Tipe Data, dan Array
* **Variabel Tunggal:** Digunakan untuk menyimpan nilai skalar. Contoh: `$no_faktur` (string), `$grand_total` (float/double), `$qty` (integer), dan `$_SESSION['logged_in']` (boolean).
* **Array Satu Dimensi:** Digunakan untuk daftar konstan. Contohnya list metode pembayaran di `classes/Faktur.php` (`$metode_list = ['Tunai', 'Transfer', 'Kredit']`) atau kategori produk di `classes/Produk.php` (`$jenis_list`).
* **Array Multidimensi:** Digunakan untuk mengumpulkan detail baris transaksi dalam satu faktur.
  ```php
  $items = [
      ['id_produk' => 1, 'qty' => 2, 'price' => 1000.00],
      ['id_produk' => 2, 'qty' => 3, 'price' => 2500.00]
  ];
  ```

### Percabangan, Perulangan, dan Fungsi
* **Fungsi dengan Return Value:** Metode `hitungTotal()` di dalam kelas `Faktur` menerima daftar item, nilai persentase PPN, serta uang muka (DP), lalu mengembalikan array hasil kalkulasi:
  ```php
  // File: classes/Faktur.php
  public function hitungTotal($items, $ppn = 0, $dp = 0) {
      $subtotal = 0;
      foreach ($items as $item) {
          $subtotal += $item['qty'] * $item['price']; // Perulangan & Operasi matematika
      }
      $nilai_ppn = ($ppn / 100) * $subtotal;
      $total_setelah_ppn = $subtotal + $nilai_ppn;
      $grand_total = $total_setelah_ppn - $dp;

      return [
          'subtotal'    => round($subtotal, 2),
          'nilai_ppn'   => round($nilai_ppn, 2),
          'total_ppn'   => round($total_setelah_ppn, 2),
          'grand_total' => round($grand_total, 2)
      ];
  }
  ```
* **Perulangan (`foreach` & `while`):** Digunakan untuk mengolah baris data database menggunakan `fetch_assoc()` dan menampilkan tabel dinamis di file view (seperti `customer/index.php`).
* **Percabangan (`if` & `else`):** Digunakan untuk otorisasi halaman, validasi formulir input, dan memproses kondisi database.

### Pengurutan dan Akses Media
* **Pengurutan Data:** Data transaksi faktur diurutkan dari yang terbaru ke terlama menggunakan query SQL `ORDER BY f.tgl_faktur DESC` di method `Faktur::getAll()`.
* **Pratinjau & Cetak:** Fitur cetak faktur dan customer diimplementasikan menggunakan layout CSS print-ready dan fungsi JavaScript `window.print()` di halaman `cetak_faktur.php` dan `customer/cetak.php`.
* **Pengecekan Sintaks:** Seluruh kode diperiksa secara berkala menggunakan parser PHP Lint untuk memastikan tidak ada kesalahan fatal (`syntax error`).

---

## UNIT KOMPETENSI 4
* **Kode Unit:** J.620100.018.02
* **Judul Unit:** Mengimplementasikan Pemrograman Berorientasi Objek

### Class, Object, Properti, dan Method
Pemrograman berorientasi objek (OOP) diterapkan secara menyeluruh untuk memisahkan model database dari pengolahan visual:
* **Class Database:** Dibuat secara khusus di `config/Database.php` untuk mengurus instansiasi koneksi `mysqli`.
* **Model Class:** Mengimplementasikan class PHP untuk masing-masing entitas tabel: `Auth`, `Perusahaan`, `Customer`, `Produk`, dan `Faktur`.
* **Object Instantiation:** Objek dibuat di dalam file proses/halaman web dengan memanggil constructor kelas.
  ```php
  // Contoh instansiasi objek di penjualan/tambah.php
  $objF  = new Faktur();
  $objC  = new Customer();
  $objPr = new Produk();
  ```

### Encapsulation dan Hak Akses
* **Private:** Properti kredensial database (`$host`, `$username`, `$password`, `$dbname`) dibuat `private` di dalam `Database.php` untuk mengamankan akses langsung dari luar kelas.
* **Public:** Method CRUD (seperti `getAll()`, `getById()`, `create()`, `update()`, `delete()`) dideklarasikan secara `public` agar dapat dipanggil oleh file view/halaman luar untuk bertukar data.

### Penerapan Struktur Hubungan Class
Setiap model class (seperti `Customer` atau `Produk`) memiliki dependensi ke objek koneksi database yang diperoleh lewat metode penarikan koneksi:
```php
class Customer {
    private $db;
    private $conn;

    public function __construct() {
        $this->db   = new Database(); // Dependency objek database
        $this->conn = $this->db->getConnection();
    }
    // ... method CRUD lainnya ...
}
```
Struktur method di semua kelas dirancang secara konsisten untuk mencapai keseragaman pola pemanggilan fungsi (polimorfisme logis).

---

## UNIT KOMPETENSI 5
* **Kode Unit:** J.620100.019.02
* **Judul Unit:** Menggunakan Library atau Komponen Pre-Existing

### Identifikasi, Efisiensi, dan Lisensi
Mengintegrasikan komponen eksternal untuk mempercepat pengembangan antarmuka (UI) dan fungsionalitas sistem:
1. **Bootstrap CSS Framework (v5.3):** Menggunakan Bootstrap berlisensi MIT untuk grid responsif, struktur navigasi, form controls, layout tombol, tabel, dan kotak alert.
2. **Bootstrap Icons (v1.11.0):** Digunakan untuk menambahkan indikator visual (ikon grafis) pada menu sidebar, tombol aksi, dan header kartu dashboard.
3. **MySQLi Driver:** Library bawaan PHP untuk berkomunikasi dengan database secara asinkronus dan aman.

### Integrasi CDN dan Dependensi
Penyisipan library Bootstrap dilakukan melalui Content Delivery Network (CDN) di file header/halaman login untuk menjamin loading resource yang cepat:
```html
<!-- Disisipkan pada halaman login.php dan register.php -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
```

### Pembaruan dan Pengujian Library
Pembaruan versi CDN dipastikan tidak merusak layout asli. CSS kustom internal (`assets/css/style.css`) digunakan sebagai stylesheet pendukung untuk mempertahankan identitas warna, desain klasik sidebar (collapsible), dan tampilan cetak struk agar tetap konsisten setelah library diperbarui.

---

## UNIT KOMPETENSI 6
* **Kode Unit:** J.620100.021.02
* **Judul Unit:** Menerapkan Akses Basis Data

### Koneksi MySQLi
Koneksi database dibuat menggunakan kelas MySQLi berorientasi objek demi performa query yang optimal dan aman:
```php
// File: config/Database.php
$this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);
if ($this->conn->connect_error) {
    die("Koneksi Gagal! " . $this->conn->connect_error);
}
$this->conn->set_charset("utf8mb4"); // Menggunakan charset utf8mb4
```

### Operasi CRUD dan Query JOIN
Semua entitas data (Perusahaan, Customer, Produk, Faktur) mendukung operasi pembuatan data (INSERT), pembacaan (SELECT), pengubahan (UPDATE), penghapusan (DELETE), dan fitur pencarian dinamis (LIKE).

* **Query JOIN Kompleks:** Digunakan saat menarik rincian data faktur agar dapat menggabungkan relasi antar tabel (Faktur, Customer, Perusahaan, dan Detail Faktur):
  ```sql
  -- File: classes/Faktur.php (getAll)
  SELECT f.*, 
         c.nama_customer, 
         p.nama_perusahaan,
         COUNT(df.id_detail) as jumlah_item
  FROM faktur f
  LEFT JOIN customer c ON f.id_customer = c.id_customer
  LEFT JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
  LEFT JOIN detail_faktur df ON f.no_faktur = df.no_faktur
  GROUP BY f.no_faktur
  ORDER BY f.tgl_faktur DESC
  ```

### Keamanan, Backup, dan Indeks Basis Data
* **Prepared Statement:** Dipakai di seluruh query INSERT/UPDATE/DELETE/SELECT by ID dengan parameter dinamis demi melindungi basis data dari SQL Injection.
* **Indeks Database:** Dipasang indeks pada foreign key di tabel `faktur` (`id_customer`, `id_perusahaan`) dan tabel `detail_faktur` (`id_produk`, `no_faktur`) untuk mempercepat kecepatan eksekusi query pencarian data.

---

## UNIT KOMPETENSI 7
* **Kode Unit:** J.620100.023.02
* **Judul Unit:** Membuat Dokumen Kode Program

### Identifikasi Modul Program
Struktur direktori dan peranan file dalam sistem ini didokumentasikan sebagai berikut:

| Nama Modul / File | Tipe File | Fungsi / Kegunaan |
|---|---|---|
| `config/Database.php` | Kelas PHP | Konfigurasi koneksi MySQLi secara terpusat. |
| `classes/Auth.php` | Kelas PHP | Logika register, login, logout, dan otorisasi sesi. |
| `classes/Customer.php` | Kelas PHP | Pengelolaan data master Customer. |
| `classes/Produk.php` | Kelas PHP | Pengelolaan data master Produk (Barang/Stok). |
| `classes/Perusahaan.php` | Kelas PHP | Pengelolaan data master Perusahaan. |
| `classes/Faktur.php` | Kelas PHP | Pembuatan transaksi penjualan, hitung total, dan kelola stok. |
| `includes/header.php` | Template PHP | Kerangka atas halaman, navbar, menu sidebar, dan kontrol login. |
| `includes/footer.php` | Template PHP | Kerangka bawah halaman, hak cipta, dan skrip Javascript umum. |
| `sql/database.sql` | SQL | Skema database, struktur tabel, dan data awal aplikasi. |

### Dokumentasi Parameter dan Nilai Kembalian
Semua fungsi utama dilengkapi dengan dokumentasi blok komentar PHP untuk memudahkan pembacaan:
```php
/**
 * CREATE: Simpan faktur baru + detail item
 * 
 * @param array $data - Array data faktur utama
 * @param array $items - Array multidimensi berisi produk, qty, dan harga
 * @return string|bool - Mengembalikan nomor faktur jika berhasil, false jika gagal
 */
```

---

## UNIT KOMPETENSI 8
* **Kode Unit:** J.620100.025.02
* **Judul Unit:** Melakukan Debugging

### Persiapan dan Alat Debugging
Proses debugging dilakukan menggunakan beberapa utilitas pendukung:
1. **PHP Error Reporting:** Diaktifkan selama tahap lokal untuk melacak peringatan (*warnings*), pemberitahuan (*notices*), dan error fatal.
2. **Browser Developer Tools:** Memantau tab Console untuk melacak kesalahan Javascript dan tab Network untuk memantau request/response.
3. **var_dump() & print_r():** Digunakan untuk melakukan inspeksi variabel bertipe array atau objek saat kalkulasi transaksi penjualan di halaman `tambah.php`.

### Pencatatan Bug dan Tindakan Perbaikan
Berikut adalah catatan penemuan kesalahan (bug) dan solusi penyelesaiannya dalam sistem ini:

| Modul | Bug / Masalah | Penyebab | Solusi Perbaikan | Status |
|---|---|---|---|---|
| `Auth` | Pengguna bisa membuka dashboard tanpa login dengan mengetikkan langsung URL halaman. | Halaman dashboard belum memanggil fungsi otorisasi sesi. | Ditambahkan panggilan metode `Auth::cekLogin()` di baris atas file [index.php](file:///c:/laragon/www/DIAN_ujikom/index.php). | Selesai |
| `Faktur` | Transaksi terputus di tengah jalan menyebabkan stok produk berkurang tetapi data detail faktur tidak tersimpan. | Query tidak berjalan dalam sistem transaksi database yang aman. | Menggunakan fitur MySQLi transaction (`begin_transaction()`, `commit()`, dan `rollback()`). | Selesai |
| `Produk` | Stok dan Harga produk dapat diisi dengan nilai minus (-) atau karakter teks. | Validasi backend untuk input harga dan stok tidak ketat. | Menggunakan fungsi `is_numeric()` dan validasi `< 0` sebelum query dijalankan. | Selesai |

---

# KELOMPOK PEKERJAAN 3: MELAKSANAKAN PENGUJIAN UNIT PROGRAM

## UNIT KOMPETENSI 9
* **Kode Unit:** J.620100.033.02
* **Judul Unit:** Melaksanakan Pengujian Unit Program

### Persiapan dan Prosedur Pengujian
Pengujian dijalankan pada lingkungan lokal (Laragon) secara manual menggunakan browser Google Chrome. Data uji disiapkan untuk skenario sukses (kondisi normal) dan skenario gagal/batas (kondisi tidak valid, stok habis, input kosong).

### Skenario Pengujian Unit

| Skenario Pengujian | Input / Kondisi Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|
| **Otorisasi Sesi** | Mengakses halaman `/index.php` tanpa login terlebih dahulu. | Sistem otomatis melakukan redirect ke halaman `/login.php`. | Sistem mendeteksi ketiadaan session login dan melakukan redirect ke login.php. | **LULUS** |
| **Login Pengguna** | Memasukkan username `admin` dan password `password` (valid). | Berhasil masuk ke dashboard dengan pesan selamat datang yang dipersonalisasi. | Pengguna berhasil diarahkan ke dashboard utama. | **LULUS** |
| **CRUD Perusahaan** | Mengisi form tambah/edit data profil perusahaan, menyimpan data, serta menghapus data perusahaan. | Data perusahaan berhasil disimpan ke database, ter-update di antarmuka, dan terhapus permanen saat tombol hapus ditekan. | CRUD data master perusahaan berjalan lancar dan sinkron dengan database. | **LULUS** |
| **CRUD Customer** | Mengisi data customer baru pada form tambah/edit, menampilkan daftar customer, dan menghapus customer. | Menambah customer baru sukses, pembaruan data customer berhasil disimpan, dan data terhapus saat dihapus. | Pengelolaan data customer (tambah, edit, tampil, hapus) berfungsi 100% normal. | **LULUS** |
| **CRUD Produk** | Memasukkan data obat/barang baru, menampilkan daftar stok, mengupdate data, dan menghapus produk. | Produk baru berhasil terdaftar di master data, stok diperbarui, dan produk terhapus dari tabel saat dipilih hapus. | CRUD data master produk berjalan lancar tanpa ada error. | **LULUS** |
| **Validasi Input Produk** | Menyimpan produk baru dengan harga bernilai minus (`-15000`). | Sistem menolak data dan menampilkan pesan error "Harga harus berupa angka positif!". | Data ditolak di sisi server, menampilkan alert merah dengan pesan error. | **LULUS** |
| **Transaksi Penjualan** | Membuat faktur baru dengan memilih customer, perusahaan, dan minimal 1 produk dengan stok mencukupi. | Faktur tersimpan, subtotal/PPN/DP dihitung otomatis, stok produk terpotong, dan dialihkan ke cetak nota. | Transaksi tersimpan secara utuh di database, kalkulasi matematis akurat, dan stok berkurang. | **LULUS** |
| **Transaksi Stok Habis** | Membeli produk obat/barang dengan jumlah `qty` melebihi stok yang tersisa di database. | Transaksi ditolak oleh validasi database / backend dengan pesan kegagalan. | Transaksi gagal disimpan dan menampilkan pesan peringatan stok tidak cukup. | **LULUS** |
| **Cetak Nota Faktur** | Menekan tombol "Cetak Faktur" pada salah satu riwayat transaksi penjualan. | Menampilkan format nota faktur siap cetak yang rapi sesuai format dokumen resmi (header perusahaan, customer, rincian item, dan tanda tangan). | Tampilan print nota faktur bersih dari menu navigasi dan siap dicetak ke kertas/PDF. | **LULUS** |
| **Penghapusan Faktur** | Menghapus faktur penjualan yang sudah tercatat. | Faktur terhapus, detail faktur terhapus otomatis (cascade), dan jumlah stok produk dikembalikan/ditambahkan kembali. | Faktur terhapus bersih dan jumlah stok produk berhasil dikembalikan seperti semula. | **LULUS** |
| **Laporan Penjualan** | Memfilter laporan penjualan dengan memilih Tanggal Awal dan Akhir. | Sistem menyaring data transaksi faktur dan menampilkan total pendapatan sesuai periode tersebut secara tepat. | Transaksi disaring sesuai tanggal, dan kalkulasi total pendapatan berjalan otomatis. | **LULUS** |
| **Laporan Produk (Stok)** | Membuka laporan stok & inventaris produk (master data). | Menampilkan rekap stok terkini, status peringatan stok kritis, dan total nilai aset (stok x harga) seluruh produk. | Daftar produk tampil dengan nilai aset masing-masing serta nilai total aset inventaris terakumulasi dengan benar. | **LULUS** |
| **Cetak Dokumen Laporan** | Menekan tombol "Cetak Laporan" di halaman Laporan Penjualan/Produk. | Layar pratinjau cetak memformat halaman dengan bersih (menyembunyikan sidebar, header, form filter, dan tombol aksi). | Cetak laporan tampil bersih dan siap cetak kertas/PDF sesuai standar dokumen resmi. | **LULUS** |

### Evaluasi dan Kesimpulan
Berdasarkan hasil pengujian unit secara menyeluruh, semua fungsi utama aplikasi (Kelola Perusahaan, Customer, Produk, Pembuatan Transaksi Faktur Penjualan, serta Laporan Penjualan dan Laporan Produk/Stok) telah memenuhi kriteria kelulusan fungsionalitas sistem. Seluruh anomali data (seperti input minus atau stok kurang) berhasil ditangani dengan baik di tingkat backend, dan filter laporan serta cetak dokumen telah diuji berhasil tanpa merusak konsistensi data di dalam database.


