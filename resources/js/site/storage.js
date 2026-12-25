// Small notes kept in the visitor's own browser. Private windows may refuse them, which is fine.

export function remember(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch {
        // Nothing to do: the page works without it.
    }
}

export function recall(key, fallback) {
    try {
        return JSON.parse(localStorage.getItem(key)) ?? fallback;
    } catch {
        return fallback;
    }
}
