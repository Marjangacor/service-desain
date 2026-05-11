<?php
/**
 * Admin - Kelola Pendaftaran SPMB
 */
$pageTitle = 'Kelola Pendaftaran';
require_once __DIR__ . '/../config/database.php';

$db = getDB();

$filterStatus = $_GET['status'] ?? 'all';
$query = "SELECT * FROM pendaftaran";
if ($filterStatus !== 'all') {
    $query .= " WHERE status = ?";
    $stmt = $db->prepare($query . " ORDER BY created_at DESC");
    $stmt->execute([$filterStatus]);
} else {
    $stmt = $db->query($query . " ORDER BY created_at DESC");
}
$pendaftaranList = $stmt->fetchAll();

// Detail view
$detailData = null;
if (isset($_GET['detail'])) {
    $stmtD = $db->prepare("SELECT * FROM pendaftaran WHERE id = ?");
    $stmtD->execute([(int)$_GET['detail']]);
    $detailData = $stmtD->fetch();
}

require_once __DIR__ . '/../includes/admin-header.php';
?>

<?php if ($detailData): ?>
<!-- Detail View -->
<div class="admin-panel">
    <div class="admin-panel-header">
        <h3>📋 Detail Pendaftaran: <?= e($detailData['nama_siswa']) ?></h3>
        <a href="<?= BASE_URL ?>/admin/pendaftaran.php" class="btn btn-sm btn-outline">← Kembali</a>
    </div>
    <div class="admin-panel-body">
        <div class="grid-2" style="gap:32px;">
            <div>
                <h4 style="margin-bottom:16px;color:var(--primary);">Data Siswa</h4>
                <table>
                    <tr><td style="font-weight:600;width:160px;">No. Pendaftaran</td><td><?= e($detailData['no_pendaftaran']) ?></td></tr>
                    <tr><td style="font-weight:600;">Nama Lengkap</td><td><?= e($detailData['nama_siswa']) ?></td></tr>
                    <tr><td style="font-weight:600;">Tempat, Tgl Lahir</td><td><?= e($detailData['tempat_lahir']) ?>, <?= date('d M Y', strtotime($detailData['tanggal_lahir'])) ?></td></tr>
                    <tr><td style="font-weight:600;">Jenis Kelamin</td><td><?= $detailData['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td></tr>
                    <tr><td style="font-weight:600;">Agama</td><td><?= e($detailData['agama']) ?></td></tr>
                    <tr><td style="font-weight:600;">Alamat</td><td><?= e($detailData['alamat']) ?></td></tr>
                    <tr><td style="font-weight:600;">Asal TK</td><td><?= e($detailData['asal_tk'] ?: '-') ?></td></tr>
                </table>
            </div>
            <div>
                <h4 style="margin-bottom:16px;color:var(--primary);">Data Orang Tua</h4>
                <table>
                    <tr><td style="font-weight:600;width:160px;">Nama Ayah</td><td><?= e($detailData['nama_ayah']) ?></td></tr>
                    <tr><td style="font-weight:600;">Pekerjaan Ayah</td><td><?= e($detailData['pekerjaan_ayah'] ?: '-') ?></td></tr>
                    <tr><td style="font-weight:600;">Nama Ibu</td><td><?= e($detailData['nama_ibu']) ?></td></tr>
                    <tr><td style="font-weight:600;">Pekerjaan Ibu</td><td><?= e($detailData['pekerjaan_ibu'] ?: '-') ?></td></tr>
                    <tr><td style="font-weight:600;">No. Telepon</td><td><?= e($detailData['no_telepon']) ?></td></tr>
                    <tr><td style="font-weight:600;">Email</td><td><?= e($detailData['email'] ?: '-') ?></td></tr>
                </table>

                <h4 style="margin:24px 0 16px;color:var(--primary);">Status</h4>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <a href="<?= BASE_URL ?>/api/pendaftaran/?action=update-status&id=<?= $detailData['id'] ?>&status=diterima" class="btn btn-sm btn-success">✓ Terima</a>
                    <a href="<?= BASE_URL ?>/api/pendaftaran/?action=update-status&id=<?= $detailData['id'] ?>&status=ditolak" class="btn btn-sm btn-danger">✗ Tolak</a>
                    <a href="<?= BASE_URL ?>/api/pendaftaran/?action=update-status&id=<?= $detailData['id'] ?>&status=pending" class="btn btn-sm btn-outline">⟳ Pending</a>
                </div>
                <p style="margin-top:12px;">Status saat ini: <span class="card-badge badge-<?= $detailData['status'] ?>"><?= ucfirst($detailData['status']) ?></span></p>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- List View -->
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
    <a href="<?= BASE_URL ?>/admin/pendaftaran.php" class="btn btn-sm <?= $filterStatus === 'all' ? 'btn-primary' : 'btn-outline' ?>">Semua</a>
    <a href="<?= BASE_URL ?>/admin/pendaftaran.php?status=pending" class="btn btn-sm <?= $filterStatus === 'pending' ? 'btn-primary' : 'btn-outline' ?>">⏳ Pending</a>
    <a href="<?= BASE_URL ?>/admin/pendaftaran.php?status=diterima" class="btn btn-sm <?= $filterStatus === 'diterima' ? 'btn-primary' : 'btn-outline' ?>">✓ Diterima</a>
    <a href="<?= BASE_URL ?>/admin/pendaftaran.php?status=ditolak" class="btn btn-sm <?= $filterStatus === 'ditolak' ? 'btn-primary' : 'btn-outline' ?>">✗ Ditolak</a>
</div>

<div class="admin-panel">
    <div class="admin-panel-header">
        <h3>📋 Data Pendaftaran (<?= count($pendaftaranList) ?>)</h3>
    </div>
    <div class="admin-panel-body" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>No. Daftar</th><th>Nama Siswa</th><th>JK</th><th>No. Telepon</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($pendaftaranList as $p): ?>
                    <tr>
                        <td style="font-family:monospace;font-size:0.85rem;"><?= e($p['no_pendaftaran']) ?></td>
                        <td style="font-weight:600;"><?= e($p['nama_siswa']) ?></td>
                        <td><?= $p['jenis_kelamin'] === 'L' ? 'L' : 'P' ?></td>
                        <td><?= e($p['no_telepon']) ?></td>
                        <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                        <td><span class="card-badge badge-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                        <td>
                            <div class="table-actions">
                                <a href="<?= BASE_URL ?>/admin/pendaftaran.php?detail=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Detail</a>
                                <button onclick="confirmDelete('<?= BASE_URL ?>/api/pendaftaran/?action=delete&id=<?= $p['id'] ?>', '<?= e($p['nama_siswa']) ?>')" class="btn btn-sm btn-danger">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pendaftaranList)): ?>
                    <tr><td colspan="7" style="text-align:center;color:var(--gray-400);padding:24px;">Belum ada pendaftaran</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
