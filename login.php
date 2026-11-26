<?php
session_start();
require_once __DIR__ . '/classes/Auth.php';
Auth::redirectJikaLogin();
$auth  = new Auth();
$error = '';
$ok    = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->login(trim($_POST['username'] ?? ''), $_POST['password'] ?? '')) {
        header("Location: /DIAN_ujikom/index.php"); exit();
    }
    $error = implode('<br>', $auth->getErrors());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistem Penjualan</title>
<link rel="stylesheet" href="/DIAN_ujikom/assets/css/style.css">
</head>
<body>
<div class="login-page">
    <div class="login-box">
        <h2>Sistem Penjualan</h2>
        <p>Silakan masuk untuk melanjutkan</p>

        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <?php if ($ok):    ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

        <form method="POST">
            <div class="form-row">
                <label>Username</label>
                <input type="text" name="username" class="form-control"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       placeholder="Masukkan username" autofocus required>
            </div>
            <div class="form-row">
                <label>Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Masukkan password" required>
            </div>
            <div style="margin-top:14px;">
                <button type="submit" class="btn btn-primary" style="width:100%;">Masuk</button>
            </div>
        </form>
        <hr style="margin:14px 0;border-color:#eee;">
        <p style="text-align:center;font-size:11px;color:#888;">
            Belum punya akun? <a href="/DIAN_ujikom/register.php">Daftar</a>
        </p>
        <div style="background:#f9f9f9;border:1px solid #ddd;padding:8px;border-radius:3px;font-size:11px;color:#666;">
            Demo: <strong>admin</strong> / <strong>password</strong>
        </div>
    </div>
</div>
</body>
</html>
