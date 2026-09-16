/**
 * products-panel.js
 * Place this file at: public/js/products-panel.js
 * Include in your dashboard blade: 'resources/js/userdashboard-js/products-panel.js
 */

// ── CSRF helper ────────────────────────────────────────────────────────────────
function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

async function apiRequest(url, method = 'POST', body = null, isFormData = false) {
    const opts = {
        method,
        headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' },
    };
    if (body) {
        if (isFormData) {
            opts.body = body;
        } else {
            opts.headers['Content-Type'] = 'application/json';
            opts.body = JSON.stringify(body);
        }
    }
    const res = await fetch(url, opts);
    return res.json();
}

// ── State ─────────────────────────────────────────────────────────────────────
let _pendingCollectionForProduct = null; // collection id pre-selected when coming from "Add new product" inside a collection

// ── PANEL SWITCHING ───────────────────────────────────────────────────────────
const PANEL_PRODUCTS  = 'products-main-screen';
const SCREEN_CHOICE   = 'new-product-screen';
const SCREEN_FORM     = 'product-form-screen';
const SCREEN_TECHPACK = 'techpack-screen';

const ALL_SCREENS = [PANEL_PRODUCTS, SCREEN_CHOICE, SCREEN_FORM, SCREEN_TECHPACK];

function showScreen(id) {
    ALL_SCREENS.forEach(s => {
        const el = document.getElementById(s);
        if (el) el.style.display = s === id ? 'block' : 'none';
    });
}

function openNewProductScreen(collectionId = null) {
    _pendingCollectionForProduct = collectionId;
    showScreen(SCREEN_CHOICE);
    history.pushState({ tab: 'products', screen: 'choice' }, '', '/dashboard/products/new');
}

function closeNewProductScreen() {
    _pendingCollectionForProduct = null;
    showScreen(PANEL_PRODUCTS);
    history.pushState({ tab: 'products' }, '', '/dashboard/products');
}

function backToChoice() {
    showScreen(SCREEN_CHOICE);
    history.pushState({ tab: 'products', screen: 'choice' }, '', '/dashboard/products/new');
}

/*
 * The Pre Developed Fits flow opens the step-by-step tech pack builder, a
 * wide multi-column form that is not usable on a phone. Below 769px the card
 * is dimmed and its button swapped for a "log in on desktop" note (see
 * products.blade.php); this is the matching guard so a tap on the card body
 * still cannot start the flow if that CSS is missing or overridden.
 *
 * Deliberately NOT inside showProductForm(): that is also called when
 * restoring a deep link such as /dashboard/products/new/scratch, and a person
 * who rotates their phone or shares a link should not hit a dead end.
 * Uploading your own tech pack ('upload') works fine on mobile and is
 * untouched.
 */
var TECHPACK_BUILDER_MIN_WIDTH = 769;

function isTechpackBuilderSupported() {
    if (typeof window === 'undefined') return true;
    if (typeof window.matchMedia !== 'function') return true;   // fail open
    return window.matchMedia('(min-width: ' + TECHPACK_BUILDER_MIN_WIDTH + 'px)').matches;
}

