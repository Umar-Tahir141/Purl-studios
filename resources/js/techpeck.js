/**
 * techpeck.js — Tech Pack Builder Flow Controller
 * Location: resources/js/techpeck.js
 *
 * CRITICAL: This file is loaded INSIDE a Turbo frame that gets swapped
 * when switching dashboard tabs. Therefore we CANNOT rely on:
 *   - Global variables (they get reset on frame swap)
 *   - Caching DOM references (elements get destroyed/recreated)
 *   - Direct element event binding (elements get cloned/replaced)
 *
 * Instead we use:
 *   - Event delegation on document (survives frame swaps)
 *   - Lazy DOM queries every time (fresh references)
 *   - data-techpeck-bound attribute to prevent double-binding
 */

(function () {
    'use strict';

    /* ═══════════════════════════════════════════════════════
       CONFIGURATION
       ═══════════════════════════════════════════════════════ */

    const PRODUCT_VARIANTS = {
        'T-Shirt': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' },
            { key: 'raglon',     name: 'Raglon',  frontImg: '/images/raglonfit-front-teckpeck.png',  backImg: '/images/raglon-back-techpeck.png' }
        ],
        'Longsleeve shirt': [
            {
                key: 'regularfit',
                name: 'Regular',
                frontImg: '/regularfit-front-techpeck.png',
                backImg: '/regularfit-back-techpeck.png'
            },
            {
                key: 'boxyfit',
                name: 'Boxy',
                frontImg: '/boxyfit-front-techpeck.png',
                backImg: '/boxyfit-back-techpeck.png'
            }
        ],
        'Hoodie': [
            {
                key: 'regularfit',
                name: 'Regular',
                frontImg: '/regularfit-front-techpeck.png',
                backImg: '/regularfit-back-techpeck.png'
            },
            {
                key: 'boxyfit',
                name: 'Boxy',
                frontImg: '/boxyfit-front-techpeck.png',
                backImg: '/boxyfit-back-techpeck.png'
            }
        ],
        'Polo': [
            { key: 'polofit', name: 'Polo', frontImg: '/images/polo-front-techpeck.png', backImg: '/images/polo-back-techpeck.png' }
        ],
        'Henly': [
            {
                key: 'regularfit',
                name: 'Regular',
                frontImg: '/regularfit-front-techpeck.png',
                backImg: '/regularfit-back-techpeck.png'
            },
            {
                key: 'boxyfit',
                name: 'Boxy',
                frontImg: '/boxyfit-front-techpeck.png',
                backImg: '/boxyfit-back-techpeck.png'
            }
        ],
        'Zip hoodie': [
            {
                key: 'regularfit',
                name: 'Regular',
                frontImg: '/regularfit-front-techpeck.png',
                backImg: '/regularfit-back-techpeck.png'
            },
            {
                key: 'boxyfit',
                name: 'Boxy',
                frontImg: '/boxyfit-front-techpeck.png',
                backImg: '/boxyfit-back-techpeck.png'
            }
        ],
        'Crew neck': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ],
        'Tank top': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ],
        'Tube top': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ],
        'Track suit': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ],
        'Sweat shorts': [
            {
                key: 'regularfit',
                name: 'Regular',
                frontImg: '/regularfit-front-techpeck.png',
                backImg: '/regularfit-back-techpeck.png'
            },
            {
                key: 'boxyfit',
                name: 'Boxy',
                frontImg: '/boxyfit-front-techpeck.png',
                backImg: '/boxyfit-back-techpeck.png'
            }
        ],
        'Sweat pants': [
            {
                key: 'regularfit',
                name: 'Regular',
                frontImg: '/regularfit-front-techpeck.png',
                backImg: '/regularfit-back-techpeck.png'
            },
            {
                key: 'boxyfit',
                name: 'Boxy',
                frontImg: '/boxyfit-front-techpeck.png',
                backImg: '/boxyfit-back-techpeck.png'
            }
        ],
        'Other': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ]
    };

    const TAB_IDS = ['bom', 'measurements', 'washes', 'construction', 'embellishments', 'labels'];
    const TOTAL_TABS = 6;

    /* ═══════════════════════════════════════════════════════
       STATE — stored on the techpack-screen element itself
       so it survives Turbo frame swaps
       ═══════════════════════════════════════════════════════ */

    function getScreen() {
        return document.getElementById('techpack-screen');
    }

    function getState() {
        const screen = getScreen();
        if (!screen) return { currentTab: 0, completedTabs: new Set(), selectedVariant: null, intakeData: null };
        return {
            currentTab: parseInt(screen.dataset.currentTab || '0', 10),
            completedTabs: new Set((screen.dataset.completedTabs || '').split(',').filter(Boolean).map(Number)),
            selectedVariant: screen.dataset.selectedVariant ? JSON.parse(screen.dataset.selectedVariant) : null,
            intakeData: screen.dataset.intakeData ? JSON.parse(screen.dataset.intakeData) : null
        };
    }

    function setState(updates) {
        const screen = getScreen();
        if (!screen) return;
        if (updates.currentTab !== undefined) screen.dataset.currentTab = String(updates.currentTab);
        if (updates.completedTabs !== undefined) screen.dataset.completedTabs = Array.from(updates.completedTabs).join(',');
        if (updates.selectedVariant !== undefined) screen.dataset.selectedVariant = updates.selectedVariant ? JSON.stringify(updates.selectedVariant) : '';
        if (updates.intakeData !== undefined) screen.dataset.intakeData = updates.intakeData ? JSON.stringify(updates.intakeData) : '';
    }

    /* ═══════════════════════════════════════════════════════
       DOM HELPERS — always query fresh
       ═══════════════════════════════════════════════════════ */

    function $(id) { return document.getElementById(id); }
    function $$(sel) { return document.querySelectorAll(sel); }

    /* ═══════════════════════════════════════════════════════
       CATEGORY / TYPE / VARIANT
       ═══════════════════════════════════════════════════════ */

    function handleCategoryChange() {
        const cat = $('tpf-category');
        const type = $('tpf-type');
        if (!cat || !type) return;

        const category = cat.value;
        type.value = '';
        type.disabled = !category;

        type.querySelectorAll('option').forEach(opt => {
            if (!opt.value) return;
            opt.style.display = (!category || opt.dataset.cat === category) ? '' : 'none';
        });

        hideVariantSelector();
    }

    function handleTypeChange() {
        const type = $('tpf-type');
        if (!type) return;

        const productType = type.value;
        if (!productType) { hideVariantSelector(); return; }

        const variants = PRODUCT_VARIANTS[productType];
        if (!variants || !variants.length) { hideVariantSelector(); return; }

        renderVariantCards(variants);
        $('tp-variant-selector').style.display = 'block';
    }

    function hideVariantSelector() {
        const sel = $('tp-variant-selector');
        const input = $('tpf-variant');
        if (sel) sel.style.display = 'none';
        if (input) input.value = '';
        setState({ selectedVariant: null });
        $$('.tp-variant-card').forEach(c => c.classList.remove('selected'));
    }

    function renderVariantCards(variants) {
        const grid = $('tp-variant-grid');
        if (!grid) return;
        grid.innerHTML = '';

        variants.forEach(v => {
            const card = document.createElement('div');
            card.className = 'tp-variant-card';
            card.dataset.variantKey = v.key;
            card.innerHTML = `
                <div class="tp-variant-img-wrap">
                    <img src="${v.frontImg}" alt="${v.name}" loading="lazy" onerror="this.style.display='none';this.parentElement.style.background='var(--bg)'">
                </div>
                <p class="tp-variant-name">${v.name}</p>
            `;
            card.addEventListener('click', () => selectVariant(v, card));
            grid.appendChild(card);
        });
    }

    function selectVariant(variant, card) {
        $$('.tp-variant-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        setState({ selectedVariant: variant });
        const input = $('tpf-variant');
        if (input) input.value = variant.key;
        const err = $('tp-variant-error');
        if (err) err.style.display = 'none';
    }

    /* ═══════════════════════════════════════════════════════
       INTAKE FORM
       ═══════════════════════════════════════════════════════ */

    function submitTechPackIntake(e) {
        e.preventDefault();
        const st = getState();

        if (!st.selectedVariant) {
            const err = $('tp-variant-error');
            const sel = $('tp-variant-selector');
            if (err) err.style.display = 'block';
            if (sel) sel.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        const form = $('tp-intake-form');
        if (!form) return;

        const data = Object.fromEntries(new FormData(form).entries());
        data.variant = st.selectedVariant;
        setState({ intakeData: data });

        populateBuilderHeader(data);
        showBuilderScreen();
    }

    function cancelTechPackIntake() {
        const form = $('tp-intake-form');
        if (form) form.reset();
        setState({ selectedVariant: null, intakeData: null });
        hideVariantSelector();

        // ALWAYS route back to choice screen
        if (typeof window.backToChoice === 'function') {
            window.backToChoice();
        } else if (typeof window.showScreen === 'function') {
            window.showScreen('new-product-screen');
            history.pushState({ tab: 'products', screen: 'choice' }, '', '/dashboard/products/new');
        } else {
            // Nuclear fallback
            window.location.href = '/dashboard/products/new';
        }
    }

    /* ═══════════════════════════════════════════════════════
       BUILDER HEADER
       ═══════════════════════════════════════════════════════ */

    function populateBuilderHeader(data) {
        if (!data) return;
        const set = (id, val) => { const el = $(id); if (el) el.textContent = val || '—'; };

        set('tp-product-name', data.name);
        set('tp-product-desc', data.description || 'Product description will appear here once details are added.');
        set('tp-product-category', data.product_category);
        set('tp-product-type', data.product_type);
        set('tp-product-variant', data.variant?.name);
        set('tp-product-gender', data.gender);

        const colSel = $('tpf-collection');
        const colEl = $('tp-product-collection');
        if (colEl && colSel) {
            const txt = colSel.options[colSel.selectedIndex]?.text;
            colEl.textContent = (txt && txt !== 'No collection') ? txt : 'No collection';
        }

        if (data.variant) {
            updateBuilderImages(data.variant.frontImg, data.variant.backImg);
        }
    }

    function updateBuilderImages(front, back) {
        const imgF = $('tp-product-img-front');
        const imgB = $('tp-product-img-back');
        const wrapF = $('tp-img-front');
        const wrapB = $('tp-img-back');

        if (imgF) { imgF.src = front; imgF.style.display = ''; imgF.onerror = function() { this.style.display = 'none'; wrapF?.classList.add('tp-img-placeholder'); }; }
        if (wrapF) wrapF.classList.remove('tp-img-placeholder');
        if (imgB) { imgB.src = back; imgB.style.display = ''; imgB.onerror = function() { this.style.display = 'none'; wrapB?.classList.add('tp-img-placeholder'); }; }
        if (wrapB) wrapB.classList.remove('tp-img-placeholder');
    }

    /* ═══════════════════════════════════════════════════════
       SCREEN MANAGEMENT
       ═══════════════════════════════════════════════════════ */

    function showBuilderScreen() {
        const intake = $('tp-intake-screen');
        const builder = $('tp-builder-screen');
        if (intake) intake.style.display = 'none';
        if (builder) builder.style.display = 'block';
        setState({ currentTab: 0, completedTabs: new Set() });
        switchTab(0);
    }

    function showIntakeScreen() {
        const builder = $('tp-builder-screen');
        const intake = $('tp-intake-screen');
        if (builder) builder.style.display = 'none';
        if (intake) intake.style.display = 'block';
    }

    function closeTechPack() {
        const screen = $('techpack-screen');
        if (screen) screen.style.display = 'none';
        setState({ currentTab: 0, completedTabs: new Set(), selectedVariant: null, intakeData: null });

        const form = $('tp-intake-form');
        if (form) form.reset();
        hideVariantSelector();

        if (typeof window.closeTechPack === 'function' && window.closeTechPack !== closeTechPack) {
            window.closeTechPack();
        } else if (typeof window.showScreen === 'function') {
            window.showScreen('products-main-screen');
            history.pushState({ tab: 'products' }, '', '/dashboard/products');
        }
    }

    /* ═══════════════════════════════════════════════════════
       TAB SWITCHING
       ═══════════════════════════════════════════════════════ */

    function switchTab(indexOrId) {
        let index = typeof indexOrId === 'string' ? TAB_IDS.indexOf(indexOrId) : indexOrId;
        if (index < 0 || index >= TOTAL_TABS) return;

        setState({ currentTab: index });
        const st = getState();

        $$('.tp-tab').forEach((btn, i) => {
            btn.classList.toggle('active', i === index);
            btn.classList.toggle('completed', st.completedTabs.has(i));
        });

        $$('.tp-panel').forEach((panel, i) => {
            panel.classList.toggle('active', i === index);
        });

        updateProgress();
        updateStepperButtons();

        const mod = window['TPStep' + (index + 1)];
        if (mod && typeof mod.init === 'function') mod.init();
    }

    function stepTab(dir) {
        const st = getState();
        const next = st.currentTab + dir;
        if (next < 0 || next >= TOTAL_TABS) return;
        if (dir > 0) {
            const completed = new Set(st.completedTabs);
            completed.add(st.currentTab);
            setState({ completedTabs: completed });
        }
        switchTab(next);
    }

    function updateProgress() {
        const st = getState();
        const pct = Math.round(((st.currentTab + 1) / TOTAL_TABS) * 100);
        const fill = $('tp-progress-fill');
        const lbl = $('tp-progress-pct');
        if (fill) fill.style.width = pct + '%';
        if (lbl) lbl.textContent = pct + '%';
    }

    function updateStepperButtons() {
        const st = getState();
        const prev = $('tp-prev-btn');
        const next = $('tp-next-btn');
        if (prev) prev.disabled = st.currentTab === 0;
        if (next) {
            next.disabled = st.currentTab === TOTAL_TABS - 1;
            next.textContent = st.currentTab === TOTAL_TABS - 1 ? 'Finish' : 'Next →';
        }
    }

    /* ═══════════════════════════════════════════════════════
       SAVE
       ═══════════════════════════════════════════════════════ */

    function saveTechPack() {
        const completed = new Set();
        for (let i = 0; i < TOTAL_TABS; i++) completed.add(i);
        setState({ completedTabs: completed });

        $$('.tp-tab').forEach((btn, i) => {
            if (completed.has(i)) btn.classList.add('completed');
        });

        const payload = { intake: getState().intakeData, steps: {} };
        for (let i = 1; i <= 6; i++) {
            const mod = window['TPStep' + i];
            if (mod && typeof mod.getData === 'function') payload.steps['step' + i] = mod.getData();
        }
        console.log('[TechPeck] Saving:', payload);

        const btn = $('tp-save-btn');
        if (btn) {
            const orig = btn.textContent;
            btn.textContent = '✓ Saved';
            btn.disabled = true;
            setTimeout(() => { btn.textContent = orig; btn.disabled = false; }, 2000);
        }
    }

    function cancelTechPack() {
        if (!confirm('Are you sure? All unsaved changes will be lost.')) return;
        if (typeof window.backToChoice === 'function') {
            window.backToChoice();
        } else {
            closeTechPack();
        }
    }

    /* ═══════════════════════════════════════════════════════
       EVENT BINDING — Delegation on document, survives Turbo
       ═══════════════════════════════════════════════════════ */

    function bindEvents() {
        // Mark document as bound so we don't double-bind
        if (document.body.dataset.techpeckEventsBound) return;
        document.body.dataset.techpeckEventsBound = '1';

        // Category change
        document.addEventListener('change', e => {
            if (e.target.id === 'tpf-category') handleCategoryChange();
            if (e.target.id === 'tpf-type') handleTypeChange();
        });

        // Form submit
        document.addEventListener('submit', e => {
            if (e.target.id === 'tp-intake-form') submitTechPackIntake(e);
        });

        // Click delegation for all techpack buttons
        document.addEventListener('click', e => {
            const btn = e.target.closest('[id]');
            if (!btn) return;

            switch (btn.id) {
                case 'tp-intake-back-btn':
                case 'tp-intake-cancel-btn':
                    e.preventDefault();
                    cancelTechPackIntake();
                    break;
                case 'tp-builder-back-btn':
                    e.preventDefault();
                    showIntakeScreen();
                    break;
                case 'tp-cancel-btn':
                    e.preventDefault();
                    cancelTechPack();
                    break;
                case 'tp-prev-btn':
                    e.preventDefault();
                    stepTab(-1);
                    break;
                case 'tp-next-btn':
                    e.preventDefault();
                    stepTab(1);
                    break;
                case 'tp-save-btn':
                    e.preventDefault();
                    saveTechPack();
                    break;
            }
        });

        // Tab buttons — delegation on container
        document.addEventListener('click', e => {
            const tab = e.target.closest('.tp-tab');
            if (!tab) return;
            const idx = parseInt(tab.dataset.tabIndex, 10);
            if (!isNaN(idx)) switchTab(idx);
        });
    }

    /* ═══════════════════════════════════════════════════════
       INITIALIZATION
       ═══════════════════════════════════════════════════════ */

    function init() {
        bindEvents();

        // Expose namespace only
        window.TechPeck = {
            open: () => { const s = $('techpack-screen'); if (s) s.style.display = 'block'; },
            close: closeTechPack,
            switchTab: switchTab,
            stepTab: stepTab,
            save: saveTechPack,
            getState: getState
        };

        console.log('[TechPeck] Initialized (v3 — Turbo-safe delegation)');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();