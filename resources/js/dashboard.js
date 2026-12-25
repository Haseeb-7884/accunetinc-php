/**
 * The admin and vendor dashboards. The server renders every page; this file sends forms and
 * opens popups without reloading. Everything listens on the document, so it keeps working
 * after part of the page was replaced.
 */
import { showFirstToast } from './site/toast';
import { initBell } from './dashboard/bell';
import { initForms } from './dashboard/forms';
import { initPage, onPage } from './dashboard/page';
import { initPopups } from './dashboard/popups';
import { initSmallParts } from './dashboard/small-parts';

initPopups();
initForms();
initSmallParts();
onPage(initBell);

// These parts only download on the pages that need them.
const PARTS = {
    '[data-pictures]': async (el) => (await import('./dashboard/pictures')).initPictures(el),
    '[data-options]': async (el) => (await import('./dashboard/options')).initOptions(el),
    '[data-media]': async (el) => (await import('./dashboard/media')).initMedia(el),
};
onPage((root) => {
    for (const [selector, start] of Object.entries(PARTS)) root.querySelectorAll(selector).forEach(start);
});

initPage();
showFirstToast();
