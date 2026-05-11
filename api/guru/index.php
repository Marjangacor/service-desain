<?php
/**
 * Guru CRUD API
 */
require_once __DIR__ . '/../../config/auth.php';
requireAdmin();

$db = getDB();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama'] ?? '');
            $nip = trim($_POST['nip'] ?? '');
            $jabatan = trim($_POST['jabatan'] ?? '');
            $mapel = trim($_POST['mata_pelajaran'] ?? '');
            $urutan = (int)($_POST['urutan'] ?? 0);
            $foto = null;

            if (!empty($_FILES['foto']['name'])) {
                $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $foto = 'guru_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/../../uploads/guru/' . $foto);
                }
            }

            $stmt = $db->prepare("INSERT INTO guru (nama, nip, jabatan, mata_pelajaran, foto, urutan) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama, $nip, $jabatan, $mapel, $foto, $urutan]);
            setFlash('success', 'Data guru berhasil ditambahkan.');
        }
        header('Location: ' . BASE_URL . '/admin/guru.php');
        exit;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $nama = trim($_POST['nama'] ?? '');
            $nip = trim($_POST['nip'] ?? '');
            $jabatan = trim($_POST['jabatan'] ?? '');
            $mapel = trim($_POST['mata_pelajaran'] ?? '');
            $urutan = (int)($_POST['urutan'] ?? 0);

            if (!empty($_FILES['foto']['name'])) {
                $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                    $foto = 'guru_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/../../uploads/guru/' . $foto);
                    $db->prepare("UPDATE guru SET foto = ? WHERE id = ?")->execute([$foto, $id]);
                }
            }

            $stmt = $db->prepare("UPDATE guru SET nama = ?, nip = ?, jabatan = ?, mata_pelajaran = ?, urutan = ? WHERE id = ?");
            $stmt->execute([$nama, $nip, $jabatan, $mapel, $urutan, $id]);
            setFlash('success', 'Data guru berhasil diperbarui.');
        }
        header('Location: ' . BASE_URL . '/admin/guru.php');
        exit;

    case 'delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $db->prepare("DELETE FROM guru WHERE id = ?")->execute([$id]);
            setFlash('success', 'Data guru berhasil dihapus.');
        }
        header('Location: ' . BASE_URL . '/admin/guru.php');
        exit;
}
