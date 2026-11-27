document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-nav-toggle]');
    const closeBtn = document.querySelector('[data-nav-close]');
    const menu = document.querySelector('[data-nav-menu]');
    const header = document.querySelector('[data-site-header]');
    const navRow = document.querySelector('[data-nav-row]');
    const logoWrap = document.querySelector('[data-nav-logo-wrap]');
    const hero = document.querySelector('[data-hero]');

    if (toggle && menu) {
        const setMenuState = (isOpen, { returnFocus = false } = {}) => {
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            menu.classList.toggle('hidden', !isOpen);
            menu.classList.toggle('flex', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';

            if (isOpen && closeBtn) {
                closeBtn.focus();
            } else if (!isOpen && returnFocus) {
                toggle.focus();
            }
        };

        toggle.addEventListener('click', () => {
            const isCurrentlyOpen = toggle.getAttribute('aria-expanded') === 'true';
            setMenuState(!isCurrentlyOpen, { returnFocus: isCurrentlyOpen });
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                setMenuState(false, { returnFocus: true });
            });
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                setMenuState(false, { returnFocus: true });
            }
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                setMenuState(false, { returnFocus: false });
            });
        });
    }

    if (header && hero && header.dataset.hasHero === 'true') {
        const setScrolledState = (isScrolled) => {
            header.classList.toggle('absolute', !isScrolled);
            header.classList.toggle('bg-transparent', !isScrolled);
            header.classList.toggle('border-transparent', !isScrolled);

            header.classList.toggle('fixed', isScrolled);
            header.classList.toggle('bg-white', isScrolled);
            header.classList.toggle('border-ink/10', isScrolled);

            if (navRow) {
                navRow.classList.toggle('py-4', !isScrolled);
                navRow.classList.toggle('py-2.5', isScrolled);
            }

            if (logoWrap) {
                logoWrap.classList.toggle('bg-white/95', !isScrolled);
                logoWrap.classList.toggle('px-2.5', !isScrolled);
                logoWrap.classList.toggle('py-1', !isScrolled);
            }
        };

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    setScrolledState(!entry.isIntersecting);
                });
            },
            {
                rootMargin: '-64px 0px 0px 0px',
                threshold: 0,
            }
        );

        observer.observe(hero);
    }
});
