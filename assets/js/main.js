(function () {
    'use strict';

    initScrollRestoration();
    initMobileMenu();
    initScrollReveal();
    initImageFadeIn();
    initFaqAccordion();
    initNavScrollEffect();
    initSmoothScroll();

    function initScrollRestoration() {
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        const saved = sessionStorage.getItem('scrollY');
        if (saved !== null) {
            window.scrollTo(0, parseInt(saved, 10));
            sessionStorage.removeItem('scrollY');
        }

        document.querySelectorAll('a[href]').forEach((link) => {
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript')) {
                return;
            }

            link.addEventListener('click', () => {
                sessionStorage.setItem('scrollY', String(window.scrollY));
            });
        });
    }
    initScrollRestore();

    function initScrollRestore() {
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        const saved = sessionStorage.getItem('scrollPos');
        if (saved) {
            sessionStorage.removeItem('scrollPos');
            window.scrollTo(0, parseInt(saved, 10));
        }

        document.querySelectorAll('a[href]').forEach((link) => {
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript')) {
                return;
            }

            try {
                const linkUrl = new URL(href, window.location.href);
                const currentUrl = new URL(window.location.href);
                if (linkUrl.origin !== currentUrl.origin) {
                    link.addEventListener('click', () => {
                        sessionStorage.setItem('scrollPos', String(window.scrollY));
                    });
                    return;
                }
                if (linkUrl.pathname !== currentUrl.pathname) {
                    link.addEventListener('click', () => {
                        sessionStorage.setItem('scrollPos', String(window.scrollY));
                    });
                }
            } catch (_e) {
                link.addEventListener('click', () => {
                    sessionStorage.setItem('scrollPos', String(window.scrollY));
                });
            }
        });

        window.addEventListener('beforeunload', () => {
            sessionStorage.setItem('scrollPos', String(window.scrollY));
        });
    }

    function initMobileMenu() {
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const m1 = document.getElementById('m1');
        const m2 = document.getElementById('m2');
        const m3 = document.getElementById('m3');

        if (!menuBtn || !mobileMenu || !m1 || !m2 || !m3) {
            return;
        }

        let menuOpen = false;

        const closeMenu = () => {
            menuOpen = false;
            mobileMenu.classList.remove('op');
            document.body.style.overflow = '';
            m1.style.transform = '';
            m2.style.opacity = '1';
            m3.style.transform = '';
            m3.style.width = '12px';
        };

        menuBtn.addEventListener('click', () => {
            menuOpen = !menuOpen;
            mobileMenu.classList.toggle('op', menuOpen);
            document.body.style.overflow = menuOpen ? 'hidden' : '';

            if (menuOpen) {
                m1.style.transform = 'rotate(45deg) translateY(6px)';
                m2.style.opacity = '0';
                m3.style.transform = 'rotate(-45deg) translateY(-6px)';
                m3.style.width = '20px';
            } else {
                closeMenu();
            }
        });

        mobileMenu.querySelectorAll('a').forEach((anchor) => {
            anchor.addEventListener('click', closeMenu);
        });
    }

    function initScrollReveal() {
        const revealElements = document.querySelectorAll('.rv, .rv-l, .rv-r, .stg');

        if (!revealElements.length || !('IntersectionObserver' in window)) {
            revealElements.forEach((el) => el.classList.add('on'));
            return;
        }

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('on');
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -30px 0px',
        });

        revealElements.forEach((element) => revealObserver.observe(element));
    }

    function initImageFadeIn() {
        document.querySelectorAll('img').forEach((img) => {
            if (img.complete) {
                img.classList.add('loaded');
                return;
            }

            img.addEventListener('load', () => img.classList.add('loaded'), { once: true });
        });
    }

    function initFaqAccordion() {
        const faqItems = document.querySelectorAll('.fi');

        if (!faqItems.length) {
            return;
        }

        faqItems.forEach((item) => {
            const question = item.querySelector('.fq');
            if (!question) {
                return;
            }

            question.addEventListener('click', () => toggleFaq(item));
            question.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    toggleFaq(item);
                }
            });
        });

        function toggleFaq(item) {
            const isOpen = item.classList.contains('op');

            faqItems.forEach((faqItem) => {
                faqItem.classList.remove('op');
                const trigger = faqItem.querySelector('.fq');
                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });

            if (!isOpen) {
                item.classList.add('op');
                const trigger = item.querySelector('.fq');
                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'true');
                }
            }
        }
    }

    function initNavScrollEffect() {
        const nav = document.getElementById('mainNav');

        if (!nav) {
            return;
        }

        window.addEventListener('scroll', () => {
            if (window.scrollY > 60) {
                nav.style.background = 'rgba(249,248,245,0.97)';
            } else {
                nav.style.background = 'rgba(249,248,245,0.92)';
            }
        }, { passive: true });
    }

    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener('click', (event) => {
                const href = anchor.getAttribute('href');
                if (!href || href === '#') {
                    return;
                }

                const target = document.querySelector(href);
                if (!target) {
                    return;
                }

                event.preventDefault();
                const navOffset = 64;
                const top = target.getBoundingClientRect().top + window.scrollY - navOffset;
                window.scrollTo({ top, behavior: 'smooth' });
            });
        });
    }
})();
