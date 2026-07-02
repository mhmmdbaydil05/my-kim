<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireKim();

$db  = getDB();
$uid = $_SESSION['user_id'];
$id  = intval($_GET['id'] ?? 0);

// Pastikan berita milik sendiri
$berita = $db->prepare("SELECT * FROM news WHERE id = ? AND author_id = ?");
$berita->execute([$id, $uid]);
$berita = $berita->fetch();

if (!$berita) {
    setFlash('error', 'Berita tidak ditemukan atau bukan milik Anda.');
    header('Location: ' . BASE_URL . '/kim-dashboard/berita/');
    exit;
}

$categories = $db->query("SELECT * FROM categories ORDER BY nama")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul       = trim($_POST['judul'] ?? '');
    $konten      = $_POST['konten'] ?? '';
    $category_id = intval($_POST['category_id'] ?? 0);
    $status      = in_array($_POST['status'] ?? '', ['draft', 'published']) ? $_POST['status'] : 'draft';

    if (empty($judul) || empty($konten)) {
        $error = 'Judul dan konten wajib diisi.';
    } else {
        // Handle thumbnail
        $thumbnail = $berita['thumbnail'];
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['size'] > 0) {
            $newThumb = uploadFile($_FILES['thumbnail'], UPLOAD_NEWS);
            if ($newThumb) {
                if ($thumbnail) deleteFile($thumbnail, UPLOAD_NEWS);
                $thumbnail = $newThumb;
            } else {
                $error = 'Gagal mengupload thumbnail.';
            }
        }

        // Handle hapus thumbnail
        if (isset($_POST['remove_thumbnail']) && $_POST['remove_thumbnail'] === '1') {
            if ($thumbnail) deleteFile($thumbnail, UPLOAD_NEWS);
            $thumbnail = null;
        }

        if (!$error) {
            $stmt = $db->prepare("UPDATE news SET judul = ?, konten = ?, thumbnail = ?, category_id = ?, status = ?, updated_at = NOW() WHERE id = ? AND author_id = ?");
            $stmt->execute([$judul, $konten, $thumbnail, $category_id ?: null, $status, $id, $uid]);

            setFlash('success', 'Berita berhasil diperbarui!');
            header('Location: ' . BASE_URL . '/kim-dashboard/berita/');
            exit;
        }
    }
}

$pageTitle = 'Edit Berita';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>/kim-dashboard/berita/" style="color:var(--gray-500);font-size:var(--font-size-sm);">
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
            <input type="text" class="form-control" id="judul" name="judul" value="<?= sanitize($_POST['judul'] ?? $berita['judul']) ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($_POST['category_id'] ?? $berita['category_id']) == $cat['id'] ? 'selected' : '' ?>>
                            <?= sanitize($cat['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="draft" <?= ($_POST['status'] ?? $berita['status']) === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= ($_POST['status'] ?? $berita['status']) === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Thumbnail</label>
            <?php if ($berita['thumbnail']): ?>
                <div class="mb-2">
                    <img src="<?= BASE_URL ?>/uploads/news/<?= $berita['thumbnail'] ?>" style="max-height:150px;border-radius:var(--radius-md);">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="remove_thumbnail" value="1" id="removeThumbnail">
                        <label class="form-check-label text-danger" for="removeThumbnail">Hapus thumbnail</label>
                    </div>
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" name="thumbnail" accept="image/*" data-preview="thumbnailPreview">
            <img id="thumbnailPreview" src="" alt="Preview" style="display:none;max-height:150px;margin-top:var(--space-2);border-radius:var(--radius-md);">
        </div>

        <div class="mb-4">
            <label for="konten" class="form-label">Konten Berita <span class="text-danger">*</span></label>
            <textarea class="form-control" id="konten" name="konten" rows="15" required><?= $_POST['konten'] ?? $berita['konten'] ?></textarea>
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-admin btn-admin-primary">
                <iconify-icon icon="mdi:content-save" class="iconify"></iconify-icon> Simpan Perubahan
            </button>
            <a href="<?= BASE_URL ?>/kim-dashboard/berita/" class="btn btn-admin" style="background:var(--gray-100);color:var(--gray-700);">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