function startPreDevelopedFits() {
    if (!isTechpackBuilderSupported()) {
        var note = document.querySelector('.npc-card--desktop-only .npc-desktop-note');
        if (note && typeof note.scrollIntoView === 'function') {
            note.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return;
    }
    showProductForm('scratch');
}

function showProductForm(type) {
    const title       = document.getElementById('product-form-title');
    const subtitle    = document.getElementById('product-form-subtitle');
    const submitBtn   = document.getElementById('product-form-submit');
    const fileWrap    = document.getElementById('pf-file-wrap');
    const sourceInput = document.getElementById('product-source-type');
    const fileInput   = document.getElementById('pf-file-input');

        if (type === 'scratch') {
        showScreen(SCREEN_TECHPACK);
        const intakeScreen = document.getElementById('tp-intake-screen');
        const builderScreen = document.getElementById('tp-builder-screen');
        if (intakeScreen) intakeScreen.style.display = 'block';
        if (builderScreen) builderScreen.style.display = 'none';
        stripOtherOptionFrom('tp-intake-screen');
        const form = document.getElementById('tp-intake-form');
        if (form) form.reset();
        if (_pendingCollectionForProduct) {
            const sel = document.getElementById('tpf-collection');
            if (sel) sel.value = _pendingCollectionForProduct;
        }
        history.pushState({ tab: 'products', screen: 'scratch' }, '', '/dashboard/products/new/scratch');
        return;
    }

    title.textContent    = 'Upload Your Own';
    subtitle.textContent = 'Fill in your product details and upload your design file.';
    submitBtn.textContent = 'Save';
    fileWrap.style.display = 'block';
    fileInput.setAttribute('required', 'required');
    sourceInput.value = 'upload';

    document.getElementById('product-form').setAttribute('data-url', '/dashboard/products/upload');

    if (_pendingCollectionForProduct) {
        document.getElementById('pf-collection').value = _pendingCollectionForProduct;
        document.getElementById('form-collection-id').value = _pendingCollectionForProduct;
    }

    resetProductForm();
    showScreen(SCREEN_FORM);
    history.pushState({ tab: 'products', screen: 'upload' }, '', '/dashboard/products/new/upload');
}

function resetProductForm() {
    document.getElementById('product-form').reset();
    clearFile();
}

// ── "OTHER" OPTION VISIBILITY ────────────────────────────────────────────────
// Pre Developed Fits (tech pack builder / "scratch") must NOT offer "Other"
// as a product type. Build from Scratch ("upload") keeps "Others" — that
// select (#pf-type) is untouched by this function.
function stripOtherOptionFrom(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    container.querySelectorAll('select option').forEach(opt => {
        const t = opt.textContent.trim().toLowerCase();
        if (t === 'other' || t === 'others') {
            opt.remove();
        }
    });
}

// ── HISTORY / BACK-BUTTON SYNC ──────────────────────────────────────────────
// Root cause of "back/cancel buttons sometimes do nothing until I switch tabs
// or refresh": this panel lives inside a <turbo-frame>, and Turbo listens for
// the browser's native `popstate` event itself. Every openNewProductScreen /
// backToChoice / showProductForm call above does a manual history.pushState()
// to a URL that Turbo never actually visited (it was never fetched/rendered
// by Turbo — we just faked the address bar). When the user then presses the
// *browser's* back/forward button, `popstate` fires, but nothing in this file
// was listening for it, so Turbo takes over and tries to reconcile that URL
// itself — usually by attempting a fetch/restoration, which leaves the panel
// in a stuck, half-updated state until a full tab switch or reload forces a
// fresh turbo-frame load.
//
// This does NOT touch any of the existing onclick-driven back/cancel logic
// above (openNewProductScreen/closeNewProductScreen/backToChoice/showProductForm
// still work exactly as before when clicked directly) — it just makes sure
// browser back/forward navigation is handled the same way, so the two never
// get out of sync.
window.addEventListener('popstate', (event) => {
    const state = event.state;

    if (!state || state.tab !== 'products') {
        // Not one of our product-panel history entries (or we've gone back
        // past all of them) — fall back to the default screen.
        showScreen(PANEL_PRODUCTS);
        return;
    }

    switch (state.screen) {
        case 'choice':
            showScreen(SCREEN_CHOICE);
            break;

        case 'upload':
            showScreen(SCREEN_FORM);
            break;

        case 'scratch': {
            showScreen(SCREEN_TECHPACK);
            const intakeScreen = document.getElementById('tp-intake-screen');
            const builderScreen = document.getElementById('tp-builder-screen');
            // Only reset to the intake view if the tech pack builder hasn't
            // already been entered for an active product — avoids yanking the
            // user out of an in-progress builder just because history moved.
            if (!tpActiveProduct) {
                if (intakeScreen) intakeScreen.style.display = 'block';
                if (builderScreen) builderScreen.style.display = 'none';
            }
            break;
        }

        default:
            showScreen(PANEL_PRODUCTS);
    }
});

// ── TECH PACK BUILDER ──────────────────────────────────────────────────────
const TP_STEPS = ['bom', 'measurements', 'washes', 'construction', 'embellishments', 'labels'];
let tpCurrentIndex = 0;
let tpActiveProduct = null;

/**
 * Opens the Tech Pack Builder screen.
 * Pass a product object (from a card's dataset or API response) to pre-fill
 * the header for an existing product, or null for a brand-new "build from scratch" product.
 */
function goToTechPack(product = null) {
    tpActiveProduct = product;

    document.getElementById('tp-product-name').textContent =
        product?.name || 'New Product';
    document.getElementById('tp-product-type').textContent =
        product?.product_type || '—';
    document.getElementById('tp-product-gender').textContent =
        product?.gender || '—';
    document.getElementById('tp-product-collection').textContent =
        product?.collection_name
            || (_pendingCollectionForProduct ? getCollectionName(_pendingCollectionForProduct) : 'No collection');

    const badge = document.getElementById('tp-status-badge');
    if (product?.status === 'complete') {
        badge.textContent = '✓ Complete';
        badge.className = 'tp-status-badge badge-complete';
    } else {
        badge.textContent = '✎ Draft';
        badge.className = 'tp-status-badge badge-draft';
    }

    const thumb = document.getElementById('tp-product-thumb');
    if (product?.is_image && product?.file_url) {
        thumb.innerHTML = `<img src="${product.file_url}" alt="">`;
    } else {
        thumb.innerHTML = `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L16.5 3.5z"/></svg>`;
    }

    // Show builder, hide intake
    const intakeScreen = document.getElementById('tp-intake-screen');
    const builderScreen = document.getElementById('tp-builder-screen');
    if (intakeScreen) intakeScreen.style.display = 'none';
    if (builderScreen) builderScreen.style.display = 'block';

    resetTechPackTabs();
    showScreen(SCREEN_TECHPACK);
}

function closeTechPack() {
    tpActiveProduct = null;
    _pendingCollectionForProduct = null;
    showScreen(PANEL_PRODUCTS);
    history.pushState({ tab: 'products' }, '', '/dashboard/products');
}

function cancelTechPack() {
    closeTechPack();
}

async function submitTechPackIntake(event) {
    event.preventDefault();
    const form = document.getElementById('tp-intake-form');
    const btn = form.querySelector('button[type="submit"]');
    
    btn.disabled = true;
    btn.textContent = 'Saving…';

    try {
        const fd = new FormData(form);
        const data = await apiRequest('/dashboard/products/upload', 'POST', fd, true);

        if (data.success) {
            showToast('Product saved! Start building your tech pack.');
            
            const intakeScreen = document.getElementById('tp-intake-screen');
            const builderScreen = document.getElementById('tp-builder-screen');
            if (intakeScreen) intakeScreen.style.display = 'none';
            if (builderScreen) builderScreen.style.display = 'block';
            
            if (data.product) {
                document.getElementById('tp-product-name').textContent = data.product.name || 'New Product';
                document.getElementById('tp-product-type').textContent = data.product.product_type || '—';
                document.getElementById('tp-product-gender').textContent = data.product.gender || '—';
                document.getElementById('tp-product-collection').textContent = 
                    data.product.collection_name || 'No collection';
            }
            
            resetTechPackTabs();
        } else {
            const errors = data.errors ? Object.values(data.errors).flat().join('\n') : 'Something went wrong.';
            alert(errors);
        }
    } catch(err) {
        alert('Network error. Please try again.');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Save';
    }
}


function getCollectionName(collectionId) {
    const opt = document.querySelector(`#pf-collection option[value="${collectionId}"]`);
    return opt ? opt.textContent : 'No collection';
}

function resetTechPackTabs() {
    tpCurrentIndex = 0;
    document.querySelectorAll('.tp-tab').forEach((btn, i) => {
        btn.classList.toggle('active', i === 0);
        btn.classList.remove('completed');
    });
    document.querySelectorAll('.tp-panel').forEach((panel, i) => {
        panel.classList.toggle('active', i === 0);
    });
    updateTechPackProgress();
    updateTechPackFooterButtons();
}

function switchTab(tabId) {
    const idx = TP_STEPS.indexOf(tabId);
    if (idx === -1) return;
    tpCurrentIndex = idx;
    renderActiveTab();
}

function stepTab(direction) {
    const next = tpCurrentIndex + direction;
    if (next < 0 || next >= TP_STEPS.length) return;
    tpCurrentIndex = next;
    renderActiveTab();
}

function renderActiveTab() {
    const activeId = TP_STEPS[tpCurrentIndex];

    document.querySelectorAll('.tp-tab').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.tab === activeId);
        btn.classList.toggle('completed', TP_STEPS.indexOf(btn.dataset.tab) < tpCurrentIndex);
    });

    document.querySelectorAll('.tp-panel').forEach(panel => {
        panel.classList.toggle('active', panel.dataset.panel === activeId);
    });

    updateTechPackProgress();
    updateTechPackFooterButtons();
}

function updateTechPackProgress() {
    const pct = Math.round((tpCurrentIndex / (TP_STEPS.length - 1)) * 100);
    const fill = document.getElementById('tp-progress-fill');
    const label = document.getElementById('tp-progress-pct');
    if (fill) fill.style.width = `${pct}%`;
    if (label) label.textContent = `${pct}%`;
}

function updateTechPackFooterButtons() {
    const prevBtn = document.getElementById('tp-prev-btn');
    const nextBtn = document.getElementById('tp-next-btn');
    if (prevBtn) prevBtn.disabled = tpCurrentIndex === 0;
    if (nextBtn) nextBtn.textContent = tpCurrentIndex === TP_STEPS.length - 1 ? 'Finish' : 'Next →';
}

