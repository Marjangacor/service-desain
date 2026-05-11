<?php
/**
 * Header Component (Public Pages)
 */
require_once __DIR__ . '/../config/auth.php';

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription ?? 'Website resmi SD Nusantara Cerdas - Sekolah Dasar unggulan dengan program pendidikan berkualitas.') ?>">
    <title><?= e($pageTitle ?? 'SD Nusantara Cerdas') ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/animations.css">
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/assets/images/favicon.ico">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="<?= BASE_URL ?>/" class="navbar-brand">
                <img src="<?= BASE_URL ?>/assets/images/logo.svg" alt="Logo SD Nusantara Cerdas" class="navbar-logo">
                <span>SD Nusantara Cerdas</span>
            </a>
            
            <div class="nav-links" id="navLinks">
                <a href="<?= BASE_URL ?>/" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Beranda</a>
                <a href="<?= BASE_URL ?>/guru.php" class="<?= $currentPage === 'guru' ? 'active' : '' ?>">Guru & Karyawan</a>
                <a href="<?= BASE_URL ?>/prestasi.php" class="<?= $currentPage === 'prestasi' ? 'active' : '' ?>">Prestasi</a>
                <a href="<?= BASE_URL ?>/kritik-saran.php" class="<?= $currentPage === 'kritik-saran' ? 'active' : '' ?>">Kritik & Saran</a>
                <a href="<?= BASE_URL ?>/pendaftaran.php" class="<?= $currentPage === 'pendaftaran' ? 'active' : '' ?>">Pendaftaran</a>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="<?= BASE_URL ?>/admin/" class="btn-nav">Dashboard</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/api/auth/logout.php" class="btn-nav">Logout</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login.php" class="btn-nav">Login</a>
                <?php endif; ?>
            </div>
            
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <?php
    // Show flash message if exists
    $flash = getFlash();
    if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>" style="position:fixed;top:80px;right:20px;z-index:9999;max-width:400px;animation:scaleIn 0.3s ease;" id="flashAlert">
        <?= e($flash['message']) ?>
    </div>
    <script>setTimeout(() => document.getElementById('flashAlert')?.remove(), 4000);</script>
    <?php endif; ?>

    <main>
