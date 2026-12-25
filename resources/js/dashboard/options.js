const MAX_OPTIONS = 6;
const MAX_VALUES = 20;

/** Product options such as Color, Size and Storage, each with its values. */
export function initOptions(root) {
    const list = root.querySelector('[data-list]');
    const presets = [...root.querySelectorAll('[data-add]')];
    const custom = root.querySelector('[data-custom]');
    const template = (name) => root.querySelector(`template[data-${name}]`).content.firstElementChild.cloneNode(true);
    let options = JSON.parse(root.dataset.options);

    const hidden = (name, value) => {
        const input = document.createElement('input');
        Object.assign(input, { type: 'hidden', name, value });
        return input;
    };

    const addOption = (name, type) => {
        const known = options.some((option) => option.name.toLowerCase() === name.toLowerCase());
        if (!name || known || options.length >= MAX_OPTIONS) return;
        options.push({ name, type, values: [] });
        render(options.length - 1);
    };

    /** @param {number} [focus]  the option to type in next */
    const render = (focus) => {
        list.replaceChildren(...options.map((option, i) => {
            const isColor = option.type === 'color';
            const el = template('option');
            el.querySelector('[data-name]').textContent = option.name;

            const kind = el.querySelector('[data-kind]');
            kind.value = option.type;
            kind.addEventListener('change', () => {
                Object.assign(option, { type: kind.value, values: [] });
                render(i);
            });
            el.querySelector('[data-delete]').addEventListener('click', () => {
                options = options.filter((other) => other !== option);
                render();
            });

            el.querySelector('[data-values]').append(...option.values.map((value) => {
                const chip = template('value');
                const swatch = chip.querySelector('[data-swatch]');
                if (isColor) swatch.style.background = value;
                else swatch.remove();
                chip.querySelector('[data-text]').textContent = value;
                chip.querySelector('button').addEventListener('click', () => {
                    option.values = option.values.filter((other) => other !== value);
                    render(i);
                });
                return chip;
            }));

            const text = el.querySelector('[data-text]:is(input)');
            const color = el.querySelector('[data-color]');
            text.hidden = isColor;
            color.hidden = !isColor;
            const addValues = () => {
                const typed = isColor ? [color.value] : text.value.split(',').map((value) => value.trim().slice(0, 40)).filter(Boolean);
                option.values = [...new Set([...option.values, ...typed])].slice(0, MAX_VALUES);
                render(i);
            };
            el.querySelector('[data-more]').addEventListener('click', addValues);
            text.addEventListener('keydown', (e) => {
                if (e.key !== 'Enter') return;
                e.preventDefault();
                addValues();
            });

            el.append(
                hidden(`options[${i}][name]`, option.name),
                hidden(`options[${i}][type]`, option.type),
                ...option.values.map((value) => hidden(`options[${i}][values][]`, value)),
            );
            return el;
        }));
        for (const button of presets) button.hidden = options.some((option) => option.name === button.dataset.add);
        list.children[focus]?.querySelector('input:not([hidden], [type="hidden"])').focus();
    };

    for (const button of presets) button.addEventListener('click', () => addOption(button.dataset.add, button.dataset.type));
    custom.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        addOption(custom.value.trim(), 'text');
        custom.value = '';
    });
    render();
}
