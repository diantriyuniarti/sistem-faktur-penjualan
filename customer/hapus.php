<?php
/**
 * Hapus Customer
 * @file customer/hapus.php
 */
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Customer.php';

Auth::cekLogin();

$obj = new Customer();
$id  = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    if ($obj->delete($id)) {
        $_SESSION['msg'] = "Data customer berhasil dihapus!";
    } else {
        $_SESSION['error'] = implode(' ', $obj->getErrors());
    }
}

header("Location: index.php");
exit();
