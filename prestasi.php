<?php
/**
 * Prestasi Siswa Page
 */
$pageTitle = 'Prestasi Siswa - SD Nusantara Cerdas';
$pageDescription = 'Daftar prestasi siswa SD Nusantara Cerdas di berbagai bidang.';
require_once __DIR__ . '/config/database.php';

try {
    $db = getDB();
    $prestasiList = $db->query("SELECT * FROM prestasi ORDER BY tanggal DESC")->fetchAll();
} catch (PDOException $e) {
    $prestasiList = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>🏆 Prestasi Siswa</h1>
        <p>Prestasi membanggakan yang diraih oleh siswa-siswi kami</p>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/">Beranda</a> <span>/</span> <span>Prestasi</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="filter-group fade-in">
            <button class="filter-btn active" data-filter="all">Semua</button>
            <button class="filter-btn" data-filter="akademik">🎓 Akademik</button>
            <button class="filter-btn" data-filter="olahraga">⚽ Olahraga</button>
            <button class="filter-btn" data-filter="seni">🎨 Seni</button>
            <button class="filter-btn" data-filter="non-akademik">📚 Non-Akademik</button>
        </div>

        <div class="grid-3 stagger-children">
            <?php foreach ($prestasiList as $prestasi): ?>
            <div class="card fade-in" data-category="<?= e($prestasi['kategori']) ?>">
                <?php if ($prestasi['gambar']): ?>
                    <img src="<?= BASE_URL ?>/uploads/prestasi/<?= e($prestasi['gambar']) ?>" alt="<?= e($prestasi['judul']) ?>" class="card-img">
                <?php else: ?>
                    <div style="height:180px;background:linear-gradient(135deg,var(--primary-50),var(--secondary-50));display:flex;align-items:center;justify-content:center;font-size:3.5rem;">🏆</div>
                <?php endif; ?>
                <div class="card-body">
                    <div style="display:flex;gap:6px;margin-bottom:10px;flex-wrap:wrap;">
                        <span class="card-badge badge-<?= e($prestasi['kategori']) ?>"><?= ucfirst(e($prestasi['kategori'])) ?></span>
                        <span class="card-badge" style="background:var(--gray-100);color:var(--gray-600);">📍 <?= ucfirst(e($prestasi['tingkat'])) ?></span>
                    </div>
                    <h3><?= e($prestasi['judul']) ?></h3>
                    <p style="margin-top:8px;"><?= e($prestasi['deskripsi']) ?></p>
                </div>
                <div class="card-footer">
                    <span style="font-size:0.8rem;color:var(--gray-400);">📅 <?= date('d M Y', strtotime($prestasi['tanggal'])) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($prestasiList)): ?>
            <p style="text-align:center;color:var(--gray-500);padding:40px 0;">Belum ada data prestasi.</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
