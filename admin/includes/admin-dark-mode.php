<script>
    // Admin Dark Mode Sync Init (runs before body paint to prevent FOUC)
    (function () {
        const isDark = localStorage.getItem('theme') === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);

        if (isDark) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';

        if (typeof Chart !== 'undefined') {
            Chart.defaults.color = isDark ? '#9aa0a6' : '#6b7280';
            Chart.defaults.borderColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.08)';
        }
    })();
</script>
<style>
    /* Admin Dark Mode Overrides */
    html.dark body {
        background-color: #18191b !important;
        color: #e2e5ea !important;
    }

    /* Sidebar */
    html.dark #sidebar {
        background-color: #1e2022 !important;
        border-right: 1px solid #2f3238;
    }
    html.dark #sidebar .sidebar-link:hover:not(.active) {
        background-color: #2b2e34 !important;
    }
    html.dark #sidebar .border-gray-700 {
        border-color: #2f3238 !important;
    }
    html.dark #sidebar .text-gray-500 {
        color: #8b929e !important;
    }
    html.dark #sidebar img.bg-white {
        background-color: #ffffff !important;
    }

    /* Cards, Modals, Drawers, Toasts & Neutral Surfaces */
    html.dark .bg-white {
        background-color: #222428 !important;
    }
    html.dark .bg-gray-50,
    html.dark .bg-gray-50\/50 {
        background-color: #282b30 !important;
    }
    html.dark .bg-gray-100,
    html.dark .bg-gray-100\/30 {
        background-color: #2c2f36 !important;
    }
    html.dark .bg-gray-200 {
        background-color: #383c44 !important;
    }
    html.dark .bg-gray-300 {
        background-color: #484d57 !important;
    }
    html.dark .bg-gray-900 {
        background-color: #3a3e47 !important;
        color: #f1f3f5 !important;
    }
    html.dark .hover\:bg-gray-800:hover {
        background-color: #4a4f5a !important;
    }
    html.dark .hover\:bg-gray-50:hover,
    html.dark .hover\:bg-gray-50\/70:hover {
        background-color: #2b2e34 !important;
    }
    html.dark .hover\:bg-gray-100:hover,
    html.dark .hover\:bg-gray-200:hover {
        background-color: #353942 !important;
    }

    /* Borders, Dividers & Rings */
    html.dark .border,
    html.dark .border-t,
    html.dark .border-b,
    html.dark .border-l,
    html.dark .border-r,
    html.dark .border-gray-100,
    html.dark .border-gray-200,
    html.dark .border-slate-200 {
        border-color: #32353b !important;
    }
    html.dark .border-gray-300 {
        border-color: #42464f !important;
    }
    html.dark .border-white {
        border-color: #222428 !important;
    }
    html.dark .ring-white {
        --tw-ring-color: #222428 !important;
    }
    html.dark .divide-gray-100 > :not([hidden]) ~ :not([hidden]),
    html.dark .divide-gray-50 > :not([hidden]) ~ :not([hidden]) {
        border-color: #32353b !important;
    }

    /* Accent & Semantic Borders (placed after generic border rules) */
    html.dark .border-l-red-500 {
        border-left-color: #ef4444 !important;
    }
    html.dark .border-l-orange-500 {
        border-left-color: #f97316 !important;
    }
    html.dark .border-l-purple-500 {
        border-left-color: #a855f7 !important;
    }
    html.dark .border-l-4.border-indigo-500,
    html.dark .border-l-indigo-500 {
        border-left-color: #6366f1 !important;
    }
    html.dark .border-red-500 {
        border-color: #ef4444 !important;
    }
    html.dark .border-blue-400 {
        border-color: #60a5fa !important;
    }
    html.dark .border-axeron-red {
        border-color: #BE1E2D !important;
    }
    html.dark .border-red-100,
    html.dark .border-red-200 {
        border-color: rgba(239, 68, 68, 0.35) !important;
    }
    html.dark .border-green-100,
    html.dark .border-green-200 {
        border-color: rgba(34, 197, 94, 0.35) !important;
    }
    html.dark .border-blue-200 {
        border-color: rgba(59, 130, 246, 0.35) !important;
    }
    html.dark .border-yellow-100,
    html.dark .border-yellow-200 {
        border-color: rgba(234, 179, 8, 0.35) !important;
    }
    html.dark .border-orange-200 {
        border-color: rgba(249, 115, 22, 0.35) !important;
    }
    html.dark .hover\:border-gray-300:hover {
        border-color: #555a66 !important;
    }
    html.dark .hover\:border-blue-300:hover {
        border-color: rgba(96, 165, 250, 0.5) !important;
    }

    /* 3-Level Text Hierarchy */
    html.dark .text-gray-900,
    html.dark .text-slate-900,
    html.dark .text-gray-800 {
        color: #f1f3f5 !important;
    }
    html.dark .text-gray-700,
    html.dark .text-gray-600 {
        color: #c8cdd5 !important;
    }
    html.dark .text-gray-500,
    html.dark .text-slate-500 {
        color: #9aa0a6 !important;
    }
    html.dark .text-gray-400 {
        color: #808690 !important;
    }
    html.dark .text-gray-300,
    html.dark .text-gray-200 {
        color: #525761 !important;
    }
    html.dark .hover\:text-gray-600:hover,
    html.dark .hover\:text-gray-700:hover,
    html.dark .hover\:text-gray-800:hover,
    html.dark .group:hover .group-hover\:text-gray-600 {
        color: #f1f3f5 !important;
    }
    html.dark .text-axeron-red {
        color: #f87171 !important;
    }
    html.dark #sidebar .text-axeron-red {
        color: #ef4444 !important;
    }

    /* Form Inputs, Selects & Textareas */
    html.dark input:not([type="checkbox"]):not([type="radio"]):not([type="color"]):not([type="range"]),
    html.dark select,
    html.dark textarea {
        background-color: #1b1d20 !important;
        color: #f1f3f5 !important;
        border-color: #3f434b !important;
    }
    html.dark input::placeholder,
    html.dark textarea::placeholder {
        color: #808690 !important;
    }
    html.dark select option {
        background-color: #222428;
        color: #f1f3f5;
    }

    /* Semantic Tinted Surfaces, Badges & KPI Icons */
    html.dark .bg-blue-50,
    html.dark .bg-blue-50\/50,
    html.dark .bg-blue-100 {
        background-color: rgba(59, 130, 246, 0.16) !important;
    }
    html.dark .hover\:bg-blue-50:hover,
    html.dark .hover\:bg-blue-50\/50:hover {
        background-color: rgba(59, 130, 246, 0.24) !important;
    }
    html.dark .text-blue-600,
    html.dark .text-blue-700,
    html.dark .text-blue-800,
    html.dark .hover\:text-blue-800:hover,
    html.dark .group:hover .group-hover\:text-blue-600,
    html.dark .group:hover .group-hover\:text-blue-800 {
        color: #93c5fd !important;
    }

    html.dark .bg-green-50,
    html.dark .bg-green-100,
    html.dark .bg-emerald-50 {
        background-color: rgba(34, 197, 94, 0.16) !important;
    }
    html.dark .hover\:bg-green-50:hover {
        background-color: rgba(34, 197, 94, 0.24) !important;
    }
    html.dark .text-green-600,
    html.dark .text-green-700,
    html.dark .text-green-800,
    html.dark .text-emerald-600,
    html.dark .hover\:text-green-600:hover,
    html.dark .group:hover .group-hover\:text-green-600 {
        color: #86efac !important;
    }

    html.dark .bg-yellow-50,
    html.dark .bg-yellow-100,
    html.dark .bg-amber-50 {
        background-color: rgba(234, 179, 8, 0.16) !important;
    }
    html.dark .text-yellow-600,
    html.dark .text-yellow-700,
    html.dark .text-yellow-800,
    html.dark .text-amber-600 {
        color: #fde047 !important;
    }

    html.dark .bg-red-50,
    html.dark .bg-red-100 {
        background-color: rgba(239, 68, 68, 0.16) !important;
    }
    html.dark .hover\:bg-red-50:hover {
        background-color: rgba(239, 68, 68, 0.24) !important;
    }
    html.dark .bg-red-200 {
        background-color: rgba(239, 68, 68, 0.28) !important;
    }
    html.dark .hover\:bg-red-200:hover {
        background-color: rgba(239, 68, 68, 0.36) !important;
    }
    html.dark .text-red-600,
    html.dark .text-red-700,
    html.dark .text-red-800,
    html.dark .text-red-900,
    html.dark .hover\:text-red-600:hover,
    html.dark .hover\:text-red-700:hover {
        color: #fca5a5 !important;
    }

    html.dark .bg-orange-50,
    html.dark .bg-orange-100 {
        background-color: rgba(249, 115, 22, 0.16) !important;
    }
    html.dark .text-orange-600,
    html.dark .text-orange-800 {
        color: #fdba74 !important;
    }

    html.dark .bg-purple-50,
    html.dark .bg-purple-100 {
        background-color: rgba(168, 85, 247, 0.16) !important;
    }
    html.dark .text-purple-600,
    html.dark .text-purple-700,
    html.dark .text-purple-800 {
        color: #d8b4fe !important;
    }

    html.dark .bg-indigo-50,
    html.dark .bg-indigo-100 {
        background-color: rgba(99, 102, 241, 0.16) !important;
    }
    html.dark .text-indigo-600,
    html.dark .text-indigo-700,
    html.dark .text-indigo-800,
    html.dark .group:hover .group-hover\:text-indigo-700 {
        color: #a5b4fc !important;
    }

    html.dark .bg-teal-50,
    html.dark .bg-teal-100 {
        background-color: rgba(20, 184, 166, 0.16) !important;
    }
    html.dark .text-teal-600,
    html.dark .text-teal-800 {
        color: #5eead4 !important;
    }

    /* Smart Insights Banner Gradient */
    html.dark .from-red-50.via-rose-50.to-red-50 {
        background-image: linear-gradient(to right, rgba(190, 30, 45, 0.18), rgba(225, 29, 72, 0.12), rgba(190, 30, 45, 0.18)) !important;
    }

    /* Shadows & Scrollbar */
    html.dark .shadow-sm {
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.35) !important;
    }
    html.dark .shadow-md {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.45), 0 2px 4px -2px rgba(0, 0, 0, 0.35) !important;
    }
    html.dark .shadow-lg {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5), 0 4px 6px -4px rgba(0, 0, 0, 0.4) !important;
    }
    html.dark .shadow-xl,
    html.dark .shadow-2xl {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.6), 0 8px 10px -6px rgba(0, 0, 0, 0.5) !important;
    }
    html.dark .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    html.dark .custom-scrollbar::-webkit-scrollbar-track {
        background: #1b1d20;
    }
    html.dark .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #3f434b;
        border-radius: 3px;
    }
    html.dark .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #555a66;
    }
