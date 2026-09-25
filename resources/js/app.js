import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Universal Smooth Scroll Reveal & Staggered Entrance Engine
 * Compliant with Anti-Slop principles: Silky 60fps, no cartoon bounciness, tasteful medical motion.
 */
function initScrollReveal() {
    // Respect user's motion preference
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(el => {
            el.classList.add('is-visible');
        });
        return;
    }

    // 1. Stagger items inside grids
    document.querySelectorAll('.grid').forEach(grid => {
        const children = Array.from(grid.children);
        children.forEach((child, index) => {
            if (!child.classList.contains('reveal') && !child.classList.contains('reveal-left') && !child.classList.contains('reveal-right') && !child.classList.contains('reveal-scale')) {
                child.classList.add('reveal');
            }
            // Set staggered delay: 0ms, 60ms, 120ms... capped at 300ms
            const delay = Math.min((index % 6) * 60, 300);
            child.style.transitionDelay = `${delay}ms`;
        });
    });

    // 2. Auto-detect sections, interactive-cards, and grid items
    const autoRevealTargets = document.querySelectorAll(
        'section, .interactive-card, .reveal, .reveal-left, .reveal-right, .reveal-scale, article'
    );

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                obs.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.05,
        rootMargin: '0px 0px -10px 0px'
    });

    autoRevealTargets.forEach(el => {
        if (!el.classList.contains('reveal') && !el.classList.contains('reveal-left') && !el.classList.contains('reveal-right') && !el.classList.contains('reveal-scale')) {
            el.classList.add('reveal');
        }
        observer.observe(el);
    });

    // 3. Immediate check for elements currently visible in viewport
    const checkVisibleNow = () => {
        const windowHeight = window.innerHeight;
        document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(el => {
            const rect = el.getBoundingClientRect();
            if (rect.top < windowHeight && rect.bottom > 0) {
                el.classList.add('is-visible');
            }
        });
    };

    setTimeout(checkVisibleNow, 50);
    setTimeout(checkVisibleNow, 200);
}

document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
});

// Re-check after Alpine completes initialization
document.addEventListener('alpine:initialized', () => {
    setTimeout(initScrollReveal, 100);
});

Alpine.start();
