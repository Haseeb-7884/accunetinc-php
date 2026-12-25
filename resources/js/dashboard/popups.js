/** Popups, the phone menu, the dropdown menus and the question before something is deleted. */
const lock = () => (document.body.style.overflow = document.querySelector('[data-modal]:not([hidden])') ? 'hidden' : '');

function open(modal) {
    modal.hidden = false;
    modal.returnTo = document.activeElement;
    lock();
    modal.querySelector('input:not([type="hidden"]), a, button:not([tabindex])')?.focus();
}

export function close(modal) {
    // Popups with their own address are closed by going back to the page behind them.
    const link = modal.querySelector('a[data-close]');
    if (link) return link.click();
    modal.hidden = true;
    lock();
    modal.returnTo?.focus?.();
}

export function initPopups() {
    document.addEventListener('click', (e) => {
        const opener = e.target.closest('[data-open]');
        if (opener) {
            opener.closest('details')?.removeAttribute('open');
            open(document.getElementById(opener.dataset.open));
        }
        const closer = e.target.closest('button[data-close]');
        if (closer) close(closer.closest('[data-modal]'));

        for (const menu of document.querySelectorAll('details[data-menu][open]')) {
            if (!menu.contains(e.target)) menu.open = false;
        }
    });

    document.addEventListener('keydown', (e) => {
        const modal = [...document.querySelectorAll('[data-modal]:not([hidden])')].at(-1);
        if (e.key === 'Escape') {
            if (document.getElementById('confirm')) return;
            const menu = document.querySelector('details[data-menu][open]');
            if (menu) menu.open = false;
            else if (modal) close(modal);
        }
        if (e.key === 'Tab' && modal && !document.getElementById('confirm')) keepInside(modal, e);
    });
}

/** The Tab key goes round inside an open popup. */
function keepInside(modal, e) {
    const stops = [...modal.querySelectorAll('a[href], button, input, select, textarea, summary')]
        .filter((el) => !el.disabled && el.tabIndex >= 0 && el.offsetParent !== null);
    const edge = e.shiftKey ? stops[0] : stops.at(-1);
    if (modal.contains(document.activeElement) && document.activeElement !== edge) return;
    e.preventDefault();
    (e.shiftKey ? stops.at(-1) : stops[0])?.focus();
}

/** Asks "are you sure?" and answers true or false. */
export function ask({ title, text = '', yes = 'Confirm', danger = false }) {
    const el = document.createElement('div');
    el.id = 'confirm';
    el.className = 'fixed inset-0 z-[90] grid place-items-center p-4';
    el.setAttribute('role', 'alertdialog');
    el.setAttribute('aria-modal', 'true');
    el.setAttribute('aria-labelledby', 'confirm-title');
    const path = danger
        ? 'M12 8v5M12 16.5h.01M10.3 3.9L2 18a2 2 0 001.7 3h16.6a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z'
        : 'M12 11v5M12 7.5h.01M12 3a9 9 0 100 18 9 9 0 000-18z';
    el.innerHTML = `
        <div data-no class="backdrop-fade absolute inset-0 bg-brand-950/45 backdrop-blur-sm"></div>
        <div class="dialog-in relative w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
            <span class="grid h-11 w-11 place-items-center rounded-full ${danger ? 'bg-red-50 text-red-600' : 'bg-brand-50 text-brand-700'}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${path}" /></svg>
            </span>
            <h2 id="confirm-title" class="mt-4 text-lg font-bold text-ink"></h2>
            <p class="mt-1 text-sm text-slate-500 empty:hidden"></p>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" data-no class="btn h-10 rounded-lg px-4 text-sm font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                <button type="button" data-yes class="btn h-10 rounded-lg px-4 text-sm font-bold text-white transition-colors ${danger ? 'bg-red-600 hover:bg-red-700' : 'bg-brand-700 hover:bg-brand-800'}"></button>
            </div>
        </div>`;
    el.querySelector('h2').textContent = title;
    el.querySelector('p').textContent = text;
    el.querySelector('[data-yes]').textContent = yes;

    return new Promise((resolve) => {
        const before = document.activeElement;
        const answer = (value) => {
            el.remove();
            document.removeEventListener('keydown', onKey);
            before?.focus?.();
            resolve(value);
        };
        const onKey = (e) => {
            if (e.key === 'Escape') answer(false);
            if (e.key === 'Tab') {
                e.preventDefault();
                const [no, ok] = el.querySelectorAll('button');
                (document.activeElement === ok ? no : ok).focus();
            }
        };
        document.addEventListener('keydown', onKey);
        el.addEventListener('click', (e) => {
            if (e.target.closest('[data-yes]')) answer(true);
            else if (e.target.closest('[data-no]')) answer(false);
        });
        document.body.append(el);
        el.querySelector('[data-yes]').focus();
    });
}
