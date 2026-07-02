<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireKim();

$db  = getDB();
$uid = $_SESSION['user_id'];
$id  = intval($_GET['id'] ?? 0);

$foto = $db->prepare("SELECT * FROM gallery WHERE id = ? AND author_id = ?");
$foto->execute([$id, $uid]);
$foto = $foto->fetch();

if (!$foto) {
    setFlash('error', 'Foto tidak ditemukan atau bukan milik Anda.');
    header('Location: ' . BASE_URL . '/kim-dashboard/galeri/');
    exit;
}

if ($foto['gambar']) {
    deleteFile($foto['gambar'], UPLOAD_GALLERY);
}

$db->prepare("DELETE FROM gallery WHERE id = ? AND author_id = ?")->execute([$id, $uid]);

setFlash('success', 'Foto berhasil dihapus.');
header('Location: ' . BASE_URL . '/kim-dashboard/galeri/');
exit;
