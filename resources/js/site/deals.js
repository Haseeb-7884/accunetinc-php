/** Search box and category buttons above the products. */
export function initDeals(root) {
    const search = root.querySelector('input');
    const buttons = [...root.querySelectorAll('button[data-category]')];
    const cards = [...root.querySelectorAll('article')];
    const empty = root.querySelector('[data-empty]');
    let category = '';

    const update = () => {
        const text = search.value.trim().toLowerCase();
        for (const card of cards) {
            card.hidden = Boolean((category && card.dataset.category !== category) || !card.dataset.search.includes(text));
        }
        empty.classList.toggle('hidden', cards.some((card) => !card.hidden));
    };

    search.addEventListener('input', update);
    for (const button of buttons) {
        button.addEventListener('click', () => {
            category = button.dataset.category;
            for (const other of buttons) other.setAttribute('aria-pressed', String(other === button));
            update();
        });
    }
    update();
}
