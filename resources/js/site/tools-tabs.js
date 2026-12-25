/** Phones and tablets: switches between the "Free checkers" and "Get help" blocks. */
export function initToolsTabs() {
    const tabs = [...document.querySelectorAll('[data-tools-tab]')];
    tabs.forEach((tab) =>
        tab.addEventListener('click', () => {
            tabs.forEach((t) => {
                const selected = t === tab;
                t.setAttribute('aria-selected', String(selected));
                document.getElementById(t.getAttribute('aria-controls')).classList.toggle('max-lg:hidden', !selected);
            });
        }),
    );
}
