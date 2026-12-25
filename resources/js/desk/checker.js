import { domainReport, websiteReport } from './reports';

/** The free checker of a service page: sends the address to our server and shows the report. */
export function createChecker({ checks, tool }, { onReport, onFix, onAsk }) {
    const form = document.getElementById('checker-form');
    const input = form.elements.address;
    const button = form.querySelector('[type="submit"]');
    const label = button.querySelector('[data-label]');
    const error = document.getElementById('checker-error');
    const loading = document.getElementById('checker-loading');
    const box = document.getElementById('checker-report');
    let busy = false;

    const setBusy = (value) => {
        busy = value;
        button.setAttribute('aria-busy', String(busy));
        button.disabled = busy || !input.value.trim();
        label.textContent = busy ? 'Checking…' : tool.button;
        loading.classList.toggle('hidden', !busy || box.hasChildNodes());
        box.classList.toggle('opacity-50', busy);
    };

    const show = (report) => {
        box.innerHTML = report ? (checks ? websiteReport(report, checks) : domainReport(report)) : '';
        onReport(report);
    };

    const setAttached = (attached) => {
        const fix = box.querySelector('[data-fix]');
        if (fix) fix.textContent = attached ? 'Added to your request ✓' : 'Get these fixed';
    };

    input.addEventListener('input', () => (button.disabled = busy || !input.value.trim()));

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (busy || !input.value.trim()) return;

        error.textContent = '';
        setBusy(true);
        try {
            const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
            const data = await res.json().catch(() => ({}));
            show(data.report ?? null);
            if (!data.report) {
                error.textContent =
                    res.status === 419
                        ? 'This page was open for a long time. Please refresh the page and try again.'
                        : [422, 429, 503].includes(res.status) && data.message
                          ? data.message
                          : "We couldn't finish the check just now. Please try again in a minute.";
            }
        } catch {
            show(null);
            error.textContent = "We couldn't reach our server. Please check your connection and try again.";
        } finally {
            setBusy(false);
        }
    });

    box.addEventListener('click', (e) => {
        if (e.target.closest('[data-fix]')) {
            setAttached(true);
            onFix();
        }
        const ask = e.target.closest('[data-ask]');
        if (ask) onAsk(ask.dataset.ask);
    });

    // The browser may bring back what was typed before a reload.
    button.disabled = !input.value.trim();

    return { setAttached };
}
