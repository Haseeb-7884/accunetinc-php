import { toast } from '../site/toast';

const MAX_BYTES = 5 * 1024 * 1024;

/** Sends one picture straight to Cloudinary, with permission from our server. */
async function upload(file, signUrl, onProgress) {
    if (!file.type.startsWith('image/')) throw new Error(`${file.name} isn't an image.`);
    if (file.size > MAX_BYTES) throw new Error(`${file.name} is over 5 MB.`);

    const token = document.querySelector('meta[name="csrf-token"]').content;
    const res = await fetch(signUrl, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token } });
    const permission = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(permission.message ?? 'Please refresh the page and try again.');

    const body = new FormData();
    for (const [name, value] of Object.entries(permission.fields)) body.append(name, value);
    body.append('file', file);

    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest(); // unlike fetch, this reports how far the upload is
        xhr.open('POST', permission.url);
        xhr.upload.onprogress = (e) => onProgress(Math.max(1, Math.round((e.loaded / e.total) * 100)));
        xhr.onload = () => {
            const answer = JSON.parse(xhr.responseText || '{}');
            if (xhr.status === 200) resolve({ url: answer.secure_url, id: answer.public_id });
            else reject(new Error(answer.error?.message ?? 'Upload failed. Please try again.'));
        };
        xhr.onerror = () => reject(new Error('Check your connection and try again.'));
        xhr.send(body);
    });
}

/** The three picture places of the product form: choose, drop, replace and remove. */
export function initPictures(root) {
    const slots = [...root.querySelectorAll('[data-slot]')];
    const several = root.querySelector('input[multiple]');

    const set = (slot, picture) => {
        const [url, id] = slot.querySelectorAll('input[type="hidden"]');
        url.value = picture?.url ?? '';
        id.value = picture?.id ?? '';
        slot.toggleAttribute('data-filled', Boolean(picture));
        if (picture) slot.querySelector('img').src = picture.url.replace('/image/upload/', '/image/upload/f_auto,q_auto,c_limit,w_600/');
    };

    const fill = async (slot, file) => {
        const label = slot.querySelector('[data-label]');
        const bar = slot.querySelector('[data-bar]');
        const text = label.textContent;
        try {
            set(slot, await upload(file, root.dataset.sign, (percent) => {
                label.textContent = `${percent}%`;
                bar.style.width = `${percent}%`;
            }));
            return true;
        } catch (error) {
            toast.error('Image not uploaded', error.message);
            return false;
        } finally {
            label.textContent = text;
            bar.style.width = '';
        }
    };

    for (const slot of slots) {
        const input = slot.querySelector('input[type="file"]');
        input.addEventListener('change', async () => {
            const [file] = input.files;
            input.value = '';
            if (file && (await fill(slot, file))) toast.success('Image uploaded');
        });
        slot.querySelector('[data-remove]').addEventListener('click', () => set(slot, null));
        slot.addEventListener('dragover', (e) => e.preventDefault());
        slot.addEventListener('drop', async (e) => {
            e.preventDefault();
            const [file] = e.dataTransfer.files;
            if (file && (await fill(slot, file))) toast.success('Image uploaded');
        });
    }

    several.addEventListener('change', async () => {
        const free = slots.filter((slot) => !slot.hasAttribute('data-filled'));
        const files = [...several.files];
        several.value = '';
        if (!free.length) return toast.info('All 3 image slots are full', 'Remove one to upload another.');
        if (files.length > free.length) toast.info(`Only ${free.length} free`, `Uploading the first ${free.length}.`);

        const done = await Promise.all(files.slice(0, free.length).map((file, i) => fill(free[i], file)));
        const count = done.filter(Boolean).length;
        if (count) toast.success(count === 1 ? '1 image uploaded' : `${count} images uploaded`);
    });
}
