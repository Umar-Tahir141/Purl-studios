/**
 * resources/js/techpeck.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Flow control
 *   intake form → builder screen → tab/stepper navigation → save
 *
 * This is the ONLY place tab navigation and step-module orchestration
 * live. Delete/stop loading public/js/techpeck.js — that file defined
 * a second, conflicting switchTab() and was never wired to real
 * Prev/Next buttons in the markup. This file replaces it entirely.
 *
 * Each of the 6 builder steps (Fabric, Size Chart, Trims,
 * Embelishtment, Labels, Pack of material) owns its own markup + JS
 * module and knows nothing about navigation:
 *
 *   views:   resources/views/techpeck-partials/step-1.blade.php ... step-6.blade.php
 *   scripts: resources/js/step-1.js ... step-6.js
 *            → window.TPStep1 ... window.TPStep6
 *
 * Every step module exposes the same three-method contract:
 *   init()        — build initial state + render on first load
 *   reset()        — called every time the builder screen opens
 *   getPayload()   — called on Save; returns that step's data
 *
 * Loaded via @vite([...]) in techpeck.blade.php, AFTER every
 * step-N.js file, since functions below call into
 * window.TPStep1 ... window.TPStep6.
 * ─────────────────────────────────────────────────────────
 */

// Holds whatever data the intake form collected, so the builder
// screen (and eventual save) has access to it.
window._tpIntakeData = null;

// ── Step module registry ───────────────────────────────────
// Order here MUST match TP_TAB_ORDER below — index N in one array
// corresponds to index N in the other (step-1.js ↔ tab 'bom', etc).
// Add a new entry to BOTH arrays when a new step-7.blade.php +
// step-7.js pair is introduced — nothing else in this file changes.
const TP_STEP_MODULES = ['TPStep1', 'TPStep2', 'TPStep3', 'TPStep4', 'TPStep5', 'TPStep6'];

// ── Tab / stepper navigation ───────────────────────────────
// These values match each partial's `data-panel="..."` attribute
// and each tab button's `data-tab="..."` attribute exactly, so both
// tab-click navigation and Prev/Next stepper navigation stay in sync.
const TP_TAB_ORDER = ['bom', 'measurements', 'washes', 'construction', 'embellishments', 'labels'];

let tpCurrentIndex = 0;

/**
 * Called whenever the Product Category select changes.
 * Filters the Product Type <option>s so only the ones belonging
 * to the selected category (data-cat attribute) are visible/selectable,
 * resets the current type selection, and enables/disables the field.
 */
function handleCategoryChange() {
    const categorySelect = document.getElementById('tpf-category');
    const typeSelect      = document.getElementById('tpf-type');
    const category         = categorySelect.value;

    // reset the type select back to its placeholder first
    typeSelect.value = '';

    const options = typeSelect.querySelectorAll('option');

    if (!category) {
        // no category chosen yet — hide everything except the placeholder
        options.forEach(opt => {
            if (opt.hasAttribute('data-cat')) {
                opt.hidden = true;
                opt.disabled = true;
            }
        });
        typeSelect.querySelector('option[value=""]').textContent = 'Select category first…';
        typeSelect.disabled = true;
        return;
    }

    typeSelect.disabled = false;
    typeSelect.querySelector('option[value=""]').textContent = 'Select type…';

    options.forEach(opt => {
        if (!opt.hasAttribute('data-cat')) return; // leave the placeholder alone
        const matches = opt.getAttribute('data-cat') === category;
        opt.hidden = !matches;
        opt.disabled = !matches;
    });
}

/**
 * Call this to OPEN the tech pack flow from products.blade.php,
 * e.g. instead of directly calling showProductForm('scratch').
 * Optionally pass a collectionId to preselect it.
 */
