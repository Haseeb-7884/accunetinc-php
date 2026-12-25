import { showLocalTimes } from '../site/local-time';
import { toast } from '../site/toast';

const starters = [showLocalTimes];
const area = () => document.getElementById('dashboard');

/** Registers something to run on the page now and after each time it is replaced. */
export const onPage = (start) => starters.push(start);

const startPage = () => {
    starters.forEach((start) => start(area()));
    const popup = area().querySelector('[data-modal]:not([hidden])');
    document.body.style.overflow = popup ? 'hidden' : '';
    // On phones this would open the keyboard right away.
    if (matchMedia('(pointer: fine)').matches) popup?.querySelector('input:not([type="hidden"], [type="file"]), textarea, select')?.focus({ preventScroll: true });
};

let latest = 0;

/** Shows a page of the dashboard without reloading. Opened rows and typed searches stay. */
export async function visit(url = location.href, { push = true } = {}) {
    const visitId = ++latest;
    area().setAttribute('aria-busy', 'true');
    try {
        const res = await fetch(url, { headers: { Accept: 'text/html' } });
        const next = new DOMParser().parseFromString(await res.text(), 'text/html');
        if (visitId !== latest) return; // another page was asked for in the meantime
        const content = next.getElementById('dashboard');
        // Signed out, or an error page: let the browser open it normally.
        if (!content) return location.assign(url);

        const open = [...area().querySelectorAll('details[id][open], tr[id]:not([hidden])')].map((el) => el.id);
        const samePage = new URL(res.url).pathname === location.pathname;
        area().replaceWith(content);
        document.title = next.title;
        if (push && res.url !== location.href) history.pushState(null, '', res.url);
        if (samePage) {
            for (const id of open) {
                const el = document.getElementById(id);
                if (el?.tagName === 'DETAILS') el.open = true;
                else if (el) {
                    el.hidden = false;
                    document.querySelector(`[data-toggle="${id}"]`)?.setAttribute('aria-expanded', 'true');
                }
            }
        } else {
            window.scrollTo(0, 0);
        }
        startPage();
    } catch {
        if (visitId !== latest) return;
        area().removeAttribute('aria-busy');
        toast.error("Couldn't load the page", 'Please check your connection.');
    }
}

export function initPage() {
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[data-swap]');
        if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.button) return;
        e.preventDefault();
        visit(link.href);
    });
    window.addEventListener('popstate', () => visit(location.href, { push: false }));
    startPage();
}
