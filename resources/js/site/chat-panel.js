// Guided assistant: visitors tap options instead of typing. The messages and options
// come from config/assistant.php.

const element = (tag, className, text) => {
    const el = document.createElement(tag);
    el.className = className;
    if (text !== undefined) el.textContent = text;
    return el;
};

const icon = (size, width, body) =>
    `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="${width}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${body}</svg>`;

const PANEL = `
    <header class="flex items-center gap-3 bg-brand-700 px-4 py-3.5 text-white">
        <span class="relative grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gold-500 text-brand-900">
            ${icon(20, 2.2, '<path d="M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z" />')}
            <span class="absolute right-0 bottom-0 h-2.5 w-2.5 rounded-full border-2 border-brand-700 bg-green-400"></span>
        </span>
        <div class="min-w-0 flex-1">
            <p class="text-sm font-bold leading-tight">Accunet Assistant</p>
            <p class="text-xs text-white/70">Tap an option to get answers</p>
        </div>
        <button type="button" data-restart class="rounded-md p-2 text-white/80 hover:bg-white/10 hover:text-white" aria-label="Restart chat" title="Restart chat">
            ${icon(18, 2, '<path d="M3 12a9 9 0 109-9 9 9 0 00-6.4 2.6L3 8" /><path d="M3 3v5h5" />')}
        </button>
        <button type="button" data-close class="rounded-md p-2 text-white/80 hover:bg-white/10 hover:text-white" aria-label="Close chat">
            ${icon(20, 2.2, '<path d="M6 6l12 12M18 6L6 18" />')}
        </button>
    </header>
    <div data-messages class="flex-1 space-y-4 overflow-y-auto overscroll-contain bg-brand-50/60 px-4 py-5" aria-live="polite"></div>
    <div class="border-t border-slate-200 bg-white px-3 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
        <p class="px-1 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Choose an option</p>
        <div data-options class="grid max-h-[40vh] grid-cols-2 gap-2 overflow-y-auto sm:max-h-56"></div>
        <div data-nav class="mt-2 flex gap-2">
            <button type="button" data-back class="flex-1 rounded-lg px-3 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100">← Back</button>
            <button type="button" data-menu class="flex-1 rounded-lg px-3 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100">⌂ Main menu</button>
        </div>
    </div>`;

export function createChatPanel(nodes, onClose) {
    const panel = element('section', 'fixed z-[56] hidden flex-col overflow-hidden bg-white shadow-2xl shadow-brand-950/30 max-sm:inset-0 sm:right-6 sm:bottom-24 sm:h-[min(620px,calc(100dvh-8rem))] sm:w-[380px] sm:rounded-2xl sm:border sm:border-slate-200');
    panel.setAttribute('role', 'dialog');
    panel.setAttribute('aria-label', 'Accunet assistant');
    panel.innerHTML = PANEL;

    const find = (name) => panel.querySelector(`[data-${name}]`);
    const messages = find('messages');
    const options = find('options');
    const nav = find('nav');

    let path = ['root']; // visited messages, for Back
    let timer = null; // set while the assistant is "typing"

    const scrollDown = () => messages.scrollTo({ top: messages.scrollHeight, behavior: 'smooth' });

    const addUser = (label) => {
        const row = element('div', 'flex justify-end');
        const box = element('div', 'max-w-[88%]');
        // Leave the emoji off the visitor's side of the chat.
        box.append(element('div', 'whitespace-pre-line rounded-2xl rounded-br-sm bg-brand-700 px-4 py-2.5 text-sm leading-relaxed text-white', label.replace(/^[^\p{L}\p{N}]+/u, '')));
        row.append(box);
        messages.append(row);
    };

    const addBot = (node) => {
        const row = element('div', 'flex justify-start');
        const box = element('div', 'max-w-[88%]');
        box.append(element('div', 'whitespace-pre-line rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-4 py-2.5 text-sm leading-relaxed text-ink', node.text));
        if (node.actions.length) {
            const actions = element('div', 'mt-2 flex flex-wrap gap-2');
            for (const action of node.actions) {
                const link = element('a', 'rounded-lg bg-gold-500 px-3 py-1.5 text-xs font-bold text-brand-900 transition hover:bg-gold-400', `${action.label} →`);
                link.href = action.href;
                if (action.href.startsWith('http')) {
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                } else if (action.href.startsWith('/')) {
                    // The chat covers the whole screen on phones, so step aside for the page.
                    link.addEventListener('click', () => window.innerWidth < 640 && onClose());
                }
                actions.append(link);
            }
            box.append(actions);
        }
        row.append(box);
        messages.append(row);
    };

    const showTyping = () => {
        const row = element('div', 'flex');
        row.dataset.typing = '';
        row.setAttribute('aria-label', 'Assistant is typing');
        const box = element('div', 'flex gap-1 rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-4 py-3.5');
        for (const delay of [0, 150, 300]) {
            const dot = element('span', 'h-2 w-2 animate-bounce rounded-full bg-brand-600/60');
            dot.style.animationDelay = `${delay}ms`;
            box.append(dot);
        }
        row.append(box);
        messages.append(row);
    };

    const showOptions = () => {
        const list = nodes[path.at(-1)].options;
        options.replaceChildren(
            ...list.map((option, i) => {
                const wide = list.length % 2 === 1 && i === list.length - 1;
                const button = element('button', `rounded-xl border border-brand-600/25 bg-brand-50/50 px-3 py-2.5 text-left text-[13px] font-semibold leading-snug text-brand-800 transition hover:border-brand-600 hover:bg-brand-50 disabled:opacity-50 ${wide ? 'col-span-2' : ''}`, option.label);
                button.type = 'button';
                button.addEventListener('click', () => choose(option.label, [...path, option.to]));
                return button;
            }),
        );
        nav.classList.toggle('hidden', path.length === 1);
        nav.classList.toggle('flex', path.length > 1);
    };

    const setBusy = (busy) => panel.querySelectorAll('[data-options] button, [data-nav] button').forEach((b) => (b.disabled = busy));

    function choose(label, nextPath) {
        const node = nodes[nextPath.at(-1)];
        if (timer || !node) return;
        addUser(label);
        showTyping();
        setBusy(true);
        scrollDown();
        // A short pause so the reply feels conversational.
        timer = setTimeout(() => {
            timer = null;
            messages.querySelector('[data-typing]')?.remove();
            path = nextPath;
            addBot(node);
            showOptions();
            setBusy(false);
            scrollDown();
        }, 420);
    }

    function restart() {
        clearTimeout(timer);
        timer = null;
        path = ['root'];
        messages.replaceChildren();
        addBot(nodes.root);
        showOptions();
        setBusy(false);
    }

    find('restart').addEventListener('click', restart);
    find('close').addEventListener('click', onClose);
    find('back').addEventListener('click', () => choose('Back', path.slice(0, -1)));
    find('menu').addEventListener('click', () => choose('Main menu', ['root']));
    window.addEventListener('keydown', (e) => e.key === 'Escape' && !panel.classList.contains('hidden') && onClose());
    restart();

    return {
        element: panel,
        setOpen(open) {
            panel.classList.toggle('hidden', !open);
            panel.classList.toggle('flex', open);
            panel.classList.toggle('animate-fade-up', open);
            if (open && window.matchMedia('(min-width: 640px)').matches) options.querySelector('button')?.focus();
        },
    };
}
