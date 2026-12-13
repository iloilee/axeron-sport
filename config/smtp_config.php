<?php
/**
 * SMTP Configuration - Cấu hình email SMTP
 *
 * Hướng dẫn cấu hình:
 * 1. Gmail: Bật 2-Factor Authentication và tạo App Password tại https://myaccount.google.com/security
 * 2. SMTP Server: smtp.gmail.com
 * 3. Port: 587 (TLS) hoặc 465 (SSL)
 * 4. Username: Email Gmail của bạn
 * 5. Password: App Password (không phải mật khẩu thường)
 */

// Load .env and PHPMailer
require_once __DIR__ . '/env.php';
require_once __DIR__ . '/../vendor/PHPMailer/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/SMTP/SMTP.php';
require_once __DIR__ . '/../vendor/PHPMailer/Exception/Exception.php';

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Cấu hình Anubis Mail Hub (ưu tiên nếu có MAIL_HUB_API_KEY)
define('MAIL_HUB_URL', getenv('MAIL_HUB_URL') ?: 'https://mail-api.anubis.id.vn');
define('MAIL_HUB_API_KEY', getenv('MAIL_HUB_API_KEY') ?: '');
define('MAIL_HUB_APP', getenv('MAIL_HUB_APP') ?: 'axeronsport');

// Cấu hình SMTP dự phòng - THAY ĐỔI THEO THÔNG TIN CỦA BẠN
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.gmail.com');
define('SMTP_PORT', getenv('SMTP_PORT') ?: 587);
define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: '');        // Lấy từ .env
define('SMTP_PASSWORD', getenv('SMTP_PASSWORD') ?: '');        // Lấy từ .env
define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') ?: 'Axeron Sports');
define('SMTP_FROM_EMAIL', getenv('SMTP_FROM_EMAIL') ?: 'noreply@axeron.com');
define('SMTP_ENCRYPTION', getenv('SMTP_ENCRYPTION') ?: 'tls');

// Cấu hình OTP
define('OTP_EXPIRY_MINUTES', 10);
define('OTP_LENGTH', 6);
$envOtpSecret = trim((string) (getenv('OTP_HMAC_SECRET') ?: ''));
if ($envOtpSecret === '') {
    $host = strtolower(trim($_SERVER['HTTP_HOST'] ?? ''));
    $isLocal = ($host === '' || preg_match('/^(localhost|127\.0\.0\.1)(:\d{1,5})?$/', $host));
    if (!$isLocal) {
        error_log('CRITICAL: OTP_HMAC_SECRET is not configured in production environment.');
        throw new RuntimeException('OTP_HMAC_SECRET must be configured.');
    }
    $envOtpSecret = hash('sha256', __DIR__ . '|axeron-local-dev-otp');
}
define('OTP_HMAC_SECRET', $envOtpSecret);

/**
 * Gửi email sử dụng PHPMailer
 *
 * @param string $to      Email người nhận
 * @param string $subject Tiêu đề email
 * @param string $body    Nội dung email (HTML)
 * @param string $altBody Nội dung thay thế (plain text)
 * @return bool
 */
function sendEmail($to, $subject, $body, $altBody = '') {
    $mailHubKey = trim((string) MAIL_HUB_API_KEY);
    if ($mailHubKey !== '') {
        if (!function_exists('curl_init')) {
            error_log('Anubis Mail Hub sendEmail failed: php-curl extension is missing');
            return false;
        }

        $endpoint = rtrim((string) MAIL_HUB_URL, '/') . '/v1/send';
        $payload = json_encode([
            'app' => MAIL_HUB_APP,
            'template' => 'raw',
            'to' => $to,
            'data' => [
                'subject' => (string) $subject,
                'html' => (string) $body,
                'text' => $altBody !== '' ? (string) $altBody : strip_tags((string) $body),
            ],
        ], JSON_UNESCAPED_UNICODE);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-API-Key: ' . $mailHubKey,
            ],
            CURLOPT_POSTFIELDS => $payload,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            error_log("Anubis Mail Hub curl error (to: {$to}): {$curlError}");
            return false;
        }

        $decoded = json_decode($response, true);
        if ($httpCode >= 200 && $httpCode < 300 && !empty($decoded['ok'])) {
            return true;
        }

        error_log("Anubis Mail Hub HTTP {$httpCode} (to: {$to}): " . substr($response, 0, 400));
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        // Cấu hình debug (0 = tắt, 1 = client, 2 = client và server)
        $mail->SMTPDebug = 0;
        $mail->Debugoutput = function($str, $level) {
            error_log("PHPMailer: $str");
        };

        // Cấu hình SMTP
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        // Người gửi
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);

        // Người nhận
        $mail->addAddress($to);

        // Nội dung
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = $altBody ?: strip_tags($body);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("SMTP sendEmail failed (to: {$to}): " . $mail->ErrorInfo . " | " . $e->getMessage());
        return false;
    }
}

