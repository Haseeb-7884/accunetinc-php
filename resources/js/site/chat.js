import { toast } from './toast';

/** Chat button: loads the chat window and its answers on the first click. */
export function initChat() {
    const launcher = document.getElementById('chat-launcher');
    if (!launcher) return;
    const button = document.getElementById('chat-button');
    const nudge = document.getElementById('chat-nudge');

    let panel = null;
    let open = false;
    let loading = false;

    const setOpen = (value) => {
        open = value;
        panel.setOpen(open);
        button.setAttribute('aria-expanded', String(open));
        button.setAttribute('aria-label', open ? 'Close chat' : 'Open chat assistant');
    };

    const toggle = async () => {
        clearTimeout(timer);
        nudge.hidden = true;
        if (loading) return;
        if (!panel) {
            loading = true;
            try {
                const [{ createChatPanel }, nodes] = await Promise.all([
                    import('./chat-panel'),
                    fetch(launcher.dataset.url, { headers: { Accept: 'application/json' } }).then((r) => (r.ok ? r.json() : Promise.reject(r))),
                ]);
                panel = createChatPanel(nodes, () => setOpen(false));
                launcher.before(panel.element);
            } catch {
                toast.error("The chat didn't load", 'Please try again, or use the contact form.');
                return;
            } finally {
                loading = false;
            }
        }
        setOpen(!open);
    };

    // A small "Need help?" bubble appears once, a few seconds after load.
    const timer = setTimeout(() => (nudge.hidden = false), 6000);
    button.addEventListener('click', toggle);
    nudge.addEventListener('click', toggle);
}
