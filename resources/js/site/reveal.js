/**
 * Fades sections in once as they come into view. It plays on a short timer instead of
 * following the scroll position, so content never trails behind the finger or mouse
 * wheel. Anything that has reached the screen (or was jumped past with a link) is shown,
 * so nothing can stay hidden. Without JavaScript nothing is hidden at all: the
 * "reveal-on" class is only added here.
 */
export function initReveal() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const pending = new Set(document.querySelectorAll('[data-reveal]:not(.is-in)'));

    // Already on screen (or above it) when the page opens: shown as is, no animation.
    for (const el of pending) {
        if (el.getBoundingClientRect().top < window.innerHeight) {
            el.classList.add('is-in', 'no-anim');
            pending.delete(el);
        }
    }
    document.documentElement.classList.add('reveal-on');

    let frame = 0;
    const check = () => {
        frame = 0;
        const limit = window.innerHeight * 0.92;
        // Read every position first, then change classes, so the browser lays out once.
        const show = [...pending].filter((el) => el.getBoundingClientRect().top < limit);
        for (const el of show) {
            el.classList.add('is-in');
            pending.delete(el);
        }
    };
    const schedule = () => {
        if (!frame && pending.size) frame = requestAnimationFrame(check);
    };

    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule, { passive: true });
    schedule();
}
