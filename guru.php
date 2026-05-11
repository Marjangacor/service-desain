<?php
/**
 * Guru & Karyawan Page
 */
$pageTitle = 'Guru & Karyawan - SD Nusantara Cerdas';
$pageDescription = 'Daftar guru dan karyawan SD Nusantara Cerdas.';
require_once __DIR__ . '/config/database.php';

try {
    $db = getDB();
    $guruList = $db->query("SELECT * FROM guru ORDER BY urutan ASC")->fetchAll();
} catch (PDOException $e) {
    $guruList = [];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>👨‍🏫 Guru & Karyawan</h1>
        <p>Tenaga pendidik dan kependidikan yang profesional dan berdedikasi</p>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/">Beranda</a> <span>/</span> <span>Guru & Karyawan</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="filter-group fade-in">
            <button class="filter-btn active" data-filter="all">Semua</button>
            <button class="filter-btn" data-filter="Kepala Sekolah">Kepala Sekolah</button>
            <button class="filter-btn" data-filter="Wakil Kepala Sekolah">Wakil Kepala Sekolah</button>
            <button class="filter-btn" data-filter="Guru Kelas">Guru Kelas</button>
            <button class="filter-btn" data-filter="Guru Mata Pelajaran">Guru Mapel</button>
            <button class="filter-btn" data-filter="Tata Usaha">Tata Usaha</button>
        </div>

        <div class="grid-4 stagger-children">
            <?php foreach ($guruList as $guru): ?>
            <div class="guru-card fade-in" data-category="<?= e($guru['jabatan']) ?>">
                <?php if ($guru['foto']): ?>
                    <img src="<?= BASE_URL ?>/uploads/guru/<?= e($guru['foto']) ?>" alt="<?= e($guru['nama']) ?>" class="guru-photo">
                <?php else: ?>
                    <div class="guru-photo">👤</div>
                <?php endif; ?>
                <h3><?= e($guru['nama']) ?></h3>
                <p class="jabatan"><?= e($guru['jabatan']) ?></p>
                <p class="mapel"><?= e($guru['mata_pelajaran']) ?></p>
                <?php if ($guru['nip']): ?>
                    <p style="font-size:0.8rem;color:var(--gray-400);margin-top:8px;">NIP: <?= e($guru['nip']) ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($guruList)): ?>
            <p style="text-align:center;color:var(--gray-500);padding:40px 0;">Belum ada data guru.</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
