import { toast } from './toast';

const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

export const isEmail = (text) => EMAIL.test(text.trim());

/**
 * Sends a form without reloading the page. Errors go into the form's [data-error="field"]
 * and [data-form-error] places. The submit button needs a [data-label].
 *
 * @param {HTMLFormElement} form
 * @param {object} options
 * @param {(value: (field: string) => string) => Record<string, string>} options.check  errors by field, before sending
 * @param {(data: object) => void} options.onSent  gets the server's answer
 * @param {() => void} [options.beforeSend]
 * @param {string} [options.sending]  button text while sending
 * @param {[string, string]} [options.incomplete]  message when fields need attention
 * @param {string} [options.failed]  title of the message when sending didn't work
 */
export function handleForm(form, {
    check, onSent, beforeSend = () => {}, sending = 'Sending…',
    incomplete = ['Please check the form', 'A few fields need your attention.'], failed = "Couldn't send yet",
}) {
    const button = form.querySelector('[type="submit"]');
    const label = button.querySelector('[data-label]');
    const formError = form.querySelector('[data-form-error]');
    const buttonText = label.textContent;

    const showErrors = (errors) => {
        for (const place of form.querySelectorAll('[data-error]')) {
            const field = place.dataset.error;
            place.textContent = errors[field] ?? '';
            // Groups of radio buttons have no single input to mark.
            const input = form.elements[field];
            if (input instanceof Element) input.toggleAttribute('aria-invalid', Boolean(errors[field]));
        }
        form.querySelector('[aria-invalid]')?.focus();
    };

    const send = async () => {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const data = await res.json().catch(() => ({}));
        if (res.ok) return onSent(data);

        let message = "We couldn't save your request just now. Please try again in a few minutes.";
        if (res.status === 422) {
            showErrors(Object.fromEntries(Object.entries(data.errors ?? {}).map(([field, list]) => [field, list[0]])));
            message = 'Please check the highlighted fields.';
        } else if (res.status === 419) {
            message = 'This page was open for a long time. Please copy your text, refresh the page and send it again.';
        } else if (res.status === 429) {
            message = data.message;
        }
        formError.textContent = message;
        toast.error(failed, message);
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (button.disabled) return;

        const errors = check((field) => (form.elements[field].value ?? '').trim());
        showErrors(errors);
        formError.textContent = '';
        if (Object.keys(errors).length) {
            toast.warning(...incomplete);
            return;
        }

        beforeSend();
        button.disabled = true;
        label.textContent = sending;
        try {
            await send();
        } catch {
            formError.textContent = "We couldn't reach our server. Please check your connection and try again.";
            toast.error(failed, 'Please check your connection.');
        } finally {
            button.disabled = false;
            label.textContent = buttonText;
        }
    });
}
