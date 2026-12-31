(function () {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('[data-reveal]').forEach(function (el) {
            el.classList.add('is-visible');
        });
        document.documentElement.classList.add('is-ready');
        return;
    }

    document.documentElement.classList.add('js-animate');

    requestAnimationFrame(function () {
        document.documentElement.classList.add('is-ready');
    });

    var reveals = document.querySelectorAll('[data-reveal]');
    if (!reveals.length || !('IntersectionObserver' in window)) {
        reveals.forEach(function (el) {
            el.classList.add('is-visible');
        });
        return;
    }

    var observer = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        {
            root: null,
            rootMargin: '0px 0px -8% 0px',
            threshold: 0.12
        }
    );

    reveals.forEach(function (el, index) {
        if (!el.style.getPropertyValue('--reveal-delay')) {
            el.style.setProperty('--reveal-delay', (Math.min(index % 6, 5) * 0.07) + 's');
        }
        observer.observe(el);
    });
})();
