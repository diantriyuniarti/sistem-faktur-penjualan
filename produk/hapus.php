<?php
/**
 * Hapus Produk
 * @file produk/hapus.php
 */
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Produk.php';

Auth::cekLogin();

$obj = new Produk();
$id  = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    if ($obj->delete($id)) {
        $_SESSION['msg'] = "Produk berhasil dihapus!";
    } else {
        $_SESSION['error'] = implode(' ', $obj->getErrors());
    }
}

header("Location: index.php");
exit();
