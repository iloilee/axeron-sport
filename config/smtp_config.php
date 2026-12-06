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
define('OTP_EXPIRY_MINUTES', 5);
define('OTP_LENGTH', 6);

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
 * Tạo mã OTP ngẫu nhiên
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
