<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$db = getDB();
$user = getCurrentUser();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $provinsi = trim($_POST['provinsi'] ?? '');
    $kota = trim($_POST['kota'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');
    $youtube = trim($_POST['youtube'] ?? '');
    $twitter = trim($_POST['twitter'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($nama)) {
        $error = 'Nama lengkap wajib diisi.';
    } elseif ($new_password && strlen($new_password) < 6) {
        $error = 'Password baru minimal 6 karakter.';
    } elseif ($new_password && $new_password !== $confirm_password) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        // Handle foto profil upload
        $fotoProfil = $user['foto_profil'];
        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['size'] > 0) {
            $uploaded = uploadFile($_FILES['foto_profil'], UPLOAD_PROFILES);
            if ($uploaded) {
                // Delete old photo
                if ($fotoProfil) {
                    deleteFile($fotoProfil, UPLOAD_PROFILES);
                }
                $fotoProfil = $uploaded;
            } else {
                $error = 'Gagal mengupload foto. Pastikan format JPG/PNG dan ukuran maksimal 5MB.';
            }
        }

        if (!$error) {
            $sql = "UPDATE users SET nama_lengkap=?, bio=?, no_hp=?, provinsi=?, kota=?, alamat=?, instagram=?, youtube=?, twitter=?, foto_profil=?";
            $params = [$nama, $bio, $no_hp, $provinsi, $kota, $alamat, $instagram, $youtube, $twitter, $fotoProfil];

            if ($new_password) {
                $sql .= ", password=?";
                $params[] = password_hash($new_password, PASSWORD_DEFAULT);
            }

            $sql .= " WHERE id=?";
            $params[] = $user['id'];

            $stmt = $db->prepare($sql);
            $stmt->execute($params);

            $_SESSION['user_name'] = $nama;
            setFlash('success', 'Profil berhasil diperbarui!');
            header('Location: ' . BASE_URL . '/profil/');
            exit;
        }
    }
    // Refresh user data
    $user = getCurrentUser();
}

$pageTitle = 'Edit Profil';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header" style="padding: var(--space-10) 0 var(--space-8);">
    <div class="container">
        <div class="page-header-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/profil/">Profil</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
            <h1 class="page-header-title" style="font-size:var(--font-size-2xl);">Edit Profil</h1>
        </div>
    </div>
</div>

<section class="section" style="padding-top: var(--space-6);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div style="background:var(--surface-card);border-radius:var(--radius-xl);padding:var(--space-8);box-shadow:var(--shadow-md);border:1px solid var(--gray-100);">
                    
                    <?php if ($error): ?>
                        <div class="form-error">
                            <iconify-icon icon="mdi:alert-circle" class="iconify"></iconify-icon>
                            <?= sanitize($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <!-- Foto Profil -->
                        <div class="text-center mb-4">
                            <?php if ($user['foto_profil']): ?>
                                <img src="<?= BASE_URL ?>/uploads/profiles/<?= $user['foto_profil'] ?>" alt="Profil" id="previewImg" class="profile-avatar" style="cursor:pointer;" onclick="document.getElementById('foto_profil').click()">
                            <?php else: ?>
                                <div class="profile-avatar-placeholder-lg" style="cursor:pointer;" onclick="document.getElementById('foto_profil').click()">
                                    <?= strtoupper(substr($user['nama_lengkap'], 0, 1)) ?>
                                </div>
                                <img src="" alt="Preview" id="previewImg" class="profile-avatar" style="display:none;">
                            <?php endif; ?>
                            <div class="mt-2">
                                <input type="file" id="foto_profil" name="foto_profil" accept="image/*" style="display:none;" data-preview="previewImg">
                                <label for="foto_profil" class="btn btn-admin btn-admin-sm btn-admin-primary" style="cursor:pointer;">
                                    <iconify-icon icon="mdi:camera" class="iconify"></iconify-icon> Ganti Foto
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= sanitize($user['nama_lengkap']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio</label>
                            <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Ceritakan tentang diri Anda..."><?= sanitize($user['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="no_hp" class="form-label">Nomor HP</label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= sanitize($user['no_hp'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
                                <small class="text-muted">Email tidak dapat diubah.</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="provinsi" class="form-label">Provinsi</label>
                                <input type="text" class="form-control" id="provinsi" name="provinsi" value="<?= sanitize($user['provinsi'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kota" class="form-label">Kota / Kabupaten</label>
                                <input type="text" class="form-control" id="kota" name="kota" value="<?= sanitize($user['kota'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2"><?= sanitize($user['alamat'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="instagram" class="form-label">Instagram</label>
                                <input type="text" class="form-control" id="instagram" name="instagram" value="<?= sanitize($user['instagram'] ?? '') ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="youtube" class="form-label">YouTube</label>
                                <input type="text" class="form-control" id="youtube" name="youtube" value="<?= sanitize($user['youtube'] ?? '') ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="twitter" class="form-label">Twitter</label>
                                <input type="text" class="form-control" id="twitter" name="twitter" value="<?= sanitize($user['twitter'] ?? '') ?>">
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 style="font-weight:700;color:var(--gray-800);margin-bottom:var(--space-4);">Ganti Password (opsional)</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="new_password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Minimal 6 karakter">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-admin btn-admin-primary">
                                <iconify-icon icon="mdi:content-save" class="iconify"></iconify-icon>
                                Simpan Perubahan
                            </button>
                            <a href="<?= BASE_URL ?>/profil/" class="btn btn-admin" style="background:var(--gray-100);color:var(--gray-700);">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
