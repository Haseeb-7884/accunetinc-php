import { element, html } from '../desk/html';
import { handleForm, isEmail } from './form';
import { recall, remember } from './storage';
import { formatSystemInfo, getSystemInfo } from './system-info';
import { toast } from './toast';

const STORAGE_KEY = 'accunet-tickets';

/** The support ticket form, with a list of the tickets opened on this device. */
export function initHelpDesk() {
    const form = document.getElementById('ticket');
    const sent = document.getElementById('ticket-sent');
    const history = document.getElementById('ticket-history');
    const attachSystem = document.getElementById('attach-system');

    const showSent = (visible) => {
        sent.classList.toggle('hidden', !visible);
        form.classList.toggle('hidden', visible);
        history.classList.toggle('hidden', visible || !recall(STORAGE_KEY, []).length);
    };

    const showHistory = () => {
        history.querySelector('ul').replaceChildren(...recall(STORAGE_KEY, []).map((ticket) => element(html`
            <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                <span>
                    <a href="/track?ref=${encodeURIComponent(ticket.ref)}" class="font-mono font-bold text-brand-700 hover:underline">${ticket.ref}</a>
                    <span class="ml-3 text-ink/80">${ticket.subject}</span>
                </span>
                <span class="text-xs text-slate-500">${ticket.priority} · ${ticket.date}</span>
            </li>`)));
    };

    handleForm(form, {
        sending: 'Submitting…',
        failed: "Couldn't create the ticket",
        check(value) {
            const errors = {};
            if (!value('name')) errors.name = 'Please enter your name.';
            if (!isEmail(value('email'))) errors.email = 'Please enter a valid email address.';
            if (!value('subject')) errors.subject = 'Please add a short summary.';
            if (value('description').length < 10) errors.description = 'Please describe the problem in a few words.';
            return errors;
        },
        beforeSend() {
            form.elements.system_info.value = attachSystem.checked ? formatSystemInfo(getSystemInfo()) : '';
        },
        onSent({ ref }) {
            const ticket = {
                ref,
                subject: form.elements.subject.value.trim(),
                priority: form.elements.priority.value,
                date: new Date().toLocaleDateString(),
            };
            remember(STORAGE_KEY, [ticket, ...recall(STORAGE_KEY, [])].slice(0, 10));
            showHistory();

            sent.querySelector('[data-value]').textContent = ref;
            sent.querySelector('[data-track]').href = `/track?ref=${encodeURIComponent(ref)}`;
            form.reset();
            showSent(true);
            sent.scrollIntoView({ behavior: 'smooth', block: 'start' });
            toast.success('Ticket created', `Reference ${ref}. A technician will be in touch soon.`);
        },
    });

    sent.querySelector('[data-again]').addEventListener('click', (e) => {
        e.preventDefault();
        showSent(false);
        form.elements.name.focus();
    });

    showHistory();
    showSent(!sent.classList.contains('hidden'));
}
