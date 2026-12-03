import './bootstrap';
import AOS from 'aos';
import {
    createIcons,
    ArrowLeft,
    ArrowRight,
    ArrowUp,
    ArrowUpRight,
    Award,
    Blocks,
    BookOpen,
    Check,
    CheckCircle2,
    Code2,
    Coffee,
    Cpu,
    Database,
    Download,
    ExternalLink,
    Eye,
    FileCode2,
    FileText,
    FolderKanban,
    GitBranch,
    GraduationCap,
    Inbox,
    Layers,
    Layout,
    LayoutDashboard,
    Link,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Menu,
    Network,
    Palette,
    Pencil,
    Phone,
    Plus,
    Send,
    Server,
    Settings,
    Shield,
    ShieldCheck,
    Smartphone,
    Sparkles,
    Terminal,
    Trash2,
    Trophy,
    User,
    Webhook,
    Wrench,
    X,
} from 'lucide';

const icons = {
    ArrowLeft,
    ArrowRight,
    ArrowUp,
    ArrowUpRight,
    Award,
    Blocks,
    BookOpen,
    Check,
    CheckCircle2,
    Code2,
    Coffee,
    Cpu,
    Database,
    Download,
    ExternalLink,
    Eye,
    FileCode2,
    FileText,
    FolderKanban,
    GitBranch,
    GraduationCap,
    Inbox,
    Layers,
    Layout,
    LayoutDashboard,
    Link,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Menu,
    Network,
    Palette,
    Pencil,
    Phone,
    Plus,
    Send,
    Server,
    Settings,
    Shield,
    ShieldCheck,
    Smartphone,
    Sparkles,
    Terminal,
    Trash2,
    Trophy,
    User,
    Webhook,
    Wrench,
    X,
};

// Feature-detect Popover API polyfill only if needed
if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
    import('https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js').catch(() => {});
}

document.addEventListener('DOMContentLoaded', () => {
    // Initialize Lucide icons
    createIcons({ icons });

    // Respect reduced motion for AOS
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    AOS.init({
        duration: prefersReducedMotion ? 0 : 650,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50,
        disable: prefersReducedMotion,
    });

    initResponsiveHeader();
    initScrollspy();
    initTypingEffect(prefersReducedMotion);
    initScrollTopAndHeaderState();
    initProjectDialogs();
    initContactForm();
});

/**
 * Responsive Navigation Bar using single <nav> + ResizeObserver + Popover API.
 */
function initResponsiveHeader() {
    const header = document.querySelector('.site-header');
    const inner = header?.querySelector('.header-inner');
    const menu = document.getElementById('site-menu');
    if (!header || !inner || !menu) return;

    let lastWidth = 0;

    const measureLayout = () => {
        const currentWidth = header.clientWidth;
        const wasWide = header.classList.contains('is-wide');
        if (!wasWide && currentWidth <= lastWidth && lastWidth !== 0) {
            return;
        }
        lastWidth = currentWidth;

        const wasOpen = !wasWide && menu.matches(':popover-open');
        header.classList.add('is-measuring');
        header.classList.add('is-wide');
        menu.removeAttribute('popover');

        const fitsInline = inner.scrollWidth <= inner.clientWidth;

        if (!fitsInline) {
            header.classList.remove('is-wide');
            menu.setAttribute('popover', 'auto');
            if (wasOpen) {
                try {
                    menu.showPopover();
                } catch {
                    // ignore if not top-layer ready
                }
            }
        }

        requestAnimationFrame(() => {
            header.classList.remove('is-measuring');
        });
    };

    const observer = new ResizeObserver(() => measureLayout());
    observer.observe(header);
    observer.observe(menu);
    measureLayout();

    // Close mobile popover when clicking any navigation link
    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (!header.classList.contains('is-wide') && menu.matches(':popover-open')) {
                try {
                    menu.hidePopover();
                } catch {
                    // ignore
                }
            }
        });
    });
}

