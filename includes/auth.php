<?php
/**
 * Authentication Helper
 * Fungsi-fungsi untuk manajemen session dan autentikasi
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Cek apakah user adalah admin
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Cek apakah user adalah KIM Daerah
 */
function isKim() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'kim';
}

/**
 * Cek apakah user adalah KIM atau Admin
 */
function isKimOrAdmin() {
    return isAdmin() || isKim();
}

/**
 * Ambil data user yang sedang login
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    require_once __DIR__ . '/../config/database.php';
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

/**
 * Wajib login - redirect jika belum
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Silakan login terlebih dahulu.';
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

/**
 * Wajib admin - redirect jika bukan admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        $_SESSION['flash_error'] = 'Anda tidak memiliki akses ke halaman ini.';
        header('Location: ' . BASE_URL . '/');
        exit;
    }
}

/**
 * Wajib KIM - redirect jika bukan KIM atau admin
 */
function requireKim() {
    requireLogin();
    if (!isKimOrAdmin()) {
        $_SESSION['flash_error'] = 'Anda tidak memiliki akses ke halaman ini.';
        header('Location: ' . BASE_URL . '/');
        exit;
    }
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Get and clear flash message
 */
function getFlash($type) {
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}
