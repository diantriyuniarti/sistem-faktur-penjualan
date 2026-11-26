<?php
/**
 * CETAK FAKTUR - Print-ready Invoice
 * 
 * Format mirip dengan contoh di foto dokumen:
 * - Header apotek/perusahaan
 * - Info customer
 * - Tabel item produk
 * - Kalkulasi total
 * - Tanda tangan
 * 
 * @file penjualan/cetak_faktur.php
 */
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Faktur.php';

Auth::cekLogin();

$obj      = new Faktur();
$noFaktur = $_GET['no'] ?? '';

if (empty($noFaktur)) {
    header("Location: index.php");
    exit();
}

// Ambil data faktur lengkap (faktur + detail + customer + perusahaan)
$faktur = $obj->getByNomor($noFaktur);

if (!$faktur) {
    $_SESSION['error'] = "Faktur tidak ditemukan!";
    header("Location: index.php");
    exit();
}

// Array items sudah ada di dalam $faktur['items']
$items = $faktur['items'];

// Kalkulasi ulang (Math)
$subtotal    = 0;
foreach ($items as $item) {
    $subtotal += $item['subtotal'];
}
$ppn         = (float)$faktur['ppn'];
$dp          = (float)$faktur['dp'];
$nilai_ppn   = ($ppn / 100) * $subtotal;
$total_ppn   = $subtotal + $nilai_ppn;
$grand_total = $total_ppn - $dp;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur <?= htmlspecialchars($noFaktur) ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 11.5px; 
            color: #111; 
            background: #f0f0f0;
            padding: 20px;
        }

        /* Wrapper cetak */
        .invoice-page {
            background: white;
            max-width: 800px;
            margin: 0 auto;
            padding: 30px 35px;
            box-shadow: 0 2px 10px rgba(0,0,0,.15);
            border-radius: 4px;
        }

        /* Tombol aksi (tidak ikut cetak) */
        .no-print {
            max-width: 800px;
            margin: 0 auto 12px;
            display: flex;
            gap: 8px;
        }
        .btn-print {
            background: #1e293b; color: white; border: none; 
            padding: 9px 20px; cursor: pointer; font-size: 13px;
            border-radius: 5px; display: flex; align-items: center; gap: 6px;
        }
        .btn-back {
            background: #64748b; color: white; border: none;
            padding: 9px 20px; cursor: pointer; font-size: 13px;
            border-radius: 5px; text-decoration: none; display: flex; align-items: center; gap: 6px;
        }

        /* Header Faktur */
        .fh { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
        
        .company-info { flex: 1; }
        .company-name { font-size: 14px; font-weight: bold; }
        .company-detail { font-size: 10.5px; color: #444; margin-top: 3px; line-height: 1.5; }
        
        .faktur-title { text-align: right; }
        .faktur-title h1 { font-size: 28px; font-weight: 900; letter-spacing: .05em; color: #111; }
        
        .logo-box {
            width: 48px; height: 48px;
            background: #1e293b;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: bold; font-size: 18px;
            margin-right: 10px;
        }

        hr.bold { border: 0; border-top: 2px solid #111; margin: 10px 0; }
        hr.thin  { border: 0; border-top: 1px solid #ddd; margin: 8px 0; }

        /* Info customer & detail faktur */
        .info-section { display: flex; gap: 20px; margin-bottom: 14px; }
        .info-left, .info-right { flex: 1; }
        
        .info-table { width: 100%; font-size: 11px; }
        .info-table td { padding: 2px 0; vertical-align: top; }
        .info-table .label { color: #444; width: 90px; }
        .info-table .sep { color: #444; width: 10px; }
        .info-table .value { font-weight: 600; }

        /* Tabel item */
        .item-table { width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 11px; }
        .item-table thead th {
            background: #1e293b;
            color: white;
            padding: 7px 9px;
            text-align: left;
            font-weight: 600;
        }
        .item-table tbody td { padding: 6px 9px; border-bottom: 1px solid #e5e7eb; }
        .item-table tbody tr:nth-child(even) td { background: #f9fafb; }
        .item-table .text-right { text-align: right; }
        .item-table .text-center { text-align: center; }

        /* Total section */
        .total-section { display: flex; justify-content: flex-end; margin-top: 10px; }
        .total-table { width: 260px; font-size: 11.5px; }
        .total-table tr td { padding: 4px 8px; }
        .total-table .label { color: #555; }
        .total-table .value { text-align: right; font-weight: 600; }
        .total-table .grand { background: #1e293b; color: white; font-weight: 700; font-size: 12px; }
        .total-table .grand td { padding: 6px 8px; }

        /* Catatan & TTD */
        .bottom-section { display: flex; justify-content: space-between; margin-top: 24px; gap: 20px; }
        .catatan-box { flex: 1; font-size: 10.5px; color: #555; }
        .catatan-box .title { font-weight: bold; color: #333; margin-bottom: 4px; }
        .ttd-section { display: flex; gap: 30px; }
        .ttd-item { text-align: center; font-size: 11px; }
        .ttd-item .line { width: 120px; border-top: 1px solid #333; margin: 45px auto 4px; }
        .ttd-item .name { font-weight: 600; }

        @media print {
            body { background: white; padding: 0; }
            .no-print { display: none !important; }
            .invoice-page { box-shadow: none; max-width: 100%; padding: 15px 20px; border-radius: 0; }
        }
    </style>
</head>
<body>

<!-- Tombol aksi -->
<div class="no-print">
    <button onclick="window.print()" class="btn-print">🖨️ Cetak Faktur</button>
    <a href="index.php" class="btn-back">← Daftar Penjualan</a>
</div>

<!-- FAKTUR -->
<div class="invoice-page">

    <!-- ===== HEADER ===== -->
    <div class="fh">
        <div style="display:flex; align-items:flex-start;">
            <div class="logo-box"><?= strtoupper(substr($faktur['nama_perusahaan'] ?? 'P', 0, 1)) ?></div>
            <div class="company-info">
                <div class="company-name"><?= htmlspecialchars($faktur['nama_perusahaan'] ?? 'Nama Perusahaan') ?></div>
                <div class="company-detail">
                    <?= htmlspecialchars($faktur['alamat_perusahaan'] ?? '') ?><br>
                    Telp. <?= htmlspecialchars($faktur['telp_perusahaan'] ?? '-') ?> 
                    &bull; Fax: <?= htmlspecialchars($faktur['fax'] ?? '-') ?>
                </div>
            </div>
        </div>
        <div class="faktur-title">
            <h1>FAKTUR</h1>
        </div>
    </div>

    <hr class="bold">

    <!-- ===== INFO CUSTOMER & DETAIL FAKTUR ===== -->
    <div class="info-section">
        <div class="info-left">
            <table class="info-table">
                <tr>
                    <td class="label">Nama Pelanggan</td>
                    <td class="sep">:</td>
                    <td class="value"><?= htmlspecialchars($faktur['nama_customer'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td class="label">No. Telp</td>
                    <td class="sep">:</td>
                    <td><?= htmlspecialchars($faktur['no_telp'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td class="label">Alamat</td>
                    <td class="sep">:</td>
                    <td><?= htmlspecialchars($faktur['alamat_customer'] ?? '-') ?></td>
                </tr>
            </table>
        </div>
        <div class="info-right">
            <table class="info-table">
                <tr>
                    <td class="label">Kasir</td>
                    <td class="sep">:</td>
                    <td class="value"><?= htmlspecialchars($faktur['user'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td class="label">Tanggal</td>
                    <td class="sep">:</td>
                    <td><?= date('d F Y', strtotime($faktur['tgl_faktur'])) ?></td>
                </tr>
                <tr>
                    <td class="label">No. Faktur</td>
                    <td class="sep">:</td>
                    <td class="value"><?= htmlspecialchars($faktur['no_faktur']) ?></td>
                </tr>
                <tr>
                    <td class="label">Jatuh Tempo</td>
                    <td class="sep">:</td>
                    <td><?= $faktur['due_date'] ? date('d F Y', strtotime($faktur['due_date'])) : '-' ?></td>
                </tr>
                <tr>
                    <td class="label">Pembayaran</td>
                    <td class="sep">:</td>
                    <td class="value"><?= htmlspecialchars($faktur['metode_bayar']) ?></td>
                </tr>
            </table>
        </div>
    </div>

    <hr class="thin">

    <!-- ===== TABEL ITEM ===== -->
    <table class="item-table">
        <thead>
            <tr>
                <th style="width:35px">No</th>
                <th>Nama Barang</th>
                <th style="width:50px" class="text-center">Qty</th>
                <th style="width:60px" class="text-center">Satuan</th>
                <th class="text-right" style="width:90px">Harga</th>
                <th class="text-center" style="width:50px">Disc</th>
                <th class="text-right" style="width:90px">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            // Looping array items (foreach)
            foreach ($items as $item): 
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($item['nama_produk'] ?? 'Produk') ?></td>
                <td class="text-center"><?= $item['qty'] ?></td>
                <td class="text-center"><?= htmlspecialchars($item['jenis'] ?? '-') ?></td>
                <td class="text-right"><?= number_format($item['price'], 0, ',', '.') ?></td>
                <td class="text-center">0%</td>
                <td class="text-right"><?= number_format($item['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- ===== TOTAL ===== -->
    <div class="total-section">
        <table class="total-table">
            <tr>
                <td class="label">Total</td>
                <td class="value"><?= number_format($subtotal, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td class="label">Diskon</td>
                <td class="value">0</td>
            </tr>
            <tr>
                <td class="label">Pajak (PPN <?= $ppn ?>%)</td>
                <td class="value"><?= number_format($nilai_ppn, 0, ',', '.') ?></td>
            </tr>
            <?php if ($dp > 0): ?>
            <tr>
                <td class="label">(-) DP</td>
                <td class="value"><?= number_format($dp, 0, ',', '.') ?></td>
            </tr>
            <?php endif; ?>
            <tr class="grand">
                <td>Grand Total</td>
                <td style="text-align:right"><?= number_format($grand_total, 0, ',', '.') ?></td>
            </tr>
        </table>
    </div>

    <hr class="thin" style="margin-top:16px;">

    <!-- ===== CATATAN & TTD ===== -->
    <div class="bottom-section">
        <div class="catatan-box">
            <div class="title">Catatan:</div>
            Terimakasih telah berkunjung. Semoga sehat selalu.<br>
            Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.
            <br><br>
            <strong>Penerima / Pembeli</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong><?= htmlspecialchars($faktur['nama_perusahaan'] ?? '') ?></strong>
        </div>
        <div class="ttd-section">
            <div class="ttd-item">
                <div>Pelanggan,</div>
                <div class="line"></div>
                <div class="name"><?= htmlspecialchars($faktur['nama_customer'] ?? '') ?></div>
            </div>
            <div class="ttd-item">
                <div>Kasir,</div>
                <div class="line"></div>
                <div class="name"><?= htmlspecialchars($faktur['user'] ?? '') ?></div>
            </div>
        </div>
    </div>

</div><!-- end invoice-page -->

</body>
</html>
