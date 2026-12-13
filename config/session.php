<?php
/**
 * Session Configuration - Axeron Sports Shop
 */

if (session_status() === PHP_SESSION_NONE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
              (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
              
    session_set_cookie_params([
        'lifetime' => 86400, // 24 hours
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Đảm bảo Database class và Security helpers luôn sẵn sàng
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/security.php';

// Định nghĩa hằng số cho remember me
if (!defined('REMEMBER_COOKIE_NAME')) define('REMEMBER_COOKIE_NAME', 'axeron_remember');
if (!defined('REMEMBER_COOKIE_DAYS')) define('REMEMBER_COOKIE_DAYS', 30); // Ghi nhớ 30 ngày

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

// Define BASE_URL (chỉ dùng host nằm trong allowlist để chống Host Header Injection)
$protocol = 'http://';
if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')) {
    $protocol = 'https://';
}

$host = getTrustedHost('www.axeronsport.xyz');

// Tự động nhận diện thư mục nếu chạy ở localhost, hoặc gỡ bỏ nếu chạy trên domain chính
if (preg_match('/^(localhost|127\.0\.0\.1)(:\d{1,5})?$/', $host)) {
    $projectDir = '/' . basename(dirname(__DIR__));
} else {
    $projectDir = '';
    // Ép kiểu https cho domain thật để tránh lỗi Mixed Content (ảnh không tải được do http)
    $protocol = 'https://';
}

define('BASE_URL', rtrim($protocol . $host . $projectDir, '/'));
define('SITE_NAME', 'Axeron Sport');

// Flash messages
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Auth helpers
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getUserData() {
    if (!isLoggedIn()) return null;
    return [
        'user_id' => $_SESSION['user_id'],
        'full_name' => $_SESSION['full_name'] ?? '',
        'email' => $_SESSION['email'] ?? '',
        'role' => $_SESSION['role'] ?? 'customer',
        'avatar_url' => $_SESSION['avatar_url'] ?? ''
    ];
}

function loginUser($user) {
    session_regenerate_id(true); // Ngăn chặn Session Fixation (OWASP A07)
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role_name'] ?? 'customer';
    $_SESSION['avatar_url'] = $user['avatar_url'] ?? '';
    $_SESSION['login_time'] = time();

    if (isset($user['session_version'])) {
        $_SESSION['session_version'] = (int) $user['session_version'];
    } else {
        try {
            $db = Database::getInstance();
            $row = $db->selectOne("SELECT session_version FROM users WHERE user_id = ?", [$user['user_id']]);
            $_SESSION['session_version'] = isset($row['session_version']) ? (int) $row['session_version'] : 1;
        } catch (Exception $e) {
            $_SESSION['session_version'] = 1;
        }
    }
}

/**
 * Cập nhật mật khẩu, tăng session_version và thu hồi remember_token để vô hiệu hóa toàn bộ phiên cũ
 */
function updatePasswordAndRevokeSessions($userId, $newPasswordHash, $keepCurrentSession = false) {
    $db = Database::getInstance();
    try {
        $db->update(
            "UPDATE users SET password_hash = ?, session_version = session_version + 1, remember_token = NULL, updated_at = NOW() WHERE user_id = ?",
            [$newPasswordHash, $userId]
        );
        if ($keepCurrentSession) {
            $row = $db->selectOne("SELECT session_version FROM users WHERE user_id = ?", [$userId]);
            if ($row && isset($row['session_version'])) {
                $_SESSION['session_version'] = (int) $row['session_version'];
            }
        }
    } catch (Exception $e) {
        // Fallback nếu DB chưa chạy migration thêm cột session_version
        $db->update(
            "UPDATE users SET password_hash = ?, remember_token = NULL, updated_at = NOW() WHERE user_id = ?",
            [$newPasswordHash, $userId]
        );
    }
}

function isSecureRequest(): bool {
    if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')) {
        return true;
    }
    $host = strtolower(trim($_SERVER['HTTP_HOST'] ?? ''));
    if ($host !== '' && !preg_match('/^(localhost|127\.0\.0\.1)(:\d{1,5})?$/', $host)) {
        return true;
    }
    return false;
}

function logoutUser() {
    // Xoá remember token trong DB cho user đang đăng nhập và xoá cookie trên trình duyệt
    clearRememberCookie(true);
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'] ?? '/',
            'domain' => $params['domain'] ?? '',
            'secure' => (bool) ($params['secure'] ?? isSecureRequest()),
            'httponly' => (bool) ($params['httponly'] ?? true),
            'samesite' => $params['samesite'] ?? 'Lax'
        ]);
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }

    // Khởi tạo phiên mới sạch để hỗ trợ setFlash() sau khi đăng xuất
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_regenerate_id(true);
}

