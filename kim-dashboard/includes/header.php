<?php
/**
 * KIM Dashboard Header
 * Layout sidebar untuk halaman KIM
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireKim();

$currentUser = getCurrentUser();
$kimPage = basename($_SERVER['PHP_SELF'], '.php');
$kimDir  = basename(dirname($_SERVER['PHP_SELF']));

// Hitung pending notifications (hanya untuk admin)
$pendingCount = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' | Dashboard KIM' : 'Dashboard KIM' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
    <style>
        .kim-sidebar-badge {
            background: #16a34a;
            color: #fff;
            font-size: 10px;
            padding: 1px 6px;
            border-radius: 99px;
            font-weight: 700;
            margin-left: auto;
        }
        .sidebar-nav-link .kim-role-tag {
            display: inline-block;
            background: rgba(var(--primary-rgb, 59,130,246),.15);
            color: var(--primary-600);
            font-size: 10px;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 99px;
            margin-left: 6px;
            vertical-align: middle;
            letter-spacing: .5px;
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <!-- Overlay for mobile -->
    <div class="admin-overlay"></div>

    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <a href="<?= BASE_URL ?>/" class="text-decoration-none">
            <div class="brand-logo">
                <iconify-icon icon="mdi:newspaper-variant-outline" class="brand-icon"></iconify-icon>
                <span class="brand-text">KIM<span class="brand-accent">Portal</span></span>
            </div>
        </a>

        <div class="sidebar-nav-label">Menu Utama</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="<?= BASE_URL ?>/kim-dashboard/" class="sidebar-nav-link <?= ($kimDir === 'kim-dashboard' && $kimPage === 'index') ? 'active' : '' ?>">
                    <iconify-icon icon="mdi:view-dashboard" class="iconify"></iconify-icon>
                    Dashboard
                </a>
            </li>
        </ul>

        <div class="sidebar-nav-label">Konten Saya</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="<?= BASE_URL ?>/kim-dashboard/berita/" class="sidebar-nav-link <?= $kimDir === 'berita' ? 'active' : '' ?>">
                    <iconify-icon icon="mdi:newspaper" class="iconify"></iconify-icon>
                    Berita Saya
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="<?= BASE_URL ?>/kim-dashboard/galeri/" class="sidebar-nav-link <?= $kimDir === 'galeri' ? 'active' : '' ?>">
                    <iconify-icon icon="mdi:image-multiple" class="iconify"></iconify-icon>
                    Galeri Saya
                </a>
            </li>
        </ul>

        <div class="sidebar-nav-label">Akun</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="<?= BASE_URL ?>/profil/" class="sidebar-nav-link">
                    <iconify-icon icon="mdi:account-circle" class="iconify"></iconify-icon>
                    Profil Saya
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="<?= BASE_URL ?>/" class="sidebar-nav-link">
                    <iconify-icon icon="mdi:web" class="iconify"></iconify-icon>
                    Lihat Website
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="admin-sidebar-toggle">
                    <iconify-icon icon="mdi:menu" class="iconify"></iconify-icon>
                </button>
                <h1 class="admin-topbar-title"><?= $pageTitle ?? 'Dashboard KIM' ?></h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span style="font-size:var(--font-size-sm);color:var(--gray-500);"><?= sanitize($currentUser['nama_lengkap']) ?></span>
                <span style="background:var(--primary-100);color:var(--primary-700);font-size:11px;font-weight:700;padding:2px 10px;border-radius:99px;">KIM Daerah</span>
                <a href="<?= BASE_URL ?>/auth/logout.php" class="btn btn-admin btn-admin-sm btn-admin-danger">
                    <iconify-icon icon="mdi:logout" class="iconify"></iconify-icon> Logout
                </a>
            </div>
        </div>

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

        <div class="admin-content">
