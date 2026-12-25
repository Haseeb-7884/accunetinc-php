import { initHeader } from './site/header';
import { initReveal } from './site/reveal';
import { initToolsTabs } from './site/tools-tabs';
import { initContactForm } from './site/contact-form';
import { initCopyRefs } from './site/copy-ref';
import { initChat } from './site/chat';
import { showFirstToast } from './site/toast';

initHeader();
initReveal();
initToolsTabs();
initContactForm();
initCopyRefs();
initChat();
showFirstToast();

// These parts only download on the pages that have an element with this id.
const PARTS = {
    desk: async (el) => (await import('./desk')).initDesk(el),
    'system-check': async (el) => (await import('./site/system-check')).initSystemCheck(el),
    'help-desk': async (el) => (await import('./site/help-desk')).initHelpDesk(el),
    booking: async (el) => (await import('./site/booking')).initBooking(el),
    track: async (el) => (await import('./site/track')).initTrack(el),
    'deal-list': async (el) => (await import('./site/deals')).initDeals(el),
    apply: async (el) => (await import('./site/partners')).initPartners(el),
};
for (const [id, start] of Object.entries(PARTS)) {
    const el = document.getElementById(id);
    if (el) start(el);
}