// ── FILE HANDLING ─────────────────────────────────────────────────────────────
function handleFileSelect(input) {
    if (!input.files.length) return;
    const file = input.files[0];
    document.getElementById('pf-file-name').textContent = file.name;
    document.getElementById('pf-file-preview').classList.add('show');
}

function clearFile() {
    document.getElementById('pf-file-input').value = '';
    document.getElementById('pf-file-name').textContent = '';
    document.getElementById('pf-file-preview').classList.remove('show');
}

// Drag-and-drop
document.addEventListener('DOMContentLoaded', () => {
    const zone = document.getElementById('pf-drop-zone');
    if (!zone) return;
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('drag-over');
        const fi = document.getElementById('pf-file-input');
        fi.files = e.dataTransfer.files;
        handleFileSelect(fi);
    });
});

// ── SUBMIT PRODUCT FORM ────────────────────────────────────────────────────────
async function submitProductForm(e) {
    e.preventDefault();
    const form   = document.getElementById('product-form');
    const url    = form.getAttribute('data-url') || '/dashboard/products/upload';
    const btn    = document.getElementById('product-form-submit');
    btn.disabled = true;
    btn.textContent = 'Saving…';

    try {
        const fd = new FormData(form);
        const data = await apiRequest(url, 'POST', fd, true);

        if (data.success) {
            showToast('Product saved!');
            showScreen(PANEL_PRODUCTS);
            insertProductCard(data.product);
            _pendingCollectionForProduct = null;
        } else {
            const errors = data.errors ? Object.values(data.errors).flat().join('\n') : 'Something went wrong.';
            alert(errors);
        }
    } catch(err) {
        alert('Network error. Please try again.');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Save';
    }
}

/** Inject a new product card into the correct collection grid */
// Replace this broken block in insertProductCard():
function insertProductCard(product) {
    const collId = product.collection_id ?? 'uncollected';
    let container = document.querySelector(`.collection-group[data-collection-id="${collId}"] .product-grid`);

    if (!container) {
        window.location.reload();
        return;
    }

    // Remove empty state if present
    const emptyState = container.closest('.collection-body').querySelector('.empty-collection-state');
    if (emptyState) emptyState.remove();

    // ── EXACTLY match Blade's $rqMap logic ──
   const PROC_TAB_MAP = {
    billing: 'billing',
    sampling: 'sampling',
    production: 'production',
};
    const PROC_LABEL_MAP = {
    billing: 'IN BILLING',
    sampling: 'IN SAMPLING',
    production: 'IN PRODUCTION',
};

   const rqMap = {
        pending:       ['REQUEST QUOTE', false],
        request_quote: ['UNDER REVIEW', true],
        quoted:        [PROC_LABEL_MAP['billing'], false],
        sampling:      [PROC_LABEL_MAP[product.procurement_status] ?? 'IN SAMPLING', false],
        production:    [PROC_LABEL_MAP['production'], false],
    };
    let btnOnclick = '';
    if (product.status === 'pending') {
        btnOnclick = `onclick="requestQuote(${product.id}, this)"`;
    } else if (product.status === 'quoted') {
        btnOnclick = `onclick="goToProcurementTab(${product.id}, 'billing')"`;
    } else if (product.status === 'sampling') {
        btnOnclick = `onclick="goToProcurementTab(${product.id}, '${product.procurement_status ?? 'sampling'}')"`;
    } else if (product.status === 'production') {
        btnOnclick = `onclick="goToProcurementTab(${product.id}, 'production')"`;
    }
    const [rqLabel, rqDisabled] = rqMap[product.status] ?? ['REQUEST QUOTE', false];

    // ── EXACTLY match Blade's $displayLabel / $displayClass logic ──
    let displayLabel = product.label ?? 'Pending';
    let displayClass = product.class ?? 'badge-pending';

    if (product.status === 'sampling') {
        if (product.production_quote_status === 'quoted') {
            displayLabel = 'Prod Quoted';
            displayClass = 'badge-quoted';
        } else {
            displayLabel = product.procurement_label ?? displayLabel;
            displayClass = product.procurement_class ?? displayClass;
        }
    }

    // Build image HTML exactly like Blade
    let imgHtml;
    if (product.source_type === 'upload') {
        if (product.is_image && product.file_url) {
            imgHtml = `<img src="${product.file_url}" alt="${escHtml(product.name)}" loading="lazy">`;
        } else if (product.is_pdf) {
            imgHtml = `<div class="pdf-thumb"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg><span>PDF File</span></div>`;
        } else {
            imgHtml = `<div class="pdf-thumb"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg><span>File</span></div>`;
        }
    } else {
        imgHtml = `<div class="techpack-thumb"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L16.5 3.5z"/></svg><span>Tech Pack</span></div>`;
    }

    // ── BUILD CARD HTML EXACTLY LIKE BLADE ──
    const card = document.createElement('div');
    card.className = 'product-card';
    card.dataset.productId = String(product.id);
    card.dataset.name = product.name;
    card.dataset.type = product.product_type ?? '';
    card.dataset.status = product.status ?? 'pending';
    card.dataset.gender = product.gender ?? '';
    card.dataset.season = product.season ?? '';
    card.dataset.colorway = product.colorway ?? '';
    card.dataset.description = product.description ?? '';
    card.dataset.collection = product.collection_id ?? '';
    card.dataset.productionQuoteStatus = product.production_quote_status ?? 'pending';
    card.dataset.procurementStatus = product.procurement_status ?? '';


    card.innerHTML = `
        <div class="product-card-actions">
            <button class="product-action-btn edit" title="Edit"
                    onclick="event.stopPropagation(); openEditProduct(this.closest('.product-card'))"
                    ${product.status !== 'pending' ? 'disabled style="opacity:0.4; cursor:not-allowed;"' : ''}>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </button>
            <button class="product-action-btn download" title="Download"
                    onclick="event.stopPropagation(); downloadProduct(${product.id})"
                    style="display: ${['quoted', 'sampling', 'production'].includes(product.status) ? 'inline-flex' : 'none'};">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </button>
            <button class="product-action-btn delete" title="Delete"
                    onclick="event.stopPropagation(); confirmDeleteProduct(${product.id}, '${escHtml(product.name)}')">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
            </button>
        </div>

        <div class="product-card-img">${imgHtml}</div>

        <div class="product-card-body">
            <div class="product-card-name" title="${escHtml(product.name)}">${escHtml(product.name)}</div>
            <div class="product-card-type-row">
                <span class="product-card-type">${escHtml(product.product_type ?? '—')}</span>
                <span class="product-card-id">#${product.id}</span>
            </div>
            <span class="product-card-badge js-status-badge js-status-badge--card ${displayClass}">
                ${displayLabel}
            </span>
        </div>

        <div class="rq-wrapper" data-status="${product.status}"
             style="display:flex; justify-content:center; padding:15px 0px;">
            <button style="width: 100%; border-top-right-radius:8px;"
                    class="rq-btn rq-btn--${product.status} ${rqDisabled ? 'disabled' : ''}"
                    ${rqDisabled ? 'disabled' : ''}
                    ${btnOnclick}>
                ${rqLabel}
            </button>
        </div>`;

    container.prepend(card);
    updateCollectionCount(collId, 1);
}

