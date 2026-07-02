<?php
$pageTitle = 'Berita';
require_once __DIR__ . '/../includes/header.php';

$db = getDB();

// Get categories
$categories = $db->query("SELECT * FROM categories ORDER BY nama")->fetchAll();

// Filters
$kategoriSlug = $_GET['kategori'] ?? '';
$search = $_GET['search'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 9;

// Build query
$where = "WHERE n.status = 'published'";
$params = [];

if ($kategoriSlug) {
    $where .= " AND c.slug = ?";
    $params[] = $kategoriSlug;
}

if ($search) {
    $where .= " AND (n.judul LIKE ? OR n.konten LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Count total
$countStmt = $db->prepare("SELECT COUNT(*) FROM news n LEFT JOIN categories c ON n.category_id = c.id $where");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

$pagination = getPagination($total, $page, $perPage);

// Get news
$stmt = $db->prepare("
    SELECT n.*, c.nama as category_name, c.slug as category_slug, u.nama_lengkap as author_name, u.foto_profil as author_photo
    FROM news n
    LEFT JOIN categories c ON n.category_id = c.id
    LEFT JOIN users u ON n.author_id = u.id
    $where
    ORDER BY n.created_at DESC
    LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}
");
$stmt->execute($params);
$newsList = $stmt->fetchAll();
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="page-header-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Beranda</a></li>
                    <li class="breadcrumb-item active">Berita</li>
                </ol>
            </nav>
            <h1 class="page-header-title">Kabar Terkini</h1>
            <p class="page-header-desc">Informasi terkini tentang kebijakan, inovasi, dan perkembangan di seluruh Indonesia.</p>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <!-- Filters -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div class="category-pills">
                <a href="<?= BASE_URL ?>/berita/" class="category-pill <?= !$kategoriSlug ? 'active' : '' ?>">Semua</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= BASE_URL ?>/berita/?kategori=<?= $cat['slug'] ?>" 
                       class="category-pill <?= $kategoriSlug === $cat['slug'] ? 'active' : '' ?>">
                        <?= sanitize($cat['nama']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="search-bar">
                <form method="GET" action="<?= BASE_URL ?>/berita/">
                    <?php if ($kategoriSlug): ?>
                        <input type="hidden" name="kategori" value="<?= sanitize($kategoriSlug) ?>">
                    <?php endif; ?>
                    <iconify-icon icon="mdi:magnify" class="search-icon"></iconify-icon>
                    <input type="text" name="search" class="form-control" placeholder="Cari berita..." value="<?= sanitize($search) ?>">
                </form>
            </div>
        </div>

        <?php if ($search): ?>
            <p class="text-muted mb-4">Hasil pencarian untuk "<strong><?= sanitize($search) ?></strong>" — <?= $total ?> berita ditemukan</p>
        <?php endif; ?>

        <!-- News Grid -->
        <?php if (!empty($newsList)): ?>
        <div class="row g-4">
            <?php foreach ($newsList as $news): ?>
            <div class="col-md-6 col-lg-4 animate-on-scroll">
                <a href="<?= BASE_URL ?>/berita/detail.php?slug=<?= $news['slug'] ?>" class="text-decoration-none">
                    <div class="news-card">
                        <div class="news-card-img">
                            <?php if ($news['thumbnail']): ?>
                                <img src="<?= BASE_URL ?>/uploads/news/<?= $news['thumbnail'] ?>" alt="<?= sanitize($news['judul']) ?>">
                            <?php else: ?>
                                <div class="news-img-placeholder">
                                    <iconify-icon icon="mdi:newspaper-variant-outline"></iconify-icon>
                                </div>
                            <?php endif; ?>
                            <span class="news-card-category"><?= sanitize($news['category_name'] ?? 'Umum') ?></span>
                        </div>
                        <div class="news-card-body">
                            <h3 class="news-card-title"><?= sanitize($news['judul']) ?></h3>
                            <p class="news-card-excerpt"><?= truncateText($news['konten'], 120) ?></p>
                            <div class="news-card-meta">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <?php if (!empty($news['author_photo'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/profiles/<?= $news['author_photo'] ?>"
                                             alt="<?= sanitize($news['author_name']) ?>"
                                             style="width:28px;height:28px;border-radius:50%;object-fit:cover;border:2px solid var(--primary-100);flex-shrink:0;">
                                    <?php else: ?>
                                        <div style="width:28px;height:28px;border-radius:50%;background:var(--primary-500);color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <?= strtoupper(substr($news['author_name'] ?? 'A', 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <span class="news-card-author"><?= sanitize($news['author_name']) ?></span>
                                </div>
                                <span><?= getTimeAgo($news['created_at']) ?></span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
        <div class="pagination-wrapper">
            <nav>
                <ul class="pagination">
                    <?php if ($pagination['current_page'] > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] - 1])) ?>">
                                <iconify-icon icon="mdi:chevron-left"></iconify-icon>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
                        <li class="page-item <?= $p === $pagination['current_page'] ? 'active' : '' ?>">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] + 1])) ?>">
                                <iconify-icon icon="mdi:chevron-right"></iconify-icon>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <div class="text-center py-5">
            <iconify-icon icon="mdi:newspaper-variant-outline" style="font-size:4rem;color:var(--gray-300);"></iconify-icon>
            <p class="text-muted mt-3">Belum ada berita yang ditemukan.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
