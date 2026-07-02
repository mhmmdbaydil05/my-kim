<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$db = getDB();
$id = intval($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

if (!$news) {
    setFlash('error', 'Berita tidak ditemukan.');
    header('Location: ' . BASE_URL . '/admin/berita/');
    exit;
}

$categories = $db->query("SELECT * FROM categories ORDER BY nama")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $konten = $_POST['konten'] ?? '';
    $category_id = intval($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'draft';

    if (empty($judul) || empty($konten)) {
        $error = 'Judul dan konten wajib diisi.';
    } else {
        $slug = $news['slug'];
        if ($judul !== $news['judul']) {
            $slug = createSlug($judul);
            $checkSlug = $db->prepare("SELECT id FROM news WHERE slug = ? AND id != ?");
            $checkSlug->execute([$slug, $id]);
            if ($checkSlug->fetch()) {
                $slug .= '-' . time();
            }
        }

        $thumbnail = $news['thumbnail'];
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['size'] > 0) {
            $uploaded = uploadFile($_FILES['thumbnail'], UPLOAD_NEWS);
            if ($uploaded) {
                if ($thumbnail) deleteFile($thumbnail, UPLOAD_NEWS);
                $thumbnail = $uploaded;
            }
        }

        $stmt = $db->prepare("UPDATE news SET judul=?, slug=?, konten=?, thumbnail=?, category_id=?, status=? WHERE id=?");
        $stmt->execute([$judul, $slug, $konten, $thumbnail, $category_id ?: null, $status, $id]);

        setFlash('success', 'Berita berhasil diperbarui!');
        header('Location: ' . BASE_URL . '/admin/berita/');
        exit;
    }
}

$pageTitle = 'Edit Berita';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>/admin/berita/" style="color:var(--gray-500);font-size:var(--font-size-sm);">
        <iconify-icon icon="mdi:arrow-left" class="iconify"></iconify-icon> Kembali ke daftar berita
    </a>
</div>

<div style="background:var(--surface-card);border-radius:var(--radius-lg);padding:var(--space-8);border:1px solid var(--gray-100);">
    <?php if ($error): ?>
        <div class="form-error">
            <iconify-icon icon="mdi:alert-circle" class="iconify"></iconify-icon>
            <?= sanitize($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Berita <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="judul" name="judul" value="<?= sanitize($news['judul']) ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $news['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= sanitize($cat['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="draft" <?= $news['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $news['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="thumbnail" class="form-label">Thumbnail</label>
            <?php if ($news['thumbnail']): ?>
                <div class="mb-2">
                    <img src="<?= BASE_URL ?>/uploads/news/<?= $news['thumbnail'] ?>" alt="" style="max-height:150px;border-radius:var(--radius-md);" id="thumbnailPreview">
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*" data-preview="thumbnailPreview">
            <?php if (!$news['thumbnail']): ?>
                <img id="thumbnailPreview" src="" alt="Preview" style="display:none;max-height:200px;margin-top:var(--space-3);border-radius:var(--radius-md);">
            <?php endif; ?>
        </div>

        <div class="mb-4">
            <label for="konten" class="form-label">Konten Berita <span class="text-danger">*</span></label>
            <textarea class="form-control" id="konten" name="konten" rows="15" required><?= $news['konten'] ?></textarea>
            <small class="text-muted">Tip: Anda bisa menggunakan tag HTML untuk formatting.</small>
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-admin btn-admin-primary">
                <iconify-icon icon="mdi:content-save" class="iconify"></iconify-icon>
                Update Berita
            </button>
            <a href="<?= BASE_URL ?>/admin/berita/" class="btn btn-admin" style="background:var(--gray-100);color:var(--gray-700);">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
