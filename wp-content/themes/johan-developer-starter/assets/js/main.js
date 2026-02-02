/**
 * Johan Developer Starter - Main JavaScript
 * Dark Tech Cyberpunk Theme
 */

(function() {
    'use strict';

    // DOM Ready
    document.addEventListener('DOMContentLoaded', init);

    function init() {
        initMobileMenu();
        initSmoothScroll();
        initHeaderScroll();
        initAnimations();
    }

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const toggle = document.querySelector('.mobile-menu-toggle');
        const nav = document.querySelector('.main-nav');
        const body = document.body;

        if (!toggle || !nav) return;

        toggle.addEventListener('click', function() {
            const isOpen = nav.classList.contains('is-open');
            
            nav.classList.toggle('is-open');
            toggle.classList.toggle('is-active');
            body.classList.toggle('menu-open');
            
            toggle.setAttribute('aria-expanded', !isOpen);
            toggle.setAttribute('aria-label', isOpen ? 'Abrir menú' : 'Cerrar menú');
        });

        // Close menu on link click
        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                nav.classList.remove('is-open');
                toggle.classList.remove('is-active');
                body.classList.remove('menu-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });

        // Close menu on escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && nav.classList.contains('is-open')) {
                nav.classList.remove('is-open');
                toggle.classList.remove('is-active');
                body.classList.remove('menu-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const target = document.querySelector(targetId);
                if (!target) return;
                
                e.preventDefault();
                
                const headerOffset = 100;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            });
        });
    }

    /**
     * Header Scroll Effect
     */
    function initHeaderScroll() {
        const header = document.querySelector('.site-header');
        if (!header) return;

        let lastScroll = 0;
        const scrollThreshold = 100;

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            
            // Add/remove scrolled class
            if (currentScroll > 50) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }

            // Hide/show header on scroll direction
            if (currentScroll > scrollThreshold) {
                if (currentScroll > lastScroll && !header.classList.contains('is-hidden')) {
                    header.classList.add('is-hidden');
                } else if (currentScroll < lastScroll && header.classList.contains('is-hidden')) {
                    header.classList.remove('is-hidden');
                }
            }

            lastScroll = currentScroll;
        }, { passive: true });
    }

    /**
     * Intersection Observer Animations
     */
    function initAnimations() {
        const animatedElements = document.querySelectorAll(
            '.service-card, .post-card, .section-header, .hero-content > *, .ladatam-card'
        );

        if (!animatedElements.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        animatedElements.forEach(el => {
            el.classList.add('animate-on-scroll');
            observer.observe(el);
        });
    }

})();