function openTechPackFlow(collectionId) {
    document.getElementById('new-product-screen').style.display = 'none';
    document.getElementById('product-form-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'none';

    document.getElementById('techpack-screen').style.display = 'block';
    document.getElementById('tp-intake-screen').style.display = 'block';
    document.getElementById('tp-builder-screen').style.display = 'none';

    // reset intake form
    document.getElementById('tp-intake-form').reset();
    if (collectionId) {
        document.getElementById('tpf-collection').value = collectionId;
    }

    // reset category → product type filter state
    handleCategoryChange();
}

/** Cancel from the intake form — go back to products list */
function cancelTechPackIntake() {
    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'block';
}

/** Submit intake form → populate builder header → show builder screen */
function submitTechPackIntake(event) {
    event.preventDefault();

    const name        = document.getElementById('tpf-name').value.trim();
    const category     = document.getElementById('tpf-category').value;
    const type         = document.getElementById('tpf-type').value;
    const quantity     = document.getElementById('tpf-quantity').value;
    const gender       = document.getElementById('tpf-gender').value;
    const collectionId = document.getElementById('tpf-collection').value;
    const collectionText = collectionId
        ? document.getElementById('tpf-collection').selectedOptions[0].text
        : 'No collection';
    const description  = document.getElementById('tpf-description').value.trim();

    // stash for later save
    window._tpIntakeData = { name, category, type, quantity, gender, collection_id: collectionId, description };

    // populate the builder header
    document.getElementById('tp-product-name').textContent = name || 'New Product';
    document.getElementById('tp-product-category').textContent = category || '—';
    document.getElementById('tp-product-type').textContent = type || '—';
    document.getElementById('tp-product-gender').textContent = gender || '—';
    document.getElementById('tp-product-collection').textContent = collectionText;
    document.getElementById('tp-product-desc').textContent =
        description || 'Product description will appear here once details are added.';

    // switch sub-screens
    document.getElementById('tp-intake-screen').style.display = 'none';
    document.getElementById('tp-builder-screen').style.display = 'block';

    // fresh state for every step, every time we enter the builder
    TP_STEP_MODULES.forEach(stepName => {
        const step = window[stepName];
        if (step && typeof step.reset === 'function') {
            step.reset();
        }
    });

    // always land back on step 1 with a fresh progress bar
    tpCurrentIndex = 0;
    renderActiveTab();
}

/** Cancel from the builder screen — go back to products list */
function cancelTechPack() {
    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'block';
}

/**
 * Save the full tech pack: intake data + every step's payload,
 * gathered generically via TP_STEP_MODULES so adding a new step
 * never means touching this function. Also called automatically
 * when the user clicks "Finish" (Next on the last step).
 *
 * Wire this to your real endpoint — placeholder below just logs
 * and returns to the list.
 */
function saveTechPack() {
    const payload = { ...window._tpIntakeData };

    TP_STEP_MODULES.forEach((stepName, index) => {
        const step = window[stepName];
        if (step && typeof step.getPayload === 'function') {
            // keyed by the matching tab id (bom, measurements, washes...)
            // so the backend can map each step's data unambiguously
            payload[TP_TAB_ORDER[index]] = step.getPayload();
        }
    });

    console.log('Saving tech pack:', payload);

    // Example AJAX call — adjust the URL/CSRF token handling to match
    // your existing submitProductForm()/submitEditProduct() pattern.
    /*
    fetch('/products/store-scratch', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('techpack-screen').style.display = 'none';
        document.getElementById('products-main-screen').style.display = 'block';
        // TODO: refresh collections-container / product-grid with new product
    })
    .catch(err => console.error('Save failed', err));
    */

    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'block';
}

/** Kept for backward compatibility if closeTechPack() is called elsewhere */
function closeTechPack() {
    cancelTechPack();
}

// ── Tab / stepper navigation ───────────────────────────────

/** Called by clicking a tab button directly, e.g. onclick="switchTab('washes')" */
function switchTab(tabId) {
    const idx = TP_TAB_ORDER.indexOf(tabId);
    if (idx === -1) return;
    tpCurrentIndex = idx;
    renderActiveTab();
}

/**
 * Called by the Prev/Next footer buttons, e.g. onclick="stepTab(-1)" / onclick="stepTab(1)".
 * Stepping forward past the last tab triggers Save instead of doing nothing,
 * so "Next" naturally becomes "Finish" on the final step (see updateFooterButtons).
 */
function stepTab(direction) {
    const next = tpCurrentIndex + direction;

    if (direction > 0 && next >= TP_TAB_ORDER.length) {
        saveTechPack();
        return;
    }
    if (next < 0 || next >= TP_TAB_ORDER.length) return;

    tpCurrentIndex = next;
    renderActiveTab();
}

/** Applies tpCurrentIndex to the tabs, panels, progress bar, and footer buttons */
function renderActiveTab() {
    const activeId = TP_TAB_ORDER[tpCurrentIndex];

    document.querySelectorAll('.tp-tab').forEach(btn => {
        const btnIdx = TP_TAB_ORDER.indexOf(btn.dataset.tab);
        btn.classList.toggle('active', btn.dataset.tab === activeId);
        btn.classList.toggle('completed', btnIdx !== -1 && btnIdx < tpCurrentIndex);
    });

    document.querySelectorAll('.tp-panel').forEach(panel => {
        panel.classList.toggle('active', panel.dataset.panel === activeId);
    });

    updateProgress();
    updateFooterButtons();

    document.querySelector('.tp-panels')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/** Fills the progress bar based on how far through TP_TAB_ORDER we are */
function updateProgress() {
    const pct = Math.round((tpCurrentIndex / (TP_TAB_ORDER.length - 1)) * 100);
    const fill = document.getElementById('tp-progress-fill');
    const label = document.getElementById('tp-progress-pct');
    if (fill) fill.style.width = `${pct}%`;
    if (label) label.textContent = `${pct}%`;
}

/** Disables Prev on the first step, relabels Next → Finish on the last step */
function updateFooterButtons() {
    const prevBtn = document.getElementById('tp-prev-btn');
    const nextBtn = document.getElementById('tp-next-btn');
    if (prevBtn) prevBtn.disabled = tpCurrentIndex === 0;
    if (nextBtn) {
        const isLast = tpCurrentIndex === TP_TAB_ORDER.length - 1;
        nextBtn.textContent = isLast ? 'Finish' : 'Next →';
    }
}

// ── Boot ────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    handleCategoryChange();
    updateProgress();
    updateFooterButtons();
});