/**
 * Small messages in the corner of the screen:
 *   toast.success('Saved')   toast.error("Couldn't save", 'Please try again.')
 */
const STYLES = {
    success: { bar: 'bg-green-500', icon: 'text-green-600 bg-green-50', path: 'M5 12l5 5L20 7' },
    error: { bar: 'bg-red-500', icon: 'text-red-600 bg-red-50', path: 'M12 8v5M12 16.5h.01M10.3 3.9L2 18a2 2 0 001.7 3h16.6a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z' },
    warning: { bar: 'bg-amber-500', icon: 'text-amber-600 bg-amber-50', path: 'M12 8v5M12 16.5h.01M12 3a9 9 0 100 18 9 9 0 000-18z' },
    info: { bar: 'bg-brand-600', icon: 'text-brand-700 bg-brand-50', path: 'M12 11v5M12 7.5h.01M12 3a9 9 0 100 18 9 9 0 000-18z' },
};

function show(kind, title, text) {
    const holder = document.getElementById('toasts');
    if (!holder) return;
    const style = STYLES[kind];

    const el = document.createElement('div');
    el.setAttribute('role', kind === 'error' ? 'alert' : 'status');
    el.className = 'toast-in pointer-events-auto relative flex w-full items-start gap-3 overflow-hidden rounded-xl bg-white p-3.5 pr-10 shadow-xl shadow-brand-950/10 ring-1 ring-slate-200 transition-all duration-200';
    el.innerHTML = `
        <span class="absolute inset-y-0 left-0 w-1 ${style.bar}" aria-hidden="true"></span>
        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full ${style.icon}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${style.path}" /></svg>
        </span>
        <div class="min-w-0 pt-1">
            <p class="text-sm font-semibold text-ink" data-title></p>
            <p class="mt-0.5 text-sm text-slate-500 empty:hidden" data-text></p>
        </div>
        <button type="button" aria-label="Dismiss" class="absolute top-2.5 right-2.5 grid h-6 w-6 place-items-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-600">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
        </button>`;
    el.querySelector('[data-title]').textContent = title;
    el.querySelector('[data-text]').textContent = text ?? '';

    let timer;
    const close = () => {
        clearTimeout(timer);
        el.classList.remove('toast-in');
        el.classList.add('translate-x-4', 'opacity-0');
        setTimeout(() => el.remove(), 180);
    };
    const start = () => (timer = setTimeout(close, kind === 'error' ? 6000 : 4000));
    el.querySelector('button').addEventListener('click', close);
    el.addEventListener('mouseenter', () => clearTimeout(timer));
    el.addEventListener('mouseleave', start);

    while (holder.children.length > 3) holder.firstElementChild.remove();
    holder.append(el);
    start();
}

export const toast = {
    success: (title, text) => show('success', title, text),
    error: (title, text) => show('error', title, text),
    warning: (title, text) => show('warning', title, text),
    info: (title, text) => show('info', title, text),
};

/** Shows the message the server left for this page, such as "Signed in". */
export function showFirstToast() {
    const holder = document.getElementById('toasts');
    if (!holder?.dataset.first) return;
    const { kind, title, text } = JSON.parse(holder.dataset.first);
    delete holder.dataset.first;
    show(kind, title, text);
}
