<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Perusahaan.php';
Auth::cekLogin();

$obj = new Perusahaan();
$err = '';
$id  = (int)($_GET['id'] ?? 0);
$isEdit   = $id > 0;
$dataLama = $isEdit ? $obj->getById($id) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nama_perusahaan' => $_POST['nama_perusahaan'] ?? '',
        'alamat'          => $_POST['alamat'] ?? '',
        'no_telp'         => $_POST['no_telp'] ?? '',
        'fax'             => $_POST['fax'] ?? ''
    ];
    $ok = $isEdit ? $obj->update($id, $data) : $obj->create($data);
    if ($ok) {
        $_SESSION['msg'] = $isEdit ? "Data diubah!" : "Data ditambah!";
        header("Location: index.php"); exit();
    }
    $err = implode('<br>', $obj->getErrors());
}

$form = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : ($dataLama ?? []);
$page_title = $isEdit ? 'Edit Perusahaan' : 'Tambah Perusahaan';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-title">
    <h2><?= $isEdit ? 'Edit' : 'Tambah' ?> Perusahaan</h2>
    <div class="breadcrumb">Beranda &rsaquo; <a href="index.php">Perusahaan</a> &rsaquo; <?= $isEdit ? 'Edit' : 'Tambah' ?></div>
</div>

<?php if ($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>

<div class="box" style="max-width:560px;">
    <div class="box-header">Form <?= $isEdit ? 'Edit' : 'Tambah' ?> Perusahaan</div>
    <div class="box-body">
        <form method="POST">
            <div class="form-row">
                <label>Nama Perusahaan *</label>
                <input type="text" name="nama_perusahaan" class="form-control"
                       value="<?= htmlspecialchars($form['nama_perusahaan'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control"><?= htmlspecialchars($form['alamat'] ?? '') ?></textarea>
            </div>
            <div style="display:flex;gap:10px;">
                <div class="form-row" style="flex:1;">
                    <label>No. Telepon</label>
                    <input type="text" name="no_telp" class="form-control"
                           value="<?= htmlspecialchars($form['no_telp'] ?? '') ?>">
                </div>
                <div class="form-row" style="flex:1;">
                    <label>Fax</label>
                    <input type="text" name="fax" class="form-control"
                           value="<?= htmlspecialchars($form['fax'] ?? '') ?>">
                </div>
            </div>
            <div style="margin-top:10px;display:flex;gap:8px;">
                <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-primary' ?>">
                    <?= $isEdit ? 'Update' : 'Simpan' ?>
                </button>
                <a href="index.php" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
