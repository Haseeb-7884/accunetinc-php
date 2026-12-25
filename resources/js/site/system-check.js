import { copyText } from './clipboard';
import { formatSystemInfo, getSystemInfo } from './system-info';

const LOOK = { good: 'bg-green-100 text-green-700', ok: 'bg-gold-500/20 text-gold-600', slow: 'bg-red-100 text-red-600' };

/** Times a few tiny requests to our own server: a rough check of how quick the connection feels. */
async function measureLatency() {
    const times = [];
    for (let i = 0; i < 5; i++) {
        const start = performance.now();
        await fetch(`/robots.txt?ping=${Date.now()}-${i}`, { cache: 'no-store' });
        times.push(performance.now() - start);
    }
    const ms = Math.round(times.sort((a, b) => a - b)[2]); // the middle one
    if (ms < 100) return { ms, label: 'Excellent', tone: 'good' };
    if (ms < 250) return { ms, label: 'Good', tone: 'ok' };
    return { ms, label: 'Slow', tone: 'slow' };
}

/** The System Check page. Everything is read in the browser and nothing is sent to us. */
export function initSystemCheck(box) {
    const find = (name) => box.querySelector(`[data-${name}]`);
    const [ms, grade, run, copy] = ['ms', 'grade', 'run', 'copy'].map(find);
    let info;
    let latency;

    const check = async () => {
        run.disabled = true;
        run.textContent = 'Checking…';
        ms.textContent = '…';
        grade.textContent = '';
        latency = null;
        info = getSystemInfo();
        for (const place of box.querySelectorAll('[data-info]')) place.textContent = info[place.dataset.info];
        copy.disabled = false;

        try {
            latency = await measureLatency();
            grade.textContent = latency.label;
            grade.className = `mb-2 rounded-full px-2.5 py-1 text-xs font-bold empty:hidden ${LOOK[latency.tone]}`;
        } catch {
            // Offline: the details above still help.
        }
        ms.textContent = latency?.ms ?? '–';
        run.disabled = false;
        run.textContent = 'Run again';
    };

    run.addEventListener('click', check);
    copy.addEventListener('click', async () => {
        await copyText(formatSystemInfo(info, latency && `${latency.ms} ms (${latency.label})`));
        copy.textContent = 'Copied ✓';
        setTimeout(() => (copy.textContent = 'Copy report'), 2000);
    });
    check();
}
