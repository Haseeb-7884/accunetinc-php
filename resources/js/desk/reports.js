// Draws the reports of the free checkers and writes them as plain text.

import { html } from './html';

const DOT = { fail: 'bg-red-500', warn: 'bg-amber-400', pass: 'bg-green-500', info: 'bg-brand-600' };
const TAG = {
    fail: { label: 'Fix', look: 'bg-red-100 text-red-700' },
    warn: { label: 'Improve', look: 'bg-amber-100 text-amber-800' },
    pass: { label: 'Passed', look: 'bg-green-100 text-green-700' },
    info: { label: 'Found', look: 'bg-brand-50 text-brand-700' },
};
const ORDER = { fail: 0, warn: 1, info: 2, pass: 3 };
const CATEGORIES = ['Security', 'Search (SEO)', 'Speed', 'Mobile & accessibility'];

const FIX_BUTTON = 'rounded-lg bg-gold-500 px-4 text-sm font-bold text-brand-900 transition hover:bg-gold-400';

const byStatus = (items) => [...items].sort((a, b) => ORDER[a.status] - ORDER[b.status]);
const problems = (report) => byStatus(report.items.filter((i) => ['fail', 'warn'].includes(i.status)));
const withValue = (title, value) => (value ? `${title} (${value})` : title);

function grade(score) {
    if (score >= 90) return { label: 'Excellent', look: 'text-green-600', color: '#16a34a' };
    if (score >= 75) return { label: 'Good', look: 'text-green-600', color: '#16a34a' };
    if (score >= 55) return { label: 'Needs work', look: 'text-amber-600', color: '#d97706' };
    return { label: 'Poor', look: 'text-red-600', color: '#dc2626' };
}

/** Plain-text version of a report, attached to a request. */
export function summary({ checks, tool }, report) {
    const list = problems(report);
    if (checks) {
        return [
            `Website check of ${report.finalUrl}: score ${report.score}/100 (${grade(report.score).label}).`,
            list.length ? 'Issues found:' : 'No issues found.',
            ...list.map((i) => `- [${TAG[i.status].label}] ${withValue(checks[i.id].title, i.value)}`),
        ].join('\n');
    }
    return [
        `${tool.name} for ${report.domain}: ${report.score}/100 (${report.headline})`,
        ...list.map((i) => `- ${TAG[i.status].label}: ${withValue(i.title, i.value)}`),
    ].join('\n');
}

/** "What should I fix first?": the top problems of a website report. */
export function priorities(checks, report) {
    const list = problems(report).slice(0, 3);
    if (!list.length) {
        return `Your page scored ${report.score}/100 and passed every check. Nice work! If the site still isn't bringing in enquiries, our team can review content and design too.`;
    }
    return [
        `Your page scored ${report.score}/100 (${grade(report.score).label}). Start with these:`,
        ...list.map((i, n) => `${n + 1}. ${withValue(checks[i.id].title, i.value)}: ${checks[i.id].fix}`),
        `Tap any item in the report for more detail, or "Get these fixed" and we'll handle it.`,
    ].join('\n\n');
}

/** The assistant's explanation of one item in a website report. */
export function checkAnswer(check, item) {
    return {
        q: `How do I fix "${check.title}"?`,
        note: `About: ${check.title}`,
        a: `${item.value ? `On your site: ${item.value}.\n\n` : ''}${check.why}\n\nHow to fix it: ${check.fix}\n\nWant us to do it for you? Tap "Get these fixed" in the report.`,
    };
}

export function websiteReport(report, checks) {
    const g = grade(report.score);
    const sections = CATEGORIES.map((name) => ({ name, items: report.items.filter((i) => checks[i.id].category === name) })).filter((s) => s.items.length);

    return html`
        <div class="mt-6">
            <div class="flex flex-col gap-5 rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200 sm:flex-row sm:items-center">
                ${ring(report.score)}
                <div class="min-w-0 flex-1">
                    <p class="text-lg font-extrabold ${g.look}">${g.label}</p>
                    <p class="truncate text-sm font-semibold text-slate-800">${report.host}</p>
                    <p class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs text-slate-600">${counts(report)}</p>
                </div>
                <div class="grid gap-2 sm:w-52">
                    <button type="button" data-fix class="${FIX_BUTTON} py-2.5">Get these fixed</button>
                    <button type="button" data-ask class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-brand-600 hover:text-brand-700">Ask the assistant</button>
                </div>
            </div>
            <div class="mt-5 grid items-start gap-5 lg:grid-cols-2 2xl:grid-cols-4">
                ${sections.map(({ name, items }) => {
                    const good = items.filter((i) => i.status === 'pass');
                    const bad = byStatus(items.filter((i) => i.status !== 'pass'));
                    return section(name, items, [
                        ...bad.map((i) => row({ ...checks[i.id], ...i }, html`<button type="button" data-ask="${i.id}" class="text-xs font-bold text-brand-700 hover:underline">Ask the assistant about this →</button>`)),
                        good.length > 0 && passedRow(good, checks),
                    ]);
                })}
            </div>
            <p class="mt-5 text-xs text-slate-400">An automatic first check of one page. Our team reviews the whole site before recommending any work.</p>
        </div>`;
}