/**
 * Scrollspy: Uses native CSS scroll-target-group when supported,
 * with IntersectionObserver fallback and accessible aria-current sync.
 */
function initScrollspy() {
    const navLinks = Array.from(document.querySelectorAll('.site-nav a[href^="#"]'));
    const sections = Array.from(document.querySelectorAll('main section[id]'));
    if (!navLinks.length || !sections.length) return;

    const supportsScrollTargetGroup = CSS.supports('scroll-target-group: auto');

    if (supportsScrollTargetGroup) {
        const syncAriaCurrent = () => {
            const currentLink = document.querySelector('.site-nav a:target-current');
            navLinks.forEach((link) => {
                link.setAttribute('aria-current', link === currentLink ? 'true' : 'false');
            });
        };
        syncAriaCurrent();
        document.addEventListener('scrollend', syncAriaCurrent, { passive: true });
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const id = entry.target.getAttribute('id');
                        navLinks.forEach((link) => {
                            const isActive = link.getAttribute('href') === `#${id}`;
                            link.classList.toggle('target-current', isActive);
                            link.setAttribute('aria-current', isActive ? 'true' : 'false');
                        });
                    }
                });
            },
            { rootMargin: '-45% 0px -45% 0px', threshold: 0 }
        );

        sections.forEach((section) => observer.observe(section));
    }
}

/**
 * Animated Typing Effect for Hero professional titles.
 */
function initTypingEffect(prefersReducedMotion) {
    const el = document.getElementById('typing-role');
    if (!el) return;

    let titles = [];
    try {
        titles = JSON.parse(el.dataset.titles || '[]');
    } catch {
        titles = ['Full-Stack Web Developer', 'Laravel Developer', 'PHP Developer', 'Software Developer'];
    }
    if (!Array.isArray(titles) || titles.length === 0) return;

    if (prefersReducedMotion) {
        el.textContent = titles[0];
        return;
    }

    let titleIndex = 0;
    let charIndex = titles[0].length;
    let isDeleting = true;

    const tick = () => {
        const current = titles[titleIndex];

        if (isDeleting) {
            charIndex = Math.max(0, charIndex - 1);
            el.textContent = current.slice(0, charIndex);
            if (charIndex === 0) {
                isDeleting = false;
                titleIndex = (titleIndex + 1) % titles.length;
                setTimeout(tick, 350);
                return;
            }
            setTimeout(tick, 45);
        } else {
            charIndex = Math.min(current.length, charIndex + 1);
            el.textContent = current.slice(0, charIndex);
            if (charIndex === current.length) {
                isDeleting = true;
                setTimeout(tick, 1800);
                return;
            }
            setTimeout(tick, 75);
        }
    };

    setTimeout(tick, 1800);
}

/**
 * Header scroll polish & Scroll-to-top button visibility.
 */
function initScrollTopAndHeaderState() {
    const header = document.querySelector('.site-header');
    const scrollTopBtn = document.getElementById('scroll-top-btn');

    const updateOnScroll = () => {
        const y = window.scrollY;
        header?.classList.toggle('is-scrolled', y > 24);
        scrollTopBtn?.classList.toggle('is-visible', y > 420);
    };

    window.addEventListener('scroll', updateOnScroll, { passive: true });
    updateOnScroll();

    scrollTopBtn?.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
        });
    });
}

/**
 * Native <dialog> handlers for project details modal.
 */
function initProjectDialogs() {
    document.querySelectorAll('[data-open-dialog]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-open-dialog');
            const dialog = targetId ? document.getElementById(targetId) : null;
            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            }
        });
    });

    document.querySelectorAll('dialog.project-dialog').forEach((dialog) => {
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) {
                dialog.close();
            }
        });
        dialog.querySelectorAll('[data-close-dialog]').forEach((closeBtn) => {
            closeBtn.addEventListener('click', () => dialog.close());
        });
    });
}

/**
 * Accessible Contact Form Validation + AJAX Fetch Submission.
 */
