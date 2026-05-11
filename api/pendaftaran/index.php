<?php
/**
 * Pendaftaran API
 */
require_once __DIR__ . '/../../config/auth.php';
requireAdmin();

$db = getDB();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'update-status':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['id'])) {
            $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
            $status = $_GET['status'] ?? $_POST['status'] ?? '';
            $catatan = trim($_POST['catatan'] ?? '');

            if ($id > 0 && in_array($status, ['pending','diterima','ditolak'])) {
                $stmt = $db->prepare("UPDATE pendaftaran SET status = ?, catatan = ? WHERE id = ?");
                $stmt->execute([$status, $catatan, $id]);
                setFlash('success', 'Status pendaftaran berhasil diperbarui.');
            }
        }
        header('Location: ' . BASE_URL . '/admin/pendaftaran.php');
        exit;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $db->prepare("DELETE FROM pendaftaran WHERE id = ?")->execute([$id]);
            setFlash('success', 'Data pendaftaran berhasil dihapus.');
        }
        header('Location: ' . BASE_URL . '/admin/pendaftaran.php');
        exit;
}