// ── ADD COLLECTION ─────────────────────────────────────────────────────────────
async function submitAddCollection() {
    const nameEl = document.getElementById('new-collection-name');
    const name   = nameEl.value.trim();
    if (!name) { nameEl.focus(); return; }

    const data = await apiRequest('/dashboard/collections', 'POST', { name });
    if (data.success) {
        closeModal('modal-add-collection');
        nameEl.value = '';
        insertCollectionGroup(data.collection);
        showToast('Collection created!');
    } else {
        alert('Could not create collection.');
    }
}

function insertCollectionGroup(col) {
    const container = document.getElementById('collections-container');
    const div = document.createElement('div');
    div.className = 'collection-group';
    div.dataset.collectionId = col.id;
    div.innerHTML = `
        <div class="collection-header" onclick="toggleCollection(this)">
            <div class="collection-header-left">
                <div class="collection-name">${escHtml(col.name)}</div>
                <span class="count-badge">0 products</span>
            </div>
            <div style="display:flex;align-items:center;gap:10px;" onclick="event.stopPropagation()">
                <div class="collection-menu-wrap" style="position:relative;">
                    <button class="icon-btn" onclick="toggleCollectionMenu(this, ${col.id})">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                    </button>
                    <div class="collection-dropdown" id="col-menu-${col.id}" style="display:none;position:absolute;right:0;top:32px;background:#fff;border:1px solid var(--border);border-radius:10px;box-shadow:0 4px 16px rgba(0,0,0,0.1);z-index:200;min-width:160px;">
                        <button onclick="openEditCollection(${col.id}, '${escHtml(col.name)}')" style="display:flex;align-items:center;gap:8px;width:100%;padding:10px 14px;border:none;background:none;font-size:13px;cursor:pointer;color:var(--text-primary);">
                            ✎ Edit collection
                        </button>
                        <button onclick="confirmDeleteCollection(${col.id})" style="display:flex;align-items:center;gap:8px;width:100%;padding:10px 14px;border:none;background:none;font-size:13px;cursor:pointer;color:#ef4444;">
                            🗑 Delete collection
                        </button>
                    </div>
                </div>
                <svg class="chevron open" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" onclick="toggleCollection(this.closest('.collection-header'))"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
        </div>
        <div class="collection-body open">
            <div style="padding:16px;background:var(--card);border:1px solid var(--border);border-top:none;border-radius:0 0 var(--radius) var(--radius);">
                <div class="empty-collection-state" style="text-align:center;padding:32px 16px;">
                    <div style="width:48px;height:48px;border-radius:12px;background:var(--purple-pale);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                    </div>
                    <h4 style="font-size:14px;font-weight:600;margin-bottom:6px;">No products yet!</h4>
                    <p style="font-size:13px;color:var(--text-secondary);margin-bottom:14px;">Start building your collection by adding your first product.</p>
                    <button class="btn-primary" onclick="openNewProductScreen(${col.id})">+ Add new product</button>
                </div>
                <div class="product-grid" data-collection="${col.id}" style="display:none;"></div>
            </div>
        </div>`;

    // Insert before "My Uploads" group or at end
    const uncollected = container.querySelector('[data-collection-id="uncollected"]');
    uncollected ? container.insertBefore(div, uncollected) : container.appendChild(div);

    // Also add to collection dropdowns in forms
    addCollectionOption(col);
}

function addCollectionOption(col) {
    ['pf-collection', 'ep-collection'].forEach(id => {
        const sel = document.getElementById(id);
        if (!sel) return;
        const opt = document.createElement('option');
        opt.value = col.id;
        opt.textContent = col.name;
        sel.appendChild(opt);
    });
}

// ── EDIT COLLECTION ────────────────────────────────────────────────────────────
function openEditCollection(colId, name) {
    document.getElementById('edit-col-id').value = colId;
    document.getElementById('edit-collection-name').value = name;
    // Hide any open menus
    document.querySelectorAll('.collection-dropdown').forEach(m => m.style.display = 'none');
    openModal('modal-edit-collection');
}

async function submitEditCollection() {
    const colId = document.getElementById('edit-col-id').value;
    const name  = document.getElementById('edit-collection-name').value.trim();
    if (!name) return;

    const data = await apiRequest(`/dashboard/collections/${colId}`, 'PATCH', { name });
    if (data.success) {
        closeModal('modal-edit-collection');
        // Update DOM
        const group = document.querySelector(`.collection-group[data-collection-id="${colId}"]`);
        if (group) {
            group.querySelector('.collection-name').textContent = name;
            // Update dropdown options
            document.querySelectorAll(`option[value="${colId}"]`).forEach(o => o.textContent = name);
        }
        showToast('Collection updated!');
    }
}

// ── DELETE COLLECTION ──────────────────────────────────────────────────────────
function confirmDeleteCollection(colId) {
    document.querySelectorAll('.collection-dropdown').forEach(m => m.style.display = 'none');
    openConfirmDelete(
        'Delete Collection',
        'This will permanently delete the collection and all its products. This cannot be undone.',
        async () => {
            const data = await apiRequest(`/dashboard/collections/${colId}`, 'DELETE');
            if (data.success) {
                closeModal('modal-confirm-delete');
                document.querySelector(`.collection-group[data-collection-id="${colId}"]`)?.remove();
                // Remove from select options
                document.querySelectorAll(`option[value="${colId}"]`).forEach(o => o.remove());
                showToast('Collection deleted.');
            }
        }
    );
}

// ── EDIT PRODUCT ───────────────────────────────────────────────────────────────
let epSelectedFile = null;

function openEditProduct(card) {
    const id = card.dataset.productId;
    epSelectedFile = null;
    document.getElementById('ep-remove-image').value = '0';
    document.getElementById('ep-file-input').value = '';
    document.getElementById('ep-remove-btn').style.display = 'none';

    document.getElementById('ep-product-id').value = id;
    document.getElementById('ep-name').value = card.dataset.name || '';
    document.getElementById('ep-type').value = card.dataset.type || '';
    document.getElementById('ep-quantity').value = card.dataset.quantity || 50;
    document.getElementById('ep-gender').value = card.dataset.gender || '';
    document.getElementById('ep-collection').value = card.dataset.collection || '';
    document.getElementById('ep-description').value = card.dataset.description || '';

    // Pull existing image src from the card's grid-view thumbnail if present
    const img = card.querySelector('.product-card-img:not(.lv-thumb) img');
    const preview = document.getElementById('ep-image-preview');
    const placeholder = document.getElementById('ep-image-placeholder');

    if (img && img.src) {
        preview.src = img.src;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
        document.getElementById('ep-remove-btn').style.display = 'none';
    } else {
        preview.src = '';
        preview.style.display = 'none';
        placeholder.style.display = 'flex';
    }

    openModal('modal-edit-product');
}

