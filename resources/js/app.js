import './bootstrap';
import Alpine from 'alpinejs';

// --------------------------------------------------------------------------
// Lightweight Accessible Focus Trap Directive (x-trap)
// --------------------------------------------------------------------------
const FOCUSABLE_SELECTOR = [
    'a[href]',
    'button:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
].join(', ');

Alpine.directive('trap', (el, { expression }, { effect, evaluateLater, cleanup }) => {
    const evaluate = evaluateLater(expression);
    let previousFocus = null;
    let isActive = false;

    const getFocusable = () =>
        Array.from(el.querySelectorAll(FOCUSABLE_SELECTOR)).filter(
            (node) => node.offsetParent !== null || node.getClientRects().length > 0
        );

    const onKeyDown = (event) => {
        if (!isActive || event.key !== 'Tab') {
            return;
        }

        const focusables = getFocusable();
        if (focusables.length === 0) {
            event.preventDefault();
            return;
        }

        const first = focusables[0];
        const last = focusables[focusables.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    };

    el.addEventListener('keydown', onKeyDown);

    effect(() => {
        evaluate((value) => {
            const nextState = Boolean(value);
            if (nextState && !isActive) {
                isActive = true;
                previousFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;
                requestAnimationFrame(() => {
                    const focusables = getFocusable();
                    if (focusables.length > 0) {
                        focusables[0].focus();
                    } else {
                        el.setAttribute('tabindex', '-1');
                        el.focus();
                    }
                });
            } else if (!nextState && isActive) {
                isActive = false;
                if (previousFocus && typeof previousFocus.focus === 'function') {
                    previousFocus.focus();
                }
                previousFocus = null;
            }
        });
    });

    cleanup(() => {
        el.removeEventListener('keydown', onKeyDown);
    });
});

window.Alpine = Alpine;
Alpine.start();

// --------------------------------------------------------------------------
// Unified Theme Toggle Logic
// --------------------------------------------------------------------------
window.toggleTheme = function () {
    const isDark = document.documentElement.classList.toggle('dark');
    try {
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    } catch (e) {}
    window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: isDark ? 'dark' : 'light' } }));
};

function initTheme() {
    try {
        const stored = localStorage.getItem('theme');
        if (stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    } catch (e) {}
}

// --------------------------------------------------------------------------
// Accessible Visible-First Motion Engine (Reduced-Motion Safe)
// --------------------------------------------------------------------------
function initMotionEngine() {
    if (typeof window === 'undefined') {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || typeof IntersectionObserver === 'undefined') {
        return;
    }

    const targets = document.querySelectorAll('.motion-reveal');
    if (targets.length === 0) {
        return;
    }

    const viewportBottom = window.innerHeight * 0.95;
    const belowFold = [];

    targets.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top > viewportBottom) {
            belowFold.push(el);
        }
    });

    if (belowFold.length === 0) {
        return;
    }

    document.documentElement.classList.add('js-motion-pending');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -32px 0px' }
    );

    belowFold.forEach((el) => observer.observe(el));
}

// --------------------------------------------------------------------------
// Form Submit Loading Feedback
// --------------------------------------------------------------------------
function initFormLoadingStates() {
    document.querySelectorAll('form[data-loading-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) {
                return;
            }
            btn.disabled = true;
            btn.setAttribute('aria-disabled', 'true');
            const label = btn.querySelector('[data-submit-label]');
            if (label && btn.dataset.loadingText) {
                label.textContent = btn.dataset.loadingText;
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initMotionEngine();
    initFormLoadingStates();
});
