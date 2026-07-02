<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/');
    exit;
}

$error = '';
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    $nama        = trim($_POST['nama_lengkap'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $password    = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $no_hp       = trim($_POST['no_hp'] ?? '');
    $provinsi    = trim($_POST['provinsi'] ?? '');
    $kota        = trim($_POST['kota'] ?? '');
    $alamat      = trim($_POST['alamat'] ?? '');
    $instagram   = trim($_POST['instagram'] ?? '');
    $youtube     = trim($_POST['youtube'] ?? '');
    $twitter     = trim($_POST['twitter'] ?? '');
    $tipe        = $_POST['tipe'] ?? 'user'; // 'user' atau 'kim'

    // Validation
    if (empty($nama) || empty($email) || empty($password)) {
        $error = 'Nama, email, dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $password_confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $db = getDB();
        // Check duplicate email
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar. Silakan gunakan email lain.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Tentukan role dan status berdasarkan tipe pendaftaran
            if ($tipe === 'kim') {
                $role   = 'kim';
                $status = 'pending'; // KIM harus diapprove admin
            } else {
                $role   = 'user';
                $status = 'active';  // User langsung aktif
            }

            $stmt = $db->prepare("
                INSERT INTO users (nama_lengkap, email, password, no_hp, provinsi, kota, alamat, instagram, youtube, twitter, role, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$nama, $email, $hashedPassword, $no_hp, $provinsi, $kota, $alamat, $instagram, $youtube, $twitter, $role, $status]);

            if ($tipe === 'kim') {
                setFlash('success', 'Pendaftaran KIM Daerah berhasil! Akun Anda sedang menunggu persetujuan admin.');
            } else {
                setFlash('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
            }
            header('Location: ' . BASE_URL . '/auth/login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | KIM Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-page" style="padding: var(--space-8) var(--space-4);">
    <div class="auth-card" style="max-width:560px;">
        <a href="<?= BASE_URL ?>/" class="text-decoration-none">
            <div class="brand-logo" style="justify-content:center;margin-bottom:var(--space-6);">
                <iconify-icon icon="mdi:newspaper-variant-outline" class="brand-icon"></iconify-icon>
                <span class="brand-text">KIM<span class="brand-accent">Portal</span></span>
            </div>
        </a>
        
        <h1 class="auth-title">Buat Akun Baru</h1>
        <p class="auth-subtitle">Bergabunglah dengan Komunitas Informasi Masyarakat</p>

        <!-- Pilihan tipe pendaftaran -->
        <div style="display:flex;gap:var(--space-3);margin-bottom:var(--space-5);">
            <button type="button" id="btnUser" onclick="setTipe('user')"
                style="flex:1;padding:var(--space-3) var(--space-4);border-radius:var(--radius-md);border:2px solid var(--primary-500);background:var(--primary-500);color:#fff;font-weight:600;font-size:var(--font-size-sm);cursor:pointer;transition:all .2s;">
                <iconify-icon icon="mdi:account" style="vertical-align:middle;margin-right:4px;"></iconify-icon>
                Anggota Biasa
            </button>
            <button type="button" id="btnKim" onclick="setTipe('kim')"
                style="flex:1;padding:var(--space-3) var(--space-4);border-radius:var(--radius-md);border:2px solid var(--primary-500);background:transparent;color:var(--primary-600);font-weight:600;font-size:var(--font-size-sm);cursor:pointer;transition:all .2s;">
                <iconify-icon icon="mdi:office-building" style="vertical-align:middle;margin-right:4px;"></iconify-icon>
                KIM Daerah
            </button>
        </div>
        <div id="tipeInfo" style="background:var(--primary-50);border:1px solid var(--primary-200);border-radius:var(--radius-md);padding:var(--space-3) var(--space-4);font-size:var(--font-size-sm);color:var(--primary-700);margin-bottom:var(--space-4);display:none;">
            <iconify-icon icon="mdi:information-outline" style="vertical-align:middle;margin-right:4px;"></iconify-icon>
            Pendaftaran KIM Daerah memerlukan persetujuan dari admin sebelum dapat login.
        </div>

        <?php if ($error): ?>
            <div class="form-error">
                <iconify-icon icon="mdi:alert-circle" class="iconify"></iconify-icon>
                <?= sanitize($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="tipe" id="tipeInput" value="<?= sanitize($old['tipe'] ?? 'user') ?>">
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" value="<?= sanitize($old['nama_lengkap'] ?? '') ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" value="<?= sanitize($old['email'] ?? '') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_hp" class="form-label">Nomor HP</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" value="<?= sanitize($old['no_hp'] ?? '') ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password_confirm" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Ulangi password" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="provinsi" class="form-label">Provinsi</label>
                    <input type="text" class="form-control" id="provinsi" name="provinsi" placeholder="Provinsi asal" value="<?= sanitize($old['provinsi'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kota" class="form-label">Kota / Kabupaten</label>
                    <input type="text" class="form-control" id="kota" name="kota" placeholder="Kota / Kabupaten" value="<?= sanitize($old['kota'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Alamat lengkap"><?= sanitize($old['alamat'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="instagram" class="form-label">Instagram</label>
                    <input type="text" class="form-control" id="instagram" name="instagram" placeholder="@username" value="<?= sanitize($old['instagram'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="youtube" class="form-label">YouTube</label>
                    <input type="text" class="form-control" id="youtube" name="youtube" placeholder="Link channel" value="<?= sanitize($old['youtube'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="twitter" class="form-label">Twitter</label>
                    <input type="text" class="form-control" id="twitter" name="twitter" placeholder="@username" value="<?= sanitize($old['twitter'] ?? '') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-submit mt-2" id="submitBtn">
                <iconify-icon icon="mdi:account-plus" class="iconify me-1"></iconify-icon>
                <span id="submitText">Daftar sebagai Anggota</span>
            </button>
        </form>

        <div class="form-divider">atau</div>
        
        <p style="text-align:center;font-size:var(--font-size-sm);color:var(--gray-500);">
            Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login.php" style="font-weight:600;">Login di sini</a>
        </p>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script>
function setTipe(tipe) {
    document.getElementById('tipeInput').value = tipe;
    const btnUser = document.getElementById('btnUser');
    const btnKim  = document.getElementById('btnKim');
    const info    = document.getElementById('tipeInfo');
    const txt     = document.getElementById('submitText');
    if (tipe === 'kim') {
        btnKim.style.background  = 'var(--primary-500)';
        btnKim.style.color       = '#fff';
        btnUser.style.background = 'transparent';
        btnUser.style.color      = 'var(--primary-600)';
        info.style.display       = 'block';
        txt.textContent          = 'Daftar sebagai KIM Daerah';
    } else {
        btnUser.style.background = 'var(--primary-500)';
        btnUser.style.color      = '#fff';
        btnKim.style.background  = 'transparent';
        btnKim.style.color       = 'var(--primary-600)';
        info.style.display       = 'none';
        txt.textContent          = 'Daftar sebagai Anggota';
    }
}
// Restore state on page reload (e.g. validation error)
(function() {
    const saved = document.getElementById('tipeInput').value;
    if (saved === 'kim') setTipe('kim');
})();
</script>
</body>
</html>