function handleEditFileSelect(input) {
    const file = input.files[0];
    if (!file) return;
    epSelectedFile = file;
    document.getElementById('ep-remove-image').value = '0';

    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('ep-image-preview');
            preview.src = e.target.result;
            preview.style.display = 'block';
            document.getElementById('ep-image-placeholder').style.display = 'none';
        };
        reader.readAsDataURL(file);
    } else {
        // PDF or other — show placeholder text instead
        document.getElementById('ep-image-preview').style.display = 'none';
        const ph = document.getElementById('ep-image-placeholder');
        ph.style.display = 'flex';
        ph.querySelector('span').textContent = file.name;
    }
    // document.getElementById('ep-remove-btn').style.display = 'block';
}

function removeEditImage() {
    epSelectedFile = null;
    document.getElementById('ep-file-input').value = '';
    document.getElementById('ep-remove-image').value = '1';
    document.getElementById('ep-image-preview').style.display = 'none';
    document.getElementById('ep-image-preview').src = '';
    document.getElementById('ep-image-placeholder').style.display = 'flex';
    document.getElementById('ep-remove-btn').style.display = 'none';
}

function submitEditProduct(event) {
    event.preventDefault();

    const id = document.getElementById('ep-product-id').value;
    const form = document.getElementById('edit-product-form');
    const formData = new FormData(form);

    formData.append('_method', 'PATCH');

    if (typeof epSelectedFile !== 'undefined' && epSelectedFile) {
        formData.append('file', epSelectedFile);
    }

    const removeImage = document.getElementById('ep-remove-image')?.value;
    if (removeImage) {
        formData.set('remove_image', removeImage);
    }

    const btn = document.getElementById('ep-save-btn');
    const btnText = document.getElementById('ep-save-btn-text');
    const btnSpinner = document.getElementById('ep-save-btn-spinner');

    btn.disabled = true;
    btnText.textContent = 'Saving…';
    btnSpinner.style.display = 'inline-block';

    fetch(`/dashboard/products/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(async (res) => {
        const contentType = res.headers.get('content-type') || '';

        if (!res.ok) {
            const errorText = await res.text();
            throw new Error(errorText);
        }

        return contentType.includes('application/json') ? res.json() : {};
    })
    .then((data) => {
        if (data.success && data.product) {
            updateProductCardAfterEdit(data.product);
        }
        closeModal('modal-edit-product');
    })
    .catch(err => {
        console.error('Save failed:', err);
        alert('Failed to update product. Check console for details.');
    })
    .finally(() => {
        btn.disabled = false;
        btnText.textContent = 'Save Changes';
        btnSpinner.style.display = 'none';
    });
}

/** Refresh an existing card's visible fields + dataset after an edit — no page reload */
function updateProductCardAfterEdit(product) {
    const card = document.querySelector(`.product-card[data-product-id="${product.id}"]`);
    if (!card) return; // card not on screen (e.g. moved to a different collection) — safe to skip

    card.dataset.name        = product.name;
    card.dataset.type        = product.product_type ?? '';
    card.dataset.quantity    = product.quantity ?? 50;
    card.dataset.gender      = product.gender ?? '';
    card.dataset.description = product.description ?? '';
    card.dataset.collection  = product.collection_id ?? '';

    // Grid-view name/type/id row
    const nameEl = card.querySelector('.product-card-body .product-card-name');
    if (nameEl) {
        nameEl.textContent = product.name;
        nameEl.title = product.name;
    }
    const typeEl = card.querySelector('.product-card-body .product-card-type-row .product-card-type');
    if (typeEl) typeEl.textContent = product.product_type ?? '—';

    // List-view name/type columns
    const lvNameEl = card.querySelector('.lv-name-text');
    if (lvNameEl) lvNameEl.textContent = product.name;
    const lvTypeCol = card.querySelectorAll('.lv-col')[1]; // 2nd lv-col is product type
    if (lvTypeCol) lvTypeCol.textContent = product.product_type ?? '—';

    // Image (grid + list thumb) — only swap if a new file was actually returned
    if (product.is_image && product.file_url) {
        card.querySelectorAll('.product-card-img img').forEach(img => {
            img.src = product.file_url;
            img.alt = product.name;
        });
    }

    showToast('Product updated!');
}

// ── DELETE PRODUCT ─────────────────────────────────────────────────────────────
function confirmDeleteProduct(productId, name) {
    openConfirmDelete(
        'Delete Product',
        `Are you sure you want to delete "${name}"? This cannot be undone.`,
        async () => {
            const data = await apiRequest(`/dashboard/products/${productId}`, 'DELETE');
            if (data.success) {
                closeModal('modal-confirm-delete');
                const card = document.querySelector(`.product-card[data-product-id="${productId}"]`);
                if (card) {
                    const collId = card.dataset.collection || 'uncollected';
                    card.remove();
                    updateCollectionCount(collId, -1);
                }
                showToast('Product deleted.');
            }
        }
    );
}

// ── COLLECTION COUNT ───────────────────────────────────────────────────────────
function updateCollectionCount(collId, delta) {
    const group = document.querySelector(`.collection-group[data-collection-id="${collId}"]`);
    if (!group) return;
    const badge = group.querySelector('.count-badge');
    if (!badge) return;
    const match = badge.textContent.match(/\d+/);
    const current = match ? parseInt(match[0]) : 0;
    const next = Math.max(0, current + delta);
    badge.textContent = `${next} ${next === 1 ? 'product' : 'products'}`;
}

// ── MODALS ─────────────────────────────────────────────────────────────────────
function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'flex';
}
function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

// Close modals on overlay click
document.addEventListener('click', e => {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.style.display = 'none';
    }
});

let _deleteCallback = null;
function openConfirmDelete(title, msg, callback) {
    document.getElementById('confirm-delete-title').textContent = title;
    document.getElementById('confirm-delete-msg').textContent   = msg;
    _deleteCallback = callback;
    document.getElementById('confirm-delete-btn').onclick = () => _deleteCallback?.();
    openModal('modal-confirm-delete');
}

// ── TOAST ──────────────────────────────────────────────────────────────────────
function showToast(msg) {
    let t = document.getElementById('app-toast');
    if (!t) {
        t = document.createElement('div');
        t.id = 'app-toast';
        t.style.cssText = 'position:fixed;bottom:28px;left:50%;transform:translateX(-50%);background:#1e1b4b;color:#fff;padding:10px 22px;border-radius:24px;font-size:13px;font-weight:500;z-index:9999;transition:opacity .3s;pointer-events:none;';
        document.body.appendChild(t);
    }
    t.textContent = msg;
    t.style.opacity = '1';
    clearTimeout(t._timer);
    t._timer = setTimeout(() => { t.style.opacity = '0'; }, 2800);
}

// ── HELPERS ───────────────────────────────────────────────────────────────────
function escHtml(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// Init: make sure panels start in right state
document.addEventListener('DOMContentLoaded', () => {
    showScreen(PANEL_PRODUCTS);
    // Seed a base history entry for the products panel so the very first
    // popstate (e.g. pressing back once) has a real state object to read
    // instead of `null`, which previously fell through to Turbo's own
    // handling and caused the "stuck until refresh" back-button bug.
    if (!history.state || history.state.tab !== 'products') {
        history.replaceState({ tab: 'products' }, '', window.location.pathname.startsWith('/dashboard/products')
            ? window.location.pathname
            : '/dashboard/products');
    }
});

// Toolbar Grid/List View
function setProductView(mode) {
    document.querySelectorAll('#panel-products .product-grid').forEach(grid => {
        grid.classList.toggle('list-view', mode === 'list');
    });
    document.querySelectorAll('#panel-products .view-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.view === mode);
    });
    localStorage.setItem('productsViewMode', mode);
}

document.addEventListener('DOMContentLoaded', function () {
    const saved = localStorage.getItem('productsViewMode') || 'grid';
    setProductView(saved);
});

function downloadProduct(productId) {
    window.location.href = `/dashboard/products/${productId}/download`;
}

// ── PROCUREMENT TAB ROUTING (billing / sampling / production_quote / production) ──
const PROC_TAB_MAP = {
    billing: 'billing',
    sampling: 'sampling',
    production: 'production',
};
const PROC_LABEL_MAP = {
    billing: 'IN BILLING',
    sampling: 'IN SAMPLING',
    production: 'IN PRODUCTION',
};

function goToProcurementTab(productId, procStatus) {
    const tabKey = PROC_TAB_MAP[procStatus] || 'sampling';
    const tabBtn = document.querySelector(`.nav-item[data-tab="${tabKey}"]`);
    if (!tabBtn) return;
    
    // Click to switch tab
    tabBtn.click();
    
    // Frame ID mapping
    const frameMap = {
        'billing': 'billing-panel',
        'sampling': 'sampling-panel',
        'production': 'production-panel',
    };
    const frameId = frameMap[tabKey];
    const frame = document.getElementById(frameId);
    
    // Poll until card is found or timeout
    let attempts = 0;
    const maxAttempts = 50;
    
    const tryHighlight = () => {
        attempts++;
        
        const activePanel = document.querySelector('.panel.active');
        if (!activePanel || activePanel.id !== 'panel-' + tabKey) {
            if (attempts < maxAttempts) setTimeout(tryHighlight, 100);
            return;
        }
        
        const card = activePanel.querySelector(`.product-card[data-product-id="${productId}"]`);
        if (card) {
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            card.style.boxShadow = '0 0 0 3px var(--purple-main)';
            setTimeout(() => { card.style.boxShadow = ''; }, 1600);
            return;
        }
        
        if (attempts < maxAttempts) setTimeout(tryHighlight, 100);
    };
    
    tryHighlight();
    
    // Backup: also trigger on frame load event
    if (frame) {
        const onLoad = (e) => {
            if (e.target.id !== frameId) return;
            frame.removeEventListener('turbo:frame-load', onLoad);
            tryHighlight();
        };
        frame.addEventListener('turbo:frame-load', onLoad);
    }
}

function highlightProductCard(productId) {
    const activePanel = document.querySelector('.panel.active');
    if (!activePanel) return;
    
    const card = activePanel.querySelector(`.product-card[data-product-id="${productId}"]`);
    if (!card) return;
    
    card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    card.style.boxShadow = '0 0 0 3px var(--purple-main)';
    setTimeout(() => { card.style.boxShadow = ''; }, 1600);
}

// ── UNIFIED PRODUCT STATUS/UI SYNC ─────────────────────────────────────────────
// Single source of truth for: dataset.status, edit/download buttons, badges
// (both grid and list variants), and the request-quote button.
// Used by: insertProductCard, initial page-load sync, requestQuote(), Echo updates.
// ── UNIFIED PRODUCT STATUS/UI SYNC ─────────────────────────────────────────────
// ── UNIFIED PRODUCT STATUS/UI SYNC ─────────────────────────────────────────────
function syncProductUI(card, data) {
    const status = data.status ?? card.dataset.status;
    const procStatus = data.procurement_status ?? card.dataset.procurementStatus ?? '';
    const prodQuoteStatus = data.production_quote_status ?? card.dataset.productionQuoteStatus ?? 'pending';
    const id = String(data.id ?? card.dataset.productId ?? '');

    card.dataset.status = status;
    if (id) card.dataset.productId = id;
    if (data.procurement_status) {
        card.dataset.procurementStatus = data.procurement_status;
    }
    if (data.production_quote_status) {
        card.dataset.productionQuoteStatus = data.production_quote_status;
    }

    // ── EDIT BUTTON — only editable while pending
    card.querySelectorAll('.product-action-btn.edit').forEach(btn => {
        const disabled = status !== 'pending';
        btn.disabled = disabled;
        btn.classList.toggle('is-disabled', disabled);
        btn.style.opacity = disabled ? '0.4' : '1';
        btn.style.pointerEvents = disabled ? 'none' : 'auto';
    });

    // ── DOWNLOAD BUTTON — visible once quoted/sampling/production
    const downloadBtn = card.querySelector('.product-action-btn.download');
    if (downloadBtn) {
        const show = ['quoted', 'sampling', 'production'].includes(status);
        downloadBtn.style.display = show ? 'inline-flex' : 'none';
    }

    // ── SINGLE BADGE ─────────────────────────────────────────────
    let badgeLabel, badgeClass;
    
    if (status === 'sampling' && prodQuoteStatus === 'quoted') {
        badgeLabel = 'Prod Quoted';
        badgeClass = 'badge-quoted';
    } else if (status === 'sampling') {
        badgeLabel = data.procurement_label ?? card.querySelector('.js-status-badge--card')?.textContent ?? 'In Process';
        badgeClass = data.procurement_class ?? 'badge-pending';
    } else {
        badgeLabel = data.label ?? card.querySelector('.js-status-badge--card')?.textContent ?? '';
        badgeClass = data.class ?? '';
    }

    ['.js-status-badge--card', '.js-status-badge--list'].forEach(sel => {
        const badge = card.querySelector(sel);
        if (!badge) return;
        badge.textContent = badgeLabel;
        badge.className = `product-card-badge ${sel.slice(1)} ${badgeClass}`.trim();
    });

    // ── ACTION BUTTON ────────────────────────────────────────────
    const rqBtn = card.querySelector('.rq-btn');

    // An incomplete tech pack card carries a CONTINUE button instead of
    // the quote-pipeline CTA. Never rewrite its label/handler here — only
    // disable it once the product has left 'pending' (quote requested).
    const isTechPack = (data.source_type ?? card.dataset.sourceType) === 'techpack_builder';
    const techpackStatus = data.techpack_status ?? card.dataset.techpackStatus ?? '';
    const techpackIncomplete = isTechPack && techpackStatus !== 'complete';

    if (rqBtn && techpackIncomplete) {
        const locked = status !== 'pending';
        rqBtn.disabled = locked;
        rqBtn.classList.toggle('disabled', locked);
        if (locked) {
            rqBtn.onclick = null;
            rqBtn.title = 'Editing is locked — a quote has already been requested';
            rqBtn.style.opacity = '0.5';
            rqBtn.style.cursor = 'not-allowed';
        }
    } else if (rqBtn) {
        // REMOVE ALL status classes AND .disabled class
        const ALL_BTN_CLASSES = ['rq-btn--pending', 'rq-btn--request_quote', 'rq-btn--quoted', 'rq-btn--sampling', 'rq-btn--production', 'disabled'];
        rqBtn.classList.remove(...ALL_BTN_CLASSES);
        rqBtn.classList.add(`rq-btn--${status}`);

        switch (status) {
            case 'pending':
                rqBtn.textContent = 'REQUEST QUOTE';
                rqBtn.classList.remove('disabled');
                rqBtn.disabled = false;
                rqBtn.onclick = () => requestQuote(id, rqBtn);
                break;

            case 'request_quote':
                rqBtn.textContent = 'UNDER REVIEW';
                rqBtn.classList.add('disabled');
                rqBtn.disabled = true;
                rqBtn.onclick = null;
                break;

            case 'quoted':
                rqBtn.textContent = 'IN BILLING';
                rqBtn.classList.remove('disabled');
                rqBtn.disabled = false;
                rqBtn.onclick = () => goToProcurementTab(id, 'billing');
                break;

            case 'sampling': {
                const label = PROC_LABEL_MAP[procStatus] || 'IN SAMPLING';
                const target = PROC_TAB_MAP[procStatus] || 'sampling';
                
                rqBtn.textContent = label;
                rqBtn.classList.remove('disabled');
                rqBtn.disabled = false;
                rqBtn.onclick = () => goToProcurementTab(id, target);
                break;
            }

            case 'production':
                rqBtn.textContent = 'IN PRODUCTION';
                rqBtn.classList.remove('disabled');
                rqBtn.disabled = false;
                rqBtn.onclick = () => goToProcurementTab(id, 'production');
                break;

            default:
                rqBtn.classList.add('disabled');
                rqBtn.disabled = true;
                rqBtn.onclick = null;
        }
    }

    const rqWrapper = card.querySelector('.rq-wrapper');
    if (rqWrapper) {
        rqWrapper.dataset.status = status;
        rqWrapper.dataset.procurementStatus = procStatus;
        rqWrapper.dataset.productionQuoteStatus = prodQuoteStatus;
    }
}

// Sync every card's UI once the DOM is ready (badge text/class read from markup)
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.product-card').forEach(card => {
        const status = card.dataset.status;
        if (!status) return;

        const badgeEl = card.querySelector('.js-status-badge--card') || card.querySelector('.product-card-badge');
        syncProductUI(card, {
            status,
            label: badgeEl?.textContent?.trim() ?? '',
            class: badgeEl?.className?.replace('product-card-badge', '').replace('js-status-badge--card', '').trim() ?? ''
        });
    });
});

async function requestQuote(productId, btn) {
    const card = btn.closest('.product-card');

    btn.disabled = true;
    btn.textContent = 'Processing...';

    try {
        const res = await apiRequest(
            `/dashboard/products/${productId}/request-quote`,
            'POST'
        );

        if (!res.success) {
            btn.disabled = false;
            btn.textContent = 'REQUEST QUOTE';
            return;
        }

        syncProductUI(card, {
            id: productId,
            status: res.status,
            label: res.label,
            class: res.class
        });

        showToast('Status updated');

    } catch (e) {
        btn.disabled = false;
        btn.textContent = 'REQUEST QUOTE';
    }
}

// ── Status Web Socket ──────────────────────────────────────────────────────
// ── Status Web Socket ──────────────────────────────────────────────────────
let _productStatusChannelInitialized = false;
function initProductStatusChannel() {
    if (_productStatusChannelInitialized) return; // guard against double-init
    if (!window.currentUserId || !window.Echo) return;
    _productStatusChannelInitialized = true;

    window.Echo.private(`product.${window.currentUserId}`)
        .listen('.status.updated', (e) => {
            const card = document.querySelector(`#panel-products .product-card[data-product-id="${e.id}"]`);
            if (!card || card.dataset.status === e.status) return;

            // ── NEW: Update production_quote_status and procurement_status from broadcast ─
            if (e.production_quote_status) {
                card.dataset.productionQuoteStatus = e.production_quote_status;
            }
            if (e.procurement_status) {
                card.dataset.procurementStatus = e.procurement_status;
            }
            // ─────────────────────────────────────────────────────────────────────────────

            const wasQuoted = card.dataset.status === 'quoted';
            syncProductUI(card, e);

            if (!wasQuoted) {
                showToast(`"${card.dataset.name}" — ${e.label}`);
            }
        });
}

