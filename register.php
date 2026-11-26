<?php
/**
 * Halaman Register
 * 
 * @file register.php
 */

session_start();

require_once __DIR__ . '/classes/Auth.php';

// Redirect jika sudah login
Auth::redirectJikaLogin();

$auth   = new Auth();
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Array data dari form (array = banyak field sekaligus)
    $data = [
        'username'   => trim($_POST['username'] ?? ''),
        'password'   => $_POST['password'] ?? '',
        'konfirmasi' => $_POST['konfirmasi'] ?? '',
        'nama'       => trim($_POST['nama'] ?? ''),
        'role'       => 'kasir'
    ];

    if ($auth->register($data)) {
        // Berhasil: simpan pesan ke session, redirect ke login
        $_SESSION['msg'] = "Registrasi berhasil! Silakan login.";
        header("Location: " . Auth::getBaseUrl() . "/login.php");
        exit();
    } else {
        $errors = $auth->getErrors();
        $error  = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Faktur Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= Auth::getBaseUrl() ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-box" style="max-width:460px;">

        <div class="auth-logo">
            <div class="logo-icon">
                <i class="bi bi-person-plus"></i>
            </div>
            <h2>Daftar Akun Baru</h2>
            <p>Sistem Faktur Penjualan</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible mb-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <form method="POST" action="register.php" novalidate>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <input type="text" name="nama" id="nama" class="form-control"
                           placeholder="Nama lengkap..."
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="reg-username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-at"></i></span>
                    <input type="text" name="username" id="reg-username" class="form-control"
                           placeholder="Username (min. 4 karakter)..."
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="form-text">Minimal 4 karakter, tanpa spasi.</div>
            </div>

            <div class="mb-3">
                <label for="reg-password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="reg-password" class="form-control"
                           placeholder="Password (min. 6 karakter)..." required>
                </div>
                <div class="form-text">Minimal 6 karakter.</div>
            </div>

            <div class="mb-3">
                <label for="konfirmasi" class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="konfirmasi" id="konfirmasi" class="form-control"
                           placeholder="Ulangi password..." required>
                </div>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-person-check me-2"></i>Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="auth-divider mt-3 mb-3"><span>atau</span></div>

        <div class="text-center">
            <small class="text-muted">Sudah punya akun? 
                <a href="<?= Auth::getBaseUrl() ?>/login.php" class="text-primary fw-600">Login di sini</a>
            </small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
