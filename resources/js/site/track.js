import { showLocalTimes } from './local-time';
import { initPayChoice } from './pay-choice';
import { recall, remember } from './storage';

const STORAGE_KEY = 'accunet-track';

/** "Track my request": looks a reference up without reloading and remembers the last one. */
export function initTrack(root) {
    const form = root.querySelector('form[data-lookup]');
    const input = form.elements.ref;
    const button = form.querySelector('[type="submit"]');
    const label = button.querySelector('[data-label]');
    const error = form.querySelector('[data-lookup-error]');
    const hint = form.querySelector('[data-hint]');
    const result = document.getElementById('track-result');

    const prepareResult = () => {
        showLocalTimes(result);
        initPayChoice(result, ({ html }) => showResult(html));
    };

    const showResult = (html) => {
        result.innerHTML = html;
        prepareResult();
    };

    /** On phones the result sits under the form: bring it into view. */
    const scrollToResult = () => {
        if (result.getBoundingClientRect().top > window.innerHeight * 0.6) result.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    const setBusy = (busy) => {
        button.toggleAttribute('data-busy', busy);
        button.disabled = busy || !input.value.trim();
        label.textContent = busy ? 'Checking…' : 'Track';
    };

    const lookup = async (ref) => {
        error.textContent = '';
        setBusy(true);
        try {
            const res = await fetch(`${form.dataset.lookup}?ref=${encodeURIComponent(ref)}`, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            if (res.ok) {
                showResult(data.html);
                scrollToResult();
                remember(STORAGE_KEY, data.ref);
            } else {
                showResult('');
                error.textContent = res.status === 422 ? data.message : "We couldn't look that up just now. Please try again in a minute.";
            }
        } catch {
            error.textContent = "We couldn't reach our server. Please check your connection and try again.";
        } finally {
            hint.classList.toggle('hidden', Boolean(error.textContent || result.childElementCount));
            setBusy(false);
        }
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!button.disabled) lookup(input.value.trim());
    });
    input.addEventListener('input', () => setBusy(false));

    // The page itself already looked up a reference in the address (?ref=).
    const shown = result.querySelector('[data-ref]');
    if (shown) {
        remember(STORAGE_KEY, shown.dataset.ref);
        prepareResult();
        scrollToResult();
    } else if (!input.value) {
        const saved = recall(STORAGE_KEY, '');
        if (typeof saved === 'string' && saved) {
            input.value = saved;
            lookup(saved);
        }
    }
    if (!button.hasAttribute('data-busy')) setBusy(false);
}
