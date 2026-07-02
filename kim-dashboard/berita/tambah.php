<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireKim();

$db  = getDB();
$uid = $_SESSION['user_id'];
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
        $slug = createSlug($judul);
        $checkSlug = $db->prepare("SELECT id FROM news WHERE slug = ?");
        $checkSlug->execute([$slug]);
        if ($checkSlug->fetch()) {
            $slug .= '-' . time();
        }

        $thumbnail = null;
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['size'] > 0) {
            $thumbnail = uploadFile($_FILES['thumbnail'], UPLOAD_NEWS);
            if (!$thumbnail) {
                $error = 'Gagal mengupload thumbnail. Pastikan format jpg/png/webp dan ukuran < 5MB.';
            }
        }

        if (!$error) {
            $stmt = $db->prepare("INSERT INTO news (judul, slug, konten, thumbnail, category_id, author_id, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$judul, $slug, $konten, $thumbnail, $category_id ?: null, $uid, $status]);

            setFlash('success', 'Berita berhasil ditambahkan!');
            header('Location: ' . BASE_URL . '/kim-dashboard/berita/');
            exit;
        }
    }
}

$pageTitle = 'Tambah Berita';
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
            <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul berita" value="<?= sanitize($_POST['judul'] ?? '') ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= sanitize($cat['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="draft">Draft</option>
                    <option value="published" <?= ($_POST['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="thumbnail" class="form-label">Thumbnail</label>
            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*" data-preview="thumbnailPreview">
            <img id="thumbnailPreview" src="" alt="Preview" style="display:none;max-height:200px;margin-top:var(--space-3);border-radius:var(--radius-md);">
        </div>

        <div class="mb-4">
            <label for="konten" class="form-label">Konten Berita <span class="text-danger">*</span></label>
            <textarea class="form-control" id="konten" name="konten" rows="15" placeholder="Tulis konten berita di sini... (mendukung HTML)" required><?= $_POST['konten'] ?? '' ?></textarea>
            <small class="text-muted">Tip: Anda bisa menggunakan tag HTML untuk formatting (misal: &lt;p&gt;, &lt;strong&gt;, &lt;h2&gt;, dll.)</small>
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-admin btn-admin-primary">
                <iconify-icon icon="mdi:content-save" class="iconify"></iconify-icon>
                Simpan Berita
            </button>
            <a href="<?= BASE_URL ?>/kim-dashboard/berita/" class="btn btn-admin" style="background:var(--gray-100);color:var(--gray-700);">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
