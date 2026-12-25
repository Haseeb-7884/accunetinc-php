import { toast } from '../site/toast';
import { createAssistant } from './assistant';
import { createChecker } from './checker';
import { createIssueCheck } from './issue-check';
import { createOnboarding } from './onboarding';
import { checkAnswer, priorities, summary } from './reports';

// Links like #ask or #analyze open that tab (used by the hero buttons and other pages).
const HASH = { start: 'start', onboarding: 'start', analyze: 'analyze', 'website-check': 'analyze', ask: 'ask', assistant: 'ask', check: 'check' };

/** The card with tabs on a service page: connects the form, the checker, the assistant and the issue check. */
export function initDesk(desk) {
    const data = JSON.parse(document.getElementById('desk-data').textContent);
    const open = initTabs(desk);

    /** The latest report of the free checker. */
    let report = null;

    const onboarding = createOnboarding({ onClear: () => checker?.setAttached(false) });

    const checker = data.checker && createChecker(data, {
        onReport(next) {
            report = next;
            onboarding.attach('report', '');
            assistant.setReport(data.checks ? report : null);
        },
        onFix() {
            onboarding.attach('report', summary(data, report));
            toast.success('Added to your request', `Your ${data.checks ? 'website report is' : 'check results are'} attached. Add your contact details to send it.`);
            open('start');
        },
        onAsk(id) {
            if (id) assistant.say(checkAnswer(data.checks[id], report.items.find((i) => i.id === id)));
            else assistant.say({ q: 'What should I fix first?', note: 'From your website report', a: priorities(data.checks, report) });
            open('ask');
        },
    });

    const assistant = createAssistant(data, {
        onCheckIssue: () => open('check', false),
        onAskTeam(question) {
            onboarding.addQuestion(question);
            open('start');
        },
    });

    createIssueCheck(data, {
        onAttach(result) {
            onboarding.attach('diagnosis', result);
            toast.success('Added to your request', 'The issue check is attached. Add your contact details to send it.');
            open('start');
        },
    });
}

function initTabs(desk) {
    const tabs = [...desk.querySelectorAll('[data-tab]')];

    const open = (id, scroll = true) => {
        for (const tab of tabs) {
            const selected = tab.dataset.tab === id;
            tab.setAttribute('aria-selected', String(selected));
            document.getElementById(`panel-${tab.dataset.tab}`).hidden = !selected;
        }
        if (scroll) requestAnimationFrame(() => desk.scrollIntoView({ behavior: 'smooth', block: 'start' }));
    };
    const fromHash = (hash) => {
        const id = HASH[hash.slice(1)];
        return tabs.some((tab) => tab.dataset.tab === id) ? id : null;
    };
    const openFromAddress = () => {
        const id = fromHash(window.location.hash);
        if (id) open(id);
    };

    tabs.forEach((tab) => tab.addEventListener('click', () => open(tab.dataset.tab, false)));
    window.addEventListener('hashchange', openFromAddress);
    // Same-page links such as the hero buttons, even when the address already ends in that hash.
    document.addEventListener('click', (e) => {
        const hash = e.target.closest('a[href^="#"]')?.getAttribute('href');
        const id = hash && fromHash(hash);
        if (!id) return;
        e.preventDefault();
        history.replaceState(null, '', hash);
        open(id);
    });
    openFromAddress();

    return open;
}
