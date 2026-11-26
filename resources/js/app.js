const closeMobilePanel = (panel, toggle) => {
    if (!panel || !panel.classList.contains('open')) return;
    panel.classList.remove('open');
    if (toggle) {
        toggle.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
    }
};

const initPreloader = () => {
    const preloader = document.querySelector('[data-preloader]');
    if (!preloader) return;

    let hidden = false;
    const isFirstVisit = document.documentElement.classList.contains('first-visit');
    const minimumDisplay = isFirstVisit ? 1400 : 0;
    const startedAt = performance.now();

    const hide = () => {
        if (hidden) return;
        hidden = true;
        const remaining = Math.max(0, minimumDisplay - (performance.now() - startedAt));
        setTimeout(() => {
            preloader.classList.add('is-done');
            setTimeout(() => preloader.remove(), 500);
        }, remaining);
    };

    if (document.readyState === 'complete') {
        hide();
    } else {
        window.addEventListener('load', hide, { once: true });
    }

    window.addEventListener('pageshow', hide, { once: true });
    setTimeout(hide, 6000);
};

const initBackToTop = () => {
    const button = document.querySelector('[data-back-to-top]');
    if (!button) return;

    let ticking = false;
    const update = () => {
        button.classList.toggle('is-visible', window.scrollY > 480);
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(update);
    }, { passive: true });

    button.addEventListener('click', () => {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });

    update();
};

const initHeroSlider = () => {
    const slider = document.querySelector('[data-hero-slider]');
    if (!slider) return;

    const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
    const tabs = Array.from(document.querySelectorAll('[data-hero-tab]'));
    if (slides.length < 2) return;

    const interval = 6500;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0;
    let timer = null;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
        tabs.forEach((tab, i) => {
            const active = i === current;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
        });
    };

    const start = () => {
        if (reduceMotion) return;
        stop();
        timer = setInterval(() => show(current + 1), interval);
    };

    const stop = () => {
        if (timer) clearInterval(timer);
        timer = null;
    };

    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => {
            show(i);
            start();
        });
    });

    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));

    show(0);
    start();
};

const initPasswordToggles = () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        if (!input) return;

        button.addEventListener('click', () => {
            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(reveal));
            button.setAttribute('aria-label', reveal ? button.dataset.labelHide : button.dataset.labelShow);
            button.classList.toggle('is-revealed', reveal);
        });
    });
};

const initPublicSite = () => {
    const navToggle = document.querySelector('[data-nav-toggle]');
    const mobilePanel = document.querySelector('[data-mobile-panel]');

    if (navToggle && mobilePanel) {
        navToggle.addEventListener('click', () => {
            const open = mobilePanel.classList.toggle('open');
            navToggle.classList.toggle('open', open);
            navToggle.setAttribute('aria-expanded', String(open));
        });

        mobilePanel.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => closeMobilePanel(mobilePanel, navToggle));
        });
    }

    const header = document.querySelector('[data-site-header]');
    if (header) {
        let ticking = false;
        const onScroll = () => {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(() => {
                header.classList.toggle('is-scrolled', window.scrollY > 10);
                ticking = false;
            });
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
};

const initReveal = () => {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) return;

    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        items.forEach((item) => item.classList.add('visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -48px 0px' });

    items.forEach((item) => observer.observe(item));
};

const initAdmin = () => {
    const toggle = document.querySelector('[data-admin-toggle]');
    const sidebar = document.querySelector('[data-admin-sidebar]');

    if (toggle && sidebar) {
        toggle.addEventListener('click', () => {
            const open = sidebar.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(open));
        });

        sidebar.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                sidebar.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Confirmer cette action ?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
        const preview = document.querySelector(input.getAttribute('data-preview'));
        if (!preview) return;

        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = () => {
                preview.src = reader.result;
                preview.hidden = false;
            };
            reader.readAsDataURL(file);
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initPreloader();
    initPublicSite();
    initReveal();
    initBackToTop();
    initHeroSlider();
    initPasswordToggles();
    initAdmin();
});
