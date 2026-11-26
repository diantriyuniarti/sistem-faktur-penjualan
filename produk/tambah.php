<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Produk.php';
Auth::cekLogin();

$obj = new Produk();
$err = '';
$id  = (int)($_GET['id'] ?? 0);
$isEdit   = $id > 0;
$dataLama = $isEdit ? $obj->getById($id) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nama_produk' => $_POST['nama_produk'] ?? '',
        'price'       => $_POST['price']       ?? 0,
        'jenis'       => $_POST['jenis']       ?? '',
        'stock'       => $_POST['stock']       ?? 0,
    ];
    $ok = $isEdit ? $obj->update($id, $data) : $obj->create($data);
    if ($ok) {
        $_SESSION['msg'] = $isEdit ? "Produk diubah!" : "Produk ditambahkan!";
        header("Location: index.php"); exit();
    }
    $err = implode('<br>', $obj->getErrors());
}

$form = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : ($dataLama ?? []);
$page_title = $isEdit ? 'Edit Produk' : 'Tambah Produk';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-title">
    <h2><?= $isEdit ? '&#9998; Edit' : '&#43; Tambah' ?> Produk</h2>
    <div class="breadcrumb">Beranda &rsaquo; <a href="index.php">Produk</a> &rsaquo; <?= $isEdit ? 'Edit' : 'Tambah' ?></div>
</div>
<?php if ($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
<div class="box" style="max-width:500px;">
    <div class="box-header">Form <?= $isEdit ? 'Edit' : 'Tambah' ?> Produk</div>
    <div class="box-body">
        <form method="POST">
            <div class="form-row">
                <label>Nama Produk *</label>
                <input type="text" name="nama_produk" class="form-control"
                       value="<?= htmlspecialchars($form['nama_produk'] ?? '') ?>" required>
            </div>
            <div style="display:flex;gap:10px;">
                <div class="form-row" style="flex:1;">
                    <label>Jenis/Satuan</label>
                    <select name="jenis" class="form-control">
                        <option value="">-- Pilih --</option>
                        <?php foreach (['Tablet','Kapsul','Strip','Pcs','Botol','Sachet','Ampul'] as $j): ?>
                        <option value="<?= $j ?>" <?= (($form['jenis'] ?? '') === $j) ? 'selected' : '' ?>><?= $j ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row" style="flex:1;">
                    <label>Stok</label>
                    <input type="number" name="stock" class="form-control" min="0"
                           value="<?= htmlspecialchars($form['stock'] ?? '0') ?>">
                </div>
            </div>
            <div class="form-row">
                <label>Harga (Rp)</label>
                <input type="number" name="price" class="form-control" min="0" step="0.01"
                       value="<?= htmlspecialchars($form['price'] ?? '0') ?>">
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