export function domainReport(report) {
    const groups = [...new Set(report.items.map((i) => i.group))];

    return html`
        <div class="mt-6">
            ${report.address && html`
                <p class="mb-4 flex gap-2.5 rounded-xl bg-amber-50 px-4 py-3 text-sm leading-relaxed text-amber-900 ring-1 ring-amber-200">
                    <span class="mt-0.5 shrink-0 text-amber-600"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0"><path d="M4 6h16v12H4zM4 7l8 6 8-6" /></svg></span>
                    <span>
                        You entered <b class="break-all">${report.address}</b>. This report is for the email setup of <b>${report.domain}</b>, which every
                        address on it shares. It doesn't confirm that this mailbox exists: mail servers don't reveal that to outside checks, so a
                        mistyped address shows the same result as a real one.
                    </span>
                </p>`}
            <div class="flex flex-col gap-5 rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200 sm:flex-row sm:items-center">
                ${ring(report.score)}
                <div class="min-w-0 flex-1 text-center sm:text-left">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">${report.kind === 'email' ? 'Email provider' : 'Hosted on'}</p>
                    <p class="text-lg font-extrabold text-slate-900">${report.headline}</p>
                    <p class="truncate text-sm font-semibold text-slate-600">${report.domain}</p>
                    <p class="mt-1 text-xs text-slate-600">${report.sub}</p>
                    <p class="mt-1.5 flex flex-wrap justify-center gap-x-3 gap-y-1 text-xs text-slate-600 sm:justify-start">${counts(report)}</p>
                </div>
                ${problems(report).length > 0 && html`<button type="button" data-fix class="${FIX_BUTTON} py-3 sm:w-52">Get these fixed</button>`}
            </div>
            <div class="mt-5 grid items-start gap-5 lg:grid-cols-2">
                ${groups.map((name) => {
                    const items = report.items.filter((i) => i.group === name);
                    return section(name, items, byStatus(items).map((i) => row(i)));
                })}
            </div>
            <p class="mt-5 text-xs text-slate-400">An automatic check of public records. Our team confirms the details before recommending any change.</p>
        </div>`;
}

function counts(report) {
    const count = (status) => report.items.filter((i) => i.status === status).length;
    return html`
        <span><b class="text-red-600">${count('fail')}</b> to fix</span>
        <span><b class="text-amber-600">${count('warn')}</b> to improve</span>
        <span><b class="text-green-600">${count('pass')}</b> passed</span>`;
}

function section(name, items, rows) {
    const graded = items.filter((i) => i.status !== 'info');
    return html`
        <section>
            <h3 class="flex items-center justify-between text-sm font-bold text-slate-900">
                ${name}
                ${graded.length > 0 && html`<span class="text-xs font-semibold text-slate-500">${graded.filter((i) => i.status === 'pass').length}/${graded.length} passed</span>`}
            </h3>
            <div class="mt-2 divide-y divide-slate-100 overflow-hidden rounded-xl ring-1 ring-slate-200">${rows}</div>
        </section>`;
}

const ARROW = html`<span class="text-slate-400 transition group-open:rotate-180" aria-hidden="true">▾</span>`;

function row(item, action = null) {
    // In the email and hosting reports, things to fix start opened.
    const opened = !action && item.status === 'fail';
    return html`
        <details class="group bg-white" ${opened && 'open'}>
            <summary class="flex cursor-pointer list-none items-start gap-3 px-4 py-3 hover:bg-slate-50 [&::-webkit-details-marker]:hidden">
                <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full ${DOT[item.status]}" aria-hidden="true"></span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-slate-800">${item.title}</span>
                    ${item.value && html`<span class="block break-words text-xs text-slate-500">${item.value}</span>`}
                </span>
                <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide ${TAG[item.status].look}">${TAG[item.status].label}</span>
                <span class="mt-0.5">${ARROW}</span>
            </summary>
            <div class="space-y-2 px-4 pb-4 pl-9 text-sm leading-relaxed text-slate-600">
                <p><span class="font-semibold text-slate-800">Why it matters: </span>${item.why}</p>
                ${item.fix && html`<p><span class="font-semibold text-slate-800">How to fix: </span>${item.fix}</p>`}
                ${action}
            </div>
        </details>`;
}

function passedRow(items, checks) {
    return html`
        <details class="group bg-white">
            <summary class="flex cursor-pointer list-none items-center gap-3 px-4 py-3 text-sm text-slate-600 hover:bg-slate-50 [&::-webkit-details-marker]:hidden">
                <span class="h-2.5 w-2.5 shrink-0 rounded-full ${DOT.pass}" aria-hidden="true"></span>
                ${items.length} check${items.length > 1 && 's'} passed
                <span class="ml-auto">${ARROW}</span>
            </summary>
            <ul class="space-y-1.5 px-4 pb-3 pl-9">
                ${items.map((i) => html`<li class="text-xs text-slate-500"><span class="font-semibold text-slate-700">${checks[i.id].title}:</span> ${withValue(checks[i.id].good, i.value)}</li>`)}
            </ul>
        </details>`;
}

function ring(score) {
    const length = 2 * Math.PI * 34;
    return html`
        <div class="relative h-24 w-24 shrink-0 self-center sm:self-auto">
            <svg viewBox="0 0 80 80" class="h-full w-full -rotate-90" aria-hidden="true">
                <circle cx="40" cy="40" r="34" fill="none" stroke="#e2e8f0" stroke-width="7" />
                <circle cx="40" cy="40" r="34" fill="none" stroke="${grade(score).color}" stroke-width="7" stroke-linecap="round" stroke-dasharray="${length}" stroke-dashoffset="${length * (1 - score / 100)}" />
            </svg>
            <span class="absolute inset-0 grid place-items-center text-center">
                <span><span class="block text-2xl font-extrabold leading-none text-slate-900">${score}</span><span class="text-[10px] font-semibold text-slate-500">/ 100</span></span>
            </span>
        </div>`;
}
