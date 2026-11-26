<?php
session_start();
require_once __DIR__ . '/classes/Auth.php';
Auth::cekLogin();
require_once __DIR__ . '/classes/Faktur.php';
require_once __DIR__ . '/classes/Customer.php';
require_once __DIR__ . '/classes/Perusahaan.php';
require_once __DIR__ . '/classes/Produk.php';

$f  = new Faktur();      $statF  = $f->getStatistik();
$c  = new Customer();    $totalC = count($c->getAll());
$p  = new Perusahaan();  $totalP = count($p->getAll());
$pr = new Produk();      $totalPr= count($pr->getAll());

$fakturList    = $f->getAll();
$totalFaktur   = count($fakturList);
$fakturTerbaru = array_slice($fakturList, 0, 5);

$page_title = 'Beranda';
include __DIR__ . '/includes/header.php';
?>

<div class="page-title">
    <h2>Beranda</h2>
    <div class="breadcrumb">Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
    &mdash; <?= date('d F Y') ?></div>
</div>

<!-- STAT CARDS -->
<div class="stat-row">
    <div class="stat-card blue">
        <div class="stat-num"><?= $totalFaktur ?></div>
        <div class="stat-lbl">Total Faktur</div>
    </div>
    <div class="stat-card green">
        <div class="stat-num"><?= $totalC ?></div>
        <div class="stat-lbl">Customer</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-num"><?= $totalPr ?></div>
        <div class="stat-lbl">Produk</div>
    </div>
    <div class="stat-card red">
        <div class="stat-num"><?= $totalP ?></div>
        <div class="stat-lbl">Perusahaan</div>
    </div>
</div>

<div style="display:flex;gap:12px;flex-wrap:wrap;">

    <!-- Ringkasan Keuangan -->
    <div class="box" style="flex:1;min-width:240px;">
        <div class="box-header">Ringkasan Keuangan</div>
        <div class="box-body" style="padding:0;">
            <table style="width:100%;font-size:12px;">
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:7px 12px;color:#666;">Total Pendapatan</td>
                    <td style="padding:7px 12px;text-align:right;font-weight:bold;color:#27ae60;">
                        Rp <?= number_format($statF['total_pendapatan'] ?? 0, 0, ',', '.') ?>
                    </td>
                </tr>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:7px 12px;color:#666;">Rata-rata Transaksi</td>
                    <td style="padding:7px 12px;text-align:right;">
                        Rp <?= number_format($statF['rata_transaksi'] ?? 0, 0, ',', '.') ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding:7px 12px;color:#666;">Total Faktur</td>
                    <td style="padding:7px 12px;text-align:right;"><?= $totalFaktur ?> faktur</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Faktur Terbaru -->
    <div class="box" style="flex:2;min-width:320px;">
        <div class="box-header">
            Faktur Terbaru
            <a href="/DIAN_ujikom/penjualan/index.php" class="btn btn-default btn-sm">Lihat Semua</a>
        </div>
        <div class="box-body" style="padding:0;">
            <?php if (empty($fakturTerbaru)): ?>
            <p style="padding:12px;color:#999;text-align:center;">Belum ada faktur.</p>
            <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th style="text-align:right;">Grand Total</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fakturTerbaru as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['no_faktur']) ?></strong></td>
                        <td><?= date('d/m/Y', strtotime($row['tgl_faktur'])) ?></td>
                        <td><?= htmlspecialchars($row['nama_customer'] ?? '-') ?></td>
                        <td style="text-align:right;font-weight:bold;">
                            Rp <?= number_format($row['grand_total'], 0, ',', '.') ?>
                        </td>
                        <td style="text-align:center;">
                            <a href="/DIAN_ujikom/penjualan/cetak_faktur.php?no=<?= urlencode($row['no_faktur']) ?>"
                               class="btn btn-info btn-sm" target="_blank">Cetak</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Akses Cepat -->
<div class="box">
    <div class="box-header">Akses Cepat</div>
    <div class="box-body" style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="/DIAN_ujikom/perusahaan/index.php" class="btn btn-primary">Kelola Perusahaan</a>
        <a href="/DIAN_ujikom/customer/index.php"   class="btn btn-success">Kelola Customer</a>
        <a href="/DIAN_ujikom/produk/index.php"     class="btn btn-info">Kelola Produk</a>
        <a href="/DIAN_ujikom/penjualan/index.php"  class="btn btn-default">Kelola Penjualan</a>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
