<?php
/**
 * Admin Dashboard
 */
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$totalGuru = $db->query("SELECT COUNT(*) FROM guru")->fetchColumn();
$totalPrestasi = $db->query("SELECT COUNT(*) FROM prestasi")->fetchColumn();
$totalBerita = $db->query("SELECT COUNT(*) FROM berita")->fetchColumn();
$totalPendaftaran = $db->query("SELECT COUNT(*) FROM pendaftaran")->fetchColumn();
$pendingPendaftaran = $db->query("SELECT COUNT(*) FROM pendaftaran WHERE status = 'pending'")->fetchColumn();
$unreadKritik = $db->query("SELECT COUNT(*) FROM kritik_saran WHERE is_read = 0")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();

$recentPendaftaran = $db->query("SELECT * FROM pendaftaran ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentKritik = $db->query("SELECT * FROM kritik_saran ORDER BY created_at DESC LIMIT 5")->fetchAll();

require_once __DIR__ . '/../includes/admin-header.php';
?>

<div class="dashboard-stats">
    <div class="dash-stat-card">
        <div class="dash-stat-icon blue">📰</div>
        <div class="dash-stat-info">
            <h4><?= $totalBerita ?></h4>
            <p>Total Berita</p>
        </div>
    </div>
    <div class="dash-stat-card">
        <div class="dash-stat-icon green">👨‍🏫</div>
        <div class="dash-stat-info">
            <h4><?= $totalGuru ?></h4>
            <p>Guru & Karyawan</p>
        </div>
    </div>
    <div class="dash-stat-card">
        <div class="dash-stat-icon amber">🏆</div>
        <div class="dash-stat-info">
            <h4><?= $totalPrestasi ?></h4>
            <p>Prestasi</p>
        </div>
    </div>
    <div class="dash-stat-card">
        <div class="dash-stat-icon red">📋</div>
        <div class="dash-stat-info">
            <h4><?= $pendingPendaftaran ?></h4>
            <p>Pendaftaran Baru</p>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <!-- Recent Pendaftaran -->
    <div class="admin-panel">
        <div class="admin-panel-header">
            <h3>📋 Pendaftaran Terbaru</h3>
            <a href="<?= BASE_URL ?>/admin/pendaftaran.php" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div class="admin-panel-body" style="padding:0;">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Tanggal</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recentPendaftaran as $p): ?>
                    <tr>
                        <td style="font-weight:600;"><?= e($p['nama_siswa']) ?></td>
                        <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                        <td><span class="card-badge badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentPendaftaran)): ?>
                    <tr><td colspan="3" style="text-align:center;color:var(--gray-400);padding:24px;">Belum ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Kritik & Saran -->
    <div class="admin-panel">
        <div class="admin-panel-header">
            <h3>💬 Kritik & Saran Terbaru</h3>
            <a href="<?= BASE_URL ?>/admin/kritik-saran.php" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div class="admin-panel-body" style="padding:0;">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Kategori</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recentKritik as $k): ?>
                    <tr>
                        <td style="font-weight:600;"><?= e($k['nama']) ?></td>
                        <td><?= ucfirst(e($k['kategori'])) ?></td>
                        <td><?= $k['is_read'] ? '<span style="color:var(--success)">✓ Dibaca</span>' : '<span style="color:var(--danger)">● Baru</span>' ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentKritik)): ?>
                    <tr><td colspan="3" style="text-align:center;color:var(--gray-400);padding:24px;">Belum ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
