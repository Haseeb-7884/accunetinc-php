/** The media library: filter, search, select and delete pictures. */
export function initMedia(form) {
    const images = [...form.querySelectorAll('[data-image]')];
    const boxes = images.map((image) => image.querySelector('input'));
    const filters = [...form.querySelectorAll('[data-filter]')];
    const search = form.querySelector('[data-find]');
    const empty = form.querySelector('[data-empty]');
    const [count, clear, remove, all] = ['count', 'clear', 'delete', 'all'].map((name) => form.querySelector(`[data-${name}]`));
    let filter = 'all';

    const update = () => {
        const text = search.value.trim().toLowerCase();
        for (const image of images) {
            image.hidden = (filter !== 'all' && image.dataset.used !== filter) || !image.dataset.text.includes(text);
            if (image.hidden) image.querySelector('input').checked = false; // never delete what isn't visible
        }
        empty.hidden = images.some((image) => !image.hidden);

        const chosen = images.filter((image) => image.querySelector('input').checked);
        const used = chosen.filter((image) => image.dataset.used === 'used').length;
        count.textContent = chosen.length ? `${chosen.length} selected` : '';
        clear.hidden = remove.hidden = !chosen.length;
        all.hidden = chosen.length > 0 || !images.some((image, i) => !image.hidden && !boxes[i].disabled);
        form.dataset.confirm = JSON.stringify({
            title: `Delete ${chosen.length} ${chosen.length === 1 ? 'image' : 'images'}?`,
            text: used
                ? `${used} of them ${used === 1 ? 'is' : 'are'} used by products and will be removed there too. This can't be undone.`
                : "They will be permanently removed from Cloudinary. This can't be undone.",
            yes: 'Delete',
            danger: true,
        });
    };

    const select = (checked) => {
        images.forEach((image, i) => (boxes[i].checked = checked && !image.hidden && !boxes[i].disabled));
        update();
    };
    for (const button of filters) {
        button.addEventListener('click', () => {
            filter = button.dataset.filter;
            for (const other of filters) other.setAttribute('aria-pressed', String(other === button));
            update();
        });
    }
    form.addEventListener('change', update);
    search.addEventListener('input', update);
    search.addEventListener('keydown', (e) => e.key === 'Enter' && e.preventDefault());
    clear.addEventListener('click', () => select(false));
    all.addEventListener('click', () => select(true));
    update();
}
