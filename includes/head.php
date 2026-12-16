<?php
if (!isset($settings)) {
    $_headDb = db();
    $_headRaw = $_headDb->select("SELECT setting_key, setting_value FROM site_settings WHERE is_public = 1");
    $settings = [];
    foreach ($_headRaw as $s) {
        $settings[$s['setting_key']] = $s['setting_value'];
    }
}
$siteFaviconUrl = $settings['site_favicon'] ?? '/assets/images/logo-axeron.jpg';
if (strpos($siteFaviconUrl, 'http') !== 0 && !empty($siteFaviconUrl)) {
    $siteFaviconUrl = (defined('BASE_URL') ? BASE_URL : '') . (strpos($siteFaviconUrl, '/') === 0 ? '' : '/') . $siteFaviconUrl;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <?php include __DIR__ . '/theme-init.php'; ?>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?= htmlspecialchars(generateCsrfToken()) ?>">
    <script>
    (function() {
        if (window.__axeronCsrfFetchPatched) return;
        window.__axeronCsrfFetchPatched = true;
        const origFetch = window.fetch;
        window.fetch = function(resource, config) {
            config = config || {};
            const method = (config.method || 'GET').toUpperCase();
            if (method !== 'GET' && method !== 'HEAD') {
                const urlStr = typeof resource === 'string' ? resource : (resource && resource.url ? resource.url : '');
                const isSameOrigin = !urlStr || urlStr.startsWith('/') || urlStr.startsWith(window.location.origin);
                if (isSameOrigin) {
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    const token = meta ? meta.getAttribute('content') : '';
                    if (token) {
                        if (config.headers instanceof Headers) {
                            if (!config.headers.has('X-CSRF-Token')) config.headers.set('X-CSRF-Token', token);
                        } else {
                            config.headers = Object.assign({}, config.headers || {});
                            if (!config.headers['X-CSRF-Token'] && !config.headers['x-csrf-token']) {
                                config.headers['X-CSRF-Token'] = token;
                            }
                        }
                    }
                }
            }
            return origFetch.call(this, resource, config);
        };
    })();
    </script>
    <?php
        $defaultSiteName = $settings['site_name'] ?? 'Axeron Sport';
        $defaultTagline = $settings['site_tagline'] ?? 'Dụng cụ thể thao chuyên nghiệp';
        if (isset($pageTitle) && trim((string) $pageTitle) !== '') {
            $cleanTitle = preg_replace('/\s*-\s*Axeron(\s+Sport(s)?)?$/iu', '', trim((string) $pageTitle));
            $displayTitle = htmlspecialchars($defaultSiteName) . ' | ' . htmlspecialchars($cleanTitle);
        } else {
            $displayTitle = htmlspecialchars($defaultSiteName) . ' | ' . htmlspecialchars($defaultTagline);
        }
    ?>
    <title><?= $displayTitle ?></title>
    <?php
        $seoDesc = isset($pageDescription) && trim((string) $pageDescription) !== ''
            ? trim((string) $pageDescription)
            : ($settings['site_description'] ?? 'Axeron Sport — Cửa hàng dụng cụ thể thao chuyên nghiệp, chính hãng.');
        $reqPath = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
        $isPrivatePath = strpos($reqPath, '/admin') === 0 || strpos($reqPath, '/auth') === 0;
    ?>
    <meta name="description" content="<?= htmlspecialchars($seoDesc) ?>" />
    <link rel="canonical" href="https://axeronsport.xyz<?= htmlspecialchars($reqPath) ?>" />
    <meta name="robots" content="<?= $isPrivatePath ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1' ?>" />
    <link rel="icon" href="<?= htmlspecialchars($siteFaviconUrl) ?>" />
    <!-- Compiled Tailwind CSS -->
    <link rel="stylesheet" href="<?= (defined('BASE_URL') ? BASE_URL : '') ?>/assets/css/output.css?v=<?= filemtime(__DIR__ . '/../assets/css/output.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin/>
    <link href="https://unpkg.com" rel="preconnect"/>
    <link href="https://res.cloudinary.com" rel="preconnect"/>
    <link rel="dns-prefetch" href="https://res.cloudinary.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Noto+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<?php $bodyClass = $bodyClass ?? 'bg-background text-on-background font-body-md antialiased'; ?>
<body class="<?= htmlspecialchars($bodyClass) ?>">
