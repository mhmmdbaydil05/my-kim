<?php
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$slug = $_GET['slug'] ?? '';

if (!$slug) {
    header('Location: ' . BASE_URL . '/berita/');
    exit;
}

// Get news
$stmt = $db->prepare("
    SELECT n.*, c.nama as category_name, c.slug as category_slug, u.nama_lengkap as author_name, u.foto_profil as author_photo
    FROM news n
    LEFT JOIN categories c ON n.category_id = c.id
    LEFT JOIN users u ON n.author_id = u.id
    WHERE n.slug = ? AND n.status = 'published'
");
$stmt->execute([$slug]);
$news = $stmt->fetch();

if (!$news) {
    header('Location: ' . BASE_URL . '/berita/');
    exit;
}

// Increment views
$db->prepare("UPDATE news SET views = views + 1 WHERE id = ?")->execute([$news['id']]);

// Get related news
$relatedStmt = $db->prepare("
    SELECT n.*, c.nama as category_name
    FROM news n
    LEFT JOIN categories c ON n.category_id = c.id
    WHERE n.id != ? AND n.status = 'published' AND n.category_id = ?
    ORDER BY n.created_at DESC
    LIMIT 5
");
$relatedStmt->execute([$news['id'], $news['category_id']]);
$relatedNews = $relatedStmt->fetchAll();

// If not enough related news, get recent news
if (count($relatedNews) < 5) {
    $moreStmt = $db->prepare("
        SELECT n.*, c.nama as category_name
        FROM news n
        LEFT JOIN categories c ON n.category_id = c.id
        WHERE n.id != ? AND n.status = 'published'
        ORDER BY n.created_at DESC
        LIMIT ?
    ");
    $needed = 5 - count($relatedNews);
    $moreStmt->execute([$news['id'], $needed]);
    $relatedNews = array_merge($relatedNews, $moreStmt->fetchAll());
}

$pageTitle = $news['judul'];
?>

<!-- Page Header -->
<div class="page-header" style="padding-bottom: var(--space-8);">
    <div class="container">
        <div class="page-header-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/berita/">Berita</a></li>
                    <li class="breadcrumb-item active"><?= truncateText($news['judul'], 50) ?></li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="section" style="padding-top: var(--space-8);">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article>
                    <span class="category-pill active mb-3 d-inline-block"><?= sanitize($news['category_name'] ?? 'Umum') ?></span>
                    
                    <h1 style="font-size: var(--font-size-3xl); font-weight: 800; color: var(--gray-900); line-height: 1.2; margin-bottom: var(--space-4);">
                        <?= sanitize($news['judul']) ?>
                    </h1>
                    
                    <div class="detail-meta">
                        <div class="detail-meta-item">
                            <iconify-icon icon="mdi:account" class="iconify"></iconify-icon>
                            <?= sanitize($news['author_name']) ?>
                        </div>
                        <div class="detail-meta-item">
                            <iconify-icon icon="mdi:calendar" class="iconify"></iconify-icon>
                            <?= formatDate($news['created_at']) ?>
                        </div>
                        <div class="detail-meta-item">
                            <iconify-icon icon="mdi:eye" class="iconify"></iconify-icon>
                            <?= number_format($news['views']) ?> kali dibaca
                        </div>
                    </div>

                    <?php if ($news['thumbnail']): ?>
                        <img src="<?= BASE_URL ?>/uploads/news/<?= $news['thumbnail'] ?>" 
                             alt="<?= sanitize($news['judul']) ?>" 
                             class="detail-header-img">
                    <?php endif; ?>

                    <div class="detail-content">
                        <?= $news['konten'] ?>
                    </div>

                    <!-- Share -->
                    <div style="margin-top: var(--space-8); padding-top: var(--space-6); border-top: 1px solid var(--gray-200);">
                        <p style="font-weight: 600; color: var(--gray-700); margin-bottom: var(--space-3);">Bagikan berita ini:</p>
                        <div class="d-flex gap-2">
                            <a href="https://wa.me/?text=<?= urlencode($news['judul']) ?>" target="_blank" class="btn btn-sm" style="background:#25D366;color:#fff;border-radius:var(--radius-full);">
                                <iconify-icon icon="mdi:whatsapp" class="iconify"></iconify-icon> WhatsApp
                            </a>
                            <a href="https://www.facebook.com/sharer.php?u=<?= urlencode('http://localhost' . BASE_URL . '/berita/detail.php?slug=' . $news['slug']) ?>" target="_blank" class="btn btn-sm" style="background:#1877F2;color:#fff;border-radius:var(--radius-full);">
                                <iconify-icon icon="mdi:facebook" class="iconify"></iconify-icon> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?text=<?= urlencode($news['judul']) ?>" target="_blank" class="btn btn-sm" style="background:#1DA1F2;color:#fff;border-radius:var(--radius-full);">
                                <iconify-icon icon="mdi:twitter" class="iconify"></iconify-icon> Twitter
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar-card">
                    <h4 class="sidebar-title">Berita Terkait</h4>
                    <?php if (!empty($relatedNews)): ?>
                        <?php foreach ($relatedNews as $related): ?>
                        <a href="<?= BASE_URL ?>/berita/detail.php?slug=<?= $related['slug'] ?>" class="text-decoration-none">
                            <div class="sidebar-news-item">
                                <?php if ($related['thumbnail']): ?>
                                    <img src="<?= BASE_URL ?>/uploads/news/<?= $related['thumbnail'] ?>" alt="" class="sidebar-news-img">
                                <?php else: ?>
                                    <div class="sidebar-news-img" style="background:var(--primary-100);display:flex;align-items:center;justify-content:center;">
                                        <iconify-icon icon="mdi:newspaper" style="color:var(--primary-400);"></iconify-icon>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="sidebar-news-title"><?= sanitize($related['judul']) ?></div>
                                    <div class="sidebar-news-date"><?= getTimeAgo($related['created_at']) ?></div>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted" style="font-size:var(--font-size-sm);">Belum ada berita terkait.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
