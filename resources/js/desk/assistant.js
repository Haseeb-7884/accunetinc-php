import { element, html } from './html';
import { looksLikeProblem, matchQuestion } from './match';
import { priorities } from './reports';

const FIX_FIRST = 'What should I fix first?';
const ABOUT_REPORT = /\b(fix first|priorit\w*|most important|my (report|results?|score)|the (report|results?|score)|what (does|did) (it|the check) find)\b/i;

/**
 * The service assistant. It only repeats answers written by the team (config/guides.php and
 * config/checks.php) and hands anything else over instead of guessing.
 */
export function createAssistant({ title, qa, checks, others }, { onCheckIssue, onAskTeam }) {
    const log = document.getElementById('assistant-log');
    const chips = document.getElementById('assistant-questions');
    const form = document.getElementById('assistant-form');
    const input = document.getElementById('assistant-q');
    const send = form.querySelector('[type="submit"]');

    // The website assistant can also explain every check of the Website Checker.
    const questions = [
        ...qa,
        ...Object.entries(checks ?? {}).map(([check, c]) => ({
            check,
            q: `What is "${c.title}"?`,
            keywords: c.keywords,
            a: `${c.why}\n\nHow to fix it: ${c.fix}`,
        })),
    ];
    const asked = new Set();
    let report = null;

    function reply(question) {
        const match = matchQuestion(questions, others, question);
        const aboutReport = question === FIX_FIRST || (ABOUT_REPORT.test(question) && !looksLikeProblem(question) && !match.qa);

        if (report && aboutReport) {
            return { text: priorities(checks, report), note: 'From your website report' };
        }
        if (match.qa) {
            return { text: match.qa.a + onYourSite(match.qa.check), note: `Answer to: ${match.qa.q}` };
        }
        if (match.other) {
            return {
                text: `That sounds like a question about another of our services. I only answer questions about ${title} here, so I don't give you a wrong answer.`,
                link: match.other.href,
            };
        }
        const problem = looksLikeProblem(question);
        return {
            text: problem
                ? "I don't have a written answer for that, and I'd rather not guess. The issue check can narrow the problem down in a few taps, or I can send your question to our team."
                : "I don't have a written answer for that, and I'd rather not guess. I can add your question to your request so our team answers it directly.",
            offerCheck: problem,
            askTeam: question,
        };
    }

    /** What the visitor's own report says about a check. */
    function onYourSite(check) {
        const item = check && report?.items.find((i) => i.id === check);
        if (!item) return '';
        const found = item.status === 'pass' ? 'this check passed' : (item.value ?? (item.status === 'fail' ? 'needs fixing' : 'could be improved'));
        return `\n\nOn your site: ${found}.`;
    }

    function add(message) {
        log.append(element(bubble(message)));
        // Wide screens: the chat scrolls inside its own box. Phones: the chat is part of the
        // page, so bring the newest message into view instead.
        if (window.matchMedia('(min-width: 640px)').matches) log.scrollTo({ top: log.scrollHeight, behavior: 'smooth' });
        else if (log.children.length > 1) log.lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function showChips() {
        const list = [...(report ? [FIX_FIRST] : []), ...questions.map((q) => q.q)].filter((q) => !asked.has(q)).slice(0, 4);
        chips.innerHTML = list
            .map((q) => html`<button type="button" class="shrink-0 rounded-full border border-brand-100 bg-brand-50 px-3 py-2 text-left text-xs font-semibold text-brand-700 hover:bg-brand-100 sm:py-1.5">${q}</button>`)
            .join('');
    }

    function exchange(question, answer) {
        asked.add(question);
        add({ mine: true, text: question });
        add(answer);
        showChips();
    }

    function ask(text) {
        const question = text.trim().slice(0, 300);
        if (!question) return;
        exchange(question, reply(question));
        input.value = '';
        send.disabled = true;
    }

    chips.addEventListener('click', (e) => {
        const chip = e.target.closest('button');
        if (chip) ask(chip.textContent);
    });
    input.addEventListener('input', () => (send.disabled = !input.value.trim()));
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        ask(input.value);
    });
    log.addEventListener('click', (e) => {
        const button = e.target.closest('button');
        if (button?.dataset.askTeam) onAskTeam(button.dataset.askTeam);
        else if (button) onCheckIssue();
    });

    add({ text: `Hi! Ask me anything about our ${title} service, or tap a question below.` });
    showChips();

    return {
        /** Adds a question and answer that come from the website report. */
        say: ({ q, a, note }) => exchange(q, { text: a, note }),
        setReport(next) {
            report = next;
            showChips();
        },
    };
}

function bubble({ mine, text, note, link, offerCheck, askTeam }) {
    const look = mine ? 'rounded-br-sm bg-brand-700 text-white' : 'rounded-bl-sm bg-white text-slate-700 ring-1 ring-slate-200';
    const action = 'rounded-md bg-brand-50 px-3 py-1.5 text-xs font-bold text-brand-700 hover:bg-brand-100';

    return html`
        <div class="scroll-mb-36 ${mine && 'flex justify-end'}">
            <div class="max-w-[90%] rounded-2xl px-4 py-2.5 text-sm leading-relaxed ${look}">
                ${note && html`<p class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-brand-600">${note}</p>`}
                <p class="whitespace-pre-line">${text}</p>
                ${(link || askTeam) && html`
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        ${link && html`<a href="${link}" class="${action}">Open that service →</a>`}
                        ${offerCheck && html`<button type="button" class="rounded-md bg-gold-500 px-3 py-1.5 text-xs font-bold text-brand-900 hover:bg-gold-400">Run the issue check</button>`}
                        ${askTeam && html`<button type="button" data-ask-team="${askTeam}" class="${action}">Ask our team</button>`}
                    </div>`}
            </div>
        </div>`;
}
