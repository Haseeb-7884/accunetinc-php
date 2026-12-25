/**
 * html`<p>${text}</p>` builds markup with every value escaped, so text from visitors or from
 * a checked website can never run as code. Values may be another html`` part or a list of
 * them; null, undefined and false show nothing.
 */
class Markup {
    constructor(text) {
        this.text = text;
    }

    toString() {
        return this.text;
    }
}

const ESCAPES = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };

function print(value) {
    if (value === null || value === undefined || value === false) return '';
    if (Array.isArray(value)) return value.map(print).join('');
    if (value instanceof Markup) return value.text;
    return String(value).replace(/[&<>"']/g, (c) => ESCAPES[c]);
}

export const html = (strings, ...values) => new Markup(strings.reduce((out, part, i) => out + print(values[i - 1]) + part));

/** Builds a single element from markup. */
export function element(markup) {
    const template = document.createElement('template');
    template.innerHTML = String(markup).trim();
    return template.content.firstElementChild;
}
