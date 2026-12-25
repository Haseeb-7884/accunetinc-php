import { handleForm, isEmail } from './form';
import { initPayChoice } from './pay-choice';
import { toast } from './toast';

/** The booking form: keeps the order summary up to date and shows the confirmation. */
export function initBooking(root) {
    initPayChoice(root);

    const form = root.querySelector('form[action="/book"]');
    if (!form) return;

    const picked = (name) => form.querySelector(`[name="${name}"]:checked`);
    const summary = (name, text) => {
        for (const place of form.querySelectorAll(`[data-summary="${name}"]`)) place.textContent = text;
    };

    const update = () => {
        const plan = picked('plan').dataset;
        for (const name of ['name', 'description', 'price', 'unit']) summary(name, plan[name]);

        const date = picked('preferred_date').dataset;
        summary('date', date.short);

        // Times that are too soon today can't be picked.
        for (const hour of form.querySelectorAll('[name="preferred_hour"]')) {
            hour.disabled = Number(hour.value) <= Number(date.gone);
            if (hour.disabled) hour.checked = false;
        }
        const hour = picked('preferred_hour');
        summary('time', hour?.dataset.short ?? 'Not picked');
        form.querySelector('[data-summary="time"]').toggleAttribute('data-picked', Boolean(hour));
    };

    form.elements.timezone.value = Intl.DateTimeFormat().resolvedOptions().timeZone;
    form.addEventListener('change', update);
    update();

    handleForm(form, {
        sending: 'Booking…',
        check(value) {
            const errors = {};
            if (!picked('preferred_hour')) errors.preferred_time = 'Please pick a date and time.';
            if (!value('name')) errors.name = 'Please enter your name.';
            if (!isEmail(value('email'))) errors.email = 'Please enter a valid email address.';
            if (value('issue').length < 5) errors.issue = 'Please tell us briefly what needs fixing.';
            return errors;
        },
        onSent({ ref, html }) {
            root.innerHTML = html;
            initPayChoice(root);
            root.scrollIntoView({ behavior: 'smooth', block: 'start' });
            toast.success('Booking received', `Booking number ${ref}. We'll confirm your time by email.`);
        },
    });
}
