/**
 * techpeck.js — Tech Pack Builder Flow Controller
 * Location: resources/js/techpeck.js
 *
 * All flow-control logic lives here:
 *   - Intake form handling
 *   - Product variant selection (fit/style images)
 *   - Builder open/close
 *   - Tab switching
 *   - Step navigation (prev/next)
 *   - Progress tracking
 *   - Save functionality
 */

(function () {
    'use strict';

    /* ═══════════════════════════════════════════════════════
       GUARD: Only initialize once
       ═══════════════════════════════════════════════════════ */
    if (window.__techpeckInitialized) {
        console.log('[TechPeck] Already initialized, skipping.');
        return;
    }
    window.__techpeckInitialized = true;

    /* ═══════════════════════════════════════════════════════
       CONFIGURATION — Product Variant Definitions
       ═══════════════════════════════════════════════════════ */

    const PRODUCT_VARIANTS = {
        'T-Shirt': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' },
            { key: 'raglon',     name: 'Raglon',  frontImg: '/images/raglonfit-front-teckpeck.png',  backImg: '/images/raglon-back-techpeck.png' }
        ],
        'Longsleeve shirt': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ],
        'Hoodie': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ],
        'Polo': [
            { key: 'polofit', name: 'Polo', frontImg: '/images/polo-front-techpeck.png', backImg: '/images/polo-back-techpeck.png' }
        ],
        'Henly': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ],
        'Zip hoodie': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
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
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ],
        'Sweat pants': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ],
        'Other': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit',    name: 'Boxy',    frontImg: '/images/boxyfit-front-techpeck.png',    backImg: '/images/boxyfit-back-techpeck.png' }
        ]
    };

    /* ═══════════════════════════════════════════════════════
       STATE
       ═══════════════════════════════════════════════════════ */

    const state = {
        currentTab: 0,
        totalTabs: 6,
        tabIds: ['bom', 'measurements', 'washes', 'construction', 'embellishments', 'labels'],
        tabNames: ['Fabric', 'Size Chart', 'Trims', 'Embellishment', 'Labels', 'Pack of material'],
        completedTabs: new Set(),
        selectedVariant: null,
        intakeData: null,
        isBuilderOpen: false
    };

    /* ═══════════════════════════════════════════════════════
       DOM REFERENCES — lazy cache (re-fetched when needed)
       ═══════════════════════════════════════════════════════ */

    function getEl(id) {
        return document.getElementById(id);
    }

    function getEls(selector) {
        return document.querySelectorAll(selector);
    }

    /* ═══════════════════════════════════════════════════════
       UTILITY
       ═══════════════════════════════════════════════════════ */

    function getImageUrl(path) {
        return path;
    }

    /* ═══════════════════════════════════════════════════════
       CATEGORY / TYPE FILTERING
       ═══════════════════════════════════════════════════════ */

    function handleCategoryChange() {
        const categorySelect = getEl('tpf-category');
        const typeSelect = getEl('tpf-type');
        if (!categorySelect || !typeSelect) return;

        const category = categorySelect.value;
        const options = typeSelect.querySelectorAll('option');

        typeSelect.value = '';
        typeSelect.disabled = !category;

        options.forEach(opt => {
            if (!opt.value) return;
            const optCat = opt.getAttribute('data-cat');
            opt.style.display = (category && optCat === category) ? '' : 'none';
        });

        hideVariantSelector();
    }

    /* ═══════════════════════════════════════════════════════
       VARIANT SELECTOR
       ═══════════════════════════════════════════════════════ */

    function handleTypeChange() {
        const typeSelect = getEl('tpf-type');
        if (!typeSelect) return;

        const productType = typeSelect.value;
        if (!productType) {
            hideVariantSelector();
            return;
        }

        const variants = PRODUCT_VARIANTS[productType];
        if (!variants || variants.length === 0) {
            hideVariantSelector();
            return;
        }

        renderVariantCards(variants);
        showVariantSelector();
    }

    function showVariantSelector() {
        const el = getEl('tp-variant-selector');
        if (el) el.style.display = 'block';
    }

    function hideVariantSelector() {
        const sel = getEl('tp-variant-selector');
        const input = getEl('tpf-variant');
        if (sel) sel.style.display = 'none';
        if (input) input.value = '';
        state.selectedVariant = null;
        clearVariantSelection();
    }

    function clearVariantSelection() {
        const grid = getEl('tp-variant-grid');
        if (!grid) return;
        grid.querySelectorAll('.tp-variant-card').forEach(c => c.classList.remove('selected'));
    }

    function renderVariantCards(variants) {
        const grid = getEl('tp-variant-grid');
        if (!grid) return;

        grid.innerHTML = '';
        variants.forEach(variant => {
            const card = document.createElement('div');
            card.className = 'tp-variant-card';
            card.dataset.variantKey = variant.key;
            card.setAttribute('role', 'button');
            card.setAttribute('tabindex', '0');
            card.setAttribute('aria-label', 'Select ' + variant.name);

            card.innerHTML = `
                <div class="tp-variant-img-wrap">
                    <img src="${getImageUrl(variant.frontImg)}" alt="${variant.name}" loading="lazy" onerror="this.style.display='none';this.parentElement.style.background='var(--bg)'">
                </div>
                <p class="tp-variant-name">${variant.name}</p>
            `;

            card.addEventListener('click', () => selectVariant(variant, card));
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    selectVariant(variant, card);
                }
            });

            grid.appendChild(card);
        });
    }

    function selectVariant(variant, cardElement) {
        clearVariantSelection();
        cardElement.classList.add('selected');
        state.selectedVariant = variant;

        const input = getEl('tpf-variant');
        if (input) input.value = variant.key;

        const error = getEl('tp-variant-error');
        if (error) error.style.display = 'none';
    }

    /* ═══════════════════════════════════════════════════════
       INTAKE FORM
       ═══════════════════════════════════════════════════════ */

    function submitTechPackIntake(event) {
        event.preventDefault();

        if (!state.selectedVariant) {
            const error = getEl('tp-variant-error');
            const selector = getEl('tp-variant-selector');
            if (error) error.style.display = 'block';
            if (selector) selector.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        const form = getEl('tp-intake-form');
        if (!form) return;

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        data.variant = state.selectedVariant;
        state.intakeData = data;

        populateBuilderHeader(data);
        showBuilderScreen();
    }

    function cancelTechPackIntake() {
        const form = getEl('tp-intake-form');
        if (form) form.reset();
        state.selectedVariant = null;
        hideVariantSelector();

        // Use products-panel.js's backToChoice — DON'T redefine it
        if (typeof window.backToChoice === 'function') {
            window.backToChoice();
        } else {
            // Fallback: manually navigate
            showScreen('products-main-screen');
            showScreen('new-product-screen');
            history.pushState({ tab: 'products', screen: 'choice' }, '', '/dashboard/products/new');
        }
    }

    /* ═══════════════════════════════════════════════════════
       BUILDER HEADER
       ═══════════════════════════════════════════════════════ */

    function populateBuilderHeader(data) {
        if (!data) return;

        const setText = (id, text) => {
            const el = getEl(id);
            if (el) el.textContent = text || '—';
        };

        setText('tp-product-name', data.name);
        setText('tp-product-desc', data.description || 'Product description will appear here once details are added.');
        setText('tp-product-category', data.product_category);
        setText('tp-product-type', data.product_type);
        setText('tp-product-variant', data.variant?.name);
        setText('tp-product-gender', data.gender);

        const collectionSelect = getEl('tpf-collection');
        const collectionEl = getEl('tp-product-collection');
        if (collectionEl && collectionSelect) {
            const collectionText = collectionSelect.options[collectionSelect.selectedIndex]?.text;
            collectionEl.textContent = (collectionText && collectionText !== 'No collection') ? collectionText : 'No collection';
        }

        if (data.variant) {
            updateBuilderImages(data.variant.frontImg, data.variant.backImg);
        }
    }

    function updateBuilderImages(frontSrc, backSrc) {
        const imgFront = getEl('tp-product-img-front');
        const imgBack = getEl('tp-product-img-back');
        const wrapFront = getEl('tp-img-front');
        const wrapBack = getEl('tp-img-back');

        if (imgFront) {
            imgFront.src = getImageUrl(frontSrc);
            imgFront.style.display = '';
            imgFront.onerror = function () {
                this.style.display = 'none';
                if (wrapFront) wrapFront.classList.add('tp-img-placeholder');
            };
        }
        if (wrapFront) wrapFront.classList.remove('tp-img-placeholder');

        if (imgBack) {
            imgBack.src = getImageUrl(backSrc);
            imgBack.style.display = '';
            imgBack.onerror = function () {
                this.style.display = 'none';
                if (wrapBack) wrapBack.classList.add('tp-img-placeholder');
            };
        }
        if (wrapBack) wrapBack.classList.remove('tp-img-placeholder');
    }

    /* ═══════════════════════════════════════════════════════
       SCREEN MANAGEMENT
       ═══════════════════════════════════════════════════════ */

    function showBuilderScreen() {
        const intake = getEl('tp-intake-screen');
        const builder = getEl('tp-builder-screen');
        if (intake) intake.style.display = 'none';
        if (builder) builder.style.display = 'block';
        state.isBuilderOpen = true;
        switchTab(0);
        updateProgress();
        updateStepperButtons();
    }

    function showIntakeScreen() {
        const builder = getEl('tp-builder-screen');
        const intake = getEl('tp-intake-screen');
        if (builder) builder.style.display = 'none';
        if (intake) intake.style.display = 'block';
        state.isBuilderOpen = false;
    }

    function closeTechPack() {
        const screen = getEl('techpack-screen');
        if (screen) screen.style.display = 'none';
        state.isBuilderOpen = false;
        resetBuilder();

        // Delegate to products-panel.js's closeTechPack if it's different
        if (typeof window.closeTechPack === 'function' && window.closeTechPack !== closeTechPack) {
            window.closeTechPack();
        } else {
            // Fallback
            if (typeof window.showScreen === 'function') {
                window.showScreen('products-main-screen');
            }
            history.pushState({ tab: 'products' }, '', '/dashboard/products');
        }
    }

    function openTechPack() {
        const screen = getEl('techpack-screen');
        if (screen) screen.style.display = 'block';
        showIntakeScreen();
    }

    function resetBuilder() {
        state.currentTab = 0;
        state.completedTabs.clear();
        state.selectedVariant = null;
        state.intakeData = null;

        if (els.intakeForm) {
            els.intakeForm.reset();
        }

        // Reset category select
        if (els.categorySelect) {
            els.categorySelect.value = '';
        }

        // Reset type select and re-hide all options
        if (els.typeSelect) {
            els.typeSelect.value = '';
            els.typeSelect.disabled = true;

            const options = els.typeSelect.querySelectorAll('option');
            options.forEach(opt => {
                if (opt.value) {
                    opt.style.display = 'none';
                }
            });
        }

        // Hide variant selector and clear grid
        hideVariantSelector();
        if (els.variantGrid) {
            els.variantGrid.innerHTML = '';
        }

        // Clear error messages
        if (els.variantError) {
            els.variantError.style.display = 'none';
        }

        updateProgress();
        updateStepperButtons();
    }

    /* ═══════════════════════════════════════════════════════
       TAB SWITCHING
       ═══════════════════════════════════════════════════════ */

    function switchTab(indexOrId) {
        let index = typeof indexOrId === 'string' ? state.tabIds.indexOf(indexOrId) : indexOrId;
        if (index < 0 || index >= state.totalTabs) return;

        state.currentTab = index;

        const tabButtons = getEls('.tp-tab');
        const panels = getEls('.tp-panel');

        tabButtons.forEach((btn, i) => {
            btn.classList.toggle('active', i === index);
            btn.classList.toggle('completed', state.completedTabs.has(i));
        });

        panels.forEach((panel, i) => {
            panel.classList.toggle('active', i === index);
        });

        updateProgress();
        updateStepperButtons();
        notifyStepChange(index);
    }

    function stepTab(direction) {
        const newIndex = state.currentTab + direction;
        if (newIndex >= 0 && newIndex < state.totalTabs) {
            if (direction > 0) {
                state.completedTabs.add(state.currentTab);
            }
            switchTab(newIndex);
        }
    }

    function notifyStepChange(index) {
        const stepModule = window['TPStep' + (index + 1)];
        if (stepModule && typeof stepModule.init === 'function') {
            stepModule.init();
        }
    }

    /* ═══════════════════════════════════════════════════════
       PROGRESS & STEPPER
       ═══════════════════════════════════════════════════════ */

    function updateProgress() {
        const pct = Math.round(((state.currentTab + 1) / state.totalTabs) * 100);
        const fill = getEl('tp-progress-fill');
        const label = getEl('tp-progress-pct');
        if (fill) fill.style.width = pct + '%';
        if (label) label.textContent = pct + '%';
    }

    function updateStepperButtons() {
        const prevBtn = getEl('tp-prev-btn');
        const nextBtn = getEl('tp-next-btn');
        if (prevBtn) prevBtn.disabled = state.currentTab === 0;
        if (nextBtn) {
            nextBtn.disabled = state.currentTab === state.totalTabs - 1;
            nextBtn.textContent = state.currentTab === state.totalTabs - 1 ? 'Finish' : 'Next →';
        }
    }

    /* ═══════════════════════════════════════════════════════
       SAVE
       ═══════════════════════════════════════════════════════ */

    function saveTechPack() {
        for (let i = 0; i < state.totalTabs; i++) {
            state.completedTabs.add(i);
        }

        getEls('.tp-tab').forEach((btn, i) => {
            if (state.completedTabs.has(i)) btn.classList.add('completed');
        });

        const payload = { intake: state.intakeData, steps: {} };
        for (let i = 1; i <= 6; i++) {
            const stepModule = window['TPStep' + i];
            if (stepModule && typeof stepModule.getData === 'function') {
                payload.steps['step' + i] = stepModule.getData();
            }
        }

        console.log('[TechPeck] Saving tech pack:', payload);

        const saveBtn = getEl('tp-save-btn');
        if (saveBtn) {
            const originalText = saveBtn.textContent;
            saveBtn.textContent = '✓ Saved';
            saveBtn.disabled = true;
            setTimeout(() => {
                saveBtn.textContent = originalText;
                saveBtn.disabled = false;
            }, 2000);
        }
    }

    function cancelTechPack() {
        if (confirm('Are you sure you want to cancel? All unsaved changes will be lost.')) {
            if (typeof window.backToChoice === 'function') {
                window.backToChoice();
            } else {
                closeTechPack();
            }
        }
    }

    /* ═══════════════════════════════════════════════════════
       EVENT BINDING — use delegation where possible
       ═══════════════════════════════════════════════════════ */

    function bindEvents() {
        // Category → type filter
        const categorySelect = getEl('tpf-category');
        if (categorySelect) {
            categorySelect.addEventListener('change', handleCategoryChange);
        }

        // Type → variant selector
        const typeSelect = getEl('tpf-type');
        if (typeSelect) {
            typeSelect.addEventListener('change', handleTypeChange);
        }

        // Intake form submit
        const intakeForm = getEl('tp-intake-form');
        if (intakeForm) {
            intakeForm.addEventListener('submit', submitTechPackIntake);
        }

        // Intake back button
        const intakeBackBtn = getEl('tp-intake-back-btn');
        if (intakeBackBtn) {
            intakeBackBtn.addEventListener('click', cancelTechPackIntake);
        }

        // Intake cancel button
        const intakeCancelBtn = getEl('tp-intake-cancel-btn');
        if (intakeCancelBtn) {
            intakeCancelBtn.addEventListener('click', cancelTechPackIntake);
        }

        // Builder back button → goes back to intake form
        const builderBackBtn = getEl('tp-builder-back-btn');
        if (builderBackBtn) {
            builderBackBtn.addEventListener('click', showIntakeScreen);
        }

        // Tab buttons — use event delegation on container
        const tabsContainer = getEl('tp-tabs');
        if (tabsContainer) {
            tabsContainer.addEventListener('click', (e) => {
                const btn = e.target.closest('.tp-tab');
                if (!btn) return;
                const index = parseInt(btn.dataset.tabIndex, 10);
                if (!isNaN(index)) switchTab(index);
            });
        }

        // Footer buttons
        const cancelBtn = getEl('tp-cancel-btn');
        const prevBtn = getEl('tp-prev-btn');
        const nextBtn = getEl('tp-next-btn');
        const saveBtn = getEl('tp-save-btn');

        if (cancelBtn) cancelBtn.addEventListener('click', cancelTechPack);
        if (prevBtn) prevBtn.addEventListener('click', () => stepTab(-1));
        if (nextBtn) nextBtn.addEventListener('click', () => stepTab(1));
        if (saveBtn) saveBtn.addEventListener('click', saveTechPack);
    }

    /* ═══════════════════════════════════════════════════════
       INITIALIZATION
       ═══════════════════════════════════════════════════════ */

    function init() {
        bindEvents();

        // Expose ONLY the TechPeck namespace — NOT individual functions
        // that collide with products-panel.js
        window.TechPeck = {
            open: openTechPack,
            close: closeTechPack,
            switchTab: switchTab,
            stepTab: stepTab,
            save: saveTechPack,
            getState: () => ({ ...state }),
            getSelectedVariant: () => state.selectedVariant,
            getIntakeData: () => state.intakeData
        };

        // DO NOT re-expose these globally — products-panel.js already owns them:
        // cancelTechPackIntake, submitTechPackIntake, closeTechPack, switchTab,
        // stepTab, saveTechPack, cancelTechPack, handleCategoryChange

        console.log('[TechPeck] Initialized (v2 — no collisions)');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();