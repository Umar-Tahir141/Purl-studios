/* ──────────────────────────────────────────────────────────────────────────
 | Purl Studios — brand dashboard tutorial
 |
 | A spotlight walkthrough of the dashboard (modelled on the LabwearOS tour):
 | the page is frosted, one element is lifted out of it, and a card explains
 | it with Back / Next, progress dots and "Step x of y". It moves between
 | dashboard tabs on its own, waiting for tab content that loads over Turbo.
 |
 | - Starts automatically the first time a user opens the dashboard
 |   (remembered per user in localStorage).
 | - Replays any time from the "Tutorial" button in the top bar
 |   (#purlTourBtn → PurlTour.start()).
 | - Keyboard: → next, ← back, Esc closes.
 | - No dependencies.
 * ────────────────────────────────────────────────────────────────────────── */

const STEPS = [
    {
        tab: 'dashboard', el: '#sidebar', sidebar: true,
        title: 'Your workspace sidebar',
        text: 'Use the sidebar to move between your Dashboard, Products, Billing, Sampling, Production, Chat and Settings.',
    },
    {
        tab: 'dashboard', el: '.ov-stat-grid',
        title: 'Your pipeline at a glance',
        text: 'See how many products you have and how many are in quoting, sampling, production and billing — updated as your orders move.',
    },
    {
        tab: 'dashboard', el: '.ov-chart-row',
        title: 'Track your progress',
        text: 'These charts show where your products sit in the pipeline and how your activity builds over time.',
    },
    {
        tab: 'dashboard', el: '.cat-showcase',
        title: 'Start from a category',
        text: 'Browse the garment categories we manufacture and jump straight into creating a product.',
    },
    {
        tab: 'products', el: '.nav-item[data-tab="products"]', sidebar: true,
        title: 'Products',
        text: 'Create and manage your tech packs here. This is where your designs live.',
    },
    {
        tab: 'products', el: '#collections-container',
        title: 'Collections and products',
        text: 'Organise your products into collections — one per drop, season or client.',
    },
    {
        tab: 'products', el: 'button.btn-primary[onclick="openNewProductScreen()"]',
        title: 'New product',
        text: 'Create a new product from one of our pre-developed fits, or upload a tech pack you already have.',
    },
    {
        tab: 'sampling', el: '.nav-item[data-tab="sampling"]', sidebar: true,
        title: 'Sampling',
        text: 'Once a quote is accepted, your samples are tracked here. Review and approve them before bulk production.',
    },
    {
        tab: 'production', el: '.nav-item[data-tab="production"]', sidebar: true,
        title: 'Production',
        text: 'Follow bulk production stage by stage, with tracking updates from the factory floor to delivery.',
    },
    {
        tab: 'billing', el: '.nav-item[data-tab="billing"]', sidebar: true,
        title: 'Billing',
        text: 'All your quotes, invoices and payments for sampling and production, in one place.',
    },
    {
        tab: 'chat', el: '.nav-item[data-tab="chat"]', sidebar: true,
        title: 'Chat with your team',
        text: 'Message the Purl Studios production team directly about any product, at any stage.',
    },
    {
        tab: 'dashboard', el: '#purlTourBtn',
        title: 'Your tutorial hub',
        text: 'Open the tutorial anytime to replay this walkthrough.',
    },
];

const PAD = 8;          // space between the highlighted element and the spotlight edge
const GAP = 14;         // space between the spotlight and the card
const WAIT_MS = 6000;   // how long to wait for a tab's content before skipping a step

let state = null;       // { i, els:{...}, openedSidebar, onKey, onMove }

const storageKey = () => {
    const btn = document.getElementById('purlTourBtn');
    return 'purl_tour_done_' + ((btn && btn.dataset.user) || 'guest');
};
const markDone = () => { try { localStorage.setItem(storageKey(), '1'); } catch (e) {} };
const isDone   = () => { try { return localStorage.getItem(storageKey()) === '1'; } catch (e) { return true; } };

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

/** Resolves with the element once it exists and has a size, or null on timeout. */
async function waitFor(selector, timeout = WAIT_MS) {
    const t0 = Date.now();
    let scrimShown = false;
    for (;;) {
        const el = document.querySelector(selector);
        if (el) {
            const r = el.getBoundingClientRect();
            if (r.width > 0 && r.height > 0) { showScrim(false); return el; }
        }
        if (!scrimShown && Date.now() - t0 > 250) { showScrim(true); scrimShown = true; }
        if (Date.now() - t0 > timeout) { showScrim(false); return null; }
        await sleep(100);
    }
}

function sidebarHidden() {
    const sb = document.getElementById('sidebar');
    if (!sb) return false;
    const r = sb.getBoundingClientRect();
    return r.right <= 1 || r.left >= window.innerWidth - 1 || r.width === 0;
}

function build() {
    const root = document.createElement('div');
    root.className = 'ptour';
    root.innerHTML = `
        <div class="ptour-frost ptour-frost--t"></div>
        <div class="ptour-frost ptour-frost--l"></div>
        <div class="ptour-frost ptour-frost--r"></div>
        <div class="ptour-frost ptour-frost--b"></div>
        <div class="ptour-ring"></div>
        <div class="ptour-scrim"><span class="ptour-spinner"></span></div>
        <div class="ptour-card" role="dialog" aria-modal="true" aria-labelledby="ptourTitle" aria-describedby="ptourText">
            <button type="button" class="ptour-x" aria-label="Close tutorial">&times;</button>
            <h3 class="ptour-title" id="ptourTitle"></h3>
            <p class="ptour-text" id="ptourText"></p>
            <div class="ptour-foot">
                <div class="ptour-progress">
                    <div class="ptour-dots"></div>
                    <span class="ptour-count"></span>
                </div>
                <div class="ptour-btns">
                    <button type="button" class="ptour-btn ptour-btn--ghost ptour-back">Back</button>
                    <button type="button" class="ptour-btn ptour-btn--primary ptour-next">Next</button>
                </div>
            </div>
        </div>`;
    document.body.appendChild(root);

    const $ = (s) => root.querySelector(s);
    const els = {
        root,
        t: $('.ptour-frost--t'), l: $('.ptour-frost--l'), r: $('.ptour-frost--r'), b: $('.ptour-frost--b'),
        ring: $('.ptour-ring'), scrim: $('.ptour-scrim'), card: $('.ptour-card'),
        title: $('.ptour-title'), text: $('.ptour-text'), dots: $('.ptour-dots'), count: $('.ptour-count'),
        back: $('.ptour-back'), next: $('.ptour-next'), x: $('.ptour-x'),
    };
    els.dots.innerHTML = STEPS.map(() => '<span class="ptour-dot"></span>').join('');
    els.x.addEventListener('click', () => end(false));
    els.back.addEventListener('click', () => go(state.i - 1, -1));
    els.next.addEventListener('click', () => (state.i >= STEPS.length - 1 ? end(true) : go(state.i + 1, 1)));
    return els;
}

function showScrim(on) {
    if (state && state.els) state.els.scrim.classList.toggle('is-on', on);
}

/** Frost everything except the target's rect and place the card beside it. */
function place() {
    if (!state || !state.target) return;
    const { els } = state;
    const vw = window.innerWidth, vh = window.innerHeight;
    const r = state.target.getBoundingClientRect();
    const x1 = Math.max(0, r.left - PAD), y1 = Math.max(0, r.top - PAD);
    const x2 = Math.min(vw, r.right + PAD), y2 = Math.min(vh, r.bottom + PAD);

    Object.assign(els.t.style, { left: 0, top: 0, width: vw + 'px', height: y1 + 'px' });
    Object.assign(els.b.style, { left: 0, top: y2 + 'px', width: vw + 'px', height: Math.max(0, vh - y2) + 'px' });
    Object.assign(els.l.style, { left: 0, top: y1 + 'px', width: x1 + 'px', height: Math.max(0, y2 - y1) + 'px' });
    Object.assign(els.r.style, { left: x2 + 'px', top: y1 + 'px', width: Math.max(0, vw - x2) + 'px', height: Math.max(0, y2 - y1) + 'px' });
    Object.assign(els.ring.style, { left: x1 + 'px', top: y1 + 'px', width: (x2 - x1) + 'px', height: (y2 - y1) + 'px' });

    const card = els.card;
    card.classList.remove('is-docked');
    const cw = card.offsetWidth, ch = card.offsetHeight;

    // Phones: dock the card to whichever screen edge the spotlight is not on.
    if (vw < 640) {
        card.classList.add('is-docked');
        const inLowerHalf = (y1 + y2) / 2 > vh / 2;
        Object.assign(card.style, inLowerHalf
            ? { top: '12px', bottom: 'auto', left: '12px' }
            : { top: 'auto', bottom: '12px', left: '12px' });
        return;
    }

    const fits = {
        right:  vw - x2 - GAP >= cw + 8,
        bottom: vh - y2 - GAP >= ch + 8,
        left:   x1 - GAP >= cw + 8,
        top:    y1 - GAP >= ch + 8,
    };
    const side = ['right', 'bottom', 'left', 'top'].find((s) => fits[s]) || 'bottom';
    let left, top;
    if (side === 'right' || side === 'left') {
        left = side === 'right' ? x2 + GAP : x1 - GAP - cw;
        top = Math.min(Math.max(12, y1), vh - ch - 12);
    } else {
        left = Math.min(Math.max(12, x1), vw - cw - 12);
        top = side === 'bottom' ? y2 + GAP : y1 - GAP - ch;
        if (!fits.bottom && !fits.top) top = Math.max(12, vh - ch - 12); // huge target: sit over its lower edge
    }
    Object.assign(card.style, { left: left + 'px', top: top + 'px', bottom: 'auto' });
    card.dataset.side = side;
}

