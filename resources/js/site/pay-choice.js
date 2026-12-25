/**
 * "Pay now" or "Pay later" on a booking. The choice shows at once and is saved in the
 * background; onSaved gets the server's answer.
 */
export function initPayChoice(root, onSaved = () => {}) {
    const form = root.querySelector('[data-pay-choice]');
    if (!form) return;

    const buttons = [...form.querySelectorAll('[name="choice"]')];
    const error = form.querySelector('[data-pay-error]');

    const show = (choice) => {
        for (const button of buttons) button.setAttribute('aria-pressed', String(button.value === choice));
        for (const panel of form.querySelectorAll('[data-for]')) panel.classList.toggle('hidden', panel.dataset.for !== choice);
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const choice = e.submitter.value;
        const before = buttons.find((button) => button.getAttribute('aria-pressed') === 'true')?.value;
        if (choice === before) return;

        const body = new FormData(form, e.submitter);
        show(choice);
        error.textContent = '';
        for (const button of buttons) button.disabled = true;
        try {
            const res = await fetch(form.action, { method: 'POST', body, headers: { Accept: 'application/json' } });
            const data = await res.json();
            if (!res.ok) throw new Error(res.status === 422 ? data.message : '');
            onSaved(data);
        } catch (e) {
            show(before);
            // Only our own server's answers (422) are written for visitors.
            error.textContent = (e.constructor === Error && e.message) || "We couldn't save that just now. Please try again.";
        } finally {
            for (const button of buttons) button.disabled = false;
        }
    });

    const dialog = form.querySelector('dialog');
    form.querySelector('[data-paypal-preview]').addEventListener('click', () => dialog.showModal());
    dialog.addEventListener('click', (e) => {
        // A click on the dark area around the window counts as a click on the dialog itself.
        if (e.target === dialog || e.target.closest('[data-close]')) dialog.close();
    });
}
