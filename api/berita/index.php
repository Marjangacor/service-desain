<?php
/**
 * Berita CRUD API
 */
require_once __DIR__ . '/../../config/auth.php';
requireAdmin();

$db = getDB();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $judul = trim($_POST['judul'] ?? '');
            $konten = trim($_POST['konten'] ?? '');
            $ringkasan = trim($_POST['ringkasan'] ?? '');
            $slug = slugify($judul);
            $gambar = null;

            if (!empty($_FILES['gambar']['name'])) {
                $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $gambar = 'berita_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../../uploads/berita/' . $gambar);
                }
            }

            $stmt = $db->prepare("INSERT INTO berita (judul, slug, konten, ringkasan, gambar, author_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$judul, $slug, $konten, $ringkasan, $gambar, $_SESSION['user_id']]);
            setFlash('success', 'Berita berhasil ditambahkan.');
        }
        header('Location: ' . BASE_URL . '/admin/berita.php');
        exit;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $judul = trim($_POST['judul'] ?? '');
            $konten = trim($_POST['konten'] ?? '');
            $ringkasan = trim($_POST['ringkasan'] ?? '');
            $slug = slugify($judul);

            if (!empty($_FILES['gambar']['name'])) {
                $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $gambar = 'berita_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../../uploads/berita/' . $gambar);
                    $db->prepare("UPDATE berita SET gambar = ? WHERE id = ?")->execute([$gambar, $id]);
                }
            }

            $stmt = $db->prepare("UPDATE berita SET judul = ?, slug = ?, konten = ?, ringkasan = ? WHERE id = ?");
            $stmt->execute([$judul, $slug, $konten, $ringkasan, $id]);
            setFlash('success', 'Berita berhasil diperbarui.');
        }
        header('Location: ' . BASE_URL . '/admin/berita.php');
        exit;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $db->prepare("DELETE FROM berita WHERE id = ?")->execute([$id]);
            setFlash('success', 'Berita berhasil dihapus.');
        }
        header('Location: ' . BASE_URL . '/admin/berita.php');
        exit;
}
