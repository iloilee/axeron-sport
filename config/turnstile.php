<?php
/**
 * Cloudflare Turnstile Helper
 * Provides sitekey access, widget rendering, and canonical fail-closed Siteverify.
 */

require_once __DIR__ . '/env.php';

function turnstileSiteKey(): string {
    return trim((string) (getenv('TURNSTILE_SITE_KEY') ?: ''));
}

function turnstileSecretKey(): string {
    return trim((string) (getenv('TURNSTILE_SECRET_KEY') ?: ''));
}

function turnstileAllowedHostnames(): array {
    $raw = trim((string) (getenv('TURNSTILE_HOSTNAMES') ?: 'www.axeronsport.xyz,axeronsport.xyz'));
    if ($raw === '') {
        return [];
    }
    $parts = array_map('trim', explode(',', $raw));
    return array_values(array_filter($parts, static fn($h) => $h !== ''));
}

function isTurnstileEnabled(): bool {
    return turnstileSiteKey() !== '' && turnstileSecretKey() !== '';
}

function renderTurnstileScript(): string {
    if (!isTurnstileEnabled()) {
        return '';
    }
    return '<script>
window.axeronInitTurnstile = function () {
    if (typeof turnstile === "undefined") return;
    var isDark = document.documentElement.classList.contains("dark");
    var lang = document.documentElement.lang === "en" ? "en" : "vi";
    var nodes = document.querySelectorAll(".axeron-turnstile");
    for (var i = 0; i < nodes.length; i++) {
        var el = nodes[i];
        if (el.dataset.widgetId) continue;
        el.dataset.widgetId = turnstile.render(el, {
            sitekey: el.dataset.sitekey,
            action: el.dataset.action || "",
            theme: isDark ? "dark" : "light",
            size: "flexible",
            language: lang
        });
    }
};
window.axeronRefreshTurnstile = function () {
    if (typeof turnstile === "undefined") return;
    var isDark = document.documentElement.classList.contains("dark");
    var lang = document.documentElement.lang === "en" ? "en" : "vi";
    var nodes = document.querySelectorAll(".axeron-turnstile");
    for (var i = 0; i < nodes.length; i++) {
        var el = nodes[i];
        if (el.dataset.widgetId) {
            try { turnstile.remove(el.dataset.widgetId); } catch (e) {}
            delete el.dataset.widgetId;
        }
        el.dataset.widgetId = turnstile.render(el, {
            sitekey: el.dataset.sitekey,
            action: el.dataset.action || "",
            theme: isDark ? "dark" : "light",
            size: "flexible",
            language: lang
        });
    }
};
</script>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=axeronInitTurnstile" async defer></script>';
}

function renderTurnstileWidget(string $action): string {
    if (!isTurnstileEnabled()) {
        return '';
    }
    $siteKey = htmlspecialchars(turnstileSiteKey(), ENT_QUOTES, 'UTF-8');
    $safeAction = htmlspecialchars($action, ENT_QUOTES, 'UTF-8');
    return '<div class="my-3 w-full"><div class="axeron-turnstile w-full" data-sitekey="' . $siteKey . '" data-action="' . $safeAction . '"></div></div>';
}

/**
 * Verify a Cloudflare Turnstile token server-side (fail-closed).
 *
 * @return array{ok: bool, error: string}
 */
function verifyTurnstileToken(?string $token, string $expectedAction, ?string $remoteIp = null): array {
    $secret = turnstileSecretKey();
    $allowedHostnames = turnstileAllowedHostnames();

    if ($secret === '' || empty($allowedHostnames)) {
        error_log('Turnstile verification failed: missing TURNSTILE_SECRET_KEY or TURNSTILE_HOSTNAMES');
        return ['ok' => false, 'error' => 'Xác thực bảo mật chưa được cấu hình.'];
    }

    $token = is_string($token) ? trim($token) : '';
    if ($token === '' || strlen($token) > 2048) {
        return ['ok' => false, 'error' => 'Vui lòng hoàn tất xác thực bảo mật (Turnstile).'];
    }

    if (!function_exists('curl_init')) {
        error_log('Turnstile verification failed: php-curl extension is missing');
        return ['ok' => false, 'error' => 'Lỗi hệ thống khi xác thực bảo mật.'];
    }

    $postFields = [
        'secret' => $secret,
        'response' => $token,
    ];
    if ($remoteIp !== null && $remoteIp !== '') {
        $postFields['remoteip'] = $remoteIp;
    }

    $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_POSTFIELDS => http_build_query($postFields),
    ]);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        error_log("Turnstile siteverify HTTP {$httpCode} error: {$curlError}");
        return ['ok' => false, 'error' => 'Không thể xác thực bảo mật, vui lòng thử lại.'];
    }

    $result = json_decode($response, true);
    if (!is_array($result) || empty($result['success'])) {
        $codes = isset($result['error-codes']) && is_array($result['error-codes'])
            ? implode(',', $result['error-codes'])
            : 'unknown';
        error_log("Turnstile verification rejected: {$codes}");
        return ['ok' => false, 'error' => 'Xác thực bảo mật không hợp lệ hoặc đã hết hạn, vui lòng thử lại.'];
    }

    $actualAction = (string) ($result['action'] ?? '');
    if ($actualAction !== $expectedAction) {
        error_log("Turnstile action mismatch: expected={$expectedAction}, actual={$actualAction}");
        return ['ok' => false, 'error' => 'Xác thực bảo mật không khớp hành động.'];
    }

    $actualHostname = (string) ($result['hostname'] ?? '');
    if (!in_array($actualHostname, $allowedHostnames, true)) {
        error_log("Turnstile hostname mismatch: {$actualHostname}");
        return ['ok' => false, 'error' => 'Tên miền xác thực bảo mật không hợp lệ.'];
    }

    return ['ok' => true, 'error' => ''];
}
