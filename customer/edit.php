<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Customer.php';
Auth::cekLogin();

$obj = new Customer();
$id  = (int)($_GET['id'] ?? 0);
$dataLama = $obj->getById($id);
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nama_customer'   => $_POST['nama_customer']   ?? '',
        'perusahaan_cust' => $_POST['perusahaan_cust'] ?? '',
        'alamat'          => $_POST['alamat']           ?? '',
        'no_telp'         => $_POST['no_telp']          ?? '',
    ];
    if ($obj->update($id, $data)) {
        $_SESSION['msg'] = "Data customer berhasil diubah!";
        header("Location: index.php"); exit();
    }
    $err = implode('<br>', $obj->getErrors());
}

$form = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : ($dataLama ?? []);
$page_title = 'Edit Customer';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-title">
    <h2>&#9998; Edit Customer</h2>
    <div class="breadcrumb">Beranda &rsaquo; <a href="index.php">Customer</a> &rsaquo; Edit</div>
</div>
<?php if ($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
<div class="box" style="max-width:540px;">
    <div class="box-header">Form Edit Customer</div>
    <div class="box-body">
        <form method="POST">
            <div class="form-row"><label>Nama Customer *</label>
                <input type="text" name="nama_customer" class="form-control" value="<?= htmlspecialchars($form['nama_customer'] ?? '') ?>" required></div>
            <div class="form-row"><label>Perusahaan</label>
                <input type="text" name="perusahaan_cust" class="form-control" value="<?= htmlspecialchars($form['perusahaan_cust'] ?? '') ?>"></div>
            <div class="form-row"><label>Alamat</label>
                <textarea name="alamat" class="form-control"><?= htmlspecialchars($form['alamat'] ?? '') ?></textarea></div>
            <div class="form-row"><label>No. Telepon</label>
                <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($form['no_telp'] ?? '') ?>"></div>
            <div style="margin-top:10px;display:flex;gap:8px;">
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
