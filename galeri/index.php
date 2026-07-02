<?php
$pageTitle = 'Galeri';
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$gallery = $db->query("SELECT g.*, u.nama_lengkap as author_name FROM gallery g LEFT JOIN users u ON g.author_id = u.id ORDER BY g.created_at DESC")->fetchAll();
?>

<div class="page-header">
    <div class="container">
        <div class="page-header-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Beranda</a></li>
                    <li class="breadcrumb-item active">Galeri</li>
                </ol>
            </nav>
            <h1 class="page-header-title">Galeri Foto</h1>
            <p class="page-header-desc">Dokumentasi kegiatan dan momen terbaik dari komunitas informasi masyarakat.</p>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <?php if (!empty($gallery)): ?>
        <div class="gallery-grid">
            <?php foreach ($gallery as $photo): ?>
            <div class="gallery-item animate-on-scroll" data-lightbox="<?= BASE_URL ?>/uploads/gallery/<?= $photo['gambar'] ?>">
                <img src="<?= BASE_URL ?>/uploads/gallery/<?= $photo['gambar'] ?>" alt="<?= sanitize($photo['judul']) ?>" loading="lazy">
                <div class="gallery-overlay">
                    <div>
                        <div class="gallery-overlay-text"><?= sanitize($photo['judul']) ?></div>
                        <div style="font-size:var(--font-size-xs);color:var(--primary-200);margin-top:4px;">
                            <?= sanitize($photo['deskripsi'] ?? '') ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <iconify-icon icon="mdi:image-multiple-outline" style="font-size:4rem;color:var(--gray-300);"></iconify-icon>
            <p class="text-muted mt-3">Belum ada foto di galeri.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
