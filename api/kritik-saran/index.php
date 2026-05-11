<?php
/**
 * Kritik & Saran API
 */
require_once __DIR__ . '/../../config/auth.php';
requireAdmin();

$db = getDB();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'mark-read':
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $db->prepare("UPDATE kritik_saran SET is_read = 1 WHERE id = ?")->execute([$id]);
            setFlash('success', 'Pesan ditandai sudah dibaca.');
        }
        header('Location: ' . BASE_URL . '/admin/kritik-saran.php');
        exit;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $db->prepare("DELETE FROM kritik_saran WHERE id = ?")->execute([$id]);
            setFlash('success', 'Pesan berhasil dihapus.');
        }
        header('Location: ' . BASE_URL . '/admin/kritik-saran.php');
        exit;
}
