/**
 * techpeck.js — Tech Pack Builder Flow Controller
 * Location: C:\Purl-studios\resources\js\techpeck.js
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
       CONFIGURATION — Product Variant Definitions
       ═══════════════════════════════════════════════════════ */

    const PRODUCT_VARIANTS = {
        'T-Shirt': [
            { key: 'regularfit', name: 'Regular', frontImg: '/images/regularfit-front-techpeck.png', backImg: '/images/regularfit-back-techpeck.png' },
            { key: 'boxyfit', name: 'Oversized', frontImg: '/images/boxyfit-front-techpeck.png', backImg: '/images/boxyfit-back-techpeck.png' },
            { key: 'raglonfit', name: 'Raglan', frontImg: '/images/raglonfit-front-teckpeck.png', backImg: '/images/raglon-back-techpeck.png' }
        ],
        'Longsleeve shirt': [
            { key: 'longseleevefit', name: 'Regular', frontImg: '/images/longseleeves-front-techpeck.png', backImg: '/images/longseleeves-back-techpeck.png' },
            { key: 'longsleeve_oversized', name: 'Oversized', frontImg: '/images/longsleeve-oversized-front.png', backImg: '/images/longsleeve-oversized-back.png' },
            { key: 'longsleeve_raglan', name: 'Raglan', frontImg: '/images/longsleeve-raglan-front.png', backImg: '/images/longsleeve-raglan-back.png' }
        ],
        'Hoodie': [
            { key: 'hoodiefit', name: 'Hoodie', frontImg: '/images/hoodie-front-techpeck.jpeg', backImg: '/images/hoodie-back-techpeck.jpeg' }
        ],
        'Polo': [
            { key: 'polofit', name: 'Regular', frontImg: '/images/polo-front-techpeck.jpeg', backImg: '/images/polo-back-techpeck.jpeg' },
            { key: 'polo_oversized', name: 'Oversized', frontImg: '/images/raglan-oversized-front.jpeg', backImg: '/images/raglan-oversized-back.jpeg' },
            { key: 'polo_raglan', name: 'Raglan', frontImg: '/images/polo-raglan-front.jpeg', backImg: '/images/polo-raglan-back.jpeg' }
        ],
        'Zip hoodie': [
            { key: 'zipHoodie', name: 'Zip hoodie', frontImg: '/images/zipper-hoodie-front.jpeg', backImg: '/images/zipper-hoodie-back.jpeg' }
        ],
        'V Neck': [
            { key: 'vneck_regular', name: 'Regular', frontImg: '/images/vneck-front-techpeck.png', backImg: '/images/vneck-back-techpeck.png' },
            { key: 'vneck_oversized', name: 'Oversized', frontImg: '/images/vneck-front-techpeckO.png', backImg: '/images/vneck-back-techpeck.png' },
            { key: 'vneck_raglan', name: 'Raglan', frontImg: '/images/raglan-vneck-front.jpeg', backImg: '/images/raglan-vneck-back.jpeg' }
        ],
        'Tank top': [
            { key: 'tanktopfit', name: 'Regular', frontImg: '/images/tanktop-front-techpeck.jpeg', backImg: '/images/tanktop-back-techpeck.jpeg' }
        ],
        'Drop Shoulder': [
            { key: 'dropshoulderfit', name: 'Regular', frontImg: '/images/dropshoulder-front-techpeck.png', backImg: '/images/dropshoulder-back-techpeck.png' },
            { key: 'dropshoulder_oversized', name: 'Oversized', frontImg: '/images/dropshoulder-front-techpeck.png', backImg: '/images/dropshoulder-back-techpeck.png' },
            { key: 'dropshoulder_raglan', name: 'Raglan', frontImg: '/images/dropshoulderR-front-techpeck.png', backImg: '/images/dropshoulderR-back-techpeck.png' }
        ],
        'Sweatshirt': [
            { key: 'sweatshirt_regular', name: 'Regular', frontImg: '/images/Sweatshirt-front-techpeck.png', backImg: '/images/Sweatshirt-back-techpeck.png' },
            { key: 'sweatshirt_oversized', name: 'Oversized', frontImg: '/images/Sweatshirt-oversized-front.png', backImg: '/images/Sweatshirt-oversized-back.png' },
            { key: 'sweatshirt_raglan', name: 'Raglan', frontImg: '/images/SWraglonfit-front-teckpeck.png', backImg: '/images/SWraglon-back-techpeck.png' }
        ],
        'Sweat shorts': [
            { key: 'shortsfit', name: 'Shorts', frontImg: '/images/shorts-front-techpeck.jpeg', backImg: '/images/shorts-back-techpeck.jpeg' }
        ],
        'Sweat pants': [
            { key: 'sweatpantsfit', name: 'Sweatpants', frontImg: '/images/sweatpants-front-techpeck.png', backImg: '/images/sweatpants-back-techpeck.png' }
        ],
        'Joggers': [
            { key: 'joggersfit', name: 'joggers', frontImg: '/images/joggers-front-techpeck.jpeg', backImg: '/images/joggers-back-techpeck.jpeg' }
        ],
        'Other': [
            { key: 'regularfit', name: 'Regular', frontImg: '/regularfit-front-techpeck.png', backImg: '/regularfit-back-techpeck.png' },
            { key: 'boxyfit', name: 'Boxy', frontImg: '/boxyfit-front-techpeck.png', backImg: '/boxyfit-back-techpeck.png' }
        ]
    };

    /* ═══════════════════════════════════════════════════════
       STATE
       ═══════════════════════════════════════════════════════ */

    const STEP_MODULE_ORDER = ['TPStep1', 'TPStep2', 'TPStep3', 'TPStep7', 'TPStep4', 'TPStep5', 'TPStep6'];

    const state = {
        currentTab: 0,
        totalTabs: 7,
        tabIds: ['bom', 'measurements', 'washes', 'garment-construction', 'construction', 'embellishments', 'labels'],
        tabNames: ['Fabric', 'Size Chart', 'Trims', 'Construction', 'Embellishment', 'Labels', 'Pack of material'],
        completedTabs: new Set(),
        selectedVariant: null,
        intakeData: null,
        isBuilderOpen: false
    };

    /* ═══════════════════════════════════════════════════════
       DOM REFERENCES
       ═══════════════════════════════════════════════════════ */

    let els = {};

    function cacheElements() {
        els.intakeScreen = document.getElementById('tp-intake-screen');
        els.intakeForm = document.getElementById('tp-intake-form');
        els.intakeBackBtn = document.getElementById('tp-intake-back-btn');
        els.intakeCancelBtn = document.getElementById('tp-intake-cancel-btn');
        els.intakeSaveBtn = document.getElementById('tp-intake-save-btn');

        els.categorySelect = document.getElementById('tpf-category');
        els.typeSelect = document.getElementById('tpf-type');
        els.variantSelector = document.getElementById('tp-variant-selector');
        els.variantGrid = document.getElementById('tp-variant-grid');
        els.variantInput = document.getElementById('tpf-variant');
        els.variantError = document.getElementById('tp-variant-error');
        els.nameInput = document.getElementById('tpf-name');
        els.quantityInput = document.getElementById('tpf-quantity');
        els.genderSelect = document.getElementById('tpf-gender');
        els.collectionSelect = document.getElementById('tpf-collection');
        els.descriptionInput = document.getElementById('tpf-description');

        els.builderScreen = document.getElementById('tp-builder-screen');
        els.techpackScreen = document.getElementById('techpack-screen');
        els.builderBackBtn = document.getElementById('tp-builder-back-btn');

        els.productName = document.getElementById('tp-product-name');
        els.productDesc = document.getElementById('tp-product-desc');
        els.productCategory = document.getElementById('tp-product-category');
        els.productType = document.getElementById('tp-product-type');
        els.productVariant = document.getElementById('tp-product-variant');
        els.productGender = document.getElementById('tp-product-gender');
        els.productCollection = document.getElementById('tp-product-collection');
        els.imgFront = document.getElementById('tp-product-img-front');
        els.imgBack = document.getElementById('tp-product-img-back');
        els.imgFrontWrap = document.getElementById('tp-img-front');
        els.imgBackWrap = document.getElementById('tp-img-back');

        els.progressFill = document.getElementById('tp-progress-fill');
        els.progressPct = document.getElementById('tp-progress-pct');

        els.tabs = document.getElementById('tp-tabs');
        els.tabButtons = els.tabs ? els.tabs.querySelectorAll('.tp-tab') : [];
        els.panels = document.querySelectorAll('.tp-panel');

        els.cancelBtn = document.getElementById('tp-cancel-btn');
        els.prevBtn = document.getElementById('tp-prev-btn');
        els.nextBtn = document.getElementById('tp-next-btn');
        els.saveBtn = document.getElementById('tp-save-btn');
    }

    /* ═══════════════════════════════════════════════════════
       UTILITY FUNCTIONS
       ═══════════════════════════════════════════════════════ */

    function getImageUrl(path) {
        return path;
    }

    function syncStep1ProductType(productType) {
        if (window.TPStep1 && typeof window.TPStep1.setProductType === 'function') {
            window.TPStep1.setProductType(productType || null);
        }
    }

    function syncStep7ProductType(productType) {
        if (window.TPStep7 && typeof window.TPStep7.setProductType === 'function') {
            window.TPStep7.setProductType(productType || null);
        }
    }

    function syncStep3ProductType(productType) {
        if (window.TPStep3 && typeof window.TPStep3.setProductType === 'function') {
            window.TPStep3.setProductType(productType || null);
        }
    }

    function syncStep4Product(productType, variant) {
        if (!window.TPStep4) return;
        const variantName = variant ? (variant.name || null) : null;
        if (typeof window.TPStep4.setProductType === 'function') {
            window.TPStep4.setProductType(productType || null);
        }
        if (typeof window.TPStep4.setGarmentVariant === 'function') {
            window.TPStep4.setGarmentVariant(variantName);
        }
    }

    /* ═══════════════════════════════════════════════════════
       CATEGORY / TYPE FILTERING
       ═══════════════════════════════════════════════════════ */

    function handleCategoryChange() {
        const category = els.categorySelect.value;
        const options = els.typeSelect.querySelectorAll('option');

        els.typeSelect.value = '';
        els.typeSelect.disabled = !category;

        options.forEach(opt => {
            if (!opt.value) return;
            const optCat = opt.getAttribute('data-cat');
            if (category && optCat === category) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        });

        hideVariantSelector();
    }

    /* ═══════════════════════════════════════════════════════
       VARIANT SELECTOR
       ═══════════════════════════════════════════════════════ */

    function handleTypeChange() {
        const productType = els.typeSelect.value;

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
        if (els.variantSelector) {
            els.variantSelector.style.display = 'block';
        }
    }

    function hideVariantSelector() {
        if (els.variantSelector) {
            els.variantSelector.style.display = 'none';
        }
        if (els.variantInput) {
            els.variantInput.value = '';
        }
        state.selectedVariant = null;
        clearVariantSelection();
    }

    function clearVariantSelection() {
        if (!els.variantGrid) return;
        const cards = els.variantGrid.querySelectorAll('.tp-variant-card');
        cards.forEach(card => card.classList.remove('selected'));
    }

    function renderVariantCards(variants) {
        if (!els.variantGrid) return;

        els.variantGrid.innerHTML = '';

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

            els.variantGrid.appendChild(card);
        });
    }

    function selectVariant(variant, cardElement) {
        clearVariantSelection();
        cardElement.classList.add('selected');
        state.selectedVariant = variant;
        if (els.variantInput) {
            els.variantInput.value = variant.key;
        }
        if (els.variantError) {
            els.variantError.style.display = 'none';
        }
    }

    /* ═══════════════════════════════════════════════════════
       INTAKE FORM
       ═══════════════════════════════════════════════════════ */

    function submitTechPackIntake(event) {
        event.preventDefault();

        if (!state.selectedVariant) {
            if (els.variantError) {
                els.variantError.style.display = 'block';
            }
            if (els.variantSelector) {
                els.variantSelector.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        const formData = new FormData(els.intakeForm);
        const data = Object.fromEntries(formData.entries());

        data.variant = state.selectedVariant;

        // Captured now because the intake <select> is not available on the
        // Edit/Continue path — this is what rebuilds the header later.
        data.product_category = data.product_category || (els.categorySelect ? els.categorySelect.value : '');
        const selectedCollection = els.collectionSelect?.options[els.collectionSelect.selectedIndex]?.text;
        if (selectedCollection && selectedCollection !== 'No collection') {
            data.collection_name = selectedCollection;
        }

        state.intakeData = data;

        // ── ADDED: fresh tech pack — clear any previously tracked
        // product id / dirty state from a prior session in this tab.
        clearStepData();
        if (window.TechPackPersistence) {
            window.TechPackPersistence.startNew(data);
        }

        syncStep1ProductType(data.product_type);
        syncStep3ProductType(data.product_type);
        syncStep7ProductType(data.product_type);
        if (window.TPStep7 && typeof window.TPStep7.setProductImage === 'function') {
            window.TPStep7.setProductImage(data.variant ? data.variant.frontImg : null);
        }
        syncStep4Product(data.product_type, data.variant);

        populateBuilderHeader(data);

        showBuilderScreen();
    }

    function cancelTechPackIntake() {
        if (els.intakeForm) {
            els.intakeForm.reset();
        }
        state.selectedVariant = null;
        hideVariantSelector();

        if (typeof window.backToChoice === 'function') {
            window.backToChoice();
        } else {
            closeTechPack();
        }
    }

    /* ═══════════════════════════════════════════════════════
       BUILDER HEADER POPULATION
       ═══════════════════════════════════════════════════════ */

    function populateBuilderHeader(data) {
        if (!data) return;

        if (els.productName) {
            els.productName.textContent = data.name || 'New Product';
        }
        if (els.productDesc) {
            els.productDesc.textContent = data.description || 'Product description will appear here once details are added.';
        }
        if (els.productCategory) {
            els.productCategory.textContent = data.product_category || '—';
        }
        if (els.productType) {
            els.productType.textContent = data.product_type || '—';
        }
        if (els.productVariant && data.variant) {
            els.productVariant.textContent = data.variant.name || '—';
            els.productVariant.dataset.variantKey = data.variant.key || '';
            els.productVariant.dataset.productType = data.product_type || '';
        }
        if (els.productGender) {
            els.productGender.textContent = data.gender || '—';
        }
        if (els.productCollection) {
            // On Edit/Continue the <select> isn't the source of truth any
            // more, so a name captured at intake time wins when present.
            const collectionText = data.collection_name
                || els.collectionSelect?.options[els.collectionSelect.selectedIndex]?.text;
            els.productCollection.textContent = collectionText && collectionText !== 'No collection'
                ? collectionText
                : 'No collection';
        }

        if (data.variant) {
            updateBuilderImages(data.variant.frontImg, data.variant.backImg);
        }
    }

    function updateBuilderImages(frontSrc, backSrc) {
        if (els.imgFront) {
            els.imgFront.src = getImageUrl(frontSrc);
            els.imgFront.style.display = '';
            els.imgFront.onerror = function () {
                this.style.display = 'none';
                if (els.imgFrontWrap) {
                    els.imgFrontWrap.classList.add('tp-img-placeholder');
                }
            };
        }
        if (els.imgFrontWrap) {
            els.imgFrontWrap.classList.remove('tp-img-placeholder');
        }

        if (els.imgBack) {
            els.imgBack.src = getImageUrl(backSrc);
            els.imgBack.style.display = '';
            els.imgBack.onerror = function () {
                this.style.display = 'none';
                if (els.imgBackWrap) {
                    els.imgBackWrap.classList.add('tp-img-placeholder');
                }
            };
        }
        if (els.imgBackWrap) {
            els.imgBackWrap.classList.remove('tp-img-placeholder');
        }
    }

    /* ═══════════════════════════════════════════════════════
       SCREEN MANAGEMENT
       ═══════════════════════════════════════════════════════ */

    function showBuilderScreen() {
        if (els.intakeScreen) {
            els.intakeScreen.style.display = 'none';
        }
        if (els.builderScreen) {
            els.builderScreen.style.display = 'block';
        }
        state.isBuilderOpen = true;

        switchTab(0);
        updateProgress();
        updateStepperButtons();
    }

    function showIntakeScreen() {
        if (els.builderScreen) {
            els.builderScreen.style.display = 'none';
        }
        if (els.intakeScreen) {
            els.intakeScreen.style.display = 'block';
        }
        state.isBuilderOpen = false;
    }

    function closeTechPack() {
        if (els.techpackScreen) {
            els.techpackScreen.style.display = 'none';
        }
        state.isBuilderOpen = false;

        resetBuilder();

        if (typeof window.closeTechPack === 'function' && window.closeTechPack !== closeTechPack) {
            window.closeTechPack();
        }
    }

    function openTechPack() {
        if (els.techpackScreen) {
            els.techpackScreen.style.display = 'block';
        }
        showIntakeScreen();
    }

    function resetBuilder() {
        state.currentTab = 0;
        state.completedTabs.clear();
        state.selectedVariant = null;
        state.intakeData = null;
        clearStepData();

        if (els.intakeForm) {
            els.intakeForm.reset();
        }

        if (els.categorySelect) {
            els.categorySelect.value = '';
        }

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

        hideVariantSelector();
        if (els.variantGrid) {
            els.variantGrid.innerHTML = '';
        }

        if (els.variantError) {
            els.variantError.style.display = 'none';
        }

        if (els.productVariant) {
            els.productVariant.dataset.variantKey = '';
            els.productVariant.dataset.productType = '';
        }

        syncStep1ProductType(null);
        syncStep3ProductType(null);
        syncStep7ProductType(null);
        syncStep4Product(null, null);
        updateProgress();
        updateStepperButtons();
    }

    /* ═══════════════════════════════════════════════════════
       TAB SWITCHING
       ═══════════════════════════════════════════════════════ */

    function switchTab(indexOrId) {
        let index;

        if (typeof indexOrId === 'string') {
            index = state.tabIds.indexOf(indexOrId);
        } else {
            index = indexOrId;
        }

        if (index < 0 || index >= state.totalTabs) return;

        // ── ADDED: snapshot the step we're leaving, so coming back to it
        // later restores exactly what was there. Without this, any step
        // whose init() rebuilds itself (step-1.js) lost the user's input
        // the moment they navigated away and back.
        if (index !== state.currentTab) {
            captureStepData(state.currentTab);
        }

        state.currentTab = index;

        els.tabButtons.forEach((btn, i) => {
            btn.classList.remove('active');
            if (i === index) {
                btn.classList.add('active');
            }
            if (state.completedTabs.has(i)) {
                btn.classList.add('completed');
            } else {
                btn.classList.remove('completed');
            }
        });

        els.panels.forEach((panel, i) => {
            panel.classList.remove('active');
            if (i === index) {
                panel.classList.add('active');
            }
        });

        updateProgress();
        updateStepperButtons();

        notifyStepChange(index);

        // ── ADDED: let the persistence layer snapshot this step's
        // data (for dirty-checking) and re-apply the lock UI.
        if (window.TechPackPersistence) {
            window.TechPackPersistence.onTabEntered(index);
        }
    }

    function stepTab(direction) {
        const newIndex = state.currentTab + direction;
        if (newIndex < 0 || newIndex >= state.totalTabs) return;

        // ── ADDED: route Prev/Next through the persistence layer so
        // steps are validated + saved server-side, and unsaved
        // changes are confirmed, before the tab actually switches.
        if (window.TechPackPersistence) {
            window.TechPackPersistence.handleStepChange(direction, newIndex, () => {
                if (direction > 0) {
                    state.completedTabs.add(state.currentTab);
                }
                switchTab(newIndex);
            });
            return;
        }

        if (direction > 0) {
            state.completedTabs.add(state.currentTab);
        }
        switchTab(newIndex);
    }

    function notifyStepChange(index) {
        const moduleName = STEP_MODULE_ORDER[index];
        const stepModule = moduleName ? window[moduleName] : null;
        if (!stepModule) return;

        if (typeof stepModule.init === 'function') {
            stepModule.init();
        }

        // ── ADDED: re-apply this step's data after init(). ──
        // notifyStepChange() runs on EVERY tab entry and some step
        // modules legitimately rebuild themselves from scratch inside
        // init() (step-1.js resets its fabric/rib rows, for example).
        // That wiped both server-restored data on Continue AND the
        // user's own entries when they navigated back to an earlier
        // step. stepDataCache always holds the latest known-good
        // payload for the step, so re-applying it right after init()
        // makes tab navigation lossless.
        const cached = stepDataCache[index];
        if (cached !== undefined && typeof stepModule.loadData === 'function') {
            try {
                stepModule.loadData(cached);
            } catch (e) {
                console.warn('[TechPeck] Could not restore step ' + (index + 1) + ' data', e);
            }
        }
    }

    /* ═══════════════════════════════════════════════════════
       STEP DATA CACHE (ADDED)
       ───────────────────────────────────────────────────────
       Keyed by tab index. Seeded from the server by
       TechPackPersistence.loadExisting() for Edit/Continue, and kept
       current by capturing each step as the user navigates away from
       it. Consumed by notifyStepChange() above.
       ═══════════════════════════════════════════════════════ */

    let stepDataCache = {};

    function isEmptyPayload(payload) {
        if (payload === null || payload === undefined) return true;
        if (Array.isArray(payload)) return payload.length === 0;
        if (typeof payload === 'object') return Object.keys(payload).length === 0;
        return false;
    }

    /** Read a step module's current data without assuming which
     *  accessor it exposes (getData vs getPayload). */
    function readStepData(index) {
        const moduleName = STEP_MODULE_ORDER[index];
        const stepModule = moduleName ? window[moduleName] : null;
        if (!stepModule) return undefined;
        try {
            if (typeof stepModule.getData === 'function') return stepModule.getData();
            if (typeof stepModule.getPayload === 'function') return stepModule.getPayload();
        } catch (e) {
            console.warn('[TechPeck] Could not read step ' + (index + 1) + ' data', e);
        }
        return undefined;
    }

    /** Snapshot a step before we navigate away from it. Empty payloads
     *  are ignored so an unvisited step can never overwrite real data. */
    function captureStepData(index) {
        const data = readStepData(index);
        if (isEmptyPayload(data)) return;
        stepDataCache[index] = data;
    }

    /** Seed the cache from the server (Edit / Continue). */
    function setStepData(index, payload) {
        if (isEmptyPayload(payload)) return;
        stepDataCache[index] = payload;
    }

    function clearStepData() {
        stepDataCache = {};
    }

    /** Mirror the server's completed-step list into builder state so
     *  switchTab() stops re-deriving "incomplete" from an empty Set and
     *  wiping the `completed` class the persistence layer just set. */
    function setCompletedTabs(indexes) {
        state.completedTabs.clear();
        (Array.isArray(indexes) ? indexes : []).forEach((i) => {
            const n = parseInt(i, 10);
            if (!isNaN(n) && n >= 0 && n < state.totalTabs) {
                state.completedTabs.add(n);
            }
        });
        els.tabButtons.forEach((btn, i) => {
            btn.classList.toggle('completed', state.completedTabs.has(i));
        });
    }

    /* ═══════════════════════════════════════════════════════
       INTAKE RESTORE (ADDED)
       ───────────────────────────────────────────────────────
       Rebuilds everything the intake form would have set up, from a
       saved snapshot, so Edit/Continue shows the same header, the same
       front/back images, and hands the same garment images to the
       Construction and Embellishment steps as a fresh build does.
       ═══════════════════════════════════════════════════════ */

    function resolveVariant(productType, variant) {
        const list = PRODUCT_VARIANTS[productType] || [];
        const key = (variant && typeof variant === 'object') ? variant.key : variant;

        const match = key ? list.find((v) => v.key === key) : null;
        if (match) return match;

        // Saved snapshot already carries the image paths — trust it even
        // if the product type's variant list has since changed.
        if (variant && typeof variant === 'object' && (variant.frontImg || variant.backImg)) {
            return variant;
        }
        return list[0] || null;
    }

    function applyIntake(data) {
        if (!data || typeof data !== 'object') return;

        const intake = Object.assign({}, data);
        intake.variant = resolveVariant(intake.product_type, intake.variant);

        state.intakeData = intake;
        state.selectedVariant = intake.variant || null;

        // Same handoffs submitTechPackIntake() performs for a new build.
        // These must run BEFORE any loadData() call, because several
        // setProductType() implementations reset their module.
        syncStep1ProductType(intake.product_type);
        syncStep3ProductType(intake.product_type);
        syncStep7ProductType(intake.product_type);
        if (window.TPStep7 && typeof window.TPStep7.setProductImage === 'function') {
            window.TPStep7.setProductImage(intake.variant ? intake.variant.frontImg : null);
        }
        syncStep4Product(intake.product_type, intake.variant);

        populateBuilderHeader(intake);
    }

    /* ═══════════════════════════════════════════════════════
       SHARED MODAL PORTAL (ADDED)
       ───────────────────────────────────────────────────────
       Every tech pack modal lives inside `.tp-panel`, which sets
       `overflow: hidden`, `backdrop-filter: blur(20px)` and — via
       `.tp-panel.active`'s `animation: ... forwards` — a persisting
       `transform`. Each of those makes a `position: fixed` descendant
       resolve against the (very tall) panel instead of the viewport, so
       `inset: 0` stretched the overlay to the panel's full height and
       the modal was centred far down the page, then clipped.

       Moving the overlay to <body> on open escapes both the containing
       block and the clip, so the existing modal CSS finally does what
       it always said: full-viewport dark overlay, modal centred, modal
       body scrollable, background locked. The element is put back where
       it came from on close, so each panel's own DOM is unchanged.
       ═══════════════════════════════════════════════════════ */

    let modalOpenCount = 0;
    let savedHtmlOverflow = null;
    let savedBodyOverflow = null;

    function lockBackgroundScroll() {
        if (modalOpenCount === 0) {
            savedHtmlOverflow = document.documentElement.style.overflow;
            savedBodyOverflow = document.body.style.overflow;
            // Both, because the scrolling element differs per layout.
            document.documentElement.style.overflow = 'hidden';
            document.body.style.overflow = 'hidden';
        }
        modalOpenCount++;
    }

    function unlockBackgroundScroll() {
        modalOpenCount = Math.max(0, modalOpenCount - 1);
        if (modalOpenCount === 0) {
            document.documentElement.style.overflow = savedHtmlOverflow || '';
            document.body.style.overflow = savedBodyOverflow || '';
            savedHtmlOverflow = null;
            savedBodyOverflow = null;
        }
    }

    function openModalEl(el) {
        if (!el || el.__tpModalOpen) return;

        if (el.parentElement !== document.body) {
            // Remember the original slot so close() can restore it.
            el.__tpOriginParent = el.parentElement || null;
            el.__tpOriginNext = el.nextSibling || null;
            el.__tpPortaled = true;
            document.body.appendChild(el);
        }

        el.classList.add('tp-open');
        el.style.display = 'flex';
        el.__tpModalOpen = true;
        lockBackgroundScroll();
    }

    function closeModalEl(el) {
        if (!el) return;

        el.classList.remove('tp-open');
        el.style.display = '';

        if (el.__tpModalOpen) {
            el.__tpModalOpen = false;
            unlockBackgroundScroll();
        }

        const parent = el.__tpOriginParent;
        if (el.__tpPortaled && el.parentElement === document.body) {
            if (parent) {
                try {
                    const next = (el.__tpOriginNext && el.__tpOriginNext.parentElement === parent)
                        ? el.__tpOriginNext
                        : null;
                    parent.insertBefore(el, next);
                } catch (e) {
                    // Original slot is gone (panel re-rendered) — dropping
                    // the node is better than throwing mid-close.
                    el.remove();
                }
            } else {
                // We moved it here and it had no home before, i.e. it was
                // built for this one modal (the construction-step overlays
                // are created per open). Leaving it parked on <body> would
                // keep it on screen, because its base CSS is display:flex
                // and the inline display has just been cleared.
                el.remove();
            }
        }
        el.__tpOriginParent = null;
        el.__tpOriginNext = null;
        el.__tpPortaled = false;
    }


    /* ═══════════════════════════════════════════════════════
       PROGRESS
       ═══════════════════════════════════════════════════════ */

    function updateProgress() {
        const pct = Math.round(((state.currentTab + 1) / state.totalTabs) * 100);

        if (els.progressFill) {
            els.progressFill.style.width = pct + '%';
        }
        if (els.progressPct) {
            els.progressPct.textContent = pct + '%';
        }
    }

    /* ═══════════════════════════════════════════════════════
       STEPPER BUTTONS
       ═══════════════════════════════════════════════════════ */

    function updateStepperButtons() {
        const isLastTab = state.currentTab === state.totalTabs - 1;

        if (els.prevBtn) {
            els.prevBtn.disabled = state.currentTab === 0;
        }
        if (els.nextBtn) {
            els.nextBtn.disabled = false;
            els.nextBtn.textContent = isLastTab ? '✓ Save' : 'Next →';
        }
    }

    /* ═══════════════════════════════════════════════════════
       SAVE
       ═══════════════════════════════════════════════════════ */

    function saveTechPack() {
        // The visible button we give feedback on: #tp-save-btn when it is
        // on screen, otherwise the Next button (which calls this on the
        // last tab).
        const feedbackBtn = (els.saveBtn && els.saveBtn.offsetParent !== null) ? els.saveBtn : els.nextBtn;
        const originalText = feedbackBtn ? feedbackBtn.textContent : '';

        // Flush whatever the current tab holds into the cache first, so a
        // save cannot lose edits made since the last tab switch.
        captureStepData(state.currentTab);

        function settle(ok) {
            if (!feedbackBtn) return;
            feedbackBtn.disabled = false;
            feedbackBtn.textContent = ok ? '✓ Saved' : originalText;
            if (ok) setTimeout(() => { feedbackBtn.textContent = originalText; }, 2000);
        }

        const persistence = window.TechPackPersistence;

        // No persistence layer (e.g. the builder opened standalone) —
        // keep the old local-only behaviour so nothing hard-fails.
        if (!persistence || typeof persistence.saveStep !== 'function') {
            const payload = { intake: state.intakeData, steps: {} };
            STEP_MODULE_ORDER.forEach((moduleName, i) => {
                // readStepData() tries getData() then getPayload(); the old
                // loop only tried getData and so silently dropped TPStep1
                // and TPStep3, which expose getPayload only.
                const data = readStepData(i);
                if (data !== undefined) payload.steps[moduleName] = data;
            });
            for (let i = 0; i < state.totalTabs; i++) state.completedTabs.add(i);
            els.tabButtons.forEach((btn, i) => {
                if (state.completedTabs.has(i)) btn.classList.add('completed');
            });
            console.log('[TechPeck] Saving tech pack (no persistence layer):', payload);
            settle(true);
            return;
        }

        // Real save. This POSTs the CURRENT step through the same
        // validated server path as every other step, so the last step's
        // data is actually written and the server is the one that decides
        // which tabs count as completed (via setCompletedTabs).
        if (feedbackBtn) {
            feedbackBtn.disabled = true;
            feedbackBtn.textContent = 'Saving…';
        }
        Promise.resolve(persistence.saveStep(state.currentTab))
            .then((ok) => settle(!!ok))
            .catch((err) => {
                console.error('[TechPeck] Final save failed', err);
                settle(false);
            });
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
       EVENT BINDING
       ═══════════════════════════════════════════════════════ */

    function bindEvents() {
        if (els.categorySelect) {
            els.categorySelect.addEventListener('change', handleCategoryChange);
        }

        if (els.typeSelect) {
            els.typeSelect.addEventListener('change', handleTypeChange);
        }

        if (els.intakeForm) {
            els.intakeForm.addEventListener('submit', submitTechPackIntake);
        }

        if (els.intakeBackBtn) {
            els.intakeBackBtn.addEventListener('click', cancelTechPackIntake);
        }

        if (els.intakeCancelBtn) {
            els.intakeCancelBtn.addEventListener('click', cancelTechPackIntake);
        }

       if (els.builderBackBtn) {
    els.builderBackBtn.addEventListener('click', () => {
        showIntakeScreen();
    });
}

        // ── MODIFIED: tab-button clicks now go through the
        // persistence layer so locked steps can't be jumped to and
        // dirty steps are confirmed before switching, exactly like
        // Prev/Next.
        els.tabButtons.forEach((btn, i) => {
            btn.addEventListener('click', () => {
                if (window.TechPackPersistence && !window.TechPackPersistence.isTabUnlocked(i)) {
                    return; // locked — no-op, same as a disabled button
                }
                if (window.TechPackPersistence) {
                    window.TechPackPersistence.handleStepChange(i > state.currentTab ? 1 : -1, i, () => switchTab(i));
                } else {
                    switchTab(i);
                }
            });
        });

        if (els.cancelBtn) {
            els.cancelBtn.addEventListener('click', cancelTechPack);
        }
        if (els.prevBtn) {
            els.prevBtn.addEventListener('click', () => stepTab(-1));
        }
        if (els.nextBtn) {
            els.nextBtn.addEventListener('click', () => {
                if (state.currentTab === state.totalTabs - 1) {
                    saveTechPack();
                } else {
                    stepTab(1);
                }
            });
        }
        if (els.saveBtn) {
            els.saveBtn.addEventListener('click', saveTechPack);
        }

        // ── ADDED: warn on browser refresh/close if the current step
        // has unsaved changes.
        window.addEventListener('beforeunload', (e) => {
            if (window.TechPackPersistence && window.TechPackPersistence.isCurrentStepDirty()) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    }

    /* ═══════════════════════════════════════════════════════
       INITIALIZATION
       ═══════════════════════════════════════════════════════ */

    function init() {
        cacheElements();
        bindEvents();

        window.TechPeck = {
            open: openTechPack,
    close: closeTechPack,
    switchTab: switchTab,
    stepTab: stepTab,
    save: saveTechPack,
    getState: () => ({ ...state }),
    getSelectedVariant: () => state.selectedVariant,
    getIntakeData: () => state.intakeData,
    // ── ADDED: expose read-only internals the persistence layer needs.
    STEP_MODULE_ORDER: STEP_MODULE_ORDER.slice(),
    _internal: { state, els },

    // ── ADDED: Edit/Continue restore API, used by
    // TechPackPersistence.loadExisting().
    applyIntake: applyIntake,           // rebuild header + garment images
    setStepData: setStepData,           // seed a step's saved payload
    clearStepData: clearStepData,
    setCompletedTabs: setCompletedTabs,  // keep "completed" ticks accurate

    // ── ADDED: shared modal portal + background scroll lock. step-4.js
    // and step-7.js call these so every tech pack modal behaves the
    // same: viewport-centred, background locked until it closes.
    openModalEl: openModalEl,
    closeModalEl: closeModalEl,

    // ── ADDED: Products tab "Edit" / "Continue" entry point for an
    // EXISTING tech pack product. Skips the intake form entirely,
    // opens straight to the builder screen, and hands off to
    // TechPackPersistence.loadExisting() to fetch progress, lock/
    // unlock tabs, and land on the right step.
    openForEdit: function (productId) {
        // Take over the whole panel like the "New product → scratch"
        // flow does — hide the products list + other creation screens
        // via the shared screen switcher. Without this the builder was
        // only *shown* while the products grid stayed visible, so the
        // editor rendered stacked below the products list.
        if (typeof window.showScreen === 'function') {
            window.showScreen('techpack-screen');
        } else if (els.techpackScreen) {
            els.techpackScreen.style.display = 'block';
        }
        // Keep the URL/history consistent with the builder flow so a
        // back-navigation returns to the products list cleanly.
        try {
            history.pushState({ tab: 'products', screen: 'scratch' }, '', '/dashboard/products/new/scratch');
        } catch (e) { /* no-op if history unavailable */ }

        // Drop anything cached from a previously opened product so one
        // product's steps can never bleed into another's.
        clearStepData();
        state.completedTabs.clear();
        state.currentTab = 0;

        showBuilderScreen();
        if (window.TechPackPersistence && typeof window.TechPackPersistence.loadExisting === 'function') {
            window.TechPackPersistence.loadExisting(productId);
        }
    }
        };

        window.cancelTechPackIntake = cancelTechPackIntake;
        window.submitTechPackIntake = submitTechPackIntake;
        window.stepTab = stepTab;
        window.saveTechPack = saveTechPack;
        window.cancelTechPack = cancelTechPack;
        window.handleCategoryChange = handleCategoryChange;

        console.log('[TechPeck] Initialized');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();