<?php
/**
 * Admin - Kelola Users
 */
$pageTitle = 'Kelola Users';
require_once __DIR__ . '/../config/database.php';

$db = getDB();

// Handle role update
if (isset($_GET['toggle_role']) && isset($_GET['user_id'])) {
    $userId = (int)$_GET['user_id'];
    $newRole = (int)$_GET['toggle_role'];
    if ($userId !== (int)$_SESSION['user_id'] && in_array($newRole, [1, 2])) {
        $db->prepare("UPDATE users SET role_id = ? WHERE id = ?")->execute([$newRole, $userId]);
        setFlash('success', 'Role user berhasil diperbarui.');
    }
    header('Location: ' . BASE_URL . '/admin/users.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $userId = (int)$_GET['delete'];
    if ($userId !== (int)$_SESSION['user_id']) {
        $db->prepare("DELETE FROM users WHERE id = ?")->execute([$userId]);
        setFlash('success', 'User berhasil dihapus.');
    }
    header('Location: ' . BASE_URL . '/admin/users.php');
    exit;
}

$usersList = $db->query("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.created_at DESC")->fetchAll();

require_once __DIR__ . '/../includes/admin-header.php';
?>

<div class="admin-panel">
    <div class="admin-panel-header">
        <h3>👥 Daftar Users (<?= count($usersList) ?>)</h3>
    </div>
    <div class="admin-panel-body" style="padding:0;">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($usersList as $u): ?>
                    <tr>
                        <td style="font-weight:600;"><?= e($u['name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td>
                            <span class="card-badge" style="background:<?= $u['role_name'] === 'admin' ? 'var(--primary-50);color:var(--primary)' : 'var(--gray-100);color:var(--gray-600)' ?>">
                                <?= ucfirst($u['role_name']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                            <div class="table-actions">
                                <?php if ($u['role_name'] === 'user'): ?>
                                    <a href="<?= BASE_URL ?>/admin/users.php?toggle_role=1&user_id=<?= $u['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Jadikan admin?')">→ Admin</a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/admin/users.php?toggle_role=2&user_id=<?= $u['id'] ?>" class="btn btn-sm btn-outline" onclick="return confirm('Ubah ke user biasa?')">→ User</a>
                                <?php endif; ?>
                                <button onclick="confirmDelete('<?= BASE_URL ?>/admin/users.php?delete=<?= $u['id'] ?>', '<?= e($u['name']) ?>')" class="btn btn-sm btn-danger">Hapus</button>
                            </div>
                            <?php else: ?>
                                <span style="font-size:0.8rem;color:var(--gray-400);">Anda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
