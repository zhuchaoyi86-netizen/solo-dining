document.addEventListener('DOMContentLoaded', function () {
    var selectors = [
        '.restaurant-card',
        '.recipe-card',
        '.card-cute',
        '.detail-card',
        '.filter-panel',
        '.stat-card',
        '.checkin-card',
        '.warm-page-heading'
    ];
    var elements = document.querySelectorAll(selectors.join(','));

    if (!('IntersectionObserver' in window) ||
        window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        elements.forEach(function (element) {
            element.classList.add('is-visible');
        });
        return;
    }

    elements.forEach(function (element, index) {
        element.classList.add('site-reveal');
        element.style.transitionDelay = Math.min(index % 6, 5) * 55 + 'ms';
    });

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

    elements.forEach(function (element) {
        observer.observe(element);
    });
});
