import { copyText } from '../site/clipboard';
import { toast } from '../site/toast';

/** Copy buttons, rows that open, the vendor search and the icon preview of a service. */
export function initSmallParts() {
    document.addEventListener('click', async (e) => {
        const copy = e.target.closest('[data-copy]');
        if (copy) {
            await copyText(copy.dataset.copy);
            toast.success('Copied to clipboard');
            const label = copy.textContent;
            copy.textContent = 'Copied ✓';
            setTimeout(() => (copy.textContent = label), 1500);
        }

        const toggle = e.target.closest('[data-toggle]');
        if (toggle) {
            const row = document.getElementById(toggle.dataset.toggle);
            row.hidden = !row.hidden;
            toggle.setAttribute('aria-expanded', String(!row.hidden));
        }
    });

    document.addEventListener('input', (e) => {
        if (!e.target.matches('[data-search-rows]')) return;
        const text = e.target.value.trim().toLowerCase();
        for (const row of document.querySelectorAll('tbody[data-search]')) row.hidden = !row.dataset.search.includes(text);
    });

    document.addEventListener('change', (e) => {
        // The note for the customer suggests the text that belongs to the chosen status.
        const text = e.target.matches('select') && e.target.selectedOptions[0]?.dataset.text;
        if (text) e.target.form.querySelector('textarea').placeholder = text;

        const preview = e.target.matches('input[name="icon"]') && document.querySelector('[data-icon-preview]');
        if (preview) preview.innerHTML = e.target.nextElementSibling.outerHTML;
    });
}
