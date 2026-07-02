<?php
$pageTitle = 'Kelola Galeri';
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$gallery = $db->query("SELECT g.*, u.nama_lengkap as author_name FROM gallery g LEFT JOIN users u ON g.author_id = u.id ORDER BY g.created_at DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div></div>
    <a href="<?= BASE_URL ?>/admin/galeri/tambah.php" class="btn btn-admin btn-admin-primary">
        <iconify-icon icon="mdi:image-plus" class="iconify"></iconify-icon>
        Upload Foto
    </a>
</div>

<?php if (!empty($gallery)): ?>
<div class="row g-4">
    <?php foreach ($gallery as $photo): ?>
    <div class="col-md-4 col-lg-3">
        <div style="background:var(--surface-card);border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--gray-100);">
            <div style="height:200px;overflow:hidden;">
                <img src="<?= BASE_URL ?>/uploads/gallery/<?= $photo['gambar'] ?>" alt="<?= sanitize($photo['judul']) ?>" style="width:100%;height:100%;object-fit:cover;">
            </div>
            <div style="padding:var(--space-4);">
                <div style="font-weight:600;font-size:var(--font-size-sm);margin-bottom:var(--space-1);"><?= sanitize($photo['judul']) ?></div>
                <div style="font-size:var(--font-size-xs);color:var(--gray-400);margin-bottom:var(--space-3);"><?= getTimeAgo($photo['created_at']) ?></div>
                <a href="<?= BASE_URL ?>/admin/galeri/hapus.php?id=<?= $photo['id'] ?>" class="btn btn-admin btn-admin-sm btn-admin-danger" data-confirm="Hapus foto ini?">
                    <iconify-icon icon="mdi:delete" class="iconify"></iconify-icon> Hapus
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="text-center py-5" style="background:var(--surface-card);border-radius:var(--radius-lg);border:1px solid var(--gray-100);">
    <iconify-icon icon="mdi:image-multiple-outline" style="font-size:4rem;color:var(--gray-300);"></iconify-icon>
    <p class="text-muted mt-3">Belum ada foto di galeri.</p>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
