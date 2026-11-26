<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Perusahaan.php';
Auth::cekLogin();
$obj  = new Perusahaan();
$data = $obj->getAll();
$msg  = $_SESSION['msg']   ?? ''; unset($_SESSION['msg']);
$err  = $_SESSION['error'] ?? ''; unset($_SESSION['error']);
$page_title = 'Kelola Perusahaan';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-title">
    <h2>Kelola Data Perusahaan</h2>
    <div class="breadcrumb">Beranda &rsaquo; Perusahaan</div>
</div>
<?php if ($msg): ?><div class="alert alert-success alert-auto"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger  alert-auto"><?= htmlspecialchars($err) ?></div><?php endif; ?>
<div class="box">
    <div class="box-header">
        Daftar Perusahaan
        <a href="tambah.php" class="btn btn-primary btn-sm">Tambah Perusahaan</a>
    </div>
    <div class="box-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th width="40">No</th>
                    <th>Nama Perusahaan</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th>Fax</th>
                    <th width="130" style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($data)): ?>
                <tr><td colspan="6" style="text-align:center;color:#999;padding:14px;">Belum ada data perusahaan.</td></tr>
            <?php else: ?>
                <?php $no=1; foreach ($data as $r): ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($r['nama_perusahaan']) ?></strong></td>
                    <td><?= htmlspecialchars($r['alamat'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['no_telp'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($r['fax'] ?? '-') ?></td>
                    <td style="text-align:center;">
                        <a href="edit.php?id=<?= $r['id_perusahaan'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $r['id_perusahaan'] ?>" class="btn btn-danger btn-sm confirm-del"
                           data-nama="perusahaan '<?= htmlspecialchars($r['nama_perusahaan']) ?>'">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
