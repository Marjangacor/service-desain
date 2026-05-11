<?php
/**
 * Admin - Kelola Berita
 */
$pageTitle = 'Kelola Berita';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$beritaList = $db->query("SELECT b.*, u.name as author_name FROM berita b LEFT JOIN users u ON b.author_id = u.id ORDER BY b.created_at DESC")->fetchAll();

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM berita WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

require_once __DIR__ . '/../includes/admin-header.php';
?>

<div class="admin-panel">
    <div class="admin-panel-header">
        <h3><?= $editData ? '✏️ Edit Berita' : '➕ Tambah Berita' ?></h3>
    </div>
    <div class="admin-panel-body">
        <form method="POST" enctype="multipart/form-data" class="admin-form"
              action="<?= BASE_URL ?>/api/berita/?action=<?= $editData ? 'update' : 'create' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <?php endif; ?>
            <div class="grid-2">
                <div class="form-group">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" required value="<?= e($editData['judul'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Gambar</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="form-group">
                <label>Ringkasan</label>
                <input type="text" name="ringkasan" class="form-control" value="<?= e($editData['ringkasan'] ?? '') ?>" placeholder="Ringkasan singkat berita">
            </div>
            <div class="form-group">
                <label>Konten</label>
                <textarea name="konten" class="form-control" rows="6" required><?= e($editData['konten'] ?? '') ?></textarea>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary"><?= $editData ? 'Perbarui' : 'Simpan' ?></button>
                <?php if ($editData): ?>
                    <a href="<?= BASE_URL ?>/admin/berita.php" class="btn btn-outline">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="admin-panel">
    <div class="admin-panel-header">
        <h3>📰 Daftar Berita (<?= count($beritaList) ?>)</h3>
    </div>
    <div class="admin-panel-body" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Judul</th><th>Penulis</th><th>Tanggal</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($beritaList as $b): ?>
                    <tr>
                        <td style="font-weight:600;"><?= e($b['judul']) ?></td>
                        <td><?= e($b['author_name'] ?? '-') ?></td>
                        <td><?= date('d/m/Y', strtotime($b['created_at'])) ?></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?= BASE_URL ?>/admin/berita.php?edit=<?= $b['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <button onclick="confirmDelete('<?= BASE_URL ?>/api/berita/?action=delete&id=<?= $b['id'] ?>', '<?= e($b['judul']) ?>')" class="btn btn-sm btn-danger">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($beritaList)): ?>
                    <tr><td colspan="4" style="text-align:center;color:var(--gray-400);padding:24px;">Belum ada berita</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
