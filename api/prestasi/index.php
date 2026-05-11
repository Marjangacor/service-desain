<?php
/**
 * Prestasi CRUD API
 */
require_once __DIR__ . '/../../config/auth.php';
requireAdmin();

$db = getDB();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $judul = trim($_POST['judul'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');
            $kategori = $_POST['kategori'] ?? '';
            $tingkat = $_POST['tingkat'] ?? '';
            $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
            $gambar = null;

            if (!empty($_FILES['gambar']['name'])) {
                $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $gambar = 'prestasi_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../../uploads/prestasi/' . $gambar);
                }
            }

            $stmt = $db->prepare("INSERT INTO prestasi (judul, deskripsi, kategori, tingkat, tanggal, gambar) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$judul, $deskripsi, $kategori, $tingkat, $tanggal, $gambar]);
            setFlash('success', 'Prestasi berhasil ditambahkan.');
        }
        header('Location: ' . BASE_URL . '/admin/prestasi.php');
        exit;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $judul = trim($_POST['judul'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');
            $kategori = $_POST['kategori'] ?? '';
            $tingkat = $_POST['tingkat'] ?? '';
            $tanggal = $_POST['tanggal'] ?? '';

            if (!empty($_FILES['gambar']['name'])) {
                $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $gambar = 'prestasi_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../../uploads/prestasi/' . $gambar);
                    $db->prepare("UPDATE prestasi SET gambar = ? WHERE id = ?")->execute([$gambar, $id]);
                }
            }

            $stmt = $db->prepare("UPDATE prestasi SET judul = ?, deskripsi = ?, kategori = ?, tingkat = ?, tanggal = ? WHERE id = ?");
            $stmt->execute([$judul, $deskripsi, $kategori, $tingkat, $tanggal, $id]);
            setFlash('success', 'Prestasi berhasil diperbarui.');
        }
        header('Location: ' . BASE_URL . '/admin/prestasi.php');
        exit;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $db->prepare("DELETE FROM prestasi WHERE id = ?")->execute([$id]);
            setFlash('success', 'Prestasi berhasil dihapus.');
        }
        header('Location: ' . BASE_URL . '/admin/prestasi.php');
        exit;
}
