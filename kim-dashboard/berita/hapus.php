<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireKim();

$db  = getDB();
$uid = $_SESSION['user_id'];
$id  = intval($_GET['id'] ?? 0);

// Pastikan berita milik sendiri
$berita = $db->prepare("SELECT * FROM news WHERE id = ? AND author_id = ?");
$berita->execute([$id, $uid]);
$berita = $berita->fetch();

if (!$berita) {
    setFlash('error', 'Berita tidak ditemukan atau bukan milik Anda.');
    header('Location: ' . BASE_URL . '/kim-dashboard/berita/');
    exit;
}

if ($berita['thumbnail']) {
    deleteFile($berita['thumbnail'], UPLOAD_NEWS);
}

$db->prepare("DELETE FROM news WHERE id = ? AND author_id = ?")->execute([$id, $uid]);

setFlash('success', 'Berita berhasil dihapus.');
header('Location: ' . BASE_URL . '/kim-dashboard/berita/');
exit;
