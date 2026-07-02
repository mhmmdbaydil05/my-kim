<?php
/**
 * Database Configuration
 * Koneksi ke MySQL menggunakan PDO
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'kim_portal');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Base URL
define('BASE_URL', '/kim');

// Upload paths
define('UPLOAD_NEWS', __DIR__ . '/../uploads/news/');
define('UPLOAD_GALLERY', __DIR__ . '/../uploads/gallery/');
define('UPLOAD_PROFILES', __DIR__ . '/../uploads/profiles/');

/**
 * Get PDO database connection
 */
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }
    return $pdo;
}