document.addEventListener('DOMContentLoaded', initProductStatusChannel);

// ── Procurement Status Web Socket (keeps "IN X" label current while on Products tab) ──
let _productProcurementChannelInitialized = false;
function initProductProcurementChannel() {
    if (_productProcurementChannelInitialized) return;
    if (!window.currentUserId || !window.Echo) return;
    _productProcurementChannelInitialized = true;

    window.Echo.private(`product.${window.currentUserId}`)
        .listen('.procurement.status.updated', (e) => {
            const card = document.querySelector(`#panel-products .product-card[data-product-id="${e.id}"]`);
            if (!card) return;
            
            card.dataset.procurementStatus = e.procurement_status;
            
            // If in sampling, update the SINGLE badge to show procurement state
            if (card.dataset.status === 'sampling') {
                // Update badge directly
                ['.js-status-badge--card', '.js-status-badge--list'].forEach(sel => {
                    const badge = card.querySelector(sel);
                    if (badge) {
                        badge.textContent = e.label;
                        badge.className = `product-card-badge ${sel.slice(1)} ${e.class}`.trim();
                    }
                });
                
                // Update button
                syncProductUI(card, { 
                    status: 'sampling',
                    procurement_status: e.procurement_status
                });
            }
            
            showToast(`"${card.dataset.name}" — ${e.label}`);
        });
}
document.addEventListener('DOMContentLoaded', initProductProcurementChannel);

