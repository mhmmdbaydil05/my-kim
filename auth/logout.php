<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

session_destroy();
session_start();
setFlash('success', 'Anda berhasil logout.');
header('Location: ' . BASE_URL . '/');
exit;
