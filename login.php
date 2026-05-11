<?php
/**
 * Login Page
 */
require_once __DIR__ . '/config/auth.php';

// Debug: Log if already logged in
if (isLoggedIn()) {
    // Redirect ke dashboard
    header('Location: ' . BASE_URL . (isAdmin() ? '/admin/' : '/'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $result = loginUser($email, $password);
        if ($result['success']) {
            header('Location: ' . BASE_URL . (isAdmin() ? '/admin/' : '/'));
            exit;
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SD Nusantara Cerdas</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/animations.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-card" style="animation: scaleIn 0.5s ease;">
        <div style="text-align:center;margin-bottom:24px;">
            <img src="<?= BASE_URL ?>/assets/images/logo.svg" alt="Logo SD Nusantara Cerdas" style="width:60px;height:60px;margin-bottom:16px;">
        </div>
        <h1>Selamat Datang</h1>
        <p class="subtitle">Masuk ke akun Anda</p>

        <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="email@contoh.com" value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password" autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Masuk</button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="<?= BASE_URL ?>/register.php">Daftar di sini</a>
        </div>
        <div style="text-align:center;margin-top:12px;">
            <a href="<?= BASE_URL ?>/" style="font-size:0.85rem;color:var(--gray-400);">← Kembali ke Beranda</a>
        </div>
    </div>
</div>
</body>
</html>
