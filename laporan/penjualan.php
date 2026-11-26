<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Faktur.php';

Auth::cekLogin();

$obj = new Faktur();

$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';

$data = $obj->getLaporanPenjualan($start_date, $end_date);

$totalPendapatan = 0;
foreach ($data as $r) {
    $totalPendapatan += $r['grand_total'];
}

$page_title = 'Laporan Penjualan';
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
}
</style>

<div class="page-title no-print">
    <h2>Laporan Penjualan</h2>
    <div class="breadcrumb">Beranda &rsaquo; Laporan &rsaquo; Penjualan</div>
</div>

<div class="box no-print">
    <div class="box-header">Filter Tanggal Laporan</div>
    <div class="box-body">
        <form method="GET" action="">
            <div style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 150px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px; font-size:12px;">Tanggal Awal:</label>
                    <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date) ?>">
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px; font-size:12px;">Tanggal Akhir:</label>
                    <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date) ?>">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="penjualan.php" class="btn btn-default">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Print Header (Hanya muncul saat dicetak) -->
<div class="print-only">
    <h2>LAPORAN PENJUALAN FAKTUR</h2>
    <p>Periode: <?= (!empty($start_date) ? date('d/m/Y', strtotime($start_date)) : 'Semua') ?> s/d <?= (!empty($end_date) ? date('d/m/Y', strtotime($end_date)) : 'Semua') ?></p>
    <hr style="margin: 10px 0; border: 0; border-top: 2px double #333;">
</div>

<div class="box">
    <div class="box-header">
        Rekap Penjualan
        <button onclick="window.print()" class="btn btn-info btn-sm no-print">Cetak Laporan</button>
    </div>
    <div class="box-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th width="40" style="text-align:center;">No</th>
                    <th>No. Faktur</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Perusahaan</th>
                    <th>Metode</th>
                    <th style="text-align:center;">Jumlah Item</th>
                    <th style="text-align:right;">Grand Total</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($data)): ?>
                <tr>
                    <td colspan="8" style="text-align:center;color:#999;padding:14px;">Belum ada data penjualan pada periode ini.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($data as $r): ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($r['no_faktur']) ?></strong></td>
                    <td><?= date('d/m/Y', strtotime($r['tgl_faktur'])) ?></td>
                    <td><?= htmlspecialchars($r['nama_customer'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['nama_perusahaan'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['metode_bayar']) ?></td>
                    <td style="text-align:center;"><?= $r['jumlah_item'] ?></td>
                    <td style="text-align:right; font-weight:bold;">
                        Rp <?= number_format($r['grand_total'], 0, ',', '.') ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr style="background:#eef3fb;font-weight:bold;">
                    <td colspan="7" style="text-align:right;padding:7px 10px;">Total Pendapatan:</td>
                    <td style="text-align:right;padding:7px 10px;color:#27ae60;">
                        Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
