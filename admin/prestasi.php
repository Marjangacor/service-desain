<?php
/**
 * Admin - Kelola Prestasi
 */
$pageTitle = 'Kelola Prestasi';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$prestasiList = $db->query("SELECT * FROM prestasi ORDER BY tanggal DESC")->fetchAll();

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM prestasi WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

require_once __DIR__ . '/../includes/admin-header.php';
?>

<div class="admin-panel">
    <div class="admin-panel-header">
        <h3><?= $editData ? '✏️ Edit Prestasi' : '➕ Tambah Prestasi' ?></h3>
    </div>
    <div class="admin-panel-body">
        <form method="POST" enctype="multipart/form-data" class="admin-form"
              action="<?= BASE_URL ?>/api/prestasi/?action=<?= $editData ? 'update' : 'create' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <?php endif; ?>
            <div class="grid-2">
                <div class="form-group">
                    <label>Judul Prestasi</label>
                    <input type="text" name="judul" class="form-control" required value="<?= e($editData['judul'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required value="<?= e($editData['tanggal'] ?? '') ?>">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach (['akademik'=>'Akademik','non-akademik'=>'Non-Akademik','olahraga'=>'Olahraga','seni'=>'Seni'] as $k=>$v): ?>
                        <option value="<?= $k ?>" <?= ($editData['kategori'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tingkat</label>
                    <select name="tingkat" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach (['kecamatan','kabupaten','provinsi','nasional','internasional'] as $t): ?>
                        <option value="<?= $t ?>" <?= ($editData['tingkat'] ?? '') === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required><?= e($editData['deskripsi'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Gambar</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary"><?= $editData ? 'Perbarui' : 'Simpan' ?></button>
                <?php if ($editData): ?>
                    <a href="<?= BASE_URL ?>/admin/prestasi.php" class="btn btn-outline">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="admin-panel">
    <div class="admin-panel-header">
        <h3>🏆 Daftar Prestasi (<?= count($prestasiList) ?>)</h3>
    </div>
    <div class="admin-panel-body" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Judul</th><th>Kategori</th><th>Tingkat</th><th>Tanggal</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($prestasiList as $p): ?>
                    <tr>
                        <td style="font-weight:600;"><?= e($p['judul']) ?></td>
                        <td><span class="card-badge badge-<?= $p['kategori'] ?>"><?= ucfirst($p['kategori']) ?></span></td>
                        <td><?= ucfirst(e($p['tingkat'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($p['tanggal'])) ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?= BASE_URL ?>/admin/prestasi.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <button onclick="confirmDelete('<?= BASE_URL ?>/api/prestasi/?action=delete&id=<?= $p['id'] ?>', '<?= e($p['judul']) ?>')" class="btn btn-sm btn-danger">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($prestasiList)): ?>
                    <tr><td colspan="5" style="text-align:center;color:var(--gray-400);padding:24px;">Belum ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
