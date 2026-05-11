<?php
/**
 * Admin - Kelola Guru & Karyawan
 */
$pageTitle = 'Kelola Guru & Karyawan';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$guruList = $db->query("SELECT * FROM guru ORDER BY urutan ASC")->fetchAll();

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM guru WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

require_once __DIR__ . '/../includes/admin-header.php';
?>

<div class="admin-panel">
    <div class="admin-panel-header">
        <h3><?= $editData ? '✏️ Edit Guru' : '➕ Tambah Guru' ?></h3>
    </div>
    <div class="admin-panel-body">
        <form method="POST" enctype="multipart/form-data" class="admin-form"
              action="<?= BASE_URL ?>/api/guru/?action=<?= $editData ? 'update' : 'create' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <?php endif; ?>
            <div class="grid-2">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required value="<?= e($editData['nama'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" class="form-control" value="<?= e($editData['nip'] ?? '') ?>">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label>Jabatan</label>
                    <select name="jabatan" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach (['Kepala Sekolah','Wakil Kepala Sekolah','Guru Kelas','Guru Mata Pelajaran','Tata Usaha','Penjaga Sekolah'] as $j): ?>
                        <option value="<?= $j ?>" <?= ($editData['jabatan'] ?? '') === $j ? 'selected' : '' ?>><?= $j ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Mata Pelajaran / Keterangan</label>
                    <input type="text" name="mata_pelajaran" class="form-control" value="<?= e($editData['mata_pelajaran'] ?? '') ?>">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Urutan Tampil</label>
                    <input type="number" name="urutan" class="form-control" value="<?= e($editData['urutan'] ?? 0) ?>" min="0">
                </div>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary"><?= $editData ? 'Perbarui' : 'Simpan' ?></button>
                <?php if ($editData): ?>
                    <a href="<?= BASE_URL ?>/admin/guru.php" class="btn btn-outline">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="admin-panel">
    <div class="admin-panel-header">
        <h3>👨‍🏫 Daftar Guru & Karyawan (<?= count($guruList) ?>)</h3>
    </div>
    <div class="admin-panel-body" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>#</th><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Mapel</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($guruList as $g): ?>
                    <tr>
                        <td><?= $g['urutan'] ?></td>
                        <td style="font-weight:600;"><?= e($g['nama']) ?></td>
                        <td><?= e($g['nip'] ?: '-') ?></td>
                        <td><?= e($g['jabatan']) ?></td>
                        <td><?= e($g['mata_pelajaran'] ?: '-') ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?= BASE_URL ?>/admin/guru.php?edit=<?= $g['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <button onclick="confirmDelete('<?= BASE_URL ?>/api/guru/?action=delete&id=<?= $g['id'] ?>', '<?= e($g['nama']) ?>')" class="btn btn-sm btn-danger">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
