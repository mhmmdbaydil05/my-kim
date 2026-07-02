<?php
$pageTitle = 'Kelola Kategori';
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$categories = $db->query("
    SELECT c.*, (SELECT COUNT(*) FROM news WHERE category_id = c.id) as news_count
    FROM categories c ORDER BY c.nama
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div></div>
    <a href="<?= BASE_URL ?>/admin/kategori/tambah.php" class="btn btn-admin btn-admin-primary">
        <iconify-icon icon="mdi:tag-plus" class="iconify"></iconify-icon>
        Tambah Kategori
    </a>
</div>

<div class="admin-table-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Jumlah Berita</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $i => $cat): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td style="font-weight:600;"><?= sanitize($cat['nama']) ?></td>
                    <td><code style="font-size:var(--font-size-xs);"><?= sanitize($cat['slug']) ?></code></td>
                    <td><span class="badge-status badge-user"><?= $cat['news_count'] ?> berita</span></td>
                    <td>
                        <a href="<?= BASE_URL ?>/admin/kategori/hapus.php?id=<?= $cat['id'] ?>" class="btn btn-admin btn-admin-sm btn-admin-danger" data-confirm="Hapus kategori ini? Berita di dalamnya tidak akan terhapus.">
                            <iconify-icon icon="mdi:delete" class="iconify"></iconify-icon>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($categories)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
