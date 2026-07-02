<?php
$pageTitle = 'Beranda';
$pageDesc = 'Portal Berita dan Informasi Komunitas Informasi Masyarakat Indonesia';
require_once __DIR__ . '/includes/header.php';

$db = getDB();

// Get stats
$totalNews = $db->query("SELECT COUNT(*) FROM news WHERE status='published'")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalCategories = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalGallery = $db->query("SELECT COUNT(*) FROM gallery")->fetchColumn();

// Get latest news
$latestNews = $db->query("
    SELECT n.*, c.nama as category_name, c.slug as category_slug, u.nama_lengkap as author_name, u.foto_profil as author_photo
    FROM news n
    LEFT JOIN categories c ON n.category_id = c.id
    LEFT JOIN users u ON n.author_id = u.id
    WHERE n.status = 'published'
    ORDER BY n.created_at DESC
    LIMIT 7
")->fetchAll();

// Get latest gallery
$latestGallery = $db->query("SELECT * FROM gallery ORDER BY created_at DESC LIMIT 4")->fetchAll();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge">
                        <iconify-icon icon="mdi:shield-check" class="iconify"></iconify-icon>
                        Platform Informasi Terpercaya
                    </div>
                    <h1 class="hero-title">
                        Komunitas <span class="highlight">Informasi</span> Masyarakat Indonesia
                    </h1>
                    <p class="hero-desc">
                        Platform digital yang menghubungkan masyarakat dengan informasi terkini tentang kebijakan, inovasi, dan perkembangan digitalisasi di seluruh Indonesia.
                    </p>
                    <div class="hero-actions">
                        <a href="<?= BASE_URL ?>/berita/" class="btn btn-hero-primary">
                            <iconify-icon icon="mdi:newspaper" class="iconify"></iconify-icon>
                            Baca Berita
                        </a>
                        <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-hero-secondary">
                            <iconify-icon icon="mdi:account-plus" class="iconify"></iconify-icon>
                            Bergabung Sekarang
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1 d-none d-lg-block">
                <div class="hero-image-container">
                    <div class="hero-stats-floating">
                        <div class="hero-stat-item">
                            <div class="hero-stat-number" data-counter="<?= $totalNews ?>"><?= $totalNews ?></div>
                            <div class="hero-stat-label">Berita</div>
                        </div>
                        <div class="hero-stat-item">
                            <div class="hero-stat-number" data-counter="<?= $totalUsers ?>"><?= $totalUsers ?></div>
                            <div class="hero-stat-label">Anggota</div>
                        </div>
                        <div class="hero-stat-item">
                            <div class="hero-stat-number" data-counter="<?= $totalCategories ?>"><?= $totalCategories ?></div>
                            <div class="hero-stat-label">Kategori</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-counter="<?= $totalNews ?>">0</div>
                    <div class="stat-label">Total Berita</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-counter="<?= $totalUsers ?>">0</div>
                    <div class="stat-label">Total Anggota</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-counter="<?= $totalCategories ?>">0</div>
                    <div class="stat-label">Kategori</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-counter="<?= $totalGallery ?>">0</div>
                    <div class="stat-label">Foto Galeri</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section class="section">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-end">
            <div>
                <div class="section-label"><span class="dot"></span> Berita Terkini</div>
                <h2 class="section-title">Informasi Terbaru</h2>
                <p class="section-desc">Informasi terkini tentang kebijakan, inovasi, dan perkembangan digitalisasi di seluruh Indonesia.</p>
            </div>
            <a href="<?= BASE_URL ?>/berita/" class="section-link d-none d-md-flex">
                Lihat Semua <iconify-icon icon="mdi:arrow-right" class="iconify"></iconify-icon>
            </a>
        </div>

        <?php if (!empty($latestNews)): ?>
        <div class="row g-4">
            <!-- Featured (first news) -->
            <?php $featured = $latestNews[0]; ?>
            <div class="col-lg-6 animate-on-scroll">
                <a href="<?= BASE_URL ?>/berita/detail.php?slug=<?= $featured['slug'] ?>" class="text-decoration-none">
                    <div class="news-card-featured">
                        <?php if ($featured['thumbnail']): ?>
                            <img src="<?= BASE_URL ?>/uploads/news/<?= $featured['thumbnail'] ?>" alt="<?= sanitize($featured['judul']) ?>">
                        <?php else: ?>
                            <div style="position:absolute;inset:0;background:linear-gradient(135deg,var(--primary-700),var(--primary-500));"></div>
                        <?php endif; ?>
                        <div class="overlay"></div>
                        <div class="content">
                            <span class="news-card-category"><?= sanitize($featured['category_name'] ?? 'Umum') ?></span>
                            <h3 class="news-card-title mt-3"><?= sanitize($featured['judul']) ?></h3>
                            <p class="news-card-excerpt"><?= truncateText($featured['konten'], 120) ?></p>
                            <div class="news-card-meta">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <?php if (!empty($featured['author_photo'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/profiles/<?= $featured['author_photo'] ?>"
                                             alt="<?= sanitize($featured['author_name']) ?>"
                                             style="width:28px;height:28px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.4);flex-shrink:0;">
                                    <?php else: ?>
                                        <div style="width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,0.25);color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <?= strtoupper(substr($featured['author_name'] ?? 'A', 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <span class="news-card-author"><?= sanitize($featured['author_name']) ?></span>
                                </div>
                                <span><?= getTimeAgo($featured['created_at']) ?></span>
                            </div>

                        </div>
                    </div>
                </a>
            </div>

            <!-- Other news -->
            <div class="col-lg-6">
                <div class="row g-4">
                    <?php for ($i = 1; $i < min(5, count($latestNews)); $i++): $news = $latestNews[$i]; ?>
                    <div class="col-md-6 animate-on-scroll">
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
                                    <div class="news-card-meta">
                                        <div style="display:flex;align-items:center;gap:8px;">
                                            <?php if (!empty($news['author_photo'])): ?>
                                                <img src="<?= BASE_URL ?>/uploads/profiles/<?= $news['author_photo'] ?>"
                                                     alt="<?= sanitize($news['author_name']) ?>"
                                                     style="width:24px;height:24px;border-radius:50%;object-fit:cover;border:2px solid var(--primary-100);flex-shrink:0;">
                                            <?php else: ?>
                                                <div style="width:24px;height:24px;border-radius:50%;background:var(--primary-500);color:#fff;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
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
                    <?php endfor; ?>
                </div>
            </div>
        </div>

        <!-- Second row -->
        <?php if (count($latestNews) > 5): ?>
        <div class="row g-4 mt-2">
            <?php for ($i = 5; $i < count($latestNews); $i++): $news = $latestNews[$i]; ?>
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
                            <p class="news-card-excerpt"><?= truncateText($news['konten'], 100) ?></p>
                            <div class="news-card-meta">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <?php if (!empty($news['author_photo'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/profiles/<?= $news['author_photo'] ?>"
                                             alt="<?= sanitize($news['author_name']) ?>"
                                             style="width:24px;height:24px;border-radius:50%;object-fit:cover;border:2px solid var(--primary-100);flex-shrink:0;">
                                    <?php else: ?>
                                        <div style="width:24px;height:24px;border-radius:50%;background:var(--primary-500);color:#fff;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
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
            <?php endfor; ?>
        </div>
        <?php endif; ?>

        <div class="text-center mt-5 d-md-none">
            <a href="<?= BASE_URL ?>/berita/" class="section-link">
                Lihat Semua Berita <iconify-icon icon="mdi:arrow-right" class="iconify"></iconify-icon>
            </a>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <iconify-icon icon="mdi:newspaper-variant-outline" style="font-size:4rem;color:var(--gray-300);"></iconify-icon>
            <p class="text-muted mt-3">Belum ada berita. Jalankan <code>setup.php</code> terlebih dahulu.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Gallery Section -->
<?php if (!empty($latestGallery)): ?>
<section class="section" style="background: var(--gray-50);">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-end">
            <div>
                <div class="section-label"><span class="dot"></span> Galeri</div>
                <h2 class="section-title">Foto Kegiatan</h2>
            </div>
            <a href="<?= BASE_URL ?>/galeri/" class="section-link d-none d-md-flex">
                Lihat Semua <iconify-icon icon="mdi:arrow-right" class="iconify"></iconify-icon>
            </a>
        </div>
        <div class="gallery-grid">
            <?php foreach ($latestGallery as $photo): ?>
            <div class="gallery-item animate-on-scroll" data-lightbox="<?= BASE_URL ?>/uploads/gallery/<?= $photo['gambar'] ?>">
                <img src="<?= BASE_URL ?>/uploads/gallery/<?= $photo['gambar'] ?>" alt="<?= sanitize($photo['judul']) ?>">
                <div class="gallery-overlay">
                    <div class="gallery-overlay-text"><?= sanitize($photo['judul']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content animate-on-scroll">
            <h2 class="cta-title">Mari Bergabung dengan Komunitas Informasi Masyarakat</h2>
            <p class="cta-desc">Dapatkan akses ke informasi terkini, pelatihan digital, dan jaringan komunitas di seluruh Indonesia.</p>
            <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-cta">
                <iconify-icon icon="mdi:account-plus" class="iconify"></iconify-icon>
                Daftar Sekarang
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
