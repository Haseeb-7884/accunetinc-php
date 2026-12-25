const KEY = 'accunet-notices-seen';

/** Marks the notices that arrived since the bell was last opened. */
export function initBell(root) {
    const bell = root.querySelector('[data-bell]');
    const count = bell.querySelector('[data-unread]');
    const notices = [...bell.querySelectorAll('[data-at]')];

    const update = () => {
        const seen = localStorage.getItem(KEY) ?? '';
        const unread = notices.filter((notice) => notice.toggleAttribute('data-new', notice.dataset.at > seen)).length;
        count.hidden = !unread;
        count.textContent = unread > 9 ? '9+' : unread;
    };
    bell.addEventListener('toggle', () => {
        if (!bell.open) return;
        localStorage.setItem(KEY, new Date().toISOString().replace(/\.\d+Z/, 'Z'));
        setTimeout(update, 1500); // keep the "new" marks visible for a moment
    });
    update();
}
