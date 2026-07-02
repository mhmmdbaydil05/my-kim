<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (empty($judul)) {
        $error = 'Judul wajib diisi.';
    } elseif (!isset($_FILES['gambar']) || $_FILES['gambar']['size'] === 0) {
        $error = 'File gambar wajib dipilih.';
    } else {
        $filename = uploadFile($_FILES['gambar'], UPLOAD_GALLERY);
        if ($filename) {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO gallery (judul, deskripsi, gambar, author_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$judul, $deskripsi, $filename, $_SESSION['user_id']]);

            setFlash('success', 'Foto berhasil diupload!');
            header('Location: ' . BASE_URL . '/admin/galeri/');
            exit;
        } else {
            $error = 'Gagal mengupload gambar. Pastikan format JPG/PNG dan ukuran max 5MB.';
        }
    }
}

$pageTitle = 'Upload Foto';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>/admin/galeri/" style="color:var(--gray-500);font-size:var(--font-size-sm);">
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
            <input type="text" class="form-control" id="judul" name="judul" placeholder="Judul foto" value="<?= sanitize($_POST['judul'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi foto (opsional)"><?= sanitize($_POST['deskripsi'] ?? '') ?></textarea>
        </div>
        <div class="mb-4">
            <label for="gambar" class="form-label">File Gambar <span class="text-danger">*</span></label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required data-preview="imgPreview">
            <img id="imgPreview" src="" alt="Preview" style="display:none;max-height:200px;margin-top:var(--space-3);border-radius:var(--radius-md);">
        </div>
        <button type="submit" class="btn btn-admin btn-admin-primary">
            <iconify-icon icon="mdi:upload" class="iconify"></iconify-icon>
            Upload Foto
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
