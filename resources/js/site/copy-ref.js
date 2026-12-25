import { copyText } from './clipboard';

/** Copy buttons next to request numbers. */
export function initCopyRefs() {
    document.addEventListener('click', async (e) => {
        const button = e.target.closest('[data-copy-ref] button');
        if (!button) return;

        await copyText(button.closest('[data-copy-ref]').querySelector('[data-value]').textContent);
        const label = button.querySelector('[data-label]');
        button.toggleAttribute('data-copied', true);
        label.textContent = 'Copied';
        setTimeout(() => {
            button.removeAttribute('data-copied');
            label.textContent = 'Copy';
        }, 1800);
    });
}
