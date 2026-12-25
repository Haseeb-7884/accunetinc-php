/** Shows dates and times in the visitor's own time zone. */
export function showLocalTimes(root = document) {
    for (const time of root.querySelectorAll('[data-local-time]')) {
        time.textContent = new Date(time.dateTime).toLocaleString('en-US', { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' });
    }
}
