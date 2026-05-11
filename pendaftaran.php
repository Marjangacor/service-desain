<?php
/**
 * Pendaftaran SPMB Page - Multi-step Wizard
 */
$pageTitle = 'Pendaftaran Siswa Baru - SD Nusantara Cerdas';
$pageDescription = 'Formulir pendaftaran siswa baru (SPMB) SD Nusantara Cerdas tahun ajaran 2026/2027.';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

$success = false;
$noPendaftaran = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $data = [
            'nama_siswa' => trim($_POST['nama_siswa'] ?? ''),
            'tempat_lahir' => trim($_POST['tempat_lahir'] ?? ''),
            'tanggal_lahir' => $_POST['tanggal_lahir'] ?? '',
            'jenis_kelamin' => $_POST['jenis_kelamin'] ?? '',
            'agama' => trim($_POST['agama'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? ''),
            'nama_ayah' => trim($_POST['nama_ayah'] ?? ''),
            'pekerjaan_ayah' => trim($_POST['pekerjaan_ayah'] ?? ''),
            'nama_ibu' => trim($_POST['nama_ibu'] ?? ''),
            'pekerjaan_ibu' => trim($_POST['pekerjaan_ibu'] ?? ''),
            'no_telepon' => trim($_POST['no_telepon'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'asal_tk' => trim($_POST['asal_tk'] ?? ''),
        ];

        // Validation
        $required = ['nama_siswa','tempat_lahir','tanggal_lahir','jenis_kelamin','agama','alamat','nama_ayah','nama_ibu','no_telepon'];
        $missing = false;
        foreach ($required as $field) {
            if (empty($data[$field])) { $missing = true; break; }
        }

        if ($missing) {
            $error = 'Semua field bertanda * wajib diisi.';
        } else {
            try {
                $db = getDB();
                $noPendaftaran = 'SPMB-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                
                $stmt = $db->prepare("INSERT INTO pendaftaran (no_pendaftaran, nama_siswa, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat, nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, no_telepon, email, asal_tk) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $noPendaftaran, $data['nama_siswa'], $data['tempat_lahir'], $data['tanggal_lahir'],
                    $data['jenis_kelamin'], $data['agama'], $data['alamat'], $data['nama_ayah'],
                    $data['pekerjaan_ayah'], $data['nama_ibu'], $data['pekerjaan_ibu'],
                    $data['no_telepon'], $data['email'], $data['asal_tk']
                ]);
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
        <h1>📝 Pendaftaran Siswa Baru</h1>
        <p>Tahun Ajaran 2026/2027 — Formulir Pendaftaran Online SPMB</p>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/">Beranda</a> <span>/</span> <span>Pendaftaran</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width:800px;">
        <?php if ($success): ?>
        <div class="card fade-in" style="text-align:center;padding:60px 40px;">
            <div style="font-size:4rem;margin-bottom:16px;">🎉</div>
            <h2 style="margin-bottom:8px;">Pendaftaran Berhasil!</h2>
            <p style="color:var(--gray-500);margin-bottom:16px;">Nomor pendaftaran Anda:</p>
            <div style="background:var(--primary-50);border:2px solid var(--primary);border-radius:var(--radius-md);padding:16px;display:inline-block;margin-bottom:24px;">
                <h3 style="color:var(--primary);font-size:1.5rem;letter-spacing:2px;"><?= e($noPendaftaran) ?></h3>
            </div>
            <p style="color:var(--gray-500);margin-bottom:24px;">Simpan nomor pendaftaran ini. Kami akan menghubungi Anda melalui nomor telepon yang terdaftar.</p>
            <a href="<?= BASE_URL ?>/" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
        <?php else: ?>

        <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="card fade-in">
            <div class="card-body" style="padding:40px;">
                <form method="POST" action="" class="wizard">
                    <?= csrfField() ?>

                    <!-- Wizard Steps -->
                    <div class="wizard-steps">
                        <div class="wizard-step active"><span class="step-num">1</span> Data Siswa</div>
                        <div class="wizard-step"><span class="step-num">2</span> Data Orang Tua</div>
                        <div class="wizard-step"><span class="step-num">3</span> Konfirmasi</div>
                    </div>

                    <!-- Step 1: Data Siswa -->
                    <div class="wizard-panel active">
                        <h3 style="margin-bottom:24px;font-size:1.2rem;">📋 Data Calon Siswa</h3>
                        <div class="form-group">
                            <label for="nama_siswa">Nama Lengkap *</label>
                            <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" required placeholder="Nama lengkap siswa">
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir *</label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control" required placeholder="Kota kelahiran">
                            </div>
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir *</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" required>
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin *</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="agama">Agama *</label>
                                <select id="agama" name="agama" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat Lengkap *</label>
                            <textarea id="alamat" name="alamat" class="form-control" required rows="3" placeholder="Alamat lengkap tempat tinggal"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="asal_tk">Asal TK (opsional)</label>
                            <input type="text" id="asal_tk" name="asal_tk" class="form-control" placeholder="Nama TK asal">
                        </div>
                        <div style="display:flex;justify-content:flex-end;margin-top:24px;">
                            <button type="button" class="btn btn-primary" data-wizard-next>Selanjutnya →</button>
                        </div>
                    </div>

                    <!-- Step 2: Data Orang Tua -->
                    <div class="wizard-panel">
                        <h3 style="margin-bottom:24px;font-size:1.2rem;">👨‍👩‍👧 Data Orang Tua / Wali</h3>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="nama_ayah">Nama Ayah *</label>
                                <input type="text" id="nama_ayah" name="nama_ayah" class="form-control" required placeholder="Nama lengkap ayah">
                            </div>
                            <div class="form-group">
                                <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
                                <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" class="form-control" placeholder="Pekerjaan ayah">
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="nama_ibu">Nama Ibu *</label>
                                <input type="text" id="nama_ibu" name="nama_ibu" class="form-control" required placeholder="Nama lengkap ibu">
                            </div>
                            <div class="form-group">
                                <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
                                <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" class="form-control" placeholder="Pekerjaan ibu">
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="no_telepon">No. Telepon / HP *</label>
                                <input type="tel" id="no_telepon" name="no_telepon" class="form-control" required placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="form-group">
                                <label for="email">Email (opsional)</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="email@contoh.com">
                            </div>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-top:24px;">
                            <button type="button" class="btn btn-outline" data-wizard-prev>← Kembali</button>
                            <button type="button" class="btn btn-primary" data-wizard-next>Selanjutnya →</button>
                        </div>
                    </div>

                    <!-- Step 3: Konfirmasi -->
                    <div class="wizard-panel">
                        <h3 style="margin-bottom:24px;font-size:1.2rem;">✅ Konfirmasi Data</h3>
                        <div style="background:var(--gray-100);border-radius:var(--radius-sm);padding:24px;margin-bottom:24px;">
                            <p style="color:var(--gray-500);font-size:0.9rem;">
                                Pastikan semua data yang Anda masukkan sudah benar. Klik tombol <strong>"Kirim Pendaftaran"</strong> untuk menyelesaikan proses pendaftaran.
                            </p>
                        </div>
                        <div class="alert alert-info">
                            ℹ️ Dengan mengirimkan formulir ini, Anda menyetujui bahwa data yang diberikan adalah benar dan dapat dipertanggungjawabkan.
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-top:24px;">
                            <button type="button" class="btn btn-outline" data-wizard-prev>← Kembali</button>
                            <button type="submit" class="btn btn-success btn-lg">📤 Kirim Pendaftaran</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