function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;

    const submitBtn = document.getElementById('contact-submit-btn');
    const statusBox = document.getElementById('contact-form-status');
    const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
    const dirtyState = new WeakMap();

    // Accessible polite announcer for blurred invalid fields
    const announcer = document.createElement('div');
    announcer.setAttribute('aria-live', 'polite');
    announcer.classList.add('visually-hidden');
    document.body.append(announcer);

    const linkError = (el, shown) => {
        const errorId = el.dataset.error;
        if (!errorId) return;
        const ids = (el.getAttribute('aria-describedby') || '')
            .split(/\s+/)
            .filter((id) => id && id !== errorId);
        if (shown) ids.push(errorId);
        if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
        else el.removeAttribute('aria-describedby');
    };

    const syncFieldAria = (el, announce = false) => {
        if (!el.matches?.('input, textarea, select') || el.name === 'contact_hp_token' || el.type === 'hidden') return;
        const isInvalid = supportsUserInvalid
            ? el.matches(':user-invalid')
            : !el.validity.valid && (dirtyState.get(el)?.hasBlurred || false);

        if (!supportsUserInvalid) {
            const state = dirtyState.get(el);
            if (state?.hasBlurred) {
                el.classList.toggle('user-invalid-fallback', !el.validity.valid);
                el.classList.toggle('user-valid-fallback', el.validity.valid);
            }
        }

        el.setAttribute('aria-invalid', isInvalid ? 'true' : 'false');
        linkError(el, isInvalid);

        if (isInvalid && announce && el.dataset.error) {
            const errEl = document.getElementById(el.dataset.error);
            if (errEl) {
                announcer.textContent = errEl.textContent.trim();
            }
        }
    };

    form.querySelectorAll('input, textarea').forEach((el) => {
        if (el.name !== 'contact_hp_token' && el.type !== 'hidden') {
            el.setAttribute('aria-invalid', 'false');
        }
    });

    form.addEventListener('blur', (e) => {
        const el = e.target;
        const state = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
        state.hasBlurred = true;
        dirtyState.set(el, state);
        syncFieldAria(el, true);
    }, true);

    form.addEventListener('input', (e) => {
        const el = e.target;
        const state = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
        state.hasInteracted = true;
        dirtyState.set(el, state);
        syncFieldAria(el, false);
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Trigger native validity checks
        const controls = Array.from(form.querySelectorAll('input[required], textarea[required]'));
        let firstInvalid = null;
        controls.forEach((el) => {
            dirtyState.set(el, { hasInteracted: true, hasBlurred: true });
            if (!el.validity.valid) {
                if (!firstInvalid) firstInvalid = el;
                el.classList.add('user-invalid-fallback');
                el.setAttribute('aria-invalid', 'true');
                linkError(el, true);
            }
        });

        if (firstInvalid) {
            firstInvalid.focus();
            return;
        }

        const originalHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>Sending message...</span>';
        statusBox.className = 'hidden';
        statusBox.textContent = '';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                let msg = data.message || 'Please review the highlighted fields and try again.';
                if (data.errors) {
                    const firstErrKey = Object.keys(data.errors)[0];
                    if (firstErrKey && data.errors[firstErrKey]?.[0]) {
                        msg = data.errors[firstErrKey][0];
                    }
                }
                statusBox.className = 'mt-4 rounded-xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200';
                statusBox.textContent = msg;
                return;
            }

            form.reset();
            controls.forEach((el) => {
                dirtyState.delete(el);
                el.classList.remove('user-invalid-fallback', 'user-valid-fallback');
                el.setAttribute('aria-invalid', 'false');
                linkError(el, false);
            });

            statusBox.className = 'mt-4 rounded-xl border border-emerald-400/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200';
            statusBox.textContent = data.message || 'Thank you! Your message has been sent successfully.';
        } catch {
            statusBox.className = 'mt-4 rounded-xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-red-200';
            statusBox.textContent = 'Network error occurred while sending your message. Please try again.';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
            createIcons({ icons });
        }
    });
}
