import { handleForm, isEmail } from './form';
import { toast } from './toast';

export function initContactForm() {
    const form = document.getElementById('contact-form');
    const sent = document.getElementById('contact-sent');
    if (!form || !sent) return;

    const showSent = (visible) => {
        sent.classList.toggle('hidden', !visible);
        sent.classList.toggle('flex', visible);
        form.classList.toggle('hidden', visible);
    };

    handleForm(form, {
        check(value) {
            const errors = {};
            if (!value('name')) errors.name = 'Please enter your name.';
            if (!isEmail(value('email'))) errors.email = 'Please enter a valid email address.';
            if (!value('message')) errors.message = 'Please tell us a little about your project.';
            return errors;
        },
        onSent({ ref }) {
            document.getElementById('contact-ref').textContent = ref;
            form.reset();
            showSent(true);
            toast.success('Message sent', `Reference ${ref}. We usually reply within one business day.`);
        },
    });

    document.getElementById('contact-again').addEventListener('click', (e) => {
        e.preventDefault();
        showSent(false);
        form.elements.name.focus();
    });
}
