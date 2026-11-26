<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Produk.php';
Auth::cekLogin();

$obj  = new Produk();
$data = $obj->getAll();
$msg  = $_SESSION['msg']   ?? ''; unset($_SESSION['msg']);
$err  = $_SESSION['error'] ?? ''; unset($_SESSION['error']);

$page_title = 'Kelola Produk';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-title">
    <h2>Kelola Data Produk</h2>
    <div class="breadcrumb">Beranda &rsaquo; Produk</div>
</div>

<?php if ($msg): ?><div class="alert alert-success alert-auto"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger  alert-auto"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="box">
    <div class="box-header">
        Daftar Produk
        <a href="tambah.php" class="btn btn-primary btn-sm">Tambah Produk</a>
    </div>
    <div class="box-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th width="40">No</th>
                    <th>Nama Produk</th>
                    <th>Jenis/Satuan</th>
                    <th style="text-align:right;">Harga</th>
                    <th style="text-align:center;">Stok</th>
                    <th width="120" style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($data)): ?>
                <tr><td colspan="6" style="text-align:center;color:#999;padding:14px;">Belum ada data produk.</td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($data as $r): ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($r['nama_produk']) ?></strong></td>
                    <td><?= htmlspecialchars($r['jenis'] ?? '-') ?></td>
                    <td style="text-align:right;">Rp <?= number_format($r['price'], 0, ',', '.') ?></td>
                    <td style="text-align:center;">
                        <?php
                        $stok = (int)$r['stock'];
                        if ($stok <= 10)      echo "<span style='color:red;font-weight:bold;'>$stok</span>";
                        elseif ($stok <= 50)  echo "<span style='color:#e67e22;'>$stok</span>";
                        else                  echo "<span style='color:green;'>$stok</span>";
                        ?>
                    </td>
                    <td style="text-align:center;">
                        <a href="edit.php?id=<?= $r['id_produk'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $r['id_produk'] ?>" class="btn btn-danger btn-sm confirm-del"
                           data-nama="produk '<?= htmlspecialchars($r['nama_produk']) ?>'">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
