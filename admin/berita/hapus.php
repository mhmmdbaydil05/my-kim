<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$db = getDB();
$id = intval($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

if ($news) {
    if ($news['thumbnail']) {
        deleteFile($news['thumbnail'], UPLOAD_NEWS);
    }
    $db->prepare("DELETE FROM news WHERE id = ?")->execute([$id]);
    setFlash('success', 'Berita berhasil dihapus.');
} else {
    setFlash('error', 'Berita tidak ditemukan.');
}

header('Location: ' . BASE_URL . '/admin/berita/');
exit;
