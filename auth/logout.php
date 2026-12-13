<?php
/**
 * Logout Handler (POST + CSRF required)
 */
require_once __DIR__ . '/../config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Yêu cầu đăng xuất không hợp lệ.');
    header('Location: ' . BASE_URL . '/');
    exit;
}

logoutUser();
setFlash('success', 'Đăng xuất thành công!');
header('Location: ' . BASE_URL . '/');
exit;
