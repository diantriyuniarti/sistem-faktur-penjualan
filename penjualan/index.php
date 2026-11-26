<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Faktur.php';
Auth::cekLogin();

$obj  = new Faktur();
$data = $obj->getAll();
$msg  = $_SESSION['msg']   ?? ''; unset($_SESSION['msg']);
$err  = $_SESSION['error'] ?? ''; unset($_SESSION['error']);

// Hitung total pendapatan (Math loop)
$totalPendapatan = 0;
foreach ($data as $r) { $totalPendapatan += $r['grand_total']; }

$page_title = 'Kelola Penjualan';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-title">
    <h2>Kelola Data Penjualan</h2>
    <div class="breadcrumb">Beranda &rsaquo; Penjualan</div>
</div>

<?php if ($msg): ?><div class="alert alert-success alert-auto"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger  alert-auto"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<!-- TOMBOL BUAT FAKTUR ADA DI SINI (di dalam halaman kelola penjualan) -->
<div style="margin-bottom:10px;">
    <a href="tambah.php" class="btn btn-primary">Buat Faktur Baru</a>
</div>

<div class="box">
    <div class="box-header">Daftar Faktur Penjualan</div>
    <div class="box-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th width="40">No</th>
                    <th>No. Faktur</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Perusahaan</th>
                    <th>Metode</th>
                    <th style="text-align:right;">Grand Total</th>
                    <th width="110" style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($data)): ?>
                <tr><td colspan="8" style="text-align:center;color:#999;padding:14px;">
                    Belum ada data faktur. <a href="tambah.php">Buat faktur sekarang</a>
                </td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($data as $r): ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($r['no_faktur']) ?></strong></td>
                    <td><?= date('d/m/Y', strtotime($r['tgl_faktur'])) ?></td>
                    <td><?= htmlspecialchars($r['nama_customer'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['nama_perusahaan'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['metode_bayar']) ?></td>
                    <td style="text-align:right;font-weight:bold;">
                        Rp <?= number_format($r['grand_total'], 0, ',', '.') ?>
                    </td>
                    <td style="text-align:center;">
                        <!-- Cetak Faktur ada di sini -->
                        <a href="cetak_faktur.php?no=<?= urlencode($r['no_faktur']) ?>"
                           class="btn btn-info btn-sm" target="_blank">Cetak Faktur</a>
                        <a href="hapus.php?no=<?= urlencode($r['no_faktur']) ?>"
                           class="btn btn-danger btn-sm confirm-del"
                           data-nama="faktur <?= htmlspecialchars($r['no_faktur']) ?>">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr style="background:#eef3fb;font-weight:bold;">
                    <td colspan="6" style="text-align:right;padding:7px 10px;">Total Pendapatan:</td>
                    <td style="text-align:right;padding:7px 10px;color:#27ae60;">
                        Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
                    </td>
                    <td></td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
