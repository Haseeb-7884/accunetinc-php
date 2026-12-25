import { toast } from '../site/toast';
import { onPage, visit } from './page';
import { ask } from './popups';

/** Puts messages in the form's [data-error="field"] places. Returns the ones without a place. */
function showErrors(form, errors) {
    const left = { ...errors };
    for (const place of form.querySelectorAll('[data-error]')) {
        place.textContent = left[place.dataset.error] ?? '';
        delete left[place.dataset.error];
    }
    return Object.values(left);
}

async function send(form, button) {
    if (form.dataset.confirm && !(await ask(JSON.parse(form.dataset.confirm)))) return;

    const failed = form.dataset.failed ?? "That didn't work";
    const buttons = [...form.elements].filter((el) => el.type === 'submit' && !el.disabled);
    const data = new FormData(form, button);
    buttons.forEach((el) => (el.disabled = true));
    try {
        const res = await fetch(form.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
        const answer = await res.json().catch(() => ({}));
        if (res.ok) {
            toast.success(answer.title, answer.text);
            await visit(answer.page ?? location.href);
        } else if (res.status === 422) {
            const errors = Object.fromEntries(Object.entries(answer.errors).map(([field, list]) => [field, list[0]]));
            const others = showErrors(form, errors);
            toast.error(failed, others[0] ?? 'Please fix the highlighted fields.');
        } else if (res.status === 401 || res.status === 419) {
            location.reload(); // signed out in the meantime
        } else {
            toast.error(failed, res.status === 403 ? answer.message : 'Something went wrong. Please try again.');
        }
    } catch {
        toast.error(failed, 'Please check your connection.');
    } finally {
        buttons.forEach((el) => (el.disabled = false));
    }
}

const isChanged = (el) =>
    el.tagName === 'SELECT' ? !el.options[el.selectedIndex].defaultSelected : 'defaultValue' in el && el.value.trim() !== el.defaultValue;

/** Forms with data-needs-change can only be sent once something in them was changed. */
function checkChanged(form) {
    const button = form.querySelector('[type="submit"]');
    button.disabled = ![...form.elements].some((el) => el.type !== 'hidden' && el.type !== 'submit' && isChanged(el));
}

export function initForms() {
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form.matches('[data-ajax]')) {
            e.preventDefault();
            send(form, e.submitter);
        } else if (form.matches('form[data-swap]')) {
            e.preventDefault();
            const values = [...new FormData(form)].filter(([, value]) => value);
            const query = new URLSearchParams(values).toString();
            visit(form.action + (query ? `?${query}` : ''));
        }
    });
    document.addEventListener('input', (e) => {
        const form = e.target.closest('form[data-needs-change]');
        if (form) checkChanged(form);
    });
    // Drop-downs that save or filter as soon as something is chosen.
    document.addEventListener('change', (e) => {
        if (e.target.matches('select[data-submit]')) e.target.form.requestSubmit();
    });
    onPage((root) => root.querySelectorAll('form[data-needs-change]').forEach(checkChanged));
}