async function go(i, dir = 1) {
    if (!state || i < 0 || i >= STEPS.length) return;
    const step = STEPS[i];
    const { els } = state;
    els.root.classList.add('is-moving');

    // Switch dashboard tab if this step lives on another one.
    const active = document.querySelector('.nav-item.active');
    if (step.tab && typeof window.activateTab === 'function' && (!active || active.dataset.tab !== step.tab)) {
        window.activateTab(step.tab, { persist: false });
        await sleep(150);
    }

    // Off-canvas sidebar (tablet/phone): slide it in for sidebar steps, out for the rest.
    if (step.sidebar && sidebarHidden() && typeof window.openSidebar === 'function') {
        window.openSidebar(); state.openedSidebar = true; await sleep(320);
    } else if (!step.sidebar && state.openedSidebar && typeof window.closeSidebar === 'function') {
        window.closeSidebar(); state.openedSidebar = false; await sleep(320);
    }

    const target = await waitFor(step.el);
    if (!state) return;                                   // closed while waiting
    if (!target) {                                        // missing on this account/layout: skip it
        const n = i + dir;
        if (n >= 0 && n < STEPS.length) return go(n, dir);
        return end(dir > 0);
    }

    const r = target.getBoundingClientRect();
    if (r.top < 70 || r.bottom > window.innerHeight - 20) {
        target.scrollIntoView({ block: 'center', behavior: 'smooth' });
        await sleep(380);
    }

    state.i = i;
    state.target = target;
    els.title.textContent = step.title;
    els.text.textContent = step.text;
    els.count.textContent = `Step ${i + 1} of ${STEPS.length}`;
    [...els.dots.children].forEach((d, k) => d.classList.toggle('is-active', k === i));
    els.back.disabled = i === 0;
    els.next.textContent = i === STEPS.length - 1 ? 'Finish' : 'Next';

    place();
    els.root.classList.remove('is-moving');
    els.next.focus({ preventScroll: true });
}

function end(completed) {
    if (!state) return;
    const { els, onKey, onMove } = state;
    markDone();
    document.removeEventListener('keydown', onKey, true);
    window.removeEventListener('resize', onMove);
    window.removeEventListener('scroll', onMove, true);
    if (state.openedSidebar && typeof window.closeSidebar === 'function') window.closeSidebar();
    els.root.classList.add('is-leaving');
    setTimeout(() => els.root.remove(), 180);
    state = null;
    if (completed && typeof window.activateTab === 'function') window.activateTab('dashboard');
}

function start() {
    if (state) return;
    const onMove = () => { if (state) requestAnimationFrame(place); };
    const onKey = (e) => {
        if (!state) return;
        if (e.key === 'Escape') { e.preventDefault(); end(false); }
        else if (e.key === 'ArrowRight') { e.preventDefault(); state.i >= STEPS.length - 1 ? end(true) : go(state.i + 1, 1); }
        else if (e.key === 'ArrowLeft' && state.i > 0) { e.preventDefault(); go(state.i - 1, -1); }
    };
    state = { i: 0, els: null, openedSidebar: false, onKey, onMove, target: null };
    state.els = build();
    document.addEventListener('keydown', onKey, true);
    window.addEventListener('resize', onMove);
    window.addEventListener('scroll', onMove, true);
    requestAnimationFrame(() => state && state.els.root.classList.add('is-on'));
    go(0, 1);
}

window.PurlTour = { start };

/* First visit: start once the dashboard has painted. Guarded so a Turbo
   body swap that re-runs this module does not start it twice. */
if (!window.__purlTourInit) {
    window.__purlTourInit = true;
    const autoStart = () => {
        if (document.getElementById('purlTourBtn') && !isDone()) setTimeout(start, 900);
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', autoStart);
    else autoStart();
}
