<?php
/**
 * Cetak / Preview Data Customer
 * 
 * Tampilan print-ready untuk data customer
 * @file customer/cetak.php
 */
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Customer.php';

Auth::cekLogin();

$obj = new Customer();

// Jika ada ID tertentu, cetak satu customer
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // Cetak satu customer
    $customer = $obj->getById($id);
    $dataList = $customer ? [$customer] : [];
    $judul    = "Data Customer: " . ($customer['nama_customer'] ?? '');
} else {
    // Cetak semua customer
    $dataList = $obj->getAll();
    $judul    = "Daftar Semua Customer";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Customer - Sistem Faktur Penjualan</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; background: white; padding: 20px; }
        
        .print-header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 12px; margin-bottom: 16px; }
        .print-header h1 { font-size: 16px; font-weight: bold; }
        .print-header h2 { font-size: 13px; color: #444; margin-top: 4px; }
        .print-header .meta { font-size: 11px; color: #666; margin-top: 6px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #333; color: white; padding: 7px 8px; text-align: left; font-size: 11px; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; vertical-align: top; }
        tr:nth-child(even) td { background: #f9f9f9; }
        
        .no-print { margin-bottom: 16px; }
        .btn-print { 
            background: #2563eb; color: white; border: none; padding: 8px 18px; 
            cursor: pointer; font-size: 12px; border-radius: 4px; margin-right: 8px;
        }
        .btn-back { 
            background: #64748b; color: white; border: none; padding: 8px 18px; 
            cursor: pointer; font-size: 12px; border-radius: 4px; text-decoration: none; display: inline-block;
        }
        
        .footer-print { 
            margin-top: 30px; 
            display: flex; 
            justify-content: space-between;
            font-size: 11px;
        }
        .ttd-box { text-align: center; }
        .ttd-box .line { 
            width: 150px; border-top: 1px solid #333; 
            margin: 50px auto 4px; 
        }

        @media print {
            .no-print { display: none !important; }
            body { padding: 10px; }
        }
    </style>
</head>
<body>

<!-- Tombol Aksi (tidak ikut tercetak) -->
<div class="no-print">
    <button onclick="window.print()" class="btn-print">
        🖨️ Cetak / Print
    </button>
    <a href="index.php" class="btn-back">← Kembali</a>
</div>

<!-- Header Cetak -->
<div class="print-header">
    <h1>SISTEM FAKTUR PENJUALAN</h1>
    <h2><?= htmlspecialchars($judul) ?></h2>
    <div class="meta">
        Dicetak pada: <?= date('d F Y H:i:s') ?> 
        &bull; Oleh: <?= htmlspecialchars($_SESSION['nama'] ?? '') ?>
    </div>
</div>

<!-- Tabel Customer -->
<?php if (empty($dataList)): ?>
    <p style="text-align:center; color:#666; padding:20px;">Data tidak ditemukan.</p>
<?php else: ?>

<?php if ($id > 0 && count($dataList) === 1):
    // Tampilan detail satu customer
    $c = $dataList[0];
?>
<table style="width:50%; font-size:12px;">
    <tr><td style="width:140px; font-weight:bold;">ID Customer</td><td>: <?= $c['id_customer'] ?></td></tr>
    <tr><td style="font-weight:bold;">Nama Customer</td><td>: <?= htmlspecialchars($c['nama_customer']) ?></td></tr>
    <tr><td style="font-weight:bold;">Perusahaan</td><td>: <?= htmlspecialchars($c['perusahaan_cust'] ?? '-') ?></td></tr>
    <tr><td style="font-weight:bold;">Alamat</td><td>: <?= htmlspecialchars($c['alamat'] ?? '-') ?></td></tr>
    <tr><td style="font-weight:bold;">No. Telepon</td><td>: <?= htmlspecialchars($c['no_telp'] ?? '-') ?></td></tr>
</table>

<?php else: // Tampilan semua customer dalam tabel ?>
<table>
    <thead>
        <tr>
            <th style="width:40px">No</th>
            <th>Nama Customer</th>
            <th>Perusahaan</th>
            <th>Alamat</th>
            <th>No. Telepon</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($dataList as $c): ?>
        <tr>
            <td style="text-align:center"><?= $no++ ?></td>
            <td><strong><?= htmlspecialchars($c['nama_customer']) ?></strong></td>
            <td><?= htmlspecialchars($c['perusahaan_cust'] ?? '-') ?></td>
            <td><?= htmlspecialchars($c['alamat'] ?? '-') ?></td>
            <td><?= htmlspecialchars($c['no_telp'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p style="margin-top:8px; font-size:11px; color:#666;">
    Total: <?= count($dataList) ?> customer
</p>
<?php endif; ?>

<!-- Tanda Tangan -->
<div class="footer-print" style="margin-top:40px;">
    <div class="ttd-box">
        <div>Mengetahui,</div>
        <div class="line"></div>
        <div>Pimpinan</div>
    </div>
    <div class="ttd-box">
        <div>Dicetak oleh,</div>
        <div class="line"></div>
        <div><?= htmlspecialchars($_SESSION['nama'] ?? 'Kasir') ?></div>
    </div>
</div>

<?php endif; ?>

</body>
</html>
