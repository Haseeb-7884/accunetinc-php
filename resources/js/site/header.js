const SOLID = ['bg-brand-800', 'shadow-lg', 'shadow-brand-950/25'];

export function initHeader() {
    const header = document.getElementById('site-header');
    const button = document.getElementById('menu-button');
    const menu = document.getElementById('mobile-menu');
    if (!header || !button || !menu) return;

    let open = false;

    const paint = () => {
        const solid = open || window.scrollY > 16 || 'solid' in header.dataset;
        SOLID.forEach((c) => header.classList.toggle(c, solid));
        header.classList.toggle('bg-transparent', !solid);
    };

    const setOpen = (value) => {
        open = value;
        menu.classList.toggle('hidden', !open);
        button.setAttribute('aria-expanded', String(open));
        button.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        // Keep the page still behind the menu, and hide the chat bubble over its buttons.
        document.body.style.overflow = open ? 'hidden' : '';
        document.documentElement.style.overflow = open ? 'hidden' : '';
        document.documentElement.classList.toggle('menu-open', open);
        paint();
    };

    button.addEventListener('click', () => setOpen(!open));
    menu.addEventListener('click', (e) => e.target.closest('a') && setOpen(false));
    header.querySelector('a').addEventListener('click', () => setOpen(false));
    window.addEventListener('keydown', (e) => e.key === 'Escape' && open && setOpen(false));
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => e.matches && open && setOpen(false));
    // Coming back with the browser's Back button can restore the page with the menu open.
    window.addEventListener('pageshow', (e) => e.persisted && setOpen(false));
    window.addEventListener('scroll', paint, { passive: true });
    paint();

    highlightSection();
}

/** Highlights the menu link of the section in view (home page only). */
function highlightSection() {
    if (window.location.pathname !== '/') return;
    const links = [...document.querySelectorAll('[data-nav-link][href^="/#"]')];

    const observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                for (const link of links) {
                    const active = link.getAttribute('href') === `/#${entry.target.id}`;
                    const inMenu = link.closest('#mobile-menu');
                    link.classList.toggle('text-gold-500', active);
                    (inMenu ? ['text-white'] : ['text-white/85', 'hover:text-white']).forEach((c) => link.classList.toggle(c, !active));
                }
            }
        },
        { rootMargin: '-45% 0px -50% 0px' },
    );

    new Set(links.map((l) => l.getAttribute('href').slice(2))).forEach((id) => {
        const section = document.getElementById(id);
        if (section) observer.observe(section);
    });
}
