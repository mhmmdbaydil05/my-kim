<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireKim();

$db = getDB();
$uid = $_SESSION['user_id'];

$totalBerita  = $db->prepare("SELECT COUNT(*) FROM news WHERE author_id = ?");
$totalBerita->execute([$uid]);
$totalBerita  = $totalBerita->fetchColumn();

$totalPublish = $db->prepare("SELECT COUNT(*) FROM news WHERE author_id = ? AND status = 'published'");
$totalPublish->execute([$uid]);
$totalPublish = $totalPublish->fetchColumn();

$totalGaleri  = $db->prepare("SELECT COUNT(*) FROM gallery WHERE author_id = ?");
$totalGaleri->execute([$uid]);
$totalGaleri  = $totalGaleri->fetchColumn();

$recentBerita = $db->prepare("
    SELECT n.*, c.nama as category_name
    FROM news n
    LEFT JOIN categories c ON n.category_id = c.id
    WHERE n.author_id = ?
    ORDER BY n.created_at DESC LIMIT 5
");
$recentBerita->execute([$uid]);
$recentBerita = $recentBerita->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-sm-4">
        <div class="admin-stat-card stat-blue">
            <div class="admin-stat-icon">
                <iconify-icon icon="mdi:newspaper"></iconify-icon>
            </div>
            <div class="admin-stat-value"><?= $totalBerita ?></div>
            <div class="admin-stat-label">Total Berita Saya</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="admin-stat-card stat-green">
            <div class="admin-stat-icon">
                <iconify-icon icon="mdi:check-circle"></iconify-icon>
            </div>
            <div class="admin-stat-value"><?= $totalPublish ?></div>
            <div class="admin-stat-label">Berita Published</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="admin-stat-card stat-purple">
            <div class="admin-stat-icon">
                <iconify-icon icon="mdi:image-multiple"></iconify-icon>
            </div>
            <div class="admin-stat-value"><?= $totalGaleri ?></div>
            <div class="admin-stat-label">Foto Galeri Saya</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <a href="<?= BASE_URL ?>/kim-dashboard/berita/tambah.php" class="btn btn-admin btn-admin-primary w-100 py-3" style="font-size:var(--font-size-base);">
            <iconify-icon icon="mdi:plus-circle" class="iconify"></iconify-icon>
            Tambah Berita Baru
        </a>
    </div>
    <div class="col-md-6">
        <a href="<?= BASE_URL ?>/kim-dashboard/galeri/tambah.php" class="btn btn-admin btn-admin-success w-100 py-3" style="font-size:var(--font-size-base);">
            <iconify-icon icon="mdi:image-plus" class="iconify"></iconify-icon>
            Upload Foto Galeri
        </a>
    </div>
</div>

<!-- Recent Berita -->
<div class="admin-table-card">
    <div class="admin-table-header">
        <h3 class="admin-table-title">Berita Terbaru Saya</h3>
        <a href="<?= BASE_URL ?>/kim-dashboard/berita/" class="section-link">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentBerita as $b): ?>
                <tr>
                    <td style="font-weight:600;color:var(--gray-800);"><?= truncateText($b['judul'], 50) ?></td>
                    <td style="font-size:var(--font-size-xs);color:var(--gray-500);"><?= sanitize($b['category_name'] ?? '-') ?></td>
                    <td>
                        <span class="badge-status <?= $b['status'] === 'published' ? 'badge-published' : 'badge-draft' ?>">
                            <?= $b['status'] === 'published' ? 'Published' : 'Draft' ?>
                        </span>
                    </td>
                    <td style="font-size:var(--font-size-xs);color:var(--gray-500);"><?= getTimeAgo($b['created_at']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/kim-dashboard/berita/edit.php?id=<?= $b['id'] ?>" class="btn btn-admin btn-admin-sm btn-admin-primary">Edit</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($recentBerita)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada berita. <a href="<?= BASE_URL ?>/kim-dashboard/berita/tambah.php">Tambah sekarang →</a></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
