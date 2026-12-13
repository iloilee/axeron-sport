<?php
/**
 * Auth Handler - Xử lý đăng nhập/đăng ký từ form POST
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/rate_limit.php';
require_once __DIR__ . '/../config/turnstile.php';

// Giới hạn chống Brute Force / Spam Đăng nhập
checkRateLimit('auth_api', 20, 60);

$db = db();
$input = $_POST;
$safeOldInput = array_diff_key($input, array_flip(['password', 'confirm_password', 'new_password', 'current_password', 'csrf_token', 'cf-turnstile-response']));
$email = sanitize($input['email'] ?? '');
$password = $input['password'] ?? '';
$action = $input['action'] ?? '';

// Xử lý LOGIN
if ($action === 'login') {
    if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
        setFlash('error', 'Yêu cầu không hợp lệ. Vui lòng thử lại.');
        axRedirect(BASE_URL . '/auth/login.php');
    }

    $ts = verifyTurnstileToken($input['cf-turnstile-response'] ?? null, 'login', $_SERVER['REMOTE_ADDR'] ?? null);
    if (!$ts['ok']) {
        $_SESSION['old_input'] = $safeOldInput;
        setFlash('error', $ts['error']);
        axRedirect(BASE_URL . '/auth/login.php');
    }

    if (empty($email) || empty($password)) {
        setFlash('error', 'Vui lòng nhập email và mật khẩu');
        axRedirect(BASE_URL . '/auth/login.php');
    }

    // Tìm user
    $user = $db->selectOne("
        SELECT u.user_id, u.full_name, u.email, u.password_hash, u.role_id, r.role_name, u.avatar_url, u.login_attempts, u.locked_until, u.is_active, u.email_verified,
               TIMESTAMPDIFF(SECOND, NOW(), u.locked_until) as lockout_seconds
        FROM users u
        JOIN roles r ON u.role_id = r.role_id
        WHERE u.email = ?
    ", [$email]);

    if (!$user) {
        $_SESSION['old_input'] = $safeOldInput;
        setFlash('error', 'Email hoặc mật khẩu không đúng');
        axRedirect(BASE_URL . '/auth/login.php');
    }

    if ($user['email_verified'] == 0) {
        // Tài khoản chưa xác thực, gửi lại OTP
        require_once __DIR__ . '/../config/smtp_config.php';
        
        // Kiểm tra rate limit 60s (DB + session)
        $recentOtp = $db->selectOne(
            "SELECT id FROM password_resets WHERE email = ? AND created_at > DATE_SUB(NOW(), INTERVAL 60 SECOND) LIMIT 1",
            [$user['email']]
        );
        if ($recentOtp || (isset($_SESSION['last_otp_time_' . $user['email']]) && (time() - $_SESSION['last_otp_time_' . $user['email']]) < 60)) {
            setFlash('error', 'Vui lòng chờ 60 giây trước khi yêu cầu gửi lại mã xác thực.');
            axRedirect(BASE_URL . '/auth/login.php');
        }

        $db->delete("DELETE FROM password_resets WHERE user_id = ?", [$user['user_id']]);
        
        $otpCode = generateOTP(OTP_LENGTH);
        $otpHash = hashOTP($otpCode);
        $resetToken = generateResetToken();
        $expiresAt = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINUTES . ' minutes'));
        
        $db->insert(
            "INSERT INTO password_resets (user_id, email, reset_token, otp_code, expires_at) VALUES (?, ?, ?, ?, ?)",
            [$user['user_id'], $user['email'], $resetToken, $otpHash, $expiresAt]
        );
        
        $_SESSION['reg_reset_token'] = $resetToken;
        $_SESSION['reg_email'] = $user['email'];
        $_SESSION['last_otp_time_' . $user['email']] = time();
        
        $subject = 'Mã xác thực tài khoản - Axeron Sport';
        $fallbackBody = '<p>Xin chào ' . htmlspecialchars($user['full_name']) . ', mã xác thực tài khoản của bạn là: <strong>' . htmlspecialchars($otpCode) . '</strong> (hết hạn sau ' . OTP_EXPIRY_MINUTES . ' phút).</p>';
        sendMailHubTemplate($user['email'], 'verify_email', ['otp' => $otpCode], 'vi', $subject, $fallbackBody);
        
        setFlash('success', 'Tài khoản chưa được xác thực. Mã xác thực mới đã được gửi đến email của bạn.');
        axRedirect(BASE_URL . '/auth/verify-register-otp.php');
    }

    if ($user['is_active'] == 0) {
        setFlash('error', 'Tài khoản của bạn đã bị khóa, vui lòng liên hệ Quản Trị Viên');
        axRedirect(BASE_URL . '/auth/login.php');
    }

    // Kiểm tra khóa
    if ($user['locked_until']) {
        if ($user['lockout_seconds'] > 0) {
            $_SESSION['lockout_remaining'] = (int)$user['lockout_seconds'];
            setFlash('error', 'Tài khoản bị khóa.');
            axRedirect(BASE_URL . '/auth/login.php');
        } else {
            // Đã hết thời gian khóa, reset login_attempts
            $db->update("UPDATE users SET login_attempts = 0, locked_until = NULL WHERE user_id = ?", [$user['user_id']]);
            $user['login_attempts'] = 0;
            $user['locked_until'] = null;
        }
    }

    // Kiểm tra mật khẩu
    if (empty($user['password_hash']) || !password_verify($password, $user['password_hash'])) {
        $attempts = $user['login_attempts'] + 1;
        $_SESSION['old_input'] = $safeOldInput;
        if ($attempts >= 5) {
            $db->update(
                "UPDATE users SET login_attempts = ?, locked_until = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE user_id = ?",
                [$attempts, $user['user_id']]
            );
            $_SESSION['lockout_remaining'] = 900;
            error_log("SECURITY ALERT: Account locked due to brute-force for email: $email from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN'));
            setFlash('error', 'Email hoặc mật khẩu không đúng.');
        } else {
            $db->update("UPDATE users SET login_attempts = ? WHERE user_id = ?", [$attempts, $user['user_id']]);
            error_log("SECURITY WARNING: Failed login attempt for email: $email from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN'));
            setFlash('error', 'Email hoặc mật khẩu không đúng.');
        }
        axRedirect(BASE_URL . '/auth/login.php');
    }

    // Thành công
    $db->update("UPDATE users SET login_attempts = 0, locked_until = NULL WHERE user_id = ?", [$user['user_id']]);
    loginUser($user);

    // Xử lý "Ghi nhớ đăng nhập"
    if (!empty($input['remember_me'])) {
        setRememberCookie($user['user_id']);
    }

    // Nếu là admin hoặc staff thì chuyển đến trang admin
    if (in_array($user['role_id'], [1, 2, 4, 5, 6, 7, 8])) {
        setFlash('success', 'Chào mừng ' . $user['full_name'] . '!');
        axRedirect(BASE_URL . '/admin/admin.php');
    }

    // Merge cart
    if (!empty($_SESSION['cart'])) {
        $cart = $db->selectOne("SELECT cart_id FROM carts WHERE user_id = ?", [$user['user_id']]);
        if (!$cart) {
            $db->insert("INSERT INTO carts (user_id) VALUES (?)", [$user['user_id']]);
            $cartId = $db->lastInsertId();
        } else {
            $cartId = $cart['cart_id'];
        }
        foreach ($_SESSION['cart'] as $item) {
            $existing = $db->selectOne(
                "SELECT cart_item_id, quantity FROM cart_items WHERE cart_id = ? AND variant_id = ?",
                [$cartId, $item['variant_id']]
            );
            $variant = $db->selectOne("SELECT stock_quantity FROM product_variants WHERE variant_id = ? AND is_deleted = 0", [$item['variant_id']]);
            $maxQty = $variant ? $variant['stock_quantity'] : 0;
            if ($existing) {
                $newQty = min($existing['quantity'] + $item['quantity'], $maxQty);
                $db->update("UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?", [$newQty, $existing['cart_item_id']]);
            } else {
                $qty = min($item['quantity'], $maxQty);
                if ($qty > 0) {
                    $db->insert("INSERT INTO cart_items (cart_id, variant_id, quantity) VALUES (?, ?, ?)", [$cartId, $item['variant_id'], $qty]);
                }
            }
        }
        unset($_SESSION['cart']);
    }

    updateCartCount();
    setFlash('success', 'Chào mừng ' . $user['full_name'] . '!');

    // Xử lý redirect sau khi đăng nhập (chỉ cho phép đường dẫn nội bộ / same-origin)
    $redirect = $input['redirect'] ?? '';
    if (!empty($redirect) && isSafeRedirectUrl($redirect)) {
        axRedirect($redirect);
    }
    axRedirect(rtrim(BASE_URL, '/') . '/');
}

// Xử lý REGISTER
if ($action === 'register') {
    if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
        setFlash('error', 'Yêu cầu không hợp lệ. Vui lòng thử lại.');
        axRedirect(BASE_URL . '/auth/register.php');
    }

    $ts = verifyTurnstileToken($input['cf-turnstile-response'] ?? null, 'register', $_SERVER['REMOTE_ADDR'] ?? null);
    if (!$ts['ok']) {
        $_SESSION['old_input'] = $safeOldInput;
        setFlash('error', $ts['error']);
        axRedirect(BASE_URL . '/auth/register.php');
    }

    $fullName = sanitize($input['full_name'] ?? '');
    $phone = sanitize($input['phone'] ?? '');
    $confirmPassword = $input['confirm_password'] ?? '';

    $errors = [];
    if (empty(trim($fullName))) {
        $errors[] = 'Vui lòng nhập họ tên';
    } elseif (mb_strlen(trim($fullName)) < 2 || mb_strlen(trim($fullName)) > 100) {
        $errors[] = 'Họ tên phải từ 2 đến 100 ký tự';
    } elseif (preg_match('/\d/', $fullName)) {
        $errors[] = 'Họ tên không được chứa số';
    } elseif (!preg_match("/^[\p{L}\s'-]+$/u", $fullName)) {
        $errors[] = 'Họ tên chứa ký tự không hợp lệ';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ';
    if (empty($phone) || !preg_match('/^0[0-9]{9,10}$/', str_replace(' ', '', $phone))) $errors[] = 'Số điện thoại không hợp lệ';
    if (strlen($password) < 8) $errors[] = 'Mật khẩu phải có ít nhất 8 ký tự';
    if (!preg_match('/[A-Z]/', $password)) $errors[] = 'Mật khẩu phải có ít nhất 1 chữ hoa';
    if (!preg_match('/[0-9]/', $password)) $errors[] = 'Mật khẩu phải có ít nhất 1 chữ số';
    if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?`~]/', $password)) $errors[] = 'Mật khẩu phải có ít nhất 1 ký tự đặc biệt';
    if ($password !== $confirmPassword) $errors[] = 'Mật khẩu xác nhận không khớp';

    if ($errors) {
        $_SESSION['old_input'] = $safeOldInput;
        setFlash('error', implode('. ', $errors));
        axRedirect(BASE_URL . '/auth/register.php');
    }

    if ($db->selectOne("SELECT user_id FROM users WHERE email = ?", [$email])) {
        $_SESSION['old_input'] = $safeOldInput;
        setFlash('error', 'Email hoặc số điện thoại đã được sử dụng');
        axRedirect(BASE_URL . '/auth/register.php');
    }

    if ($db->selectOne("SELECT user_id FROM users WHERE phone = ?", [$phone])) {
        $_SESSION['old_input'] = $safeOldInput;
        setFlash('error', 'Email hoặc số điện thoại đã được sử dụng');
        axRedirect(BASE_URL . '/auth/register.php');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $userId = $db->insert(
        "INSERT INTO users (role_id, full_name, email, phone, password_hash, email_verified) VALUES (3, ?, ?, ?, ?, 0)",
        [$fullName, $email, $phone, $hash]
    );

    if (!$userId) {
        setFlash('error', 'Có lỗi xảy ra');
        axRedirect(BASE_URL . '/auth/register.php');
    }

    $db->insert("INSERT INTO carts (user_id) VALUES (?)", [$userId]);

    require_once __DIR__ . '/../config/smtp_config.php';
    
    $otpCode = generateOTP(OTP_LENGTH);
    $otpHash = hashOTP($otpCode);
    $resetToken = generateResetToken();
    $expiresAt = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINUTES . ' minutes'));
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';

    $db->insert(
        "INSERT INTO password_resets (user_id, email, reset_token, otp_code, expires_at, ip_address) VALUES (?, ?, ?, ?, ?, ?)",
        [$userId, $email, $resetToken, $otpHash, $expiresAt, $ipAddress]
    );

    $_SESSION['reg_reset_token'] = $resetToken;
    $_SESSION['reg_email'] = $email;
    $_SESSION['last_otp_time_' . $email] = time();

    $subject = 'Mã xác thực đăng ký tài khoản - Axeron Sport';
    $fallbackBody = '<p>Xin chào ' . htmlspecialchars($fullName) . ', mã xác thực đăng ký của bạn là: <strong>' . htmlspecialchars($otpCode) . '</strong> (hết hạn sau ' . OTP_EXPIRY_MINUTES . ' phút).</p>';
    sendMailHubTemplate($email, 'verify_email', ['otp' => $otpCode], 'vi', $subject, $fallbackBody);

    $redirect = $input['redirect'] ?? '';
    if (!empty($redirect) && isSafeRedirectUrl($redirect)) {
        $_SESSION['register_redirect'] = $redirect;
    }

    setFlash('success', 'Mã xác thực đã được gửi đến email của bạn.');
    axRedirect(BASE_URL . '/auth/verify-register-otp.php');
}

// Xử lý RESEND REGISTER OTP
if ($action === 'resend_register_otp') {
    require_once __DIR__ . '/../config/smtp_config.php';

    if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
        setFlash('error', 'Yêu cầu không hợp lệ. Vui lòng thử lại.');
        axRedirect(BASE_URL . '/auth/verify-register-otp.php');
    }

    $ts = verifyTurnstileToken($input['cf-turnstile-response'] ?? null, 'resend_register_otp', $_SERVER['REMOTE_ADDR'] ?? null);
    if (!$ts['ok']) {
        setFlash('error', $ts['error']);
        axRedirect(BASE_URL . '/auth/verify-register-otp.php');
    }

    $targetEmail = sanitize($_SESSION['reg_email'] ?? '');
    if (empty($targetEmail) || !filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
        setFlash('error', 'Phiên xác thực không hợp lệ.');
        axRedirect(BASE_URL . '/auth/login.php');
    }

    $recentOtp = $db->selectOne(
        "SELECT id FROM password_resets WHERE email = ? AND created_at > DATE_SUB(NOW(), INTERVAL 60 SECOND) LIMIT 1",
        [$targetEmail]
    );
    if ($recentOtp || (isset($_SESSION['last_otp_time_' . $targetEmail]) && (time() - $_SESSION['last_otp_time_' . $targetEmail]) < 60)) {
        setFlash('error', 'Vui lòng chờ 60 giây trước khi yêu cầu gửi lại mã xác thực.');
        axRedirect(BASE_URL . '/auth/verify-register-otp.php');
    }

    $user = $db->selectOne("SELECT user_id, full_name FROM users WHERE email = ? AND email_verified = 0", [$targetEmail]);
    if (!$user) {
        setFlash('error', 'Tài khoản không tồn tại hoặc đã được xác thực.');
        axRedirect(BASE_URL . '/auth/login.php');
    }

    $db->delete("DELETE FROM password_resets WHERE user_id = ?", [$user['user_id']]);

    $otpCode = generateOTP(OTP_LENGTH);
    $otpHash = hashOTP($otpCode);
    $resetToken = generateResetToken();
    $expiresAt = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINUTES . ' minutes'));
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';

    $db->insert(
        "INSERT INTO password_resets (user_id, email, reset_token, otp_code, expires_at, ip_address) VALUES (?, ?, ?, ?, ?, ?)",
        [$user['user_id'], $targetEmail, $resetToken, $otpHash, $expiresAt, $ipAddress]
    );

    $_SESSION['reg_reset_token'] = $resetToken;
    $_SESSION['reg_email'] = $targetEmail;
    $_SESSION['last_otp_time_' . $targetEmail] = time();

    $fallbackBody = '<p>Mã xác thực tài khoản của bạn là: <strong>' . htmlspecialchars($otpCode) . '</strong> (hết hạn sau ' . OTP_EXPIRY_MINUTES . ' phút).</p>';
    sendMailHubTemplate($targetEmail, 'verify_email', ['otp' => $otpCode], 'vi', 'Mã xác thực tài khoản - Axeron Sport', $fallbackBody);

    setFlash('success', 'Mã xác thực mới đã được gửi đến email của bạn.');
    axRedirect(BASE_URL . '/auth/verify-register-otp.php');
}

// Xử lý FORGOT PASSWORD & RESEND OTP
if ($action === 'forgot_password' || $action === 'resend_otp') {
    require_once __DIR__ . '/../config/smtp_config.php';

    $isResend = ($action === 'resend_otp');
    $redirectErrorUrl = $isResend ? (BASE_URL . '/auth/verify-otp.php') : (BASE_URL . '/auth/forgot-password.php');
    if ($isResend && empty($email) && !empty($_SESSION['reset_email'])) {
        $email = sanitize($_SESSION['reset_email']);
    }

    if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
        setFlash('error', 'Yêu cầu không hợp lệ. Vui lòng thử lại.');
        axRedirect($redirectErrorUrl);
    }

    $ts = verifyTurnstileToken($input['cf-turnstile-response'] ?? null, 'forgot_password', $_SERVER['REMOTE_ADDR'] ?? null);
    if (!$ts['ok']) {
        setFlash('error', $ts['error']);
        axRedirect($redirectErrorUrl);
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('error', 'Email không hợp lệ');
        axRedirect($redirectErrorUrl);
    }

    // Kiểm tra rate limit 60s (DB + session)
    $recentOtp = $db->selectOne(
        "SELECT id FROM password_resets WHERE email = ? AND created_at > DATE_SUB(NOW(), INTERVAL 60 SECOND) LIMIT 1",
        [$email]
    );
    if ($recentOtp || (isset($_SESSION['last_otp_time_' . $email]) && (time() - $_SESSION['last_otp_time_' . $email]) < 60)) {
        setFlash('error', 'Vui lòng chờ 60 giây trước khi yêu cầu gửi lại mã xác thực.');
        axRedirect($redirectErrorUrl);
    }

    // Kiểm tra email có tồn tại không
    $user = $db->selectOne("SELECT user_id, full_name FROM users WHERE email = ?", [$email]);

    if (!$user) {
        // Vẫn hiển thị thành công để tránh leak thông tin email tồn tại
        setFlash('success', 'Nếu email tồn tại trong hệ thống, bạn sẽ nhận được mã xác thực qua email.');
        axRedirect(BASE_URL . '/auth/forgot-password.php');
    }

    // Xóa các yêu cầu reset cũ của user này
    $db->delete("DELETE FROM password_resets WHERE user_id = ?", [$user['user_id']]);

    // Tạo OTP (CSPRNG) và lưu HMAC-SHA256 digest vào database
    $otpCode = generateOTP(OTP_LENGTH);
    $otpHash = hashOTP($otpCode);
    $resetToken = generateResetToken();
    $expiresAt = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINUTES . ' minutes'));
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';

    // Lưu vào database (chỉ lưu digest, không lưu plaintext)
    $db->insert(
        "INSERT INTO password_resets (user_id, email, reset_token, otp_code, expires_at, ip_address) VALUES (?, ?, ?, ?, ?, ?)",
        [$user['user_id'], $email, $resetToken, $otpHash, $expiresAt, $ipAddress]
    );

    // Lưu token vào session để verify
    $_SESSION['reset_token'] = $resetToken;
    $_SESSION['reset_email'] = $email;
    $_SESSION['last_otp_time_' . $email] = time();

    // Gửi email qua Anubis Mail Hub (template otp_reset, không đặt OTP trong Subject)
    $subject = 'Mã OTP đặt lại mật khẩu - Axeron Sport';
    $fallbackBody = '<p>Xin chào ' . htmlspecialchars($user['full_name']) . ', mã OTP đặt lại mật khẩu của bạn là: <strong>' . htmlspecialchars($otpCode) . '</strong> (hết hạn sau ' . OTP_EXPIRY_MINUTES . ' phút).</p>';
    $emailSent = sendMailHubTemplate(
        $email,
        'otp_reset',
        ['otp' => $otpCode, 'expiresMinutes' => OTP_EXPIRY_MINUTES],
        'vi',
        $subject,
        $fallbackBody
    );

    if ($emailSent) {
        setFlash('success', 'Mã xác thực đã được gửi đến email của bạn.');
    } else {
        setFlash('error', 'Không thể gửi email. Vui lòng thử lại sau.');
    }

    axRedirect(BASE_URL . '/auth/verify-otp.php');
}

// Xử lý VERIFY OTP
if ($action === 'verify_otp') {
    require_once __DIR__ . '/../config/smtp_config.php';

    if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
        setFlash('error', 'Yêu cầu không hợp lệ. Vui lòng thử lại.');
        axRedirect(BASE_URL . '/auth/verify-otp.php');
    }

    $otp = sanitize($input['otp'] ?? '');
    $resetToken = sanitize($input['reset_token'] ?? '');

    if (empty($otp) || empty($resetToken)) {
        setFlash('error', 'Vui lòng nhập mã xác thực');
        axRedirect(BASE_URL . '/auth/verify-otp.php');
    }

    try {
        $db->beginTransaction();

        // Tìm token, sử dụng FOR UPDATE để tránh race condition
        $resetRequest = $db->selectOne(
            "SELECT * FROM password_resets WHERE reset_token = ? AND verified_at IS NULL AND used_at IS NULL FOR UPDATE",
            [$resetToken]
        );

        if (!$resetRequest) {
            $db->commit();
            setFlash('error', 'Yêu cầu không hợp lệ hoặc đã được xử lý');
            axRedirect(BASE_URL . '/auth/verify-otp.php');
        }

        if ($resetRequest['otp_attempts'] >= 5) {
            $db->update("UPDATE password_resets SET used_at = NOW() WHERE id = ?", [$resetRequest['id']]);
            $db->commit();
            unset($_SESSION['reset_token'], $_SESSION['reset_email']);
            error_log("SECURITY ALERT: OTP brute-force locked for token: $resetToken from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN'));
            setFlash('error', 'Bạn đã nhập sai OTP quá 5 lần. Yêu cầu đã bị hủy.');
            axRedirect(BASE_URL . '/auth/forgot-password.php');
        }

        if (!verifyOTPHash($otp, $resetRequest['otp_code'])) {
            $newAttempts = ((int) $resetRequest['otp_attempts']) + 1;
            if ($newAttempts >= 5) {
                $db->update("UPDATE password_resets SET otp_attempts = ?, used_at = NOW() WHERE id = ?", [$newAttempts, $resetRequest['id']]);
                $db->commit();
                unset($_SESSION['reset_token'], $_SESSION['reset_email']);
                error_log("SECURITY ALERT: OTP brute-force locked (5th attempt) for token: $resetToken from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN'));
                setFlash('error', 'Bạn đã nhập sai OTP quá 5 lần. Mã OTP đã bị thu hồi, vui lòng yêu cầu mã mới.');
                axRedirect(BASE_URL . '/auth/forgot-password.php');
            }
            $db->update("UPDATE password_resets SET otp_attempts = ? WHERE id = ?", [$newAttempts, $resetRequest['id']]);
            $db->commit();
            $remaining = 5 - $newAttempts;
            setFlash('error', 'Mã xác thực không đúng. Bạn còn ' . $remaining . ' lần thử.');
            axRedirect(BASE_URL . '/auth/verify-otp.php');
        }

        // Kiểm tra hết hạn
        if (strtotime($resetRequest['expires_at']) < time()) {
            $db->commit();
            setFlash('error', 'Mã xác thực đã hết hạn. Vui lòng yêu cầu mã mới.');
            axRedirect(BASE_URL . '/auth/forgot-password.php');
        }

        // Đánh dấu đã xác thực
        $db->update("UPDATE password_resets SET verified_at = NOW() WHERE id = ?", [$resetRequest['id']]);
        $db->commit();

        // Lưu vào session để reset password
        $_SESSION['reset_user_id'] = $resetRequest['user_id'];
        $_SESSION['reset_verified'] = true;

        axRedirect(BASE_URL . '/auth/reset-password.php');

    } catch (Exception $e) {
        $db->rollback();
        setFlash('error', 'Đã xảy ra lỗi, vui lòng thử lại.');
        axRedirect(BASE_URL . '/auth/verify-otp.php');
    }
}

// Xử lý VERIFY REGISTER OTP
if ($action === 'verify_register_otp') {
    require_once __DIR__ . '/../config/smtp_config.php';

    if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
        setFlash('error', 'Yêu cầu không hợp lệ. Vui lòng thử lại.');
        axRedirect(BASE_URL . '/auth/verify-register-otp.php');
    }

    $otp = sanitize($input['otp'] ?? '');
    $resetToken = sanitize($input['reset_token'] ?? '');

    if (empty($otp) || empty($resetToken)) {
        setFlash('error', 'Vui lòng nhập mã xác thực');
        axRedirect(BASE_URL . '/auth/verify-register-otp.php');
    }

    try {
        $db->beginTransaction();

        $resetRequest = $db->selectOne(
            "SELECT * FROM password_resets WHERE reset_token = ? AND verified_at IS NULL AND used_at IS NULL FOR UPDATE",
            [$resetToken]
        );

        if (!$resetRequest) {
            $db->commit();
            setFlash('error', 'Yêu cầu không hợp lệ hoặc đã được xử lý');
            axRedirect(BASE_URL . '/auth/verify-register-otp.php');
        }

        if ($resetRequest['otp_attempts'] >= 5) {
            $db->update("UPDATE password_resets SET used_at = NOW() WHERE id = ?", [$resetRequest['id']]);
            $db->commit();
            unset($_SESSION['reg_reset_token'], $_SESSION['reg_email']);
            error_log("SECURITY ALERT: OTP register brute-force locked for token: $resetToken from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN'));
            setFlash('error', 'Bạn đã nhập sai OTP quá 5 lần. Vui lòng đăng nhập lại để nhận mã mới.');
            axRedirect(BASE_URL . '/auth/login.php');
        }

        if (!verifyOTPHash($otp, $resetRequest['otp_code'])) {
            $newAttempts = ((int) $resetRequest['otp_attempts']) + 1;
            if ($newAttempts >= 5) {
                $db->update("UPDATE password_resets SET otp_attempts = ?, used_at = NOW() WHERE id = ?", [$newAttempts, $resetRequest['id']]);
                $db->commit();
                unset($_SESSION['reg_reset_token'], $_SESSION['reg_email']);
                error_log("SECURITY ALERT: OTP register brute-force locked (5th attempt) for token: $resetToken from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN'));
                setFlash('error', 'Bạn đã nhập sai OTP quá 5 lần. Mã OTP đã bị thu hồi, vui lòng đăng nhập lại để nhận mã mới.');
                axRedirect(BASE_URL . '/auth/login.php');
            }
            $db->update("UPDATE password_resets SET otp_attempts = ? WHERE id = ?", [$newAttempts, $resetRequest['id']]);
            $db->commit();
            $remaining = 5 - $newAttempts;
            setFlash('error', 'Mã xác thực không đúng. Bạn còn ' . $remaining . ' lần thử.');
            axRedirect(BASE_URL . '/auth/verify-register-otp.php');
        }

        if (strtotime($resetRequest['expires_at']) < time()) {
            $db->commit();
            setFlash('error', 'Mã xác thực đã hết hạn. Vui lòng đăng nhập lại để nhận mã mới.');
            axRedirect(BASE_URL . '/auth/login.php');
        }

        $db->update("UPDATE password_resets SET verified_at = NOW(), used_at = NOW() WHERE id = ?", [$resetRequest['id']]);
        $db->update("UPDATE users SET email_verified = 1 WHERE user_id = ?", [$resetRequest['user_id']]);
        $db->commit();

        unset($_SESSION['reg_token']);
        unset($_SESSION['reg_email']);
        unset($_SESSION['reg_reset_token']);

        $user = $db->selectOne(
            "SELECT u.user_id, u.full_name, u.email, u.role_id, r.role_name
             FROM users u JOIN roles r ON u.role_id = r.role_id WHERE u.user_id = ?",
            [$resetRequest['user_id']]
        );
        loginUser($user);

        if (!empty($_SESSION['cart'])) {
            $cart = $db->selectOne("SELECT cart_id FROM carts WHERE user_id = ?", [$user['user_id']]);
            if ($cart) {
                foreach ($_SESSION['cart'] as $item) {
                    $existing = $db->selectOne(
                        "SELECT cart_item_id, quantity FROM cart_items WHERE cart_id = ? AND variant_id = ?",
                        [$cart['cart_id'], $item['variant_id']]
                    );
                    $variant = $db->selectOne("SELECT stock_quantity FROM product_variants WHERE variant_id = ? AND is_deleted = 0", [$item['variant_id']]);
                    $maxQty = $variant ? $variant['stock_quantity'] : 0;
                    if ($existing) {
                        $newQty = min($existing['quantity'] + $item['quantity'], $maxQty);
                        $db->update("UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?", [$newQty, $existing['cart_item_id']]);
                    } else {
                        $qty = min($item['quantity'], $maxQty);
                        if ($qty > 0) {
                            $db->insert("INSERT INTO cart_items (cart_id, variant_id, quantity) VALUES (?, ?, ?)", [$cart['cart_id'], $item['variant_id'], $qty]);
                        }
                    }
                }
            }
            unset($_SESSION['cart']);
        }

        updateCartCount();
        setFlash('success', 'Xác thực thành công!');

        $targetRedirect = BASE_URL . '/';
        if (!empty($_SESSION['register_redirect'])) {
            $candidateRedirect = $_SESSION['register_redirect'];
            unset($_SESSION['register_redirect']);
            if (isSafeRedirectUrl($candidateRedirect)) {
                $targetRedirect = $candidateRedirect;
            }
        }
        axRedirect($targetRedirect);

    } catch (Exception $e) {
        $db->rollback();
        setFlash('error', 'Đã xảy ra lỗi, vui lòng thử lại.');
        axRedirect(BASE_URL . '/auth/verify-register-otp.php');
    }
}

// Xử lý RESET PASSWORD
if ($action === 'reset_password') {
    if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
        setFlash('error', 'Yêu cầu không hợp lệ. Vui lòng thử lại.');
        axRedirect(BASE_URL . '/auth/reset-password.php');
    }

    $newPassword = $input['new_password'] ?? '';
    $confirmPassword = $input['confirm_password'] ?? '';
    $resetToken = sanitize($input['reset_token'] ?? '');

    // Kiểm tra đã xác thực chưa
    if (empty($_SESSION['reset_verified']) || empty($_SESSION['reset_user_id']) || empty($resetToken)) {
        setFlash('error', 'Phiên xác thực đã hết hạn. Vui lòng thực hiện lại.');
        axRedirect(BASE_URL . '/auth/forgot-password.php');
    }

    $userId = (int) $_SESSION['reset_user_id'];

    // Kiểm tra token chưa bị sử dụng và đã verify trong DB
    $validReset = $db->selectOne(
        "SELECT id FROM password_resets WHERE user_id = ? AND reset_token = ? AND verified_at IS NOT NULL AND used_at IS NULL LIMIT 1",
        [$userId, $resetToken]
    );
    if (!$validReset) {
        unset($_SESSION['reset_token'], $_SESSION['reset_email'], $_SESSION['reset_user_id'], $_SESSION['reset_verified']);
        setFlash('error', 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã được sử dụng.');
        axRedirect(BASE_URL . '/auth/forgot-password.php');
    }

    // Validate strong password policy (matching frontend)
    if (strlen($newPassword) < 8) {
        setFlash('error', 'Mật khẩu mới phải có ít nhất 8 ký tự');
        axRedirect(BASE_URL . '/auth/reset-password.php');
    }
    if (!preg_match('/[A-Z]/', $newPassword)) {
        setFlash('error', 'Mật khẩu mới phải có ít nhất 1 chữ hoa');
        axRedirect(BASE_URL . '/auth/reset-password.php');
    }
    if (!preg_match('/[0-9]/', $newPassword)) {
        setFlash('error', 'Mật khẩu mới phải có ít nhất 1 chữ số');
        axRedirect(BASE_URL . '/auth/reset-password.php');
    }
    if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?`~]/', $newPassword)) {
        setFlash('error', 'Mật khẩu mới phải có ít nhất 1 ký tự đặc biệt');
        axRedirect(BASE_URL . '/auth/reset-password.php');
    }
    if ($newPassword !== $confirmPassword) {
        setFlash('error', 'Mật khẩu xác nhận không khớp');
        axRedirect(BASE_URL . '/auth/reset-password.php');
    }

    // Kiểm tra không được trùng mật khẩu cũ
    $user = $db->selectOne("SELECT password_hash FROM users WHERE user_id = ?", [$userId]);
    if ($user && password_verify($newPassword, $user['password_hash'])) {
        setFlash('error', 'Mật khẩu mới không được giống với mật khẩu hiện tại');
        axRedirect(BASE_URL . '/auth/reset-password.php');
    }

    // Cập nhật mật khẩu, tăng session_version & thu hồi toàn bộ phiên đăng nhập cũ
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    updatePasswordAndRevokeSessions($userId, $hash, false);

    // Đánh dấu đã sử dụng (single-use)
    $db->update("UPDATE password_resets SET used_at = NOW() WHERE id = ?", [$validReset['id']]);

    // Xóa session
    unset($_SESSION['reset_token']);
    unset($_SESSION['reset_email']);
    unset($_SESSION['reset_user_id']);
    unset($_SESSION['reset_verified']);

    setFlash('success', 'Mật khẩu đã được đặt lại thành công. Vui lòng đăng nhập với mật khẩu mới.');
    axRedirect(BASE_URL . '/auth/login.php');
}

// Fallback
axRedirect(BASE_URL . '/auth/login.php');
