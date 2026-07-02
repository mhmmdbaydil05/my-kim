<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');

    if (empty($nama)) {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $slug = createSlug($nama);
        $db = getDB();

        $check = $db->prepare("SELECT id FROM categories WHERE slug = ?");
        $check->execute([$slug]);
        if ($check->fetch()) {
            $error = 'Kategori dengan nama serupa sudah ada.';
        } else {
            $stmt = $db->prepare("INSERT INTO categories (nama, slug) VALUES (?, ?)");
            $stmt->execute([$nama, $slug]);

            setFlash('success', 'Kategori berhasil ditambahkan!');
            header('Location: ' . BASE_URL . '/admin/kategori/');
            exit;
        }
    }
}

$pageTitle = 'Tambah Kategori';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>/admin/kategori/" style="color:var(--gray-500);font-size:var(--font-size-sm);">
        <iconify-icon icon="mdi:arrow-left" class="iconify"></iconify-icon> Kembali ke kategori
    </a>
</div>

<div style="background:var(--surface-card);border-radius:var(--radius-lg);padding:var(--space-8);border:1px solid var(--gray-100);max-width:500px;">
    <?php if ($error): ?>
        <div class="form-error">
            <iconify-icon icon="mdi:alert-circle" class="iconify"></iconify-icon>
            <?= sanitize($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label for="nama" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Kesehatan" value="<?= sanitize($_POST['nama'] ?? '') ?>" required>
        </div>
        <button type="submit" class="btn btn-admin btn-admin-primary">
            <iconify-icon icon="mdi:content-save" class="iconify"></iconify-icon>
            Simpan Kategori
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
