<?php
/**
 * Cấu hình Google OAuth
 */

// Đọc Client ID & Secret từ biến môi trường (nếu có trong .env), nếu không thì điền trực tiếp
define('GOOGLE_CLIENT_ID', $_ENV['GOOGLE_CLIENT_ID'] ?? 'YOUR_GOOGLE_CLIENT_ID');
define('GOOGLE_CLIENT_SECRET', $_ENV['GOOGLE_CLIENT_SECRET'] ?? 'YOUR_GOOGLE_CLIENT_SECRET');

if (!function_exists('getTrustedHost')) {
    function getTrustedHost(string $defaultHost = 'www.axeronsport.xyz'): string {
        $allowedHosts = ['www.axeronsport.xyz', 'axeronsport.xyz', 'localhost', '127.0.0.1'];
        $extraHosts = $_ENV['APP_ALLOWED_HOSTS'] ?? getenv('APP_ALLOWED_HOSTS') ?: '';
        if (is_string($extraHosts) && trim($extraHosts) !== '') {
            foreach (explode(',', $extraHosts) as $extra) {
                $extra = strtolower(trim($extra));
                if ($extra !== '') {
                    $allowedHosts[] = $extra;
                }
            }
        }

        $rawHost = strtolower(trim($_SERVER['HTTP_HOST'] ?? ''));
        if ($rawHost !== '') {
            if (in_array($rawHost, $allowedHosts, true)) {
                return $rawHost;
            }
            if (preg_match('/^(localhost|127\.0\.0\.1):\d{1,5}$/', $rawHost)) {
                return $rawHost;
            }
        }
        return $defaultHost;
    }
}

// Chỉ dùng domain nằm trong allowlist để chống Host Header Injection
$domain = getTrustedHost('www.axeronsport.xyz');
$isLocalHost = (bool)preg_match('/^(localhost|127\.0\.0\.1)(:\d{1,5})?$/', $domain);

$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $protocol = "https";
}

// FIX: Ép buộc luôn dùng https nếu chạy thực tế vì Google Cloud Console đa số chỉ cho phép https
if (!$isLocalHost) {
    $protocol = "https";
}

define('GOOGLE_REDIRECT_URI', $protocol . '://' . $domain . '/auth/google-callback.php');

// Cấu hình Facebook OAuth
define('FACEBOOK_CLIENT_ID', $_ENV['FACEBOOK_CLIENT_ID'] ?? 'YOUR_FACEBOOK_APP_ID');
define('FACEBOOK_CLIENT_SECRET', $_ENV['FACEBOOK_CLIENT_SECRET'] ?? 'YOUR_FACEBOOK_APP_SECRET');
define('FACEBOOK_REDIRECT_URI', $protocol . '://' . $domain . '/auth/facebook-callback.php');
