<?php
/**
 * Simple Rate Limiting System
 * Giới hạn số lượng request theo IP và Endpoint để chống Spam / DDoS
 */

function getRateLimitClientIp(): string {
    $remoteAddr = trim((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'));

    // Only trust proxy headers when REMOTE_ADDR is a private/loopback reverse proxy (e.g., Docker/Cloudflared/Nginx)
    $isTrustedProxy = filter_var($remoteAddr, FILTER_VALIDATE_IP) !== false
        && filter_var($remoteAddr, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;

    if ($isTrustedProxy) {
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $cfIp = trim((string) $_SERVER['HTTP_CF_CONNECTING_IP']);
            if (filter_var($cfIp, FILTER_VALIDATE_IP) !== false) {
                return $cfIp;
            }
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $parts = array_map('trim', explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR']));
            if (!empty($parts[0]) && filter_var($parts[0], FILTER_VALIDATE_IP) !== false) {
                return $parts[0];
            }
        }
    }

    return filter_var($remoteAddr, FILTER_VALIDATE_IP) !== false ? $remoteAddr : '0.0.0.0';
}

function checkRateLimit($endpoint, $maxRequests = 60, $timeWindow = 60) {
    $ip = getRateLimitClientIp();

    $cacheDir = __DIR__ . '/../logs/rate_limit/';
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0750, true);
    }

    $key = md5($ip . '_' . $endpoint);
    $file = $cacheDir . $key . '.json';

    $now = time();
    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return;
    }

    if (!@flock($fp, LOCK_EX)) {
        @fclose($fp);
        return;
    }

    $content = stream_get_contents($fp);
    $data = $content ? (json_decode($content, true) ?: []) : [];
    if (!is_array($data)) {
        $data = [];
    }

    // Xóa các request đã quá hạn (ngoài timeWindow)
    $data = array_values(array_filter($data, function ($timestamp) use ($now, $timeWindow) {
        return is_numeric($timestamp) && ($now - (int) $timestamp) < $timeWindow;
    }));

    // Kiểm tra giới hạn
    if (count($data) >= $maxRequests) {
        @flock($fp, LOCK_UN);
        @fclose($fp);
        header('HTTP/1.1 429 Too Many Requests');
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Bạn đã gửi quá nhiều yêu cầu. Vui lòng thử lại sau ít phút!',
            'error_code' => 'RATE_LIMIT_EXCEEDED'
        ]);
        exit;
    }

    // Thêm request hiện tại và lưu lại atomically dưới lock
    $data[] = $now;
    rewind($fp);
    ftruncate($fp, 0);
    fwrite($fp, json_encode($data));
    fflush($fp);
    @flock($fp, LOCK_UN);
    @fclose($fp);
}
