<?php
/**
 * Kritik & Saran Page
 */
$pageTitle = 'Kritik & Saran - SD Nusantara Cerdas';
$pageDescription = 'Sampaikan kritik, saran, dan pertanyaan Anda untuk SD Nusantara Cerdas.';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

$success = false;
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan tidak valid. Silakan coba lagi.';
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $kategori = $_POST['kategori'] ?? '';
        $pesan = trim($_POST['pesan'] ?? '');

        if (empty($nama) || empty($kategori) || empty($pesan)) {
            $error = 'Nama, kategori, dan pesan wajib diisi.';
        } elseif ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Format email tidak valid.';
        } else {
            try {
                $db = getDB();
                $stmt = $db->prepare("INSERT INTO kritik_saran (nama, email, kategori, pesan) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nama, $email, $kategori, $pesan]);
                $success = true;
            } catch (PDOException $e) {
                $error = 'Terjadi kesalahan. Silakan coba lagi.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>💬 Kritik & Saran</h1>
        <p>Sampaikan masukan Anda untuk kemajuan sekolah kami</p>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/">Beranda</a> <span>/</span> <span>Kritik & Saran</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width:700px;">
        <?php if ($success): ?>
        <div class="card fade-in" style="text-align:center;padding:60px 40px;">
            <div style="font-size:4rem;margin-bottom:16px;">✅</div>
            <h2 style="margin-bottom:8px;">Terima Kasih!</h2>
            <p style="color:var(--gray-500);margin-bottom:24px;">Kritik dan saran Anda telah kami terima. Masukan Anda sangat berharga untuk kemajuan sekolah kami.</p>
            <a href="<?= BASE_URL ?>/kritik-saran.php" class="btn btn-primary">Kirim Lagi</a>
        </div>
        <?php else: ?>
        <div class="card fade-in">
            <div class="card-body" style="padding:40px;">
                <div style="text-align:center;margin-bottom:32px;">
                    <h2 style="font-size:1.5rem;margin-bottom:8px;">Formulir Kritik & Saran</h2>
                    <p style="color:var(--gray-500);font-size:0.95rem;">Kami sangat menghargai setiap masukan yang Anda berikan</p>
                </div>

                <?php if ($error): ?>
                <div class="alert alert-error"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <?= csrfField() ?>
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" class="form-control" required placeholder="Masukkan nama Anda" value="<?= e($_POST['nama'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email (opsional)</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="email@contoh.com" value="<?= e($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="kategori">Kategori *</label>
                        <select id="kategori" name="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="kritik" <?= ($_POST['kategori'] ?? '') === 'kritik' ? 'selected' : '' ?>>Kritik</option>
                            <option value="saran" <?= ($_POST['kategori'] ?? '') === 'saran' ? 'selected' : '' ?>>Saran</option>
                            <option value="pertanyaan" <?= ($_POST['kategori'] ?? '') === 'pertanyaan' ? 'selected' : '' ?>>Pertanyaan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="pesan">Pesan *</label>
                        <textarea id="pesan" name="pesan" class="form-control" required rows="5" placeholder="Tuliskan kritik, saran, atau pertanyaan Anda..."><?= e($_POST['pesan'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                        📩 Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