/**
 * Gửi email qua Anubis Mail Hub sử dụng template chuẩn (otp_reset, verify_email, notification)
 *
 * @param string $to              Email người nhận
 * @param string $template        Tên template ('otp_reset' | 'verify_email' | 'notification')
 * @param array  $data            Dữ liệu template
 * @param string $lang            Ngôn ngữ ('vi' | 'en')
 * @param string $fallbackSubject Tiêu đề dự phòng nếu dùng SMTP
 * @param string $fallbackHtml    Nội dung HTML dự phòng nếu dùng SMTP
 * @return bool
 */
function sendMailHubTemplate($to, $template, $data = [], $lang = 'vi', $fallbackSubject = '', $fallbackHtml = '') {
    $mailHubKey = trim((string) MAIL_HUB_API_KEY);
    if ($mailHubKey !== '') {
        if (!function_exists('curl_init')) {
            error_log('Anubis Mail Hub sendMailHubTemplate failed: php-curl extension is missing');
            return false;
        }

        $endpoint = rtrim((string) MAIL_HUB_URL, '/') . '/v1/send';
        $payload = json_encode([
            'app' => MAIL_HUB_APP,
            'template' => (string) $template,
            'lang' => ($lang === 'en') ? 'en' : 'vi',
            'to' => (string) $to,
            'data' => $data,
        ], JSON_UNESCAPED_UNICODE);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-API-Key: ' . $mailHubKey,
            ],
            CURLOPT_POSTFIELDS => $payload,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            error_log("Anubis Mail Hub curl error (to: {$to}): {$curlError}");
            return false;
        }

        $decoded = json_decode($response, true);
        if ($httpCode >= 200 && $httpCode < 300 && !empty($decoded['ok'])) {
            return true;
        }

        error_log("Anubis Mail Hub HTTP {$httpCode} (to: {$to}): " . substr($response, 0, 400));
        return false;
    }

    if ($fallbackSubject === '' && $fallbackHtml === '') {
        error_log("sendMailHubTemplate fallback skipped: MAIL_HUB_API_KEY missing and no fallback provided (to: {$to})");
        return false;
    }

    return sendEmail($to, $fallbackSubject, $fallbackHtml);
}

/**
 * Băm mã OTP bằng HMAC-SHA256 (không lưu plaintext vào DB)
 */
function hashOTP($otp) {
    return hash_hmac('sha256', trim((string) $otp), OTP_HMAC_SECRET);
}

/**
 * Xác thực mã OTP với digest HMAC-SHA256 bằng hash_equals
 */
function verifyOTPHash($inputOtp, $storedHash) {
    $storedHash = trim((string) $storedHash);
    if ($storedHash === '' || !is_string($inputOtp)) {
        return false;
    }
    $computed = hashOTP($inputOtp);
    return hash_equals($storedHash, $computed);
}

/**
 * Tạo mã OTP ngẫu nhiên (CSPRNG)
 *
 * @param int $length Độ dài mã
 * @return string
 */
function generateOTP($length = 6) {
    return str_pad((string)random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
}

/**
 * Tạo token reset mật khẩu ngẫu nhiên
 *
 * @return string
 */
function generateResetToken() {
    return bin2hex(random_bytes(32));
}
