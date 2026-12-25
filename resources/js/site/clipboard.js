/** Copies text, also on pages without https, where browsers don't offer the clipboard. */
export async function copyText(text) {
    try {
        await navigator.clipboard.writeText(text);
    } catch {
        const box = document.createElement('textarea');
        box.value = text;
        document.body.append(box);
        box.select();
        document.execCommand('copy');
        box.remove();
    }
}
