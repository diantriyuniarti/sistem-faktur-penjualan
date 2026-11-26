<?php
/**
 * Hapus Faktur
 * @file penjualan/hapus.php
 */
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Faktur.php';

Auth::cekLogin();

$obj      = new Faktur();
$noFaktur = $_GET['no'] ?? '';

if (!empty($noFaktur)) {
    if ($obj->delete($noFaktur)) {
        $_SESSION['msg'] = "Faktur $noFaktur berhasil dihapus!";
    } else {
        $_SESSION['error'] = implode(' ', $obj->getErrors());
    }
}

header("Location: index.php");
exit();
