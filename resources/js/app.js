const siteHeader = document.querySelector('header');

const revealItems = document.querySelectorAll('[data-reveal]');

if (revealItems.length && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            });
        },
        { rootMargin: '0px 0px -6% 0px', threshold: 0.1 },
    );

    revealItems.forEach((item) => revealObserver.observe(item));
} else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
}

if (siteHeader) {
    let headerUpdateQueued = false;

    const updateHeaderState = () => {
        siteHeader.classList.toggle('is-scrolled', window.scrollY > 8);
        headerUpdateQueued = false;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!headerUpdateQueued) {
                headerUpdateQueued = true;
                window.requestAnimationFrame(updateHeaderState);
            }
        },
        { passive: true },
    );

    updateHeaderState();
}

const menu = document.querySelector('[data-menu]');
const menuToggle = document.querySelector('[data-menu-toggle]');
const menuClose = document.querySelector('[data-menu-close]');

if (menu && menuToggle && menuClose) {
    let lastFocusedElement = null;

    const focusableElements = () =>
        Array.from(menu.querySelectorAll('a[href], button:not([disabled])')).filter(
            (element) => element.offsetParent !== null,
        );

    const openMenu = () => {
        lastFocusedElement =
            document.activeElement instanceof HTMLElement && document.activeElement !== document.body
                ? document.activeElement
                : menuToggle;
        menu.hidden = false;
        menuToggle.setAttribute('aria-expanded', 'true');
        document.documentElement.classList.add('overflow-hidden');
        menuClose.focus();
    };

    const closeMenu = ({ restoreFocus = true } = {}) => {
        menu.hidden = true;
        menuToggle.setAttribute('aria-expanded', 'false');
        document.documentElement.classList.remove('overflow-hidden');

        if (restoreFocus) {
            (lastFocusedElement ?? menuToggle).focus();
        }
    };

    menuToggle.addEventListener('click', openMenu);
    menuClose.addEventListener('click', () => closeMenu());

    menu.addEventListener('click', (event) => {
        if (event.target === menu) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (menu.hidden) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeMenu();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const elements = focusableElements();

        if (elements.length === 0) {
            return;
        }

        const first = elements[0];
        const last = elements[elements.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1280 && !menu.hidden) {
            closeMenu({ restoreFocus: false });
        }
    });
}

const lightbox = document.querySelector('[data-lightbox-dialog]');

if (lightbox) {
    const lightboxImage = lightbox.querySelector('[data-lightbox-image]');
    const lightboxCaption = lightbox.querySelector('[data-lightbox-caption]');
    const lightboxClose = lightbox.querySelector('[data-lightbox-close]');

    document.querySelectorAll('[data-lightbox]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();

            const source = trigger.dataset.lightboxSrc || trigger.getAttribute('href');
            const caption = trigger.dataset.lightboxCaption || '';

            lightboxImage.src = source;
            lightboxImage.alt = caption;
            lightboxCaption.textContent = caption;
            lightbox.showModal();
        });
    });

    lightboxClose?.addEventListener('click', () => lightbox.close());

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            lightbox.close();
        }
    });
}

const navigationDropdowns = Array.from(document.querySelectorAll('.site-dropdown'));

if (navigationDropdowns.length) {
    document.addEventListener('click', (event) => {
        navigationDropdowns.forEach((dropdown) => {
            if (dropdown.open && !dropdown.contains(event.target)) {
                dropdown.open = false;
            }
        });
    });

    navigationDropdowns.forEach((dropdown) => {
        dropdown.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && dropdown.open) {
                dropdown.open = false;
                dropdown.querySelector('summary').focus();
            }
        });

        dropdown.addEventListener('focusout', (event) => {
            if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) {
                dropdown.open = false;
            }
        });
    });
}
