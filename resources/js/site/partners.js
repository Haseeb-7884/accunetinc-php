import { handleForm, isEmail } from './form';
import { toast } from './toast';

/** The vendor application form. */
export function initPartners(root) {
    const form = document.getElementById('application');
    const sent = document.getElementById('application-sent');

    handleForm(form, {
        check(value) {
            const errors = {};
            if (!value('company')) errors.company = 'Please enter your company name.';
            if (!value('contact_name')) errors.contact_name = 'Please enter your name.';
            if (!isEmail(value('email'))) errors.email = 'Please enter a valid email address.';
            if (!/^https?:\/\/\S+\.\S+$/i.test(value('website'))) errors.website = 'Please enter your website, starting with https://';
            if (!form.elements.agree.checked) errors.agree = 'Please accept the partner terms.';
            return errors;
        },
        onSent({ ref }) {
            sent.querySelector('[data-value]').textContent = ref;
            form.classList.add('hidden');
            sent.classList.remove('hidden');
            root.scrollIntoView({ behavior: 'smooth', block: 'start' });
            toast.success('Application submitted', `Reference ${ref}. We review applications within 2 business days.`);
        },
    });
}
