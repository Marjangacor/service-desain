<?php
/**
 * Admin - Kritik & Saran
 */
$pageTitle = 'Kritik & Saran';
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$kritikList = $db->query("SELECT * FROM kritik_saran ORDER BY is_read ASC, created_at DESC")->fetchAll();

require_once __DIR__ . '/../includes/admin-header.php';
?>

<div class="admin-panel">
    <div class="admin-panel-header">
        <h3>💬 Kritik & Saran (<?= count($kritikList) ?>)</h3>
    </div>
    <div class="admin-panel-body" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>Kategori</th><th>Pesan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($kritikList as $k): ?>
                    <tr style="<?= !$k['is_read'] ? 'background:var(--primary-50);' : '' ?>">
                        <td style="font-weight:600;"><?= e($k['nama']) ?></td>
                        <td style="font-size:0.85rem;"><?= e($k['email'] ?: '-') ?></td>
                        <td><?= ucfirst(e($k['kategori'])) ?></td>
                        <td style="max-width:300px;font-size:0.85rem;"><?= e(substr($k['pesan'], 0, 100)) ?><?= strlen($k['pesan']) > 100 ? '...' : '' ?></td>
                        <td style="font-size:0.85rem;"><?= date('d/m/Y H:i', strtotime($k['created_at'])) ?></td>
                        <td>
                            <?php if ($k['is_read']): ?>
                                <span style="color:var(--success);font-size:0.85rem;">✓ Dibaca</span>
                            <?php else: ?>
                                <span style="color:var(--danger);font-weight:600;font-size:0.85rem;">● Baru</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="table-actions">
                                <?php if (!$k['is_read']): ?>
                                <a href="<?= BASE_URL ?>/api/kritik-saran/?action=mark-read&id=<?= $k['id'] ?>" class="btn btn-sm btn-success">Tandai Dibaca</a>
                                <?php endif; ?>
                                <button onclick="confirmDelete('<?= BASE_URL ?>/api/kritik-saran/?action=delete&id=<?= $k['id'] ?>', '<?= e($k['nama']) ?>')" class="btn btn-sm btn-danger">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($kritikList)): ?>
                    <tr><td colspan="7" style="text-align:center;color:var(--gray-400);padding:24px;">Belum ada kritik & saran</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
