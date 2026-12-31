(function () {
    var STORAGE_KEY = 'chandila-theme';

    function getPreferred() {
        try {
            var saved = localStorage.getItem(STORAGE_KEY);
            if (saved === 'light' || saved === 'dark') return saved;
        } catch (e) {}
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            return 'dark';
        }
        return 'light';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        try {
            localStorage.setItem(STORAGE_KEY, theme);
        } catch (e) {}

        document.querySelectorAll('[data-logo-light][data-logo-dark]').forEach(function (img) {
            var next = theme === 'dark' ? img.getAttribute('data-logo-dark') : img.getAttribute('data-logo-light');
            if (next && img.getAttribute('src') !== next) {
                img.setAttribute('src', next);
            }
        });

        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            var isDark = theme === 'dark';
            btn.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.title = isDark ? 'Light mode' : 'Dark mode';
        });
    }

    function toggleTheme() {
        var current = document.documentElement.getAttribute('data-theme') || getPreferred();
        applyTheme(current === 'dark' ? 'light' : 'dark');
    }

    applyTheme(getPreferred());

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-theme-toggle]');
        if (btn) {
            e.preventDefault();
            toggleTheme();
        }
    });

    if (window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
            try {
                if (localStorage.getItem(STORAGE_KEY)) return;
            } catch (err) {}
            applyTheme(e.matches ? 'dark' : 'light');
        });
    }
})();
