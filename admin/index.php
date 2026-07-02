<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';

$db = getDB();

$totalNews = $db->query("SELECT COUNT(*) FROM news")->fetchColumn();
$totalPublished = $db->query("SELECT COUNT(*) FROM news WHERE status='published'")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalGallery = $db->query("SELECT COUNT(*) FROM gallery")->fetchColumn();

$recentNews = $db->query("
    SELECT n.*, c.nama as category_name, u.nama_lengkap as author_name
    FROM news n
    LEFT JOIN categories c ON n.category_id = c.id
    LEFT JOIN users u ON n.author_id = u.id
    ORDER BY n.created_at DESC LIMIT 5
")->fetchAll();

$recentUsers = $db->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

$pendingKIM = $db->query("SELECT COUNT(*) FROM users WHERE role = 'kim' AND (status = 'pending' OR status IS NULL)")->fetchColumn();
?>

<!-- Pending KIM Alert -->
<?php if ($pendingKIM > 0): ?>
<div style="background:linear-gradient(135deg,#fffbeb,#fef3c7);border:1px solid #fcd34d;border-radius:var(--radius-md);padding:var(--space-4) var(--space-5);margin-bottom:var(--space-4);display:flex;align-items:center;justify-content:space-between;gap:var(--space-4);">
    <div style="display:flex;align-items:center;gap:var(--space-3);">
        <iconify-icon icon="mdi:clock-alert" style="font-size:1.5rem;color:#d97706;"></iconify-icon>
        <div>
            <div style="font-weight:700;color:#92400e;">Ada <?= $pendingKIM ?> pendaftaran KIM menunggu persetujuan</div>
            <div style="font-size:var(--font-size-sm);color:#b45309;">Segera tinjau dan setujui atau tolak pendaftaran tersebut.</div>
        </div>
    </div>
    <a href="<?= BASE_URL ?>/admin/users/?filter=pending" class="btn btn-admin btn-admin-warning" style="white-space:nowrap;">
        <iconify-icon icon="mdi:eye" class="iconify"></iconify-icon> Tinjau Sekarang
    </a>
</div>
<?php endif; ?>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="admin-stat-card stat-blue">
            <div class="admin-stat-icon">
                <iconify-icon icon="mdi:newspaper"></iconify-icon>
            </div>
            <div class="admin-stat-value"><?= $totalNews ?></div>
            <div class="admin-stat-label">Total Berita</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="admin-stat-card stat-green">
            <div class="admin-stat-icon">
                <iconify-icon icon="mdi:check-circle"></iconify-icon>
            </div>
            <div class="admin-stat-value"><?= $totalPublished ?></div>
            <div class="admin-stat-label">Berita Published</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="admin-stat-card stat-orange">
            <div class="admin-stat-icon">
                <iconify-icon icon="mdi:account-group"></iconify-icon>
            </div>
            <div class="admin-stat-value"><?= $totalUsers ?></div>
            <div class="admin-stat-label">Total Pengguna</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="admin-stat-card" style="background:linear-gradient(135deg,#fffbeb,#fef9c3);border:1px solid #fcd34d;">
            <div class="admin-stat-icon" style="background:rgba(217,119,6,.12);">
                <iconify-icon icon="mdi:clock-outline" style="color:#d97706;"></iconify-icon>
            </div>
            <div class="admin-stat-value" style="color:#d97706;"><?= $pendingKIM ?></div>
            <div class="admin-stat-label">Pending KIM</div>
        </div>
    </div>

</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <a href="<?= BASE_URL ?>/admin/berita/tambah.php" class="btn btn-admin btn-admin-primary w-100 py-3" style="font-size:var(--font-size-base);">
            <iconify-icon icon="mdi:plus-circle" class="iconify"></iconify-icon>
            Tambah Berita Baru
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?= BASE_URL ?>/admin/galeri/tambah.php" class="btn btn-admin btn-admin-success w-100 py-3" style="font-size:var(--font-size-base);">
            <iconify-icon icon="mdi:image-plus" class="iconify"></iconify-icon>
            Upload Foto Galeri
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?= BASE_URL ?>/admin/kategori/tambah.php" class="btn btn-admin btn-admin-warning w-100 py-3" style="font-size:var(--font-size-base);">
            <iconify-icon icon="mdi:tag-plus" class="iconify"></iconify-icon>
            Tambah Kategori
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Recent News -->
    <div class="col-lg-7">
        <div class="admin-table-card">
            <div class="admin-table-header">
                <h3 class="admin-table-title">Berita Terbaru</h3>
                <a href="<?= BASE_URL ?>/admin/berita/" class="section-link">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentNews as $news): ?>
                        <tr>
                            <td>
                                <div style="font-weight:600;color:var(--gray-800);"><?= truncateText($news['judul'], 50) ?></div>
                                <div style="font-size:var(--font-size-xs);color:var(--gray-400);"><?= sanitize($news['category_name'] ?? '-') ?></div>
                            </td>
                            <td>
                                <span class="badge-status <?= $news['status'] === 'published' ? 'badge-published' : 'badge-draft' ?>">
                                    <?= $news['status'] === 'published' ? 'Published' : 'Draft' ?>
                                </span>
                            </td>
                            <td style="font-size:var(--font-size-xs);color:var(--gray-500);"><?= getTimeAgo($news['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentNews)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada berita</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="col-lg-5">
        <div class="admin-table-card">
            <div class="admin-table-header">
                <h3 class="admin-table-title">Pengguna Terbaru</h3>
                <a href="<?= BASE_URL ?>/admin/users/" class="section-link">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentUsers as $u): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($u['foto_profil']): ?>
                                        <img src="<?= BASE_URL ?>/uploads/profiles/<?= $u['foto_profil'] ?>" alt="" class="user-avatar-sm">
                                    <?php else: ?>
                                        <div class="user-avatar-sm user-avatar-placeholder"><?= strtoupper(substr($u['nama_lengkap'], 0, 1)) ?></div>
                                    <?php endif; ?>
                                    <div>
                                        <div style="font-weight:600;font-size:var(--font-size-sm);"><?= sanitize($u['nama_lengkap']) ?></div>
                                        <div style="font-size:var(--font-size-xs);color:var(--gray-400);"><?= sanitize($u['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-status <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
