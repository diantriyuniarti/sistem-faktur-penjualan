<?php
/**
 * Hapus Perusahaan
 * @file perusahaan/hapus.php
 */
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Perusahaan.php';

Auth::cekLogin();

$obj = new Perusahaan();
$id  = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    if ($obj->delete($id)) {
        $_SESSION['msg'] = "Data perusahaan berhasil dihapus!";
    } else {
        $errors = $obj->getErrors();
        $_SESSION['error'] = implode(' ', $errors);
    }
}

header("Location: index.php");
exit();
