<?php
/**
 * Auth UI Helpers
 * Shared Theme/Language header controls and accessible Eye/EyeOff password toggle buttons.
 */

if (!function_exists('renderAuthTopControls')) {
    function renderAuthTopControls(): string {
        return '<div class="flex items-center gap-2">'
            . '<button type="button" onclick="toggleLang()" data-lang-toggle aria-label="Chuyển ngôn ngữ sang Tiếng Anh" '
            . 'class="px-2.5 py-1.5 rounded-lg border border-outline-variant/60 text-xs font-bold tracking-wide text-on-surface hover:border-axeron-red hover:text-axeron-red transition-colors focus:outline-none">'
            . '<span data-lang-badge>VI</span>'
            . '</button>'
            . '<button type="button" onclick="toggleAuthTheme()" aria-label="Toggle Dark Mode" '
            . 'class="p-1.5 rounded-lg border border-outline-variant/60 text-on-surface hover:border-axeron-red hover:text-axeron-red transition-colors focus:outline-none flex items-center justify-center">'
            . '<span class="material-symbols-outlined text-[20px]" id="auth-theme-icon">light_mode</span>'
            . '</button>'
            . '</div>';
    }
}

if (!function_exists('renderAuthFooterScripts')) {
    function renderAuthFooterScripts(): string {
        $base = defined('BASE_URL') ? BASE_URL : '';
        $ver = @filemtime(__DIR__ . '/../js/i18n.js') ?: time();
        return '<script src="' . htmlspecialchars($base, ENT_QUOTES, 'UTF-8') . '/js/i18n.js?v=' . $ver . '"></script>' . "\n"
            . '<script>'
            . 'function syncAuthThemeIcon(){'
            . 'var icon=document.getElementById("auth-theme-icon");'
            . 'if(icon){icon.textContent=document.documentElement.classList.contains("dark")?"light_mode":"dark_mode";}'
            . '}'
            . 'function toggleAuthTheme(){'
            . 'var isDark=document.documentElement.classList.toggle("dark");'
            . 'try{localStorage.setItem("theme",isDark?"dark":"light");}catch(e){}'
            . 'syncAuthThemeIcon();'
            . 'if(typeof window.axeronRefreshTurnstile==="function"){window.axeronRefreshTurnstile();}'
            . '}'
            . 'document.addEventListener("DOMContentLoaded",syncAuthThemeIcon);'
            . '</script>';
    }
}

if (!function_exists('renderPasswordToggleButton')) {
    function renderPasswordToggleButton(string $inputId): string {
        $safeId = htmlspecialchars($inputId, ENT_QUOTES, 'UTF-8');
        // Lucide Eye & EyeOff SVGs
        $eyeSvg = '<svg class="pw-eye-open hidden w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>'
            . '<circle cx="12" cy="12" r="3"/>'
            . '</svg>';
        $eyeOffSvg = '<svg class="pw-eye-closed w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>'
            . '<path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>'
            . '<path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>'
            . '<path d="m2 2 20 20"/>'
            . '</svg>';
        return '<button type="button" data-pw-toggle aria-pressed="false" aria-label="Hiện mật khẩu" '
            . 'onclick="toggleAxeronPassword(this, \'' . $safeId . '\')" '
            . 'class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline hover:text-on-surface transition-colors focus:outline-none">'
            . $eyeSvg . $eyeOffSvg
            . '</button>';
    }
}
