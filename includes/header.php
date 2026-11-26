<?php
if (session_status() === PHP_SESSION_NONE) session_start();
define('BASE', '/DIAN_ujikom');
function isActive($path) {
    return strpos($_SERVER['PHP_SELF'], $path) !== false ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? $page_title . ' - ' : '' ?>Sistem Penjualan</title>
<link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="header-brand">
        <button class="burger-btn" onclick="toggleSidebar()" title="Buka/Tutup Menu">&#9776;</button>
        <div class="header-title">
            Sistem Penjualan
            <span>| Faktur</span>
        </div>
    </div>
    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
    <div class="header-right">
        <div class="header-user">
            <strong><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></strong>
            <span style="color:#b8d4ed;font-size:11px;"><?= ucfirst($_SESSION['role'] ?? '') ?></span>
        </div>
        <a href="<?= BASE ?>/logout.php" class="btn-logout">Keluar</a>
    </div>
    <?php endif; ?>
</div>

<!-- SIDEBAR - 3 grup navigasi -->
<?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
<div class="sidebar" id="sidebar">

    <!-- Grup 1 -->
    <div class="sidebar-group">
        <div class="sidebar-group-title">Utama</div>
        <a href="<?= BASE ?>/index.php" class="<?= (strpos($_SERVER['PHP_SELF'],'/index.php')!==false && strpos($_SERVER['PHP_SELF'],'/perusahaan/')=== false && strpos($_SERVER['PHP_SELF'],'/customer/')=== false && strpos($_SERVER['PHP_SELF'],'/produk/')=== false && strpos($_SERVER['PHP_SELF'],'/penjualan/')=== false) ? 'active' : '' ?>">
            Beranda
        </a>
    </div>

    <!-- Grup 2: Data Master -->
    <div class="sidebar-group">
        <div class="sidebar-group-title">Data Master</div>
        <a href="<?= BASE ?>/perusahaan/index.php" class="<?= isActive('/perusahaan/') ?>">Perusahaan</a>
        <a href="<?= BASE ?>/customer/index.php"   class="<?= isActive('/customer/')   ?>">Customer</a>
        <a href="<?= BASE ?>/produk/index.php"     class="<?= isActive('/produk/')     ?>">Produk</a>
    </div>

    <!-- Grup 3: Penjualan -->
    <div class="sidebar-group">
        <div class="sidebar-group-title">Penjualan</div>
        <a href="<?= BASE ?>/penjualan/index.php"  class="<?= isActive('/penjualan/')  ?>">Kelola Penjualan</a>
    </div>

    <!-- Grup 4: Laporan -->
    <div class="sidebar-group">
        <div class="sidebar-group-title">Laporan</div>
        <a href="<?= BASE ?>/laporan/penjualan.php" class="<?= isActive('/laporan/penjualan.php') ?>">Laporan Penjualan</a>
        <a href="<?= BASE ?>/laporan/produk.php" class="<?= isActive('/laporan/produk.php') ?>">Laporan Produk / Stok</a>
    </div>

</div>

<div class="main-wrap" id="mainWrap">
<?php else: ?>
<div class="main-wrap full" id="mainWrap">
<?php endif; ?>
