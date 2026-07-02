<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$db = getDB();
$id = intval($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if ($cat) {
    $db->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    setFlash('success', 'Kategori berhasil dihapus.');
} else {
    setFlash('error', 'Kategori tidak ditemukan.');
}

header('Location: ' . BASE_URL . '/admin/kategori/');
exit;
