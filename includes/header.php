<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$currentUser = isLoggedIn() ? getCurrentUser() : null;
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' | KIM Portal' : 'KIM Portal - Komunitas Informasi Masyarakat' ?></title>
    <meta name="description" content="<?= isset($pageDesc) ? $pageDesc : 'Portal Berita dan Informasi Komunitas Informasi Masyarakat Indonesia' ?>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Iconify -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="<?= isset($bodyClass) ? $bodyClass : '' ?>">

<!-- Flash Messages -->
<?php if ($flash_success = getFlash('success')): ?>
<div class="alert-toast alert-toast-success" id="flashSuccess">
    <iconify-icon icon="mdi:check-circle" class="iconify"></iconify-icon>
    <span><?= $flash_success ?></span>
    <button onclick="this.parentElement.remove()" class="alert-close">&times;</button>
</div>
<?php endif; ?>
<?php if ($flash_error = getFlash('error')): ?>
<div class="alert-toast alert-toast-error" id="flashError">
    <iconify-icon icon="mdi:alert-circle" class="iconify"></iconify-icon>
    <span><?= $flash_error ?></span>
    <button onclick="this.parentElement.remove()" class="alert-close">&times;</button>
</div>
<?php endif; ?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/">
            <div class="brand-logo">
                <iconify-icon icon="mdi:newspaper-variant-outline" class="brand-icon"></iconify-icon>
                <span class="brand-text">KIM<span class="brand-accent">Portal</span></span>
            </div>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <iconify-icon icon="mdi:menu" class="iconify"></iconify-icon>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage === 'index' && $currentDir === 'kim') ? 'active' : '' ?>" href="<?= BASE_URL ?>/">
                        Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentDir === 'berita') ? 'active' : '' ?>" href="<?= BASE_URL ?>/berita/">
                        Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentDir === 'galeri') ? 'active' : '' ?>" href="<?= BASE_URL ?>/galeri/">
                        Galeri
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage === 'tentang') ? 'active' : '' ?>" href="<?= BASE_URL ?>/tentang.php">
                        Tentang
                    </a>
                </li>
            </ul>
            
            <div class="navbar-actions">
                <?php if (isLoggedIn()): ?>
                    <div class="dropdown">
                        <button class="btn btn-user-menu dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" id="userDropdown">
                            <?php if ($currentUser && $currentUser['foto_profil']): ?>
                                <img src="<?= BASE_URL ?>/uploads/profiles/<?= $currentUser['foto_profil'] ?>" alt="Profil" class="user-avatar-sm">
                            <?php else: ?>
                                <div class="user-avatar-sm user-avatar-placeholder">
                                    <?= strtoupper(substr($currentUser['nama_lengkap'] ?? 'U', 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <span class="user-name"><?= sanitize($currentUser['nama_lengkap'] ?? 'User') ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="<?= BASE_URL ?>/profil/">
                                    <iconify-icon icon="mdi:account" class="iconify me-2"></iconify-icon>Profil Saya
                                </a>
                            </li>
                            <?php if (isAdmin()): ?>
                            <li>
                                <a class="dropdown-item" href="<?= BASE_URL ?>/admin/">
                                    <iconify-icon icon="mdi:view-dashboard" class="iconify me-2"></iconify-icon>Dashboard Admin
                                </a>
                            </li>
                            <?php elseif (isKim()): ?>
                            <li>
                                <a class="dropdown-item" href="<?= BASE_URL ?>/kim-dashboard/">
                                    <iconify-icon icon="mdi:newspaper-edit" class="iconify me-2"></iconify-icon>Dashboard KIM
                                </a>
                            </li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php">
                                    <iconify-icon icon="mdi:logout" class="iconify me-2"></iconify-icon>Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/auth/login.php" class="btn btn-nav-login">Masuk</a>
                    <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-nav-register">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
