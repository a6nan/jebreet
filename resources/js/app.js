(function () {
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || !('IntersectionObserver' in window)) {
        return;
    }

    document.documentElement.classList.add('js-motion');

    function initReveal() {
        document.querySelectorAll('[data-reveal-stagger]').forEach(function (group) {
            let idx = 0;
            Array.from(group.children).forEach(function (child) {
                if (child.hasAttribute('data-reveal')) {
                    child.style.transitionDelay = Math.min(idx * 45, 180) + 'ms';
                    idx++;
                }
            });
        });

        const targets = document.querySelectorAll('[data-reveal]');
        if (!targets.length) return;

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        }, {
            rootMargin: '0px 0px -6% 0px',
            threshold: 0.06,
        });

        const cutoff = window.innerHeight * 0.96;
        targets.forEach(function (el) {
            if (el.getBoundingClientRect().top < cutoff) {
                el.classList.add('is-revealed');
            } else {
                observer.observe(el);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initReveal);
    } else {
        initReveal();
    }
})();
