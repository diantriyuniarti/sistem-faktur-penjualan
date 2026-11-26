<?php
/**
 * Sidebar - Menu samping (ditampilkan sesuai context halaman)
 * 
 * @file includes/sidebar.php
 * @param string $active_menu - menu yang sedang aktif
 */
$current = isset($active_menu) ? $active_menu : '';
?>
<div class="sidebar">
    <div class="sidebar-section">
        <div class="sidebar-label">Menu Utama</div>
        <a href="<?= Auth::getBaseUrl() ?>/index.php" 
           class="sidebar-link <?= $current === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-label">Data Master</div>
        <a href="<?= Auth::getBaseUrl() ?>/perusahaan/index.php" 
           class="sidebar-link <?= $current === 'perusahaan' ? 'active' : '' ?>">
            <i class="bi bi-building"></i> Perusahaan
        </a>
        <a href="<?= Auth::getBaseUrl() ?>/customer/index.php" 
           class="sidebar-link <?= $current === 'customer' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Customer
        </a>
        <a href="<?= Auth::getBaseUrl() ?>/produk/index.php" 
           class="sidebar-link <?= $current === 'produk' ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i> Produk
        </a>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-label">Transaksi</div>
        <a href="<?= Auth::getBaseUrl() ?>/penjualan/index.php" 
           class="sidebar-link <?= $current === 'penjualan' ? 'active' : '' ?>">
            <i class="bi bi-receipt"></i> Faktur Penjualan
        </a>
        <a href="<?= Auth::getBaseUrl() ?>/penjualan/tambah.php" 
           class="sidebar-link <?= $current === 'buat_faktur' ? 'active' : '' ?>">
            <i class="bi bi-plus-square"></i> Buat Faktur Baru
        </a>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-label">Akun</div>
        <a href="<?= Auth::getBaseUrl() ?>/logout.php" class="sidebar-link text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

    <!-- Info User di sidebar -->
    <div class="sidebar-user mt-3">
        <div class="d-flex align-items-center gap-2 p-3">
            <div class="user-avatar-sm">
                <?= strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1)) ?>
            </div>
            <div>
                <div class="fw-semibold small"><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></div>
                <small class="text-muted"><?= ucfirst($_SESSION['role'] ?? '') ?></small>
            </div>
        </div>
    </div>
</div>
