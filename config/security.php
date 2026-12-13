<?php
/**
 * Shared Security Helpers - Axeron Sport
 */

if (!function_exists('getRequestCsrfToken')) {
    /**
     * Extract CSRF token from POST body, JSON payload, or HTTP headers (case-insensitive).
     */
    function getRequestCsrfToken(?array $jsonBody = null): string {
        if (isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])) {
            return $_POST['csrf_token'];
        }
        if ($jsonBody !== null && isset($jsonBody['csrf_token']) && is_string($jsonBody['csrf_token'])) {
            return $jsonBody['csrf_token'];
        }
        if (isset($_SERVER['HTTP_X_CSRF_TOKEN']) && is_string($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            return $_SERVER['HTTP_X_CSRF_TOKEN'];
        }
        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            if (is_array($headers)) {
                $lower = array_change_key_case($headers, CASE_LOWER);
                if (isset($lower['x-csrf-token']) && is_string($lower['x-csrf-token'])) {
                    return $lower['x-csrf-token'];
                }
            }
        }
        return '';
    }
}

if (!function_exists('isSafeRedirectUrl')) {
    /**
     * Validate redirect targets to prevent Open Redirect / javascript: URI attacks.
     * Allows relative paths starting with '/' (excluding '//') or same-host URLs matching getTrustedHost().
     */
    function isSafeRedirectUrl(?string $url): bool {
        if (!is_string($url)) {
            return false;
        }
        $url = trim($url);
        if ($url === '' || preg_match('/[\r\n\0]/', $url)) {
            return false;
        }
        // Relative path: must start with '/' and NOT '//' or '/\'
        if ($url[0] === '/') {
            if (strlen($url) > 1 && ($url[1] === '/' || $url[1] === '\\')) {
                return false;
            }
            return true;
        }
        // Full URL: must be http(s) and host must match trusted host
        $parts = parse_url($url);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }
        $scheme = strtolower($parts['scheme']);
        if ($scheme !== 'http' && $scheme !== 'https') {
            return false;
        }
        $trustedHost = function_exists('getTrustedHost') ? strtolower(getTrustedHost()) : 'www.axeronsport.xyz';
        $trustedHostOnly = explode(':', $trustedHost)[0];
        $targetHost = strtolower($parts['host']);
        $allowedHosts = array_unique([$trustedHost, $trustedHostOnly, 'www.axeronsport.xyz', 'axeronsport.xyz']);
        return in_array($targetHost, $allowedHosts, true);
    }
}

if (!function_exists('sanitizeSafeUrl')) {
    /**
     * Allow only http(s):// or relative '/' URLs; block javascript:, data:, vbscript:, etc.
     */
    function sanitizeSafeUrl(?string $url, string $fallback = '#'): string {
        if (!is_string($url)) {
            return $fallback;
        }
        $url = trim($url);
        if ($url === '' || preg_match('/[\r\n\0]/', $url)) {
            return $fallback;
        }
        if ($url[0] === '/') {
            if (strlen($url) > 1 && ($url[1] === '/' || $url[1] === '\\')) {
                return $fallback;
            }
            return $url;
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        return $fallback;
    }
}

if (!function_exists('sanitizeRichHtml')) {
    /**
     * Sanitize rich HTML (articles, product descriptions) using DOMDocument allowlist.
     * Strips scripts, iframes, SVGs, event handlers (on*), and unsafe URI schemes.
     */
    function sanitizeRichHtml(?string $html): string {
        if (!is_string($html) || trim($html) === '') {
            return '';
        }

        $allowedTags = [
            'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'sub', 'sup',
            'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'blockquote', 'pre', 'code', 'hr',
            'a', 'img', 'figure', 'figcaption',
            'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
            'span', 'div'
        ];
        $allowedAttrs = [
            'href', 'src', 'alt', 'title', 'class', 'colspan', 'rowspan',
            'target', 'rel', 'width', 'height'
        ];

        $prevUseErrors = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>' . $html . '</body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prevUseErrors);

        $body = $dom->getElementsByTagName('body')->item(0);
        if (!$body) {
            return htmlspecialchars($html, ENT_QUOTES, 'UTF-8');
        }

        $sanitizeNode = function (DOMNode $node) use (&$sanitizeNode, $dom, $allowedTags, $allowedAttrs) {
            $children = [];
            foreach ($node->childNodes as $child) {
                $children[] = $child;
            }

            foreach ($children as $child) {
                if ($child->nodeType === XML_ELEMENT_NODE) {
                    $tag = strtolower($child->nodeName);
                    if (!in_array($tag, $allowedTags, true)) {
                        // Completely remove dangerous containers like script/style/iframe/svg/object
                        if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'select', 'meta', 'link', 'base'], true)) {
                            $node->removeChild($child);
                            continue;
                        }
                        // Unwrap unknown benign tags by keeping sanitized children
                        $sanitizeNode($child);
                        while ($child->firstChild) {
                            $node->insertBefore($child->firstChild, $child);
                        }
                        $node->removeChild($child);
                        continue;
                    }

                    // Filter attributes
                    if ($child->hasAttributes()) {
                        $attrsToRemove = [];
                        foreach ($child->attributes as $attr) {
                            $attrName = strtolower($attr->nodeName);
                            if (strpos($attrName, 'on') === 0 || !in_array($attrName, $allowedAttrs, true)) {
                                $attrsToRemove[] = $attr->nodeName;
                                continue;
                            }
                            if ($attrName === 'href' || $attrName === 'src') {
                                $safe = sanitizeSafeUrl($attr->nodeValue, '');
                                if ($safe === '') {
                                    $attrsToRemove[] = $attr->nodeName;
                                } else {
                                    $attr->nodeValue = $safe;
                                }
                            }
                        }
                        foreach ($attrsToRemove as $attrName) {
                            $child->removeAttribute($attrName);
                        }
                    }

                    // Enforce noopener noreferrer on target="_blank" links
                    if ($tag === 'a' && $child instanceof DOMElement && strtolower($child->getAttribute('target')) === '_blank') {
                        $child->setAttribute('rel', 'noopener noreferrer');
                    }

                    $sanitizeNode($child);
                } elseif ($child->nodeType === XML_COMMENT_NODE) {
                    $node->removeChild($child);
                }
            }
        };

        $sanitizeNode($body);

        $output = '';
        foreach ($body->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }
        return $output;
    }
}
