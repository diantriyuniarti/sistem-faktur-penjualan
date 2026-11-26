<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Produk.php';

Auth::cekLogin();

$obj = new Produk();
$data = $obj->getAll();
$statistik = $obj->getStokStatistik();

$page_title = 'Laporan Stok & Inventaris Produk';
include __DIR__ . '/../includes/header.php';
?>

<style>
.print-only { display: none; }
@media print {
    .print-only { display: block !important; margin-bottom: 20px; text-align: center; }
    .box { border: none !important; box-shadow: none !important; }
    .box-header { display: none !important; }
    .data-table th { background: #333 !important; color: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .page-title { display: none !important; }
    .stat-row { display: flex !important; flex-direction: row !important; gap: 10px !important; margin-bottom: 20px !important; }
    .stat-card { border: 1px solid #ccc !important; flex: 1 !important; padding: 10px !important; }
}
</style>

<div class="page-title no-print">
    <h2>Laporan Stok & Inventaris Produk</h2>
    <div class="breadcrumb">Beranda &rsaquo; Laporan &rsaquo; Inventaris Produk</div>
</div>

<!-- Print Header (Hanya muncul saat dicetak) -->
<div class="print-only">
    <h2>LAPORAN STOK & INVENTARIS PRODUK</h2>
    <p>Tanggal Cetak: <?= date('d/m/Y H:i') ?></p>
    <hr style="margin: 10px 0; border: 0; border-top: 2px double #333;">
</div>

<!-- Ringkasan Statistik -->
<div class="stat-row">
    <div class="stat-card blue">
        <div class="stat-num"><?= number_format($statistik['total_produk'] ?? 0, 0, ',', '.') ?></div>
        <div class="stat-lbl">Total Jenis Produk</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-num"><?= number_format($statistik['total_stok'] ?? 0, 0, ',', '.') ?></div>
        <div class="stat-lbl">Total Stok Unit</div>
    </div>
    <div class="stat-card green">
        <div class="stat-num">Rp <?= number_format($statistik['nilai_stok'] ?? 0, 0, ',', '.') ?></div>
        <div class="stat-lbl">Total Nilai Inventaris</div>
    </div>
</div>

<div class="box">
    <div class="box-header">
        Daftar Inventaris Produk
        <button onclick="window.print()" class="btn btn-info btn-sm no-print">Cetak Laporan</button>
    </div>
    <div class="box-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th width="40" style="text-align:center;">No</th>
                    <th>Nama Produk</th>
                    <th>Jenis/Satuan</th>
                    <th style="text-align:right;">Harga Satuan</th>
                    <th style="text-align:center;">Sisa Stok</th>
                    <th style="text-align:right;">Nilai Aset Stok</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($data)): ?>
                <tr>
                    <td colspan="6" style="text-align:center;color:#999;padding:14px;">Belum ada data produk.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($data as $r): 
                    $nilaiAset = (float)$r['price'] * (int)$r['stock'];
                ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($r['nama_produk']) ?></strong></td>
                    <td><?= htmlspecialchars($r['jenis'] ?? '-') ?></td>
                    <td style="text-align:right;">Rp <?= number_format($r['price'], 0, ',', '.') ?></td>
                    <td style="text-align:center;">
                        <?php
                        $stok = (int)$r['stock'];
                        if ($stok <= 10)      echo "<span style='color:red;font-weight:bold;'>$stok (Kritis)</span>";
                        elseif ($stok <= 50)  echo "<span style='color:#e67e22;'>$stok (Menipis)</span>";
                        else                  echo "<span style='color:green;'>$stok</span>";
                        ?>
                    </td>
                    <td style="text-align:right; font-weight:bold;">
                        Rp <?= number_format($nilaiAset, 0, ',', '.') ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr style="background:#eef3fb;font-weight:bold;">
                    <td colspan="5" style="text-align:right;padding:7px 10px;">Total Nilai Aset Aset:</td>
                    <td style="text-align:right;padding:7px 10px;color:#27ae60;">
                        Rp <?= number_format($statistik['nilai_stok'] ?? 0, 0, ',', '.') ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