</style>
<script>
    window.getAdminChartColors = function () {
        const isDark = document.documentElement.classList.contains('dark');
        return {
            isDark: isDark,
            textColor: isDark ? '#9aa0a6' : '#6b7280',
            gridColor: isDark ? 'rgba(255, 255, 255, 0.08)' : '#f3f4f6',
            surfaceBg: isDark ? '#222428' : '#ffffff',
            tooltipBg: isDark ? 'rgba(17, 19, 23, 0.96)' : 'rgba(26, 26, 26, 0.9)',
            tooltipBorder: isDark ? '#32353b' : 'transparent'
        };
    };

    window.applyAdminChartTheme = function (chart, isDark) {
        if (!chart || !chart.options) return;
        const colors = window.getAdminChartColors();
        const darkMode = typeof isDark === 'boolean' ? isDark : colors.isDark;
        const textColor = darkMode ? '#9aa0a6' : '#6b7280';
        const gridColor = darkMode ? 'rgba(255, 255, 255, 0.08)' : '#f3f4f6';
        const surfaceBg = darkMode ? '#222428' : '#ffffff';

        if (chart.options.scales) {
            Object.keys(chart.options.scales).forEach(function (axisKey) {
                const scale = chart.options.scales[axisKey];
                if (!scale || scale.display === false) return;
                scale.ticks = scale.ticks || {};
                scale.ticks.color = textColor;
                scale.grid = scale.grid || {};
                if (scale.grid.display !== false) {
                    scale.grid.color = gridColor;
                }
                scale.border = scale.border || {};
                scale.border.color = gridColor;
            });
        }

        if (chart.options.plugins && chart.options.plugins.legend && chart.options.plugins.legend.display !== false) {
            chart.options.plugins.legend.labels = chart.options.plugins.legend.labels || {};
            chart.options.plugins.legend.labels.color = darkMode ? '#c8cdd5' : '#4b5563';
        }

        const chartType = chart.config && chart.config.type;
        if (chart.data && Array.isArray(chart.data.datasets)) {
            chart.data.datasets.forEach(function (ds) {
                if ((chartType === 'doughnut' || chartType === 'pie') && ds.borderWidth !== 0) {
                    ds.borderColor = surfaceBg;
                }
                if (chartType === 'line') {
                    if (ds.pointBackgroundColor === '#ffffff' || ds.pointBackgroundColor === '#222428') {
                        ds.pointBackgroundColor = surfaceBg;
                    }
                    if (ds.pointHoverBorderColor === '#ffffff' || ds.pointHoverBorderColor === '#222428') {
                        ds.pointHoverBorderColor = surfaceBg;
                    }
                }
            });
        }
    };

    window.syncAdminChartsTheme = function (isDark) {
        if (typeof Chart === 'undefined') return;
        const darkMode = typeof isDark === 'boolean'
            ? isDark
            : document.documentElement.classList.contains('dark');

        Chart.defaults.color = darkMode ? '#9aa0a6' : '#6b7280';
        Chart.defaults.borderColor = darkMode ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.08)';

        const instances = Chart.instances ? Object.values(Chart.instances) : [];
        instances.forEach(function (chart) {
            window.applyAdminChartTheme(chart, darkMode);
            chart.update('none');
        });
    };

    window.updateAdminDarkModeUI = function (isDark) {
        const headerIcon = document.getElementById('admin-dark-icon-header');
        const headerBtn = document.getElementById('admin-dark-btn-header');
        if (headerIcon) {
            headerIcon.textContent = isDark ? 'light_mode' : 'dark_mode';
        }
        if (headerBtn) {
            headerBtn.title = isDark ? 'Chuyển sang giao diện Sáng' : 'Chuyển sang giao diện Tối';
        }

        const sidebarIcon = document.getElementById('admin-dark-icon-sidebar');
        const sidebarText = document.getElementById('admin-dark-text-sidebar');
        const sidebarBtn = document.getElementById('admin-dark-btn-sidebar');
        if (sidebarIcon) {
            sidebarIcon.textContent = isDark ? 'light_mode' : 'dark_mode';
        }
        if (sidebarText) {
            sidebarText.textContent = isDark ? 'Giao diện Sáng' : 'Giao diện Tối';
        }
        if (sidebarBtn) {
            sidebarBtn.title = isDark ? 'Chuyển sang giao diện Sáng' : 'Chuyển sang giao diện Tối';
        }
    };

    window.toggleAdminDarkMode = function () {
        const isDark = document.documentElement.classList.toggle('dark');
        document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        window.updateAdminDarkModeUI(isDark);
        window.syncAdminChartsTheme(isDark);
    };

    document.addEventListener('DOMContentLoaded', function () {
        const isDark = document.documentElement.classList.contains('dark');
        window.updateAdminDarkModeUI(isDark);
        setTimeout(function () {
            window.syncAdminChartsTheme(document.documentElement.classList.contains('dark'));
        }, 0);
    });

    window.addEventListener('storage', function (e) {
        if (e.key === 'theme') {
            const isDark = e.newValue === 'dark' ||
                (!e.newValue && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
            window.updateAdminDarkModeUI(isDark);
            window.syncAdminChartsTheme(isDark);
        }
    });
</script>
