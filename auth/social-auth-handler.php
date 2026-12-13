<?php
/**
 * Xử lý thông tin người dùng từ mạng xã hội (Google / Facebook)
 * Kiểm tra xem tài khoản đã tồn tại chưa, nếu chưa thì tạo mới
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

function handleSocialLogin($provider, $userData) {
    $db = db();

    $email = trim((string) ($userData['email'] ?? ''));
    $socialId = trim((string) ($userData['id'] ?? ''));
    $fullName = trim((string) ($userData['name'] ?? ucfirst($provider) . ' User'));
    $avatarUrl = $userData['picture'] ?? null;
    $emailVerified = !empty($userData['verified_email']);

    if ($socialId === '' || $email === '') {
        setFlash('error', 'Không thể lấy thông tin xác thực từ nhà cung cấp.');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }

    // Determine the ID column based on provider (strict allowlist)
    $idColumn = ($provider === 'facebook') ? 'facebook_id' : 'google_id';

    // 1. Ưu tiên tìm theo social ID đã liên kết trước
    $existingUser = $db->selectOne("SELECT * FROM users WHERE {$idColumn} = ?", [$socialId]);

    if ($existingUser) {
        if (!hash_equals((string) $existingUser[$idColumn], $socialId)) {
            setFlash('error', 'Xác thực tài khoản mạng xã hội thất bại.');
            header('Location: ' . BASE_URL . '/auth/login.php');
            exit;
        }
    } else {
        // 2. Chưa liên kết social ID -> kiểm tra theo email
        $emailUser = $db->selectOne("SELECT * FROM users WHERE email = ?", [$email]);

        if ($emailUser) {
            // Chặn tuyệt đối auto-link đối với Admin/Staff, tài khoản có mật khẩu, tài khoản đã liên kết social ID khác, hoặc email chưa xác thực
            $isAdminOrStaff = ((int) ($emailUser['role_id'] ?? 3) !== 3);
            $hasPassword = !empty($emailUser['password_hash']);
            $hasDifferentSocialId = !empty($emailUser[$idColumn]) && !hash_equals((string) $emailUser[$idColumn], $socialId);

            if ($isAdminOrStaff || $hasPassword || $hasDifferentSocialId || !$emailVerified) {
                setFlash('error', 'Email này đã tồn tại trong hệ thống. Vui lòng đăng nhập bằng mật khẩu hoặc phương thức đã đăng ký.');
                header('Location: ' . BASE_URL . '/auth/login.php');
                exit;
            }

            // Chỉ tự động liên kết cho tài khoản khách hàng không mật khẩu với email đã xác thực
            $db->update(
                "UPDATE users SET {$idColumn} = ?, avatar_url = COALESCE(avatar_url, ?) WHERE user_id = ?",
                [$socialId, $avatarUrl, $emailUser['user_id']]
            );
            $existingUser = $emailUser;
        }
    }

    if ($existingUser) {
        if ((int) ($existingUser['is_active'] ?? 0) === 0) {
            setFlash('error', 'Tài khoản của bạn đã bị khóa!');
            header('Location: ' . BASE_URL . '/auth/login.php');
            exit;
        }

        $user = $db->selectOne(
            "SELECT u.user_id, u.full_name, u.email, u.avatar_url, u.role_id, u.session_version, r.role_name
             FROM users u JOIN roles r ON u.role_id = r.role_id WHERE u.user_id = ?",
            [$existingUser['user_id']]
        );
        loginUser($user);

        setFlash('success', 'Đăng nhập thành công!');

        if ((int) $user['role_id'] === 1 || (int) $user['role_id'] === 2) {
            header('Location: ' . BASE_URL . '/admin/');
        } else {
            header('Location: ' . BASE_URL . '/');
        }
        exit;
    }

    // 3. Tạo tài khoản khách hàng mới
    $roleId = 3;
    $userId = $db->insert(
        "INSERT INTO users (role_id, full_name, email, {$idColumn}, avatar_url, is_active, email_verified, password_hash) VALUES (?, ?, ?, ?, ?, 1, ?, NULL)",
        [$roleId, $fullName, $email, $socialId, $avatarUrl, $emailVerified ? 1 : 0]
    );

    if ($userId) {
        $user = $db->selectOne(
            "SELECT u.user_id, u.full_name, u.email, u.avatar_url, u.role_id, u.session_version, r.role_name
             FROM users u JOIN roles r ON u.role_id = r.role_id WHERE u.user_id = ?",
            [$userId]
        );
        loginUser($user);

        setFlash('success', 'Tạo tài khoản và đăng nhập thành công!');
        header('Location: ' . BASE_URL . '/');
        exit;
    }

    setFlash('error', 'Không thể khởi tạo tài khoản mới!');
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}
