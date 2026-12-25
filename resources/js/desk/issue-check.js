import { html } from './html';

const LEVEL = {
    quick: { label: 'You can likely fix this', look: 'bg-green-100 text-green-800' },
    team: { label: 'Our team should look', look: 'bg-amber-100 text-amber-800' },
    urgent: { label: 'Urgent', look: 'bg-red-100 text-red-700' },
};

/** "Check an issue": a few questions that lead to the likely cause and what to do. */
export function createIssueCheck({ start, steps, results }, { onAttach }) {
    const box = document.getElementById('issue-check');

    /** The answers so far, as { step, option }. The last answer decides what comes next. */
    let path = [];
    const last = () => path.at(-1)?.option;
    const stepId = () => last()?.next ?? start;
    const result = () => results[last()?.result];

    function show() {
        const found = result();
        box.innerHTML = html`
            <div class="flex items-center justify-between text-xs text-slate-500">
                <span>${found ? 'Result' : `Question ${path.length + 1}`}</span>
                ${path.length > 0 && html`
                    <span class="flex gap-3">
                        <button type="button" data-do="back" class="font-semibold text-brand-700 hover:underline">← Back</button>
                        <button type="button" data-do="restart" class="font-semibold text-slate-500 hover:underline">Start over</button>
                    </span>`}
            </div>
            ${found ? resultView(found) : questionView(steps[stepId()])}`;
    }

    const actions = {
        pick: (i) => path.push({ step: stepId(), option: steps[stepId()].options[i] }),
        back: () => path.pop(),
        restart: () => (path = []),
        attach: () => onAttach([...path.map((p) => `${steps[p.step].q} ${p.option.label}`), `Result: ${result().title}`].join('\n')),
    };

    box.addEventListener('click', (e) => {
        const button = e.target.closest('[data-do]');
        if (!button) return;
        actions[button.dataset.do](button.dataset.option);
        show();
    });
    show();
}

function questionView(step) {
    return html`
        <p class="mt-3 text-base font-bold text-slate-900">${step.q}</p>
        ${step.help && html`<p class="mt-1 text-sm text-slate-500">${step.help}</p>`}
        <div class="mt-4 grid gap-2 sm:grid-cols-2">
            ${step.options.map((o, i) => html`
                <button type="button" data-do="pick" data-option="${i}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 px-4 py-3 text-left text-sm font-medium text-slate-700 transition hover:border-brand-600 hover:bg-brand-50">
                    ${o.label} <span class="text-brand-600" aria-hidden="true">→</span>
                </button>`)}
        </div>`;
}

function resultView(result) {
    const level = LEVEL[result.level];

    return html`
        <div aria-live="polite" class="grid gap-x-10 lg:grid-cols-2">
            <div>
                <span class="mt-3 inline-block rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide ${level.look}">${level.label}</span>
                <p class="mt-2 text-base font-bold text-slate-900">${result.title}</p>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">${result.finding}</p>
                ${result.try_now.length > 0 && html`
                    <p class="mt-4 text-xs font-bold uppercase tracking-wide text-slate-500">Try this now</p>
                    <ul class="mt-2 space-y-2">
                        ${result.try_now.map((t) => html`<li class="flex gap-2.5 text-sm text-slate-700"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-gold-500" aria-hidden="true"></span>${t}</li>`)}
                    </ul>`}
            </div>
            <div class="lg:pt-3">
                <p class="mt-4 rounded-lg bg-brand-50 p-3 text-sm text-brand-800"><span class="font-bold">What we'll do: </span>${result.we_do}</p>
                <p class="mt-3 text-xs text-slate-400">This is a first check from your answers. An engineer confirms the cause before any work is done.</p>
                <div class="mt-4 grid gap-2">
                    <button type="button" data-do="attach" class="rounded-md bg-brand-700 px-4 py-3 text-sm font-bold text-white hover:bg-brand-800">Add this to my request</button>
                    ${result.level === 'urgent' && html`
                        <div class="grid grid-cols-2 gap-2">
                            <a href="/help-desk" class="rounded-md bg-gold-500 px-3 py-2.5 text-center text-xs font-bold text-brand-900 hover:bg-gold-400">Open urgent ticket</a>
                            <a href="/book" class="rounded-md border border-slate-200 px-3 py-2.5 text-center text-xs font-bold text-slate-700 hover:bg-slate-50">Book remote support</a>
                        </div>`}
                </div>
            </div>
        </div>`;
}
