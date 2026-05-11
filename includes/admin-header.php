<?php
/**
 * Admin Header Component
 */
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$user = getCurrentUser();

// Get counts for sidebar badges
try {
    $db = getDB();
    $pendingCount = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE status = 'pending'")->fetchColumn();
    $unreadCount = $db->query("SELECT COUNT(*) FROM kritik_saran WHERE is_read = 0")->fetchColumn();
} catch (PDOException $e) {
    $pendingCount = 0;
    $unreadCount = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin Dashboard') ?> - SD Nusantara Cerdas</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/animations.css">
</head>
<body>
<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <img src="<?= BASE_URL ?>/assets/images/logo.svg" alt="Logo SD Nusantara Cerdas" class="sidebar-logo">
            <h3>Admin Panel</h3>
        </div>
        <nav class="sidebar-menu">
            <div class="sidebar-label">Menu Utama</div>
            <a href="<?= BASE_URL ?>/admin/" class="sidebar-link <?= $currentPage === 'index' ? 'active' : '' ?>">
                <span class="icon">📊</span> Dashboard
            </a>
            <a href="<?= BASE_URL ?>/admin/berita.php" class="sidebar-link <?= $currentPage === 'berita' ? 'active' : '' ?>">
                <span class="icon">📰</span> Berita
            </a>
            <a href="<?= BASE_URL ?>/admin/guru.php" class="sidebar-link <?= $currentPage === 'guru' ? 'active' : '' ?>">
                <span class="icon">👨‍🏫</span> Guru & Karyawan
            </a>
            <a href="<?= BASE_URL ?>/admin/prestasi.php" class="sidebar-link <?= $currentPage === 'prestasi' ? 'active' : '' ?>">
                <span class="icon">🏆</span> Prestasi
            </a>
            
            <div class="sidebar-label">Layanan</div>
            <a href="<?= BASE_URL ?>/admin/pendaftaran.php" class="sidebar-link <?= $currentPage === 'pendaftaran' ? 'active' : '' ?>">
                <span class="icon">📋</span> Pendaftaran
                <?php if ($pendingCount > 0): ?>
                    <span class="badge-count"><?= $pendingCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= BASE_URL ?>/admin/kritik-saran.php" class="sidebar-link <?= $currentPage === 'kritik-saran' ? 'active' : '' ?>">
                <span class="icon">💬</span> Kritik & Saran
                <?php if ($unreadCount > 0): ?>
                    <span class="badge-count"><?= $unreadCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= BASE_URL ?>/admin/users.php" class="sidebar-link <?= $currentPage === 'users' ? 'active' : '' ?>">
                <span class="icon">👥</span> Users
            </a>
            
            <div class="sidebar-label">Lainnya</div>
            <a href="<?= BASE_URL ?>/" class="sidebar-link">
                <span class="icon">🌐</span> Lihat Website
            </a>
            <a href="<?= BASE_URL ?>/api/auth/logout.php" class="sidebar-link">
                <span class="icon">🚪</span> Logout
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button class="sidebar-toggle" id="sidebarToggle">☰</button>
                <h2><?= e($pageTitle ?? 'Dashboard') ?></h2>
            </div>
            <div class="admin-topbar-actions">
                <div class="admin-user">
                    <div class="admin-avatar"><?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?></div>
                    <span style="font-weight:600;font-size:0.9rem;"><?= e($user['name'] ?? 'Admin') ?></span>
                </div>
            </div>
        </header>

        <div class="admin-content">
        <?php
        $flash = getFlash();
        if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?>" id="flashAlert">
            <?= e($flash['message']) ?>
        </div>
        <script>setTimeout(() => document.getElementById('flashAlert')?.remove(), 4000);</script>
        <?php endif; ?>
