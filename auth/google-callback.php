<?php
/**
 * Nhận callback từ Google và trao đổi code lấy thông tin user
 */
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/oauth-config.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/social-auth-handler.php';

// Kiểm tra xem có mã lỗi trả về không
if (isset($_GET['error'])) {
    unset($_SESSION['oauth_state_google']);
    setFlash('error', 'Bạn đã hủy quá trình đăng nhập.');
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

// Xác thực CSRF state parameter
$expectedState = $_SESSION['oauth_state_google'] ?? '';
$receivedState = $_GET['state'] ?? '';
unset($_SESSION['oauth_state_google']);

if (!is_string($receivedState) || $expectedState === '' || !hash_equals($expectedState, $receivedState)) {
    setFlash('error', 'Phiên đăng nhập Google không hợp lệ hoặc đã hết hạn. Vui lòng thử lại.');
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

if (isset($_GET['code'])) {
    $code = $_GET['code'];
    
    // Gửi request tới Google để đổi 'code' lấy 'access_token'
    $tokenUrl = "https://oauth2.googleapis.com/token";
    $postData = [
        'code' => $code,
        'client_id' => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri' => GOOGLE_REDIRECT_URI,
        'grant_type' => 'authorization_code'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $tokenUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $tokenInfo = json_decode($response, true);
    
    if (isset($tokenInfo['access_token'])) {
        $accessToken = $tokenInfo['access_token'];
        
        // Dùng access_token lấy thông tin hồ sơ người dùng
        $userInfoUrl = "https://www.googleapis.com/oauth2/v2/userinfo";
        $ch2 = curl_init();
        curl_setopt($ch2, CURLOPT_URL, $userInfoUrl);
        curl_setopt($ch2, CURLOPT_HTTPHEADER, ["Authorization: Bearer $accessToken"]);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch2, CURLOPT_SSL_VERIFYHOST, 2);
        $userResponse = curl_exec($ch2);
        curl_close($ch2);
        
        $userData = json_decode($userResponse, true);
        
        // Kiểm tra xem có lấy được ID, Email và Email đã được Google xác thực chưa
        if (isset($userData['id'], $userData['email']) && !empty($userData['verified_email'])) {
            // Xử lý tạo/đăng nhập user
            handleSocialLogin('google', $userData);
            exit;
        } else {
            setFlash('error', 'Tài khoản Google chưa xác thực email hoặc không thể lấy thông tin!');
        }
    } else {
        $_SESSION['error'] = 'Lỗi xác thực Token với Google!';
    }
} else {
    $_SESSION['error'] = 'Lỗi đăng nhập qua Google!';
}

// Nếu đến được đây nghĩa là có lỗi
header('Location: ' . BASE_URL . '/auth/login.php');
exit;
