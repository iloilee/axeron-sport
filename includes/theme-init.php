<script>
(function () {
    try {
        var theme = localStorage.getItem('theme');
        if (theme !== 'light') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        var lang = localStorage.getItem('lang');
        document.documentElement.lang = (lang === 'en' || lang === 'vi') ? lang : 'vi';
    } catch (e) {
        document.documentElement.classList.add('dark');
        document.documentElement.lang = 'vi';
    }
})();
</script>
