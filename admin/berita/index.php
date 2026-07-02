<?php
$pageTitle = 'Kelola Berita';
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$newsList = $db->query("
    SELECT n.*, c.nama as category_name, u.nama_lengkap as author_name
    FROM news n
    LEFT JOIN categories c ON n.category_id = c.id
    LEFT JOIN users u ON n.author_id = u.id
    ORDER BY n.created_at DESC
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div></div>
    <a href="<?= BASE_URL ?>/admin/berita/tambah.php" class="btn btn-admin btn-admin-primary">
        <iconify-icon icon="mdi:plus" class="iconify"></iconify-icon>
        Tambah Berita
    </a>
</div>

<div class="admin-table-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($newsList as $news): ?>
                <tr>
                    <td>
                        <div style="font-weight:600;max-width:250px;" class="text-truncate"><?= sanitize($news['judul']) ?></div>
                    </td>
                    <td><span class="badge-status badge-user"><?= sanitize($news['category_name'] ?? '-') ?></span></td>
                    <td style="font-size:var(--font-size-xs);"><?= sanitize($news['author_name']) ?></td>
                    <td>
                        <span class="badge-status <?= $news['status'] === 'published' ? 'badge-published' : 'badge-draft' ?>">
                            <?= $news['status'] === 'published' ? 'Published' : 'Draft' ?>
                        </span>
                    </td>
                    <td><?= number_format($news['views']) ?></td>
                    <td style="font-size:var(--font-size-xs);color:var(--gray-500);"><?= formatDate($news['created_at']) ?></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="<?= BASE_URL ?>/admin/berita/edit.php?id=<?= $news['id'] ?>" class="btn btn-admin btn-admin-sm btn-admin-warning">
                                <iconify-icon icon="mdi:pencil" class="iconify"></iconify-icon>
                            </a>
                            <a href="<?= BASE_URL ?>/admin/berita/hapus.php?id=<?= $news['id'] ?>" class="btn btn-admin btn-admin-sm btn-admin-danger" data-confirm="Hapus berita ini?">
                                <iconify-icon icon="mdi:delete" class="iconify"></iconify-icon>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($newsList)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada berita</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
