<?php
/**
 * Register Page
 */
require_once __DIR__ . '/config/auth.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/');
    exit;
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $result = registerUser($name, $email, $password);
        if ($result['success']) {
            $success = $result['message'];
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
    <title>Register - SD Nusantara Cerdas</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/animations.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-card" style="animation: scaleIn 0.5s ease;">
        <div style="text-align:center;margin-bottom:24px;">
            <img src="<?= BASE_URL ?>/assets/images/logo.svg" alt="Logo SD Nusantara Cerdas" style="width:60px;height:60px;margin-bottom:16px;">
        </div>
        <h1>Buat Akun</h1>
        <p class="subtitle">Daftar untuk mengakses layanan kami</p>

        <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?> <a href="<?= BASE_URL ?>/login.php" style="font-weight:700;">Login sekarang →</a></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control" required placeholder="Nama lengkap Anda" value="<?= e($_POST['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="email@contoh.com" value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Minimal 6 karakter" autocomplete="new-password">
            </div>
            <div class="form-group">
                <label for="password_confirm">Konfirmasi Password</label>
                <input type="password" id="password_confirm" name="password_confirm" class="form-control" required placeholder="Ulangi password" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Daftar</button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="<?= BASE_URL ?>/login.php">Masuk di sini</a>
        </div>
        <div style="text-align:center;margin-top:12px;">
            <a href="<?= BASE_URL ?>/" style="font-size:0.85rem;color:var(--gray-400);">← Kembali ke Beranda</a>
        </div>
    </div>
</div>
</body>
</html>
