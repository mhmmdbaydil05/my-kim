<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireKim();

$db  = getDB();
$uid = $_SESSION['user_id'];

$beritaList = $db->prepare("
    SELECT n.*, c.nama as category_name
    FROM news n
    LEFT JOIN categories c ON n.category_id = c.id
    WHERE n.author_id = ?
    ORDER BY n.created_at DESC
");
$beritaList->execute([$uid]);
$beritaList = $beritaList->fetchAll();

$pageTitle = 'Berita Saya';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="admin-table-card">
    <div class="admin-table-header">
        <h3 class="admin-table-title">Berita Saya (<?= count($beritaList) ?>)</h3>
        <a href="<?= BASE_URL ?>/kim-dashboard/berita/tambah.php" class="btn btn-admin btn-admin-primary btn-admin-sm">
            <iconify-icon icon="mdi:plus" class="iconify"></iconify-icon> Tambah Berita
        </a>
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
                <?php foreach ($beritaList as $b): ?>
                <tr>
                    <td style="font-weight:600;max-width:300px;"><?= sanitize($b['judul']) ?></td>
                    <td style="font-size:var(--font-size-xs);color:var(--gray-500);"><?= sanitize($b['category_name'] ?? '-') ?></td>
                    <td>
                        <span class="badge-status <?= $b['status'] === 'published' ? 'badge-published' : 'badge-draft' ?>">
                            <?= $b['status'] === 'published' ? 'Published' : 'Draft' ?>
                        </span>
                    </td>
                    <td style="font-size:var(--font-size-xs);color:var(--gray-500);"><?= formatDate($b['created_at']) ?></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/kim-dashboard/berita/edit.php?id=<?= $b['id'] ?>" class="btn btn-admin btn-admin-sm btn-admin-primary">
                                <iconify-icon icon="mdi:pencil" class="iconify"></iconify-icon>
                            </a>
                            <a href="<?= BASE_URL ?>/kim-dashboard/berita/hapus.php?id=<?= $b['id'] ?>" class="btn btn-admin btn-admin-sm btn-admin-danger" data-confirm="Hapus berita ini?">
                                <iconify-icon icon="mdi:delete" class="iconify"></iconify-icon>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($beritaList)): ?>
                <tr><td colspan="5" class="text-center text-muted py-5">
                    <iconify-icon icon="mdi:newspaper-variant-outline" style="font-size:3rem;color:var(--gray-300);display:block;margin-bottom:var(--space-2);"></iconify-icon>
                    Belum ada berita. <a href="<?= BASE_URL ?>/kim-dashboard/berita/tambah.php">Tambah sekarang →</a>
                </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
