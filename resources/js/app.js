/**
 * Portofolio — progressive enhancement only.
 * Every behaviour here is optional: the page stays fully usable without JS.
 */

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------------------------------------------------------
   Mobile menu
   --------------------------------------------------------- */

const menuToggle = document.querySelector('[data-menu-toggle]');
const mobileMenu = document.getElementById('mobile-menu');

if (menuToggle && mobileMenu) {
    const iconOpen = menuToggle.querySelector('[data-menu-icon="open"]');
    const iconClose = menuToggle.querySelector('[data-menu-icon="close"]');

    const setMenuState = (isOpen) => {
        mobileMenu.classList.toggle('hidden', !isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        iconOpen?.classList.toggle('hidden', isOpen);
        iconClose?.classList.toggle('hidden', !isOpen);
    };

    menuToggle.addEventListener('click', () => {
        setMenuState(mobileMenu.classList.contains('hidden'));
    });

    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuState(false));
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setMenuState(false);
        }
    });
}

/* ---------------------------------------------------------
   Scroll progress bar
   --------------------------------------------------------- */

const progressBar = document.querySelector('.scroll-progress');

if (progressBar) {
    const updateProgress = () => {
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const ratio = scrollable > 0 ? window.scrollY / scrollable : 0;

        progressBar.style.transform = `scaleX(${Math.min(Math.max(ratio, 0), 1)})`;
    };

    updateProgress();
    window.addEventListener('scroll', updateProgress, { passive: true });
    window.addEventListener('resize', updateProgress);
}

/* ---------------------------------------------------------
   Contact form — posts to the server, which emails the owner.
   Falls back to a plain HTML POST when JavaScript is off.
   --------------------------------------------------------- */

const contactForm = document.querySelector('[data-contact-form]');

if (contactForm) {
    const status = contactForm.querySelector('[data-contact-status]');
    const submitButton = contactForm.querySelector('[data-contact-submit]');
    const submitLabel = contactForm.querySelector('[data-contact-submit-label]');
    const defaultLabel = submitLabel ? submitLabel.textContent : '';

    const setStatus = (message, tone) => {
        if (!status) {
            return;
        }

        const successClasses = ['border-emerald-200', 'bg-emerald-50', 'text-emerald-800'];
        const errorClasses = ['border-rose-200', 'bg-rose-50', 'text-rose-800'];

        status.textContent = message;
        status.classList.remove('hidden', ...successClasses, ...errorClasses);
        status.classList.add(...(tone === 'error' ? errorClasses : successClasses));
    };

    const setBusy = (isBusy) => {
        if (submitButton) {
            submitButton.disabled = isBusy;
        }

        if (submitLabel) {
            submitLabel.textContent = isBusy ? 'Mengirim…' : defaultLabel;
        }
    };

    contactForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!contactForm.reportValidity()) {
            return;
        }

        setBusy(true);
        setStatus('Mengirim pesan…', 'success');

        try {
            const response = await fetch(contactForm.action, {
                method: 'POST',
                body: new FormData(contactForm),
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                const firstError = payload.errors
                    ? Object.values(payload.errors)[0]?.[0]
                    : null;

                throw new Error(firstError || payload.message || 'Pesan gagal dikirim.');
            }

            setStatus(payload.message || 'Pesan berhasil dikirim.', 'success');
            contactForm.reset();
        } catch (error) {
            setStatus(error.message || 'Pesan gagal dikirim. Coba lagi atau hubungi lewat WhatsApp.', 'error');
        } finally {
            setBusy(false);
        }
    });
}

/* ---------------------------------------------------------
   Lightbox for design works
   --------------------------------------------------------- */

const lightbox = document.querySelector('[data-lightbox]');

if (lightbox) {
    const lightboxImage = lightbox.querySelector('[data-lightbox-image]');
    const lightboxCaption = lightbox.querySelector('[data-lightbox-caption]');
    const lightboxClose = lightbox.querySelector('[data-lightbox-close]');
    let lastFocused = null;

    const openLightbox = (trigger) => {
        if (!lightboxImage) {
            return;
        }

        lastFocused = trigger;
        lightboxImage.src = trigger.dataset.lightboxSrc || '';
        lightboxImage.alt = trigger.dataset.lightboxCaption || '';
        if (lightboxCaption) {
            lightboxCaption.textContent = trigger.dataset.lightboxCaption || '';
        }

        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.style.overflow = 'hidden';
        lightboxClose?.focus();
    };

    const closeLightbox = () => {
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        document.body.style.overflow = '';
        lightboxImage?.setAttribute(
            'src',
            'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7',
        );
        lastFocused?.focus();
    };

    document.querySelectorAll('[data-lightbox-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => openLightbox(trigger));
    });

    lightboxClose?.addEventListener('click', closeLightbox);

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !lightbox.classList.contains('hidden')) {
            closeLightbox();
        }
    });
}

/* ---------------------------------------------------------
   Reveal on scroll
   --------------------------------------------------------- */

const revealItems = document.querySelectorAll('[data-reveal]');

if (revealItems.length > 0) {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealItems.forEach((item) => item.classList.add('is-revealed'));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                });
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.08 },
        );

        revealItems.forEach((item) => observer.observe(item));
    }
}
