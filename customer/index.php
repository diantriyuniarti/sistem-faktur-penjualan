<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Customer.php';
Auth::cekLogin();

$obj  = new Customer();
$q    = trim($_GET['q'] ?? '');
$data = $q ? $obj->search($q) : $obj->getAll();
$msg  = $_SESSION['msg']   ?? ''; unset($_SESSION['msg']);
$err  = $_SESSION['error'] ?? ''; unset($_SESSION['error']);

$page_title = 'Kelola Customer';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-title">
    <h2>Kelola Data Customer</h2>
    <div class="breadcrumb">Beranda &rsaquo; Customer</div>
</div>

<?php if ($msg): ?><div class="alert alert-success alert-auto"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger  alert-auto"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<!-- TOMBOL AKSI ATAS -->
<div style="margin-bottom:10px;display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
    <a href="tambah.php" class="btn btn-primary">Tambah Customer</a>
    <a href="cetak.php" class="btn btn-info" target="_blank">Preview / Cetak Semua Data Customer</a>

    <!-- Form Cari -->
    <form method="GET" style="display:flex;gap:4px;margin-left:auto;">
        <input type="text" name="q" class="form-control" style="width:200px;padding:4px 6px;"
               placeholder="Cari nama customer..." value="<?= htmlspecialchars($q) ?>">
        <button type="submit" class="btn btn-default">Cari</button>
        <?php if ($q): ?><a href="index.php" class="btn btn-default">Reset</a><?php endif; ?>
    </form>
</div>

<div class="box">
    <div class="box-header">
        Daftar Customer
        <?php if ($q): ?>
        <small style="font-weight:normal;color:#666;">
            - Hasil pencarian: "<?= htmlspecialchars($q) ?>" (<?= count($data) ?> data)
        </small>
        <?php endif; ?>
    </div>
    <div class="box-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th width="40">No</th>
                    <th>Nama Customer</th>
                    <th>Perusahaan</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th width="190" style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($data)): ?>
                <tr><td colspan="6" style="text-align:center;color:#999;padding:14px;">
                    <?= $q ? "Tidak ada hasil untuk \"$q\"" : "Belum ada data customer." ?>
                </td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($data as $r): ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($r['nama_customer']) ?></strong></td>
                    <td><?= htmlspecialchars($r['perusahaan_cust'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['alamat'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['no_telp'] ?? '-') ?></td>
                    <td style="text-align:center;">
                        <!-- Preview & Cetak ada di sini -->
                        <a href="cetak.php?id=<?= $r['id_customer'] ?>" class="btn btn-info btn-sm" target="_blank">Preview/Cetak</a>
                        <a href="edit.php?id=<?= $r['id_customer'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $r['id_customer'] ?>" class="btn btn-danger btn-sm confirm-del"
                           data-nama="customer '<?= htmlspecialchars($r['nama_customer']) ?>'">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