/**
 * Tạo cookie "Ghi nhớ đăng nhập"
 * Lưu token hash vào DB, gửi token gốc qua cookie
 */
function setRememberCookie($userId) {
    $token = bin2hex(random_bytes(32)); // Token ngẫu nhiên 64 ký tự
    $tokenHash = password_hash($token, PASSWORD_DEFAULT);

    // Lưu hash vào DB
    $db = Database::getInstance();
    $db->update("UPDATE users SET remember_token = ? WHERE user_id = ?", [$tokenHash, $userId]);

    // Gửi cookie chứa userId:token
    $cookieValue = $userId . ':' . $token;
    $expiry = time() + (REMEMBER_COOKIE_DAYS * 24 * 60 * 60);
    $path = '/'; // Cookie áp dụng cho toàn site
    $secure = isSecureRequest();

    setcookie(REMEMBER_COOKIE_NAME, $cookieValue, [
        'expires' => $expiry,
        'path' => $path,
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

/**
 * Xoá cookie "Ghi nhớ đăng nhập" (chỉ xoá token trong DB cho user đã xác thực khi logout)
 */
function clearRememberCookie(bool $clearDbForCurrentUser = false) {
    if ($clearDbForCurrentUser && isLoggedIn()) {
        try {
            $db = Database::getInstance();
            $db->update("UPDATE users SET remember_token = NULL WHERE user_id = ?", [(int) getUserId()]);
        } catch (Exception $e) {
            // Bỏ qua lỗi DB khi logout
        }
    }

    if (isset($_COOKIE[REMEMBER_COOKIE_NAME])) {
        $secure = isSecureRequest();
        setcookie(REMEMBER_COOKIE_NAME, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        unset($_COOKIE[REMEMBER_COOKIE_NAME]);
    }
}

/**
 * Kiểm tra cookie "Ghi nhớ đăng nhập" và tự động đăng nhập
 * Gọi hàm này ở đầu mỗi trang sau session_start()
 */
function checkRememberCookie() {
    // Nếu đã đăng nhập rồi thì không cần kiểm tra
    if (isLoggedIn()) return;

    // Kiểm tra cookie có tồn tại không
    if (!isset($_COOKIE[REMEMBER_COOKIE_NAME])) return;

    $parts = explode(':', $_COOKIE[REMEMBER_COOKIE_NAME], 2);
    if (count($parts) !== 2) {
        clearRememberCookie();
        return;
    }

    $userId = (int) $parts[0];
    $token = $parts[1];

    if ($userId <= 0 || empty($token)) {
        clearRememberCookie();
        return;
    }

    try {
        $db = Database::getInstance();
        $user = $db->selectOne("
            SELECT u.user_id, u.full_name, u.email, u.remember_token, u.role_id, r.role_name
            FROM users u
            JOIN roles r ON u.role_id = r.role_id
            WHERE u.user_id = ? AND u.is_active = 1 AND u.remember_token IS NOT NULL
        ", [$userId]);

        if (!$user || !password_verify($token, $user['remember_token'])) {
            clearRememberCookie();
            return;
        }

        // Token hợp lệ → tự động đăng nhập
        loginUser($user);

        // Tạo token mới (token rotation để tăng bảo mật)
        setRememberCookie($userId);

    } catch (Exception $e) {
        clearRememberCookie();
    }
}

function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('error', 'Vui lòng đăng nhập');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

function isAdmin() {
    $role = $_SESSION['role'] ?? '';
    return in_array($role, ['admin', 'staff', 'staff_accounts', 'staff_products', 'staff_orders', 'staff_analytics', 'staff_cms']);
}

function hasPermission($action) {
    if (!isLoggedIn()) return false;
    $role = $_SESSION['role'] ?? 'customer';
    
    // admin has all permissions
    if ($role === 'admin') return true;
    
    $permissions = [
        'staff_accounts' => ['users', 'reviews'],
        'staff_products' => ['products', 'categories', 'brands', 'promotions'],
        'staff_orders' => ['orders', 'shipping_price'],
        'staff_analytics' => ['dashboard', 'analytics', 'customer_detail', 'product_detail'],
        'staff_cms' => ['banners', 'articles', 'featured', 'settings']
    ];
    
    $allowedActions = $permissions[$role] ?? [];
    return in_array($action, $allowedActions);
}

// Cart helpers
function getCartCount() {
    return $_SESSION['cart_count'] ?? 0;
}

function setCartCount($count) {
    $_SESSION['cart_count'] = $count;
}

function updateCartCount() {
    if (isLoggedIn()) {
        require_once __DIR__ . '/database.php';
        $db = Database::getInstance();
        $userId = $_SESSION['user_id'];
        $result = $db->selectOne("SELECT COALESCE(SUM(ci.quantity), 0) as total FROM cart_items ci JOIN carts c ON ci.cart_id = c.cart_id JOIN product_variants pv ON ci.variant_id = pv.variant_id JOIN products p ON pv.product_id = p.product_id WHERE c.user_id = ? AND pv.is_active = 1 AND pv.is_deleted = 0 AND p.is_deleted = 0", [$userId]);
        setCartCount((int)$result['total']);
    } else {
        $cart = $_SESSION['cart'] ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['quantity'] ?? 0;
        }
        setCartCount($total);
    }
}

// Redirect helper
function axRedirect($url) {
    // Loại bỏ / thừa
    $url = rtrim($url, '/');
    header('Location: ' . $url);
    exit;
}

// --- Guest Product View Tracking (hỗ trợ Recommendation Engine) ---

/**
 * Lưu lịch sử xem sản phẩm cho khách vãng lai (chưa đăng nhập)
 * Giới hạn 20 sản phẩm gần nhất, không trùng lặp
 * @param int $productId
 */
function trackGuestProductView(int $productId): void
{
    if (!isset($_SESSION['guest_view_logs'])) {
        $_SESSION['guest_view_logs'] = [];
    }

    // Xóa nếu đã có (để đẩy lên đầu danh sách - gần nhất)
    $key = array_search($productId, $_SESSION['guest_view_logs']);
    if ($key !== false) {
        unset($_SESSION['guest_view_logs'][$key]);
    }

    // Thêm vào đầu danh sách
    array_unshift($_SESSION['guest_view_logs'], $productId);

    // Giới hạn 20 sản phẩm gần nhất
    $_SESSION['guest_view_logs'] = array_slice($_SESSION['guest_view_logs'], 0, 20);
}

/**
 * Lấy danh sách product_id mà khách vãng lai đã xem
 * @return array Mảng product_id
 */
function getGuestViewLogs(): array
{
    return $_SESSION['guest_view_logs'] ?? [];
}

// Tự động kiểm tra cookie "Ghi nhớ đăng nhập" khi load trang
checkRememberCookie();

/**
 * Kiểm tra trạng thái tài khoản đang đăng nhập
 * Nếu bị khóa (is_active = 0) hoặc bị xóa khỏi DB -> Đăng xuất ngay lập tức
 */
function checkAccountStatus() {
    if (!isLoggedIn()) return;
    
    try {
        $db = Database::getInstance();
        $userId = getUserId();
        
        try {
            $user = $db->selectOne("SELECT is_active, session_version FROM users WHERE user_id = ?", [$userId]);
        } catch (Exception $colErr) {
            $user = $db->selectOne("SELECT is_active FROM users WHERE user_id = ?", [$userId]);
        }
        
        $versionMismatch = false;
        if ($user && isset($user['session_version'], $_SESSION['session_version'])) {
            $versionMismatch = ((int) $user['session_version'] !== (int) $_SESSION['session_version']);
        }

        if (!$user || $user['is_active'] == 0 || $versionMismatch) {
            logoutUser();
            setFlash(
                'error',
                $versionMismatch
                    ? 'Phiên đăng nhập đã hết hạn do mật khẩu vừa được thay đổi. Vui lòng đăng nhập lại.'
                    : 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.'
            );
            
            // Bỏ qua redirect nếu đang ở trang auth hoặc request AJAX (để frontend tự handle nếu là API JSON)
            $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
                      || isset($_POST['ajax_action']) || strpos($_SERVER['REQUEST_URI'], '/api/') !== false;
                      
            if (!$isAjax && strpos($_SERVER['REQUEST_URI'], '/auth/') === false) {
                header('Location: ' . BASE_URL . '/auth/login.php');
                exit;
            }
        }
    } catch (Exception $e) {
        // Bỏ qua
    }
}

// Kiểm tra trạng thái tài khoản đang đăng nhập (hoạt động/khóa)
checkAccountStatus();

/**
 * CSRF Protection - Tạo token
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * CSRF Protection - Xác thực token
 */
function verifyCsrfToken($token) {
    if (empty($_SESSION['csrf_token']) || !is_string($token) || $token === '') {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Tính toán giá trị giảm giá tốt nhất cho một sản phẩm (Flashsale, Product, Category).
 * Ưu tiên Khuyến mãi mang lại giá trị giảm lớn nhất. Nếu bằng nhau, ưu tiên Flashsale.
 */
function getBestPromotionForProduct($productId, $categoryId, $basePrice) {
    $db = Database::getInstance();
    $now = date('Y-m-d H:i:s');
    
    $promos = $db->select("
        SELECT p.* 
        FROM promotions p 
        LEFT JOIN promotion_products pp ON p.promo_id = pp.promo_id 
        LEFT JOIN promotion_categories pc ON p.promo_id = pc.promo_id 
        WHERE p.is_active = 1 
        AND p.start_date <= ? AND p.end_date >= ?
        AND (p.usage_limit IS NULL OR p.used_count < p.usage_limit)
        AND (
            (p.type IN ('product', 'flashsale') AND pp.product_id = ?)
            OR (p.type = 'category' AND pc.category_id = ?)
        )
    ", [$now, $now, $productId, $categoryId]);

    $bestDiscountAmount = 0;
    $bestPromo = null;

    foreach ($promos as $promo) {
        $discountAmount = 0;
        if ($promo['discount_type'] === 'percent') {
            $discountAmount = ($basePrice * $promo['discount_value']) / 100;
        } else {
            $discountAmount = $promo['discount_value'];
        }
        
        if ($promo['max_discount'] > 0 && $discountAmount > $promo['max_discount']) {
            $discountAmount = $promo['max_discount'];
        }
        
        if ($discountAmount > $basePrice) {
            $discountAmount = $basePrice;
        }

        if ($discountAmount > $bestDiscountAmount || ($discountAmount == $bestDiscountAmount && $promo['type'] === 'flashsale' && (!$bestPromo || $bestPromo['type'] !== 'flashsale'))) {
            $bestDiscountAmount = $discountAmount;
            $bestPromo = $promo;
        }
    }

    return [
        'original_price' => (float)$basePrice,
        'discounted_price' => (float)($basePrice - $bestDiscountAmount),
        'discount_amount' => (float)$bestDiscountAmount,
        'promotion' => $bestPromo
    ];
}
