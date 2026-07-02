<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$db = getDB();
$id = intval($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM gallery WHERE id = ?");
$stmt->execute([$id]);
$photo = $stmt->fetch();

if ($photo) {
    deleteFile($photo['gambar'], UPLOAD_GALLERY);
    $db->prepare("DELETE FROM gallery WHERE id = ?")->execute([$id]);
    setFlash('success', 'Foto berhasil dihapus.');
} else {
    setFlash('error', 'Foto tidak ditemukan.');
}

header('Location: ' . BASE_URL . '/admin/galeri/');
exit;
