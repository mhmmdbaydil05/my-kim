<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Cek status akun
            $status = $user['status'] ?? 'active';
            if ($status === 'pending') {
                $error = 'Akun Anda sedang menunggu persetujuan dari admin. Silakan coba beberapa saat lagi.';
            } elseif ($status === 'rejected') {
                $error = 'Pendaftaran Anda telah ditolak. Silakan hubungi admin untuk informasi lebih lanjut.';
            } else {
                // Akun aktif, buat session
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['nama_lengkap'];

                setFlash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');

                if ($user['role'] === 'admin') {
                    header('Location: ' . BASE_URL . '/admin/');
                } elseif ($user['role'] === 'kim') {
                    header('Location: ' . BASE_URL . '/kim-dashboard/');
                } else {
                    header('Location: ' . BASE_URL . '/');
                }
                exit;
            }
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | KIM Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <a href="<?= BASE_URL ?>/" class="text-decoration-none">
            <div class="brand-logo" style="justify-content:center;margin-bottom:var(--space-6);">
                <iconify-icon icon="mdi:newspaper-variant-outline" class="brand-icon"></iconify-icon>
                <span class="brand-text">KIM<span class="brand-accent">Portal</span></span>
            </div>
        </a>
        
        <h1 class="auth-title">Masuk ke Akun</h1>
        <p class="auth-subtitle">Masukkan email dan password untuk melanjutkan</p>

        <?php if ($error): ?>
            <div class="form-error">
                <iconify-icon icon="mdi:alert-circle" class="iconify"></iconify-icon>
                <?= sanitize($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-submit">
                <iconify-icon icon="mdi:login" class="iconify me-1"></iconify-icon>
                Masuk
            </button>
        </form>

        <div class="form-divider">atau</div>
        
        <p style="text-align:center;font-size:var(--font-size-sm);color:var(--gray-500);">
            Belum punya akun? <a href="<?= BASE_URL ?>/auth/register.php" style="font-weight:600;">Daftar di sini</a>
        </p>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