// ── QUOTE RECEIPT MODAL ───────────────────────────────────────────────────────
async function viewQuote(productId) {
    openModal('modal-quote-receipt');
    const body = document.getElementById('quote-receipt-body');
    if (!body) return; // modal markup missing — nothing more we can safely do
    body.innerHTML = `<div class="qr-loading">Loading your quote…</div>`;

    try {
        const res = await fetch(`/dashboard/products/${productId}/quote`, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();

        if (!data.success) {
            body.innerHTML = `<div class="qr-empty">${escHtml(data.message || 'Quote not found.')}</div>`;
            return;
        }
        renderQuoteReceipt(data);
    } catch (e) {
        body.innerHTML = `<div class="qr-empty">Network error — please try again.</div>`;
    }
}

function renderQuoteReceipt(data) {
    const body = document.getElementById('quote-receipt-body');
    if (!body) return;

    const rows = data.items.map((item, i) => `
        <tr>
            <td class="qr-idx">${i + 1}</td>
            <td>
                <div class="qr-item-label">${escHtml(item.label)}</div>
                <div class="qr-item-asset">${escHtml(item.asset_name)}</div>
            </td>
            <td class="qr-price">$${item.price.toFixed(2)}</td>
        </tr>
    `).join('');

    const estCostHtml = data.est_prod_cost_per_piece !== null && data.est_prod_cost_per_piece !== undefined
        ? `
        <div class="qr-estcost-row" style="display:flex;justify-content:space-between;align-items:center;padding:12px 4px;border-top:1px dashed var(--border);margin-top:6px;font-size:13px;color:var(--text-secondary);">
            <span>Est. Production Cost / Piece</span>
            <strong style="color:var(--text-primary);">$${data.est_prod_cost_per_piece.toFixed(2)} × ${data.product.quantity} = $${data.est_prod_cost_total.toFixed(2)}</strong>
        </div>`
        : '';

    body.innerHTML = `
        <div class="qr-header">
            <div class="qr-header-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div>
                <h3>${escHtml(data.product.name)}</h3>
                <p>${escHtml(data.product.type ?? '—')} · Qty ${escHtml(String(data.product.quantity ?? '—'))}</p>
            </div>
        </div>

        <table class="qr-table">
            <thead><tr><th>#</th><th>Item</th><th style="text-align:right;">Price</th></tr></thead>
            <tbody>${rows}</tbody>
        </table>

        <div class="qr-total-row">
            <span>Total</span>
            <strong>$${data.total.toFixed(2)}</strong>
        </div>
        ${estCostHtml}

        <div class="qr-meta" style="margin-bottom:16px;">Quoted on ${escHtml(data.quoted_at ?? '—')}</div>

        <button type="button" class="btn-primary" id="qr-proceed-btn" style="width:100%;justify-content:center;display:flex;align-items:center;gap:8px;">
            <span id="qr-proceed-text">Proceed for Sampling — $${data.total.toFixed(2)}</span>
            <span id="qr-proceed-spinner" class="btn-spinner" style="display:none;"></span>
        </button>
    `;

    document.getElementById('qr-proceed-btn').addEventListener('click', () => {
        proceedForSampling(data.product.id, data.total);
    });
}

async function proceedForSampling(productId, amount) {
    const btn = document.getElementById('qr-proceed-btn');
    const text = document.getElementById('qr-proceed-text');
    const spinner = document.getElementById('qr-proceed-spinner');

    btn.disabled = true;
    text.textContent = 'Redirecting to checkout…';
    spinner.style.display = 'inline-block';

    try {
        const res = await apiRequest(`/dashboard/products/${productId}/checkout`, 'POST', {});

        if (res.success && res.checkout_url) {
            window.location.href = res.checkout_url;
        } else {
            alert(res.message || 'Could not start checkout.');
            btn.disabled = false;
            text.textContent = `Proceed for Sampling — $${amount.toFixed(2)}`;
            spinner.style.display = 'none';
        }
    } catch (e) {
        alert('Network error — please try again.');
        btn.disabled = false;
        text.textContent = `Proceed for Sampling — $${amount.toFixed(2)}`;
        spinner.style.display = 'none';
    }
}


function closeQuoteReceipt() {
    closeModal('modal-quote-receipt');
}

// ── SEARCH (by name or ID) ───────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', bindProductSearch);
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'products-panel') return;
    bindProductSearch();
});

