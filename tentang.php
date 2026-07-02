<?php
$pageTitle = 'Tentang';
require_once __DIR__ . '/includes/header.php';

$db = getDB();
$totalNews = $db->query("SELECT COUNT(*) FROM news WHERE status='published'")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalCategories = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalGallery = $db->query("SELECT COUNT(*) FROM gallery")->fetchColumn();
?>

<!-- Hero -->
<div class="page-header" style="padding: var(--space-16) 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="page-header-content">
                    <h1 class="page-header-title" style="font-size: clamp(2rem, 4vw, 3rem);">Tentang KIM Portal</h1>
                    <p class="page-header-desc" style="max-width:500px;">
                        Kami hadir untuk memperkuat peran masyarakat dalam mengelola, menyampaikan, dan menyebarkan informasi secara mandiri dan terpercaya.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-hero-primary">
                            <iconify-icon icon="mdi:account-plus" class="iconify"></iconify-icon>
                            Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1 d-none d-lg-block">
                <div style="display:flex;gap:var(--space-3);flex-wrap:wrap;justify-content:center;">
                    <div style="background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.15);border-radius:var(--radius-lg);padding:var(--space-6);text-align:center;flex:1;min-width:140px;">
                        <div style="font-size:var(--font-size-sm);color:var(--primary-300);margin-bottom:4px;">Terhubung</div>
                        <div style="font-size:var(--font-size-xs);color:var(--primary-400);">Connecting Communities</div>
                    </div>
                    <div style="background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.15);border-radius:var(--radius-lg);padding:var(--space-6);text-align:center;flex:1;min-width:140px;">
                        <div style="font-size:var(--font-size-sm);color:var(--primary-300);margin-bottom:4px;">Terpercaya</div>
                        <div style="font-size:var(--font-size-xs);color:var(--primary-400);">Trusted Information</div>
                    </div>
                    <div style="background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.15);border-radius:var(--radius-lg);padding:var(--space-6);text-align:center;flex:1;min-width:140px;">
                        <div style="font-size:var(--font-size-sm);color:var(--primary-300);margin-bottom:4px;">Terpadu</div>
                        <div style="font-size:var(--font-size-xs);color:var(--primary-400);">Integrated Platform</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Counter Stats -->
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

<!-- About Content -->
<section class="section">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 animate-on-scroll">
                <div style="background:linear-gradient(135deg,var(--primary-100),var(--primary-50));border-radius:var(--radius-xl);padding:var(--space-10);text-align:center;">
                    <iconify-icon icon="mdi:account-group" style="font-size:6rem;color:var(--primary-500);"></iconify-icon>
                    <p style="color:var(--primary-600);font-weight:600;margin-top:var(--space-4);">Komunitas Informasi Masyarakat</p>
                </div>
            </div>
            <div class="col-lg-6 animate-on-scroll">
                <div class="section-label"><span class="dot"></span> Apa Itu KIM?</div>
                <h2 class="section-title mb-4">Komunitas Informasi Masyarakat</h2>
                <p style="color:var(--gray-600);line-height:1.8;margin-bottom:var(--space-4);">
                    KIM adalah Komunitas yang dibentuk oleh masyarakat, dari masyarakat dan untuk masyarakat serta secara mandiri dan kreatif melakukan aktivitas pengelolaan informasi dan pemberdayaan guna memberikan nilai tambah bagi masyarakat itu sendiri.
                </p>
                <p style="color:var(--gray-600);line-height:1.8;">
                    Konsep tersebut merupakan sebuah pengembangan paradigma pola komunikasi di masyarakat: bukan lagi <em>communication to people</em> namun <strong>communication with people</strong>.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Development Cards -->
<section class="section" style="background:var(--gray-50);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Pengembangan & Pemberdayaan</h2>
            <p class="section-desc mx-auto">Program-program utama dalam pengembangan Komunitas Informasi Masyarakat.</p>
        </div>
        <div class="about-cards">
            <div class="about-card animate-on-scroll">
                <iconify-icon icon="mdi:handshake-outline"></iconify-icon>
                <div class="about-card-title">Pengembangan Model Kemitraan</div>
                <div class="about-card-desc">Merancang dan menguji berbagai model kerja sama antara KIM dengan mitra strategis di berbagai daerah.</div>
            </div>
            <div class="about-card animate-on-scroll">
                <iconify-icon icon="mdi:file-document-multiple-outline"></iconify-icon>
                <div class="about-card-title">Penyediaan Bahan Informasi</div>
                <div class="about-card-desc">Penyediaan materi dan sumber informasi seperti artikel, infografis, video edukatif, dan dokumen panduan.</div>
            </div>
            <div class="about-card animate-on-scroll">
                <iconify-icon icon="mdi:school-outline"></iconify-icon>
                <div class="about-card-title">Bimtek, Workshop, Literasi</div>
                <div class="about-card-desc">Pelatihan teknis dan non-teknis melalui Bimbingan Teknis, Workshop, dan program literasi digital.</div>
            </div>
            <div class="about-card animate-on-scroll">
                <iconify-icon icon="mdi:trophy-outline"></iconify-icon>
                <div class="about-card-title">Kompetisi & Apresiasi</div>
                <div class="about-card-desc">Ajang kompetisi dan penghargaan untuk KIM yang aktif, inovatif, dan berdampak positif bagi masyarakat.</div>
            </div>
            <div class="about-card animate-on-scroll">
                <iconify-icon icon="mdi:map-marker-radius-outline"></iconify-icon>
                <div class="about-card-title">Pemetaan Wilayah</div>
                <div class="about-card-desc">Kegiatan identifikasi dan pendataan kelompok KIM di berbagai wilayah untuk pemerataan informasi.</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content animate-on-scroll">
            <h2 class="cta-title">Mari Wujudkan Pemerintahan Digital yang Cerdas</h2>
            <p class="cta-desc">Mulai langkah kecil menuju perubahan besar. Dapatkan akses ke informasi, pelatihan, dan jaringan komunitas digital.</p>
            <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-cta">
                <iconify-icon icon="mdi:arrow-right" class="iconify"></iconify-icon>
                Bergabung Sekarang
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
