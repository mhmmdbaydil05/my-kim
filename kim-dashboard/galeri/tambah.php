<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireKim();

$db    = getDB();
$uid   = $_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul    = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (empty($judul)) {
        $error = 'Judul foto wajib diisi.';
    } elseif (!isset($_FILES['gambar']) || $_FILES['gambar']['size'] === 0) {
        $error = 'Foto wajib dipilih.';
    } else {
        $filename = uploadFile($_FILES['gambar'], UPLOAD_GALLERY);
        if (!$filename) {
            $error = 'Gagal mengupload foto. Pastikan format jpg/png/webp dan ukuran < 5MB.';
        } else {
            $stmt = $db->prepare("INSERT INTO gallery (judul, deskripsi, gambar, author_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$judul, $deskripsi, $filename, $uid]);

            setFlash('success', 'Foto berhasil diupload!');
            header('Location: ' . BASE_URL . '/kim-dashboard/galeri/');
            exit;
        }
    }
}

$pageTitle = 'Upload Foto Galeri';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>/kim-dashboard/galeri/" style="color:var(--gray-500);font-size:var(--font-size-sm);">
        <iconify-icon icon="mdi:arrow-left" class="iconify"></iconify-icon> Kembali ke galeri
    </a>
</div>

<div style="background:var(--surface-card);border-radius:var(--radius-lg);padding:var(--space-8);border:1px solid var(--gray-100);max-width:600px;">
    <?php if ($error): ?>
        <div class="form-error">
            <iconify-icon icon="mdi:alert-circle" class="iconify"></iconify-icon>
            <?= sanitize($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Foto <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="judul" name="judul" placeholder="Judul/keterangan foto" value="<?= sanitize($_POST['judul'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi singkat (opsional)"><?= sanitize($_POST['deskripsi'] ?? '') ?></textarea>
        </div>

        <div class="mb-4">
            <label for="gambar" class="form-label">Foto <span class="text-danger">*</span></label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" data-preview="previewGambar" required>
            <img id="previewGambar" src="" alt="Preview" style="display:none;max-height:250px;margin-top:var(--space-3);border-radius:var(--radius-md);width:100%;object-fit:cover;">
        </div>

        <div class="d-flex gap-3">
            <button type="submit" class="btn btn-admin btn-admin-success">
                <iconify-icon icon="mdi:upload" class="iconify"></iconify-icon> Upload Foto
            </button>
            <a href="<?= BASE_URL ?>/kim-dashboard/galeri/" class="btn btn-admin" style="background:var(--gray-100);color:var(--gray-700);">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
