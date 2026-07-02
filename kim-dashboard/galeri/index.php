<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireKim();

$db  = getDB();
$uid = $_SESSION['user_id'];

$galeriList = $db->prepare("SELECT * FROM gallery WHERE author_id = ? ORDER BY created_at DESC");
$galeriList->execute([$uid]);
$galeriList = $galeriList->fetchAll();

$pageTitle = 'Galeri Saya';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-table-card">
    <div class="admin-table-header">
        <h3 class="admin-table-title">Galeri Saya (<?= count($galeriList) ?>)</h3>
        <a href="<?= BASE_URL ?>/kim-dashboard/galeri/tambah.php" class="btn btn-admin btn-admin-success btn-admin-sm">
            <iconify-icon icon="mdi:image-plus" class="iconify"></iconify-icon> Upload Foto
        </a>
    </div>

    <?php if (empty($galeriList)): ?>
    <div class="text-center py-5">
        <iconify-icon icon="mdi:image-off-outline" style="font-size:4rem;color:var(--gray-300);"></iconify-icon>
        <p class="text-muted mt-3">Belum ada foto galeri. <a href="<?= BASE_URL ?>/kim-dashboard/galeri/tambah.php">Upload sekarang →</a></p>
    </div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:var(--space-4);padding:var(--space-4);">
        <?php foreach ($galeriList as $foto): ?>
        <div style="background:var(--gray-50);border-radius:var(--radius-md);overflow:hidden;border:1px solid var(--gray-100);">
            <div style="position:relative;aspect-ratio:4/3;">
                <img src="<?= BASE_URL ?>/uploads/gallery/<?= $foto['gambar'] ?>" alt="<?= sanitize($foto['judul']) ?>"
                     style="width:100%;height:100%;object-fit:cover;">
            </div>
            <div style="padding:var(--space-3);">
                <div style="font-weight:600;font-size:var(--font-size-sm);color:var(--gray-800);margin-bottom:4px;"><?= sanitize($foto['judul']) ?></div>
                <div style="font-size:var(--font-size-xs);color:var(--gray-400);margin-bottom:var(--space-2);"><?= getTimeAgo($foto['created_at']) ?></div>
                <a href="<?= BASE_URL ?>/kim-dashboard/galeri/hapus.php?id=<?= $foto['id'] ?>"
                   class="btn btn-admin btn-admin-sm btn-admin-danger w-100"
                   data-confirm="Hapus foto ini?">
                    <iconify-icon icon="mdi:delete" class="iconify"></iconify-icon> Hapus
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