function bindProductSearch() {
    const searchInput = document.getElementById('productSearch');
    if (!searchInput || searchInput.dataset.bound) return;
    searchInput.dataset.bound = '1';
    searchInput.addEventListener('input', () => filterProductCards(searchInput.value));
}

function filterProductCards(query) {
    const q = query.trim().toLowerCase();

    document.querySelectorAll('#panel-products .collection-group').forEach(group => {
        let anyVisible = false;

        group.querySelectorAll('.product-card').forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const id   = String(card.dataset.productId || '');
            const matches = !q || name.includes(q) || id === q || id.includes(q);

            card.style.display = matches ? '' : 'none';
            if (matches) anyVisible = true;
        });

        if (q) {
            group.style.display = anyVisible ? '' : 'none';
            const body = group.querySelector('.collection-body');
            if (anyVisible && body && !body.classList.contains('open')) {
                toggleCollection(group.querySelector('.collection-header'));
            }
        } else {
            group.style.display = '';
        }
    });
}

// ── GLOBAL EXPORTS ────────────────────────────────────────────────────────
// Required because @vite() compiles this file as an ES module — top-level
// functions no longer attach to `window` automatically like a classic
// <script> tag did. Inline onclick="..." attributes in Blade and cross-file
// calls from sampling-panel.js / billing-panel.js / production-panel.js all
// resolve functions via `window`, so every function referenced outside this
// file's own <script> tag must be listed here.
Object.assign(window, {
    csrfToken, apiRequest, showScreen, openNewProductScreen, closeNewProductScreen,
    backToChoice, showProductForm, startPreDevelopedFits, isTechpackBuilderSupported,
    resetProductForm, goToTechPack, getCollectionName, resetTechPackTabs,
    switchTab, renderActiveTab, updateTechPackProgress, updateTechPackFooterButtons,
    handleFileSelect, clearFile, submitProductForm, insertProductCard, submitAddCollection,
    insertCollectionGroup, addCollectionOption, openEditCollection, submitEditCollection,
    confirmDeleteCollection, openEditProduct, handleEditFileSelect, removeEditImage,
    submitEditProduct, updateProductCardAfterEdit, confirmDeleteProduct, updateCollectionCount,
    openModal, closeModal, openConfirmDelete, showToast, escHtml, setProductView,
    downloadProduct, goToProcurementTab, highlightProductCard, syncProductUI, requestQuote,
    initProductStatusChannel, initProductProcurementChannel, viewQuote, renderQuoteReceipt,
    proceedForSampling, closeQuoteReceipt, bindProductSearch, filterProductCards,
    cancelTechPack, closeTechPack, submitTechPackIntake, stepTab, stripOtherOptionFrom,
});