<?php
/**
 * Beranda - Homepage
 */
$pageTitle = 'SD Nusantara Cerdas - Sekolah Dasar Unggulan';
$pageDescription = 'Website resmi SD Nusantara Cerdas. Sekolah dasar unggulan dengan program pendidikan berkualitas.';
require_once __DIR__ . '/config/database.php';

// Fetch berita terbaru
try {
    $db = getDB();
    $berita = $db->query("SELECT * FROM berita WHERE is_published = 1 ORDER BY created_at DESC LIMIT 3")->fetchAll();
    $prestasiCount = $db->query("SELECT COUNT(*) FROM prestasi")->fetchColumn();
    $guruCount = $db->query("SELECT COUNT(*) FROM guru")->fetchColumn();
    $siswaCount = 320; // Static or from settings
} catch (PDOException $e) {
    $berita = [];
    $prestasiCount = 0;
    $guruCount = 0;
    $siswaCount = 0;
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content fade-in">
            <div class="hero-badge">🎓 Pendaftaran Siswa Baru 2026/2027 Dibuka!</div>
            <h1>Membentuk Generasi <span class="gradient-text">Cerdas & Berkarakter</span></h1>
            <p>SD Nusantara Cerdas berkomitmen memberikan pendidikan terbaik dengan metode pembelajaran modern, tenaga pengajar profesional, dan lingkungan yang mendukung tumbuh kembang anak.</p>
            <div class="hero-buttons">
                <a href="<?= BASE_URL ?>/pendaftaran.php" class="btn btn-primary btn-lg">📝 Daftar Sekarang</a>
                <a href="#tentang" class="btn btn-secondary btn-lg">Pelajari Lebih Lanjut</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <h3 data-count="<?= $siswaCount ?>">0</h3>
                    <p>Siswa Aktif</p>
                </div>
                <div class="hero-stat">
                    <h3 data-count="<?= $guruCount ?>">0</h3>
                    <p>Tenaga Pengajar</p>
                </div>
                <div class="hero-stat">
                    <h3 data-count="<?= $prestasiCount ?>">0</h3>
                    <p>Prestasi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Sekolah -->
<section class="section" id="tentang">
    <div class="container">
        <div class="sambutan">
            <div class="sambutan-image fade-in-left">
                <div style="width:300px;height:380px;border-radius:var(--radius-lg);background:linear-gradient(135deg,var(--primary-50),var(--secondary-50));display:flex;align-items:center;justify-content:center;font-size:6rem;">👨‍🏫</div>
            </div>
            <div class="sambutan-content fade-in-right">
                <div class="section-header" style="text-align:left;margin-bottom:16px;">
                    <span class="label">Sambutan</span>
                </div>
                <h2>Kepala Sekolah</h2>
                <p class="title">Drs. Ahmad Suryadi, M.Pd.</p>
                <p>Assalamualaikum Wr. Wb.</p>
                <p>Selamat datang di website resmi SD Nusantara Cerdas. Kami berkomitmen untuk memberikan pendidikan terbaik bagi putra-putri Anda. Dengan tenaga pengajar yang profesional dan fasilitas yang memadai, kami yakin dapat membentuk generasi yang cerdas, berkarakter, dan siap menghadapi tantangan masa depan.</p>
                <p>Kami mengundang seluruh orang tua dan masyarakat untuk turut berpartisipasi dalam memajukan pendidikan di SD Nusantara Cerdas.</p>
                <p>Wassalamualaikum Wr. Wb.</p>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi -->
<section class="section section-gray">
    <div class="container">
        <div class="section-header fade-in">
            <span class="label">Visi & Misi</span>
            <h2>Membangun Masa Depan Cerah</h2>
        </div>
        <div class="grid-2" style="max-width:900px;margin:0 auto;">
            <div class="card fade-in" style="border-top:4px solid var(--primary);">
                <div class="card-body" style="padding:32px;">
                    <h3 style="color:var(--primary);margin-bottom:16px;font-size:1.3rem;">🎯 Visi</h3>
                    <p>Menjadi sekolah dasar unggulan yang menghasilkan generasi cerdas, berkarakter, dan berdaya saing global.</p>
                </div>
            </div>
            <div class="card fade-in" style="border-top:4px solid var(--secondary);">
                <div class="card-body" style="padding:32px;">
                    <h3 style="color:var(--secondary);margin-bottom:16px;font-size:1.3rem;">🚀 Misi</h3>
                    <ul style="color:var(--gray-500);font-size:0.9rem;line-height:2;">
                        <li>✅ Menyelenggarakan pendidikan berkualitas</li>
                        <li>✅ Mengembangkan potensi siswa secara optimal</li>
                        <li>✅ Membangun karakter siswa berakhlak mulia</li>
                        <li>✅ Menciptakan lingkungan belajar kondusif</li>
                        <li>✅ Menjalin kerjasama dengan orang tua</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistik -->
<section class="section section-dark">
    <div class="container">
        <div class="section-header fade-in">
            <span class="label" style="color:var(--accent);">Dalam Angka</span>
            <h2>SD Nusantara Cerdas</h2>
            <p style="color:var(--gray-400);">Prestasi dan pencapaian kami dalam membangun pendidikan</p>
        </div>
        <div class="stats-grid stagger-children">
            <div class="stat-card fade-in">
                <div class="stat-icon">🎓</div>
                <h3 data-count="<?= $siswaCount ?>">0</h3>
                <p>Siswa Aktif</p>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon" style="background:linear-gradient(135deg,var(--secondary),var(--secondary-light));">👨‍🏫</div>
                <h3 data-count="<?= $guruCount ?>">0</h3>
                <p>Tenaga Pengajar</p>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon" style="background:linear-gradient(135deg,var(--accent),var(--accent-light));">🏆</div>
                <h3 data-count="<?= $prestasiCount ?>">0</h3>
                <p>Prestasi Diraih</p>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon" style="background:linear-gradient(135deg,#8B5CF6,#A78BFA);">📅</div>
                <h3 data-count="15">0</h3>
                <p>Tahun Berdiri</p>
            </div>
        </div>
    </div>
</section>

<!-- Berita Terbaru -->
<section class="section">
    <div class="container">
        <div class="section-header fade-in">
            <span class="label">Berita</span>
            <h2>Berita & Informasi Terbaru</h2>
            <p>Update terkini dari SD Nusantara Cerdas</p>
        </div>
        <div class="grid-3 stagger-children">
            <?php if (empty($berita)): ?>
                <p style="text-align:center;color:var(--gray-500);grid-column:1/-1;">Belum ada berita.</p>
            <?php else: ?>
                <?php foreach ($berita as $item): ?>
                <div class="card fade-in">
                    <div style="height:200px;background:linear-gradient(135deg,var(--primary-50),var(--secondary-50));display:flex;align-items:center;justify-content:center;font-size:3rem;">📰</div>
                    <div class="card-body">
                        <h3><?= e($item['judul']) ?></h3>
                        <p style="margin-top:8px;"><?= e($item['ringkasan'] ?? substr($item['konten'], 0, 120) . '...') ?></p>
                    </div>
                    <div class="card-footer">
                        <span style="font-size:0.8rem;color:var(--gray-400);">📅 <?= date('d M Y', strtotime($item['created_at'])) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Pendaftaran -->
<section class="section" style="background:linear-gradient(135deg,var(--primary),var(--secondary));color:var(--white);text-align:center;">
    <div class="container fade-in">
        <h2 style="font-size:2.2rem;margin-bottom:12px;">Pendaftaran Siswa Baru Telah Dibuka! 🎉</h2>
        <p style="font-size:1.1rem;opacity:0.9;margin-bottom:32px;max-width:600px;margin-left:auto;margin-right:auto;">
            Tahun Ajaran 2026/2027. Daftarkan putra-putri Anda sekarang dan jadilah bagian dari keluarga besar SD Nusantara Cerdas.
        </p>
        <a href="<?= BASE_URL ?>/pendaftaran.php" class="btn btn-lg" style="background:var(--white);color:var(--primary);font-weight:700;">
            📝 Daftar Sekarang
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
