import { handleForm, isEmail } from '../site/form';
import { toast } from '../site/toast';

/** The "Get started" form, with what the assistant, the checker and the issue check add to it. */
export function createOnboarding({ onClear }) {
    const form = document.getElementById('onboarding');
    const sent = document.getElementById('onboarding-sent');
    const box = document.getElementById('attachment');
    const details = form.elements.details;

    /** Texts attached to the request, by where they come from. */
    const attached = { diagnosis: form.elements.diagnosis.value, report: '' };

    const attach = (source, text) => {
        attached[source] = text;
        const all = Object.values(attached).filter(Boolean).join('\n\n');
        form.elements.diagnosis.value = all;
        box.querySelector('[data-text]').textContent = all;
        box.classList.toggle('hidden', !all);
    };

    box.querySelector('button').addEventListener('click', () => {
        attach('diagnosis', '');
        attach('report', '');
        onClear();
    });

    handleForm(form, {
        incomplete: ['Almost there', 'Please fill in the highlighted fields.'],
        check(value) {
            const errors = {};
            for (const field of form.querySelectorAll('[required]')) {
                if (!field.value.trim()) errors[field.name] = field.tagName === 'SELECT' ? 'Please choose an option.' : 'Please fill this in.';
            }
            if (errors.name) errors.name = 'Please enter your name.';
            if (!isEmail(value('email'))) errors.email = 'Please enter a valid email address.';
            return errors;
        },
        onSent({ ref }) {
            sent.querySelector('[data-value]').textContent = ref;
            sent.querySelector('[data-track]').href = `/track?ref=${encodeURIComponent(ref)}`;
            form.classList.add('hidden');
            sent.classList.remove('hidden');
            document.getElementById('desk').scrollIntoView({ behavior: 'smooth', block: 'start' });
            toast.success('Request sent', `Reference ${ref}. We reply within one business day.`);
        },
    });

    return {
        attach,
        /** Carries a question the assistant couldn't answer into the details box. */
        addQuestion(question) {
            if (!details.value.includes(question)) {
                details.value += `${details.value ? '\n' : ''}My question: ${question}`;
            }
        },
    };
}
