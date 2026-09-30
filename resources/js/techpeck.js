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
 *   - Step 1 (Fabric) Body/Main validation gate — see
 *     validateCurrentStepBeforeLeaving() below.
 *   - Product Type + Variant lock-after-save — see
 *     applyProductLockUI() below.
 */
/* ═══════════════════════════════════════════════════════
   PRODUCTS TAB REDIRECT
   ═══════════════════════════════════════════════════════ */

const PRODUCTS_TAB_URL = '/dashboard/tab/products'; // adjust to your real route if different

/**
 * Deliberately a FULL page load, not Turbo.visit().
 *
 * Turbo.visit() swaps the dashboard shell's <body> and re-executes its inline
 * scripts in the same JS realm — DOMContentLoaded never fires again, so the
 * saved tab was never restored, and the shell's top-level declarations blew up
 * on the second execution, leaving every dashboard tab unclickable. A real
 * navigation gives the shell a clean realm and its normal boot sequence.
 *
 * The flag marks this navigation as a decision the user has ALREADY made
 * (they saved, cancelled, or chose "Leave without saving"), so
 * handleBeforeUnload() below stands down instead of stacking the browser's
 * native "Reload site?" prompt on top of our own dialogue.
 */
function redirectToProductsTab() {
    window.__tpLeavingIntentionally = true;
    window.location.href = PRODUCTS_TAB_URL;
}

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
        isBuilderOpen: false,
        // Set by openForEdit() — the tech pack product currently being
        // edited. null for a brand-new build.
        editingProductId: null,
        // TASK: Product Type + Variant lock. Recomputed every time the
        // intake screen is shown (see applyProductLockUI()) from whether
        // the product already has a saved id — never set directly.
        productLocked: false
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

    /** Order quantity entered on the form step — Step 2's size
     *  distribution must add up to exactly this. */
    function syncStep2OrderQuantity(quantity) {
        // Step 1 also needs it: custom material unlocks at 500+ pieces.
        if (window.TPStep1 && typeof window.TPStep1.setOrderQuantity === 'function') {
            window.TPStep1.setOrderQuantity(quantity);
        }
        if (window.TPStep2 && typeof window.TPStep2.setOrderQuantity === 'function') {
            const qty = parseInt(quantity, 10);
            window.TPStep2.setOrderQuantity(isNaN(qty) ? 0 : qty);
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
        // TASK: Product Type is locked once the product has been saved —
        // this blocks the programmatic/user 'change' path from rebuilding
        // the variant grid off of a new type. (The select is also
        // `disabled` at that point, so a real user 'change' event
        // shouldn't even fire; this is defense-in-depth.)
        if (state.productLocked) return;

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
        // TASK: Product Variant is locked once the product has been
        // saved — this blocks selection even if a click somehow reaches
        // a card that CSS/pointer-events missed (defense-in-depth; the
        // cards also get `pointer-events: none` via applyProductLockUI()).
        if (state.productLocked) return;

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
       PRODUCT TYPE / VARIANT LOCK (TASK: ADDED)
       ───────────────────────────────────────────────────────
       Once a product has been saved at least once — either the first
       successful step-1 save mid-creation, or opening an existing
       product via Products → Edit/Continue — its Product Type and
       Product Variant become permanent. This section is the single
       place that decides "are we locked right now" and applies that
       decision to the DOM; everything else (handleTypeChange,
       selectVariant, submitTechPackIntake) just reads state.productLocked
       or calls applyProductLockUI().
       ═══════════════════════════════════════════════════════ */

    /** True once this product has a saved id (mid-creation Back
     *  navigation after the first step-1 save, or any Edit/Continue). */
    function isProductAlreadySaved() {
        return !!(window.TechPackPersistence
            && typeof window.TechPackPersistence.hasSavedProduct === 'function'
            && window.TechPackPersistence.hasSavedProduct());
    }

    /**
     * Re-evaluates the lock from current persistence state and applies
     * it to the DOM. Called every time the intake screen becomes
     * visible (showIntakeScreen()) and again after prefillIntakeForm()
     * rebuilds the variant grid for Edit/Continue — so it always
     * reflects reality, whether the user got here via Back or via
     * Products → Edit.
     *
     * Uses the real `disabled` attribute on the type <select> (genuine
     * a11y/interaction lock, and also means a disabled select is
     * correctly excluded from FormData — submitTechPackIntake() below
     * compensates for that). Variant cards aren't natively disableable
     * elements, so they get a `.tp-locked` class instead (CSS:
     * pointer-events:none + reduced opacity — see the Blade partial).
     */
    function applyProductLockUI() {
        state.productLocked = isProductAlreadySaved();

        if (els.typeSelect) {
            els.typeSelect.disabled = state.productLocked;
            els.typeSelect.title = state.productLocked
                ? 'Product type cannot be changed after the product has been saved.'
                : '';
        }

        if (els.variantGrid) {
            els.variantGrid.querySelectorAll('.tp-variant-card').forEach((card) => {
                card.classList.toggle('tp-locked', state.productLocked);
                card.setAttribute('aria-disabled', state.productLocked ? 'true' : 'false');
                card.setAttribute('tabindex', state.productLocked ? '-1' : '0');
                card.title = state.productLocked
                    ? 'Product variant cannot be changed after the product has been saved.'
                    : '';
            });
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

        // TASK: once the product has been saved, Product Type + Variant
        // are LOCKED — always resubmit the ORIGINAL saved values here,
        // regardless of what the (disabled) form controls currently
        // hold. A disabled <select> is excluded from FormData entirely,
        // so without this, data.product_type would come back undefined
        // on a locked resubmit; this both fixes that gap and guarantees
        // a bypassed/re-enabled control can never smuggle a change
        // through. Must run BEFORE state.intakeData is reassigned below,
        // since it reads the PREVIOUS intake snapshot as the source of
        // truth.
        if (state.productLocked && state.intakeData) {
            data.product_type = state.intakeData.product_type;
            data.variant = state.intakeData.variant;
            state.selectedVariant = state.intakeData.variant;
        }

        state.intakeData = data;

        // ── EDIT of an existing tech pack product ──
        // The form step is now the entry point for Edit (see
        // openForEdit), so this branch must NOT clear the restored step
        // data or reset the tracked product id. It only pushes the
        // (possibly changed) basics and hands back to the builder at the
        // step the user left off on.
        if (state.editingProductId) {
            if (window.TechPackPersistence && typeof window.TechPackPersistence.applyEditedIntake === 'function') {
                // Persist BEFORE the syncs below, which reset the step
                // modules — step 1's saved payload has to still be in
                // TPStep1 when it is re-posted.
                window.TechPackPersistence.applyEditedIntake(data);
            }

            applyIntake(data);

            const resumeTab = (window.TechPackPersistence && typeof window.TechPackPersistence.getResumeTabIndex === 'function')
                ? window.TechPackPersistence.getResumeTabIndex()
                : 0;
            // applyIntake() re-ran each module's setProductType(), which
            // resets them. Their saved payloads are still in the step
            // cache and are re-applied on tab entry, so align currentTab
            // first: switchTab()'s capture-on-leave would otherwise
            // snapshot the freshly-reset step 1 over its saved data.
            state.currentTab = resumeTab;
            showBuilderScreen(resumeTab);
            return;
        }

        // ── ADDED: fresh tech pack — clear any previously tracked
        // product id / dirty state from a prior session in this tab.
        clearStepData();
        if (window.TechPackPersistence) {
            window.TechPackPersistence.startNew(data);
        }

        syncStep1ProductType(data.product_type);
        syncStep3ProductType(data.product_type);
        syncStep7ProductType(data.product_type);
        syncStep2OrderQuantity(data.quantity);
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
        state.editingProductId = null;
        hideVariantSelector();

        // Cancel always lands back on the Products tab (existing
        // products screen + /dashboard/products URL — no new route).
        goToProductsList();
    }

    /**
     * The intake screen's ← arrow. Unchanged for a NEW build (back to
     * the "New product" choice screen); when editing an existing tech
     * pack there is no choice screen to go back to, so it behaves like
     * Cancel and returns to the Products tab.
     */
    function backFromIntake() {
        if (state.editingProductId) {
            cancelTechPackIntake();
            return;
        }
        if (els.intakeForm) {
            els.intakeForm.reset();
        }
        state.selectedVariant = null;
        hideVariantSelector();

        if (typeof window.backToChoice === 'function') {
            window.backToChoice();
        } else {
            goToProductsList();
        }
    }

    /**
     * Return to the Products tab through the products panel's own
     * screen switcher, so the URL/history stay consistent with the rest
     * of the dashboard. No new route is introduced.
     */
    function goToProductsList() {
        state.editingProductId = null;
        if (typeof window.closeNewProductScreen === 'function') {
            window.closeNewProductScreen();
            return;
        }
        if (typeof window.showScreen === 'function') {
            window.showScreen('products-main-screen');
            try {
                history.pushState({ tab: 'products' }, '', '/dashboard/products');
            } catch (e) { /* no-op if history unavailable */ }
            return;
        }
        redirectToProductsTab();
    }

    /**
     * Prefills the intake form from a saved intake snapshot so Edit
     * opens the same form the product was created with — populated, and
     * fully editable. Reuses the form's own change handlers so the
     * variant grid is built exactly as it is for a new build.
     */
    function prefillIntakeForm(data) {
        rehydrate('prefillIntakeForm');
        if (!data || typeof data !== 'object') return;

        if (els.nameInput) els.nameInput.value = data.name || '';
        if (els.quantityInput && data.quantity) els.quantityInput.value = data.quantity;
        if (els.descriptionInput) els.descriptionInput.value = data.description || '';
        if (els.genderSelect && data.gender) els.genderSelect.value = data.gender;
        if (els.collectionSelect && data.collection_id !== undefined && data.collection_id !== null) {
            els.collectionSelect.value = String(data.collection_id);
        }
        if (els.categorySelect && data.product_category) {
            els.categorySelect.value = data.product_category;
            handleCategoryChange();
        }

        if (els.typeSelect && data.product_type) {
            // resetBuilder() may have hidden/disabled the type options;
            // an edit must always be able to show the saved type. Note:
            // this temporarily clears `disabled` so handleTypeChange()
            // below can run and build the variant grid — applyProductLockUI()
            // at the end of this function re-locks it correctly.
            els.typeSelect.disabled = false;
            els.typeSelect.querySelectorAll('option').forEach((opt) => {
                opt.style.display = '';
            });
            els.typeSelect.value = data.product_type;
            handleTypeChange();

            const resolved = resolveVariant(data.product_type, data.variant);
            if (resolved) {
                const card = els.variantGrid
                    ? els.variantGrid.querySelector('.tp-variant-card[data-variant-key="' + resolved.key + '"]')
                    : null;
                if (card) {
                    selectVariant(resolved, card);
                } else {
                    state.selectedVariant = resolved;
                    if (els.variantInput) els.variantInput.value = resolved.key || '';
                }
            }
        }

        // TASK: (re)lock now that loadExisting() (called by the caller,
        // openForEdit(), before this function runs) has set the
        // persisted product id and the variant grid/selection above
        // reflect the saved values. This is what makes Test C hold:
        // Product Type + Variant render disabled/locked with their
        // saved values intact.
        applyProductLockUI();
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

    /* ═══════════════════════════════════════════════════════
       TURBO-AWARE REHYDRATION

       The sidebar tabs navigate with Turbo frames. When you leave the
       Products tab and come back, Turbo re-fetches and swaps the
       #products-panel frame's contents for brand-new DOM nodes. Nothing
       told this module that happened, so every reference cached in
       `els` still pointed at the old, now-detached nodes:

         - showBuilderScreen() toggled .style.display on a detached
           <div>, which changes nothing on screen. What you actually saw
           was whatever the fresh Blade markup declared by default —
           intake screen visible, builder screen display:none — i.e. the
           empty Pre Developed Fits form.
         - els.builderBackBtn's click listener lived on the old detached
           button, not the new one under the cursor, so Back did nothing.

       A full page refresh "fixed" it only because that is the one thing
       that re-runs DOMContentLoaded.

       Note this re-caches and re-binds; it deliberately does NOT re-run
       init(). `els` is mutated in place rather than reassigned, so the
       closures in window.TechPeck (and the `_internal.els` reference the
       persistence layer holds) stay valid and immediately see the fresh
       nodes.
       ═══════════════════════════════════════════════════════ */

    /**
     * True only when the nodes we hold are genuinely gone/replaced.
     * getElementById returns attached nodes only, so an identity
     * mismatch against what we cached means the node was swapped out.
     * A node Turbo morphed in place compares equal and is left alone —
     * which is the whole point: we never re-bind a still-live element.
     */
    function domIsStale() {
        const intake = document.getElementById('tp-intake-screen');
        const builder = document.getElementById('tp-builder-screen');

        // Neither present: the tech pack markup is not on this page at
        // all (a different sidebar tab). Nothing to rehydrate.
        if (!intake && !builder) return false;

        return intake !== els.intakeScreen || builder !== els.builderScreen;
    }

    function rehydrate(reason) {
        if (!domIsStale()) return false;
        cacheElements();
        bindEvents();
        console.log('[TechPeck] Re-bound after DOM swap (' + reason + ')');
        return true;
    }

    function showBuilderScreen(initialTab) {
        // Safety net: if the panel was swapped since we last looked,
        // re-point at the live nodes BEFORE touching their display.
        // This is what makes Continue work on the second visit without
        // a page refresh, whether or not a Turbo event fired.
        rehydrate('showBuilderScreen');

        if (els.intakeScreen) {
            els.intakeScreen.style.display = 'none';
        }
        if (els.builderScreen) {
            els.builderScreen.style.display = 'block';
        }
        state.isBuilderOpen = true;

        // Defaults to the first step for a new build; Edit passes the
        // step the user left off on so resume behaviour is unchanged.
        const startTab = (typeof initialTab === 'number' && initialTab >= 0 && initialTab < state.totalTabs)
            ? initialTab
            : 0;
        switchTab(startTab);
        updateProgress();
        updateStepperButtons();
    }

    function showIntakeScreen() {
        rehydrate('showIntakeScreen');

        if (els.builderScreen) {
            els.builderScreen.style.display = 'none';
        }
        if (els.intakeScreen) {
            els.intakeScreen.style.display = 'block';
        }
        state.isBuilderOpen = false;

        // TASK: re-evaluate the Product Type / Variant lock every time
        // the intake screen becomes visible — this is what makes Back
        // navigation from a later step (Test B) show the type/variant
        // as disabled with their saved values still selected. For
        // Edit/Continue this runs again (correctly) after
        // prefillIntakeForm() rebuilds the variant grid — see there.
        applyProductLockUI();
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
        rehydrate('openTechPack');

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
        state.editingProductId = null;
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
       STEP VALIDATION GATES
       ───────────────────────────────────────────────────────
       Runs BEFORE a tab switch is allowed to proceed (both via the
       Prev/Next stepper and via clicking a tab directly). Currently
       only Step 1 (Fabric, index 0) has a hard requirement: a
       Body/Main fabric row must be filled in before the user can move
       on to later steps. Going backward, or re-entering the same tab,
       is always allowed — this only gates forward movement OFF of the
       step that owns the requirement.

       Deliberately defensive: if TPStep1 or validateStep() isn't
       available for any reason, this fails OPEN (allows navigation)
       rather than silently trapping the user on Step 1 forever.
       ═══════════════════════════════════════════════════════ */

    function validateCurrentStepBeforeLeaving(fromIndex, toIndex) {
        if (fromIndex === 0 && toIndex > fromIndex) {
            const step1 = window.TPStep1;
            if (step1 && typeof step1.validateStep === 'function') {
                let result;
                try {
                    result = step1.validateStep();
                } catch (e) {
                    console.warn('[TechPeck] Step 1 validation threw, allowing navigation', e);
                    return true;
                }
                if (result && result.valid === false) {
                    if (typeof step1.showStepError === 'function') {
                        step1.showStepError(result.message || 'Please complete the Body/Main fabric row before continuing.');
                    } else {
                        alert(result.message || 'Please complete the Body/Main fabric row before continuing.');
                    }
                    return false;
                }
            }
        }
        return true;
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

        // ── ADDED: land at the top of the incoming step instead of
        // wherever the previous step happened to be scrolled to. Runs
        // AFTER notifyStepChange() on purpose — that call can re-render
        // the panel (init()/loadData()) and change its height, so
        // scrolling any earlier could leave us at the "top" of a
        // shorter panel that then grows underneath the viewport.
        scrollStepToTop();

        // ── ADDED: let the persistence layer snapshot this step's
        // data (for dirty-checking) and re-apply the lock UI.
        if (window.TechPackPersistence) {
            window.TechPackPersistence.onTabEntered(index);
        }

        // Re-assert the size-chart cap AFTER onTabEntered() has re-applied
        // the step's saved payload, so an edited order quantity always
        // wins over the quantity the step was last saved against.
        if (index === 1 && state.intakeData) {
            syncStep2OrderQuantity(state.intakeData.quantity);
        }
    }

    function stepTab(direction) {
        const newIndex = state.currentTab + direction;
        if (newIndex < 0 || newIndex >= state.totalTabs) return;

        // ── ADDED: block forward navigation off Step 1 until its
        // Body/Main requirement is satisfied. Backward moves (direction
        // < 0) are never blocked by this check.
        if (!validateCurrentStepBeforeLeaving(state.currentTab, newIndex)) return;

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
        syncStep2OrderQuantity(intake.quantity);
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
       SCROLL RESET
       ───────────────────────────────────────────────────────
       Without this, switching tabs kept whatever scroll position the
       user was at on the PREVIOUS panel, so a step that had been
       scrolled down opened already scrolled down. Tries the active
       panel first (that's the actual scroll container in most tech
       pack layouts), then a couple of likely fallbacks, then the
       window — so it works regardless of which element owns the
       scrollbar for a given panel/browser. Safe to call with any of
       these missing; each candidate just no-ops if it isn't present.
       ═══════════════════════════════════════════════════════ */

    /**
     * Resets scroll to 0 on the active panel AND every scrollable
     * ancestor above it, up to the document. We don't actually know
     * which element owns the scrollbar in this layout (could be a
     * dashboard wrapper, a Turbo frame, the panel itself, or plain
     * window scroll) — rather than guessing ids one at a time, walk the
     * whole chain and reset anything that can scroll. Elements that
     * aren't scrollable (scrollHeight === clientHeight) are harmless
     * no-ops when set to scrollTop = 0.
     */
    function resetScrollChain(startEl) {
        let el = startEl;
        while (el && el !== document.body && el !== document.documentElement) {
            if (el.scrollTop !== 0) {
                el.scrollTop = 0;
            }
            el = el.parentElement;
        }
        document.documentElement.scrollTop = 0;
        document.body.scrollTop = 0;
        window.scrollTo(0, 0);
    }

    function scrollStepToTop() {
        const panel = document.querySelector('.tp-panel.active')
            || document.getElementById('tp-builder-screen');

        resetScrollChain(panel);

        // notifyStepChange() may re-render the incoming step (init() /
        // loadData()) asynchronously or change layout height a frame
        // later, which can leave a stray scroll offset even after the
        // reset above. Re-run once after paint to catch that case.
        requestAnimationFrame(() => resetScrollChain(panel));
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
    // ── ADDED: the "✓ Save" button on the final tab is also the last
    // forward step off of Step 1 in a single-step build, so the same
    // Body/Main gate applies here. (It's a no-op unless currentTab is
    // still 0, e.g. a builder with only one tab configured.)
    if (!validateCurrentStepBeforeLeaving(state.currentTab, state.currentTab + 1)) return;

    const feedbackBtn = (els.saveBtn && els.saveBtn.offsetParent !== null) ? els.saveBtn : els.nextBtn;
    const originalText = feedbackBtn ? feedbackBtn.textContent : '';

    captureStepData(state.currentTab);

    const isLastStep = state.currentTab === state.totalTabs - 1;

    function settle(ok) {
        if (!feedbackBtn) return;
        feedbackBtn.disabled = false;
        feedbackBtn.textContent = ok ? '✓ Saved' : originalText;
        if (ok) setTimeout(() => { feedbackBtn.textContent = originalText; }, 2000);
    }

    const persistence = window.TechPackPersistence;

    if (!persistence || typeof persistence.saveStep !== 'function') {
        const payload = { intake: state.intakeData, steps: {} };
        STEP_MODULE_ORDER.forEach((moduleName, i) => {
            const data = readStepData(i);
            if (data !== undefined) payload.steps[moduleName] = data;
        });
        for (let i = 0; i < state.totalTabs; i++) state.completedTabs.add(i);
        els.tabButtons.forEach((btn, i) => {
            if (state.completedTabs.has(i)) btn.classList.add('completed');
        });
        console.log('[TechPeck] Saving tech pack (no persistence layer):', payload);
        settle(true);
        if (isLastStep) redirectToProductsTab();
        return;
    }

    if (feedbackBtn) {
        feedbackBtn.disabled = true;
        feedbackBtn.textContent = 'Saving…';
    }
    Promise.resolve(persistence.saveStep(state.currentTab))
        .then((ok) => {
            settle(!!ok);
            if (ok && isLastStep) {
                redirectToProductsTab();
            }
        })
        .catch((err) => {
            console.error('[TechPeck] Final save failed', err);
            settle(false);
        });
}

   async function cancelTechPack() {
    // TASK: only warn when this step genuinely has unsaved changes —
    // reuses the persistence layer's existing unsaved-changes modal
    // (Save and Continue / Leave without saving) instead of a blanket
    // confirm() that fired even on an already-saved step.
    if (window.TechPackPersistence && typeof window.TechPackPersistence.confirmLeave === 'function') {
        const ok = await window.TechPackPersistence.confirmLeave();
        if (!ok) return;
    }
    goToProductsList();
}

    /* ═══════════════════════════════════════════════════════
       EVENT BINDING
       ═══════════════════════════════════════════════════════ */

    /* ═══════════════════════════════════════════════════════
       EVENT HANDLERS (stable references)

       These are deliberately module-level NAMED functions rather than
       inline arrow functions. bindEvents() can now run more than once
       (see rehydrate()), and bindOnce() de-duplicates by handler
       identity — a fresh arrow function on every call would produce a
       new identity each time and stack up duplicate listeners.
       ═══════════════════════════════════════════════════════ */

    async function handleBuilderBack() {
        // Going back to the form step is also "leaving this step", so it
        // gets the same unsaved-changes guard as Cancel/Previous.
        if (window.TechPackPersistence && typeof window.TechPackPersistence.confirmLeave === 'function') {
            const ok = await window.TechPackPersistence.confirmLeave();
            if (!ok) return;
        }
        showIntakeScreen();
    }

    function handleCancelClick() {
        cancelTechPack();
    }

    function handlePrevClick() {
        stepTab(-1);
    }

    function handleNextClick() {
        if (state.currentTab === state.totalTabs - 1) {
            saveTechPack();
        } else {
            stepTab(1);
        }
    }

    function handleSaveClick() {
        saveTechPack();
    }

    /**
     * Delegated tab click. Bound to the #tp-tabs container instead of to
     * each .tp-tab button, so it keeps working if the tab strip is
     * re-rendered and there is only ever ONE listener to de-duplicate.
     *
     * Behaviour is unchanged from the old per-button listeners: locked
     * steps are a no-op, and unlocked ones still route through the
     * persistence layer so a dirty step gets confirmed first — and now
     * also through the Step 1 Body/Main validation gate.
     */
    function handleTabsClick(event) {
        if (!els.tabs) return;
        const target = event.target;
        const btn = target && target.closest ? target.closest('.tp-tab') : null;
        if (!btn || !els.tabs.contains(btn)) return;

        const i = Array.prototype.indexOf.call(els.tabs.querySelectorAll('.tp-tab'), btn);
        if (i < 0) return;

        if (window.TechPackPersistence && !window.TechPackPersistence.isTabUnlocked(i)) {
            return; // locked — no-op, same as a disabled button
        }

        // ── ADDED: block jumping forward past Step 1 directly via the
        // tab strip until its Body/Main requirement is satisfied.
        if (!validateCurrentStepBeforeLeaving(state.currentTab, i)) return;

        if (window.TechPackPersistence) {
            window.TechPackPersistence.handleStepChange(i > state.currentTab ? 1 : -1, i, () => switchTab(i));
        } else {
            switchTab(i);
        }
    }

    function handleBeforeUnload(e) {
        // We already asked (and the user already answered) — don't stack the
        // browser's native prompt on top of our own dialogue.
        if (window.__tpLeavingIntentionally) return;

        if (window.TechPackPersistence && window.TechPackPersistence.isCurrentStepDirty()) {
            e.preventDefault();
            e.returnValue = '';
        }
    }

    /* ═══════════════════════════════════════════════════════
       REFRESH GUARD

       A refresh while the builder is open used to be a real GET on
       /dashboard/products/new/scratch, which restored a BLANK Pre
       Developed Fits form and silently threw the step away.

       beforeunload cannot help here: browsers forbid custom UI and async
       work inside it, so the most it can produce is the native "Reload
       site?" box. The fix is to catch the refresh BEFORE it starts —
       F5 / Ctrl+R / Cmd+R are cancellable keydowns — and run the
       persistence layer's existing "Save and Continue / Leave without
       saving" dialogue instead, then leave for the Products tab.

       The route change is the other half of this: if the reload does get
       through (toolbar button, Ctrl+Shift+R, address bar), the server now
       lands the user on the Products tab rather than the blank form.
       ═══════════════════════════════════════════════════════ */

    let refreshPromptOpen = false;

    function techPackScreenIsVisible() {
        const screen = els.techpackScreen || document.getElementById('techpack-screen');
        if (!screen) return false;
        // offsetParent is null for a display:none subtree, which also covers
        // the case where an ancestor panel is the hidden one.
        return screen.offsetParent !== null || screen.getClientRects().length > 0;
    }

    function handleRefreshKey(e) {
        const isF5 = e.key === 'F5' || e.keyCode === 116;
        const isReloadCombo = (e.ctrlKey || e.metaKey) && (e.key === 'r' || e.key === 'R');
        if (!isF5 && !isReloadCombo) return;

        // Anywhere else on the dashboard a refresh is harmless — leave it be.
        if (!techPackScreenIsVisible()) return;

        e.preventDefault();
        e.stopPropagation();

        if (refreshPromptOpen) return;

        // Intake form: the typed-in values only become "step 1" on submit,
        // so there is no step to save yet and saveStep() would fail
        // validation. Just leave for the Products tab.
        if (!state.isBuilderOpen || !window.TechPackPersistence ||
            typeof window.TechPackPersistence.confirmLeave !== 'function') {
            redirectToProductsTab();
            return;
        }

        // confirmLeave() resolves true when it is safe to go: instantly if
        // this step is already saved, after a successful save on "Save and
        // Continue", or straight away on "Leave without saving". It resolves
        // false only when the save was rejected — then we stay put with the
        // validation errors on screen.
        refreshPromptOpen = true;
        Promise.resolve(window.TechPackPersistence.confirmLeave())
            .then((ok) => {
                refreshPromptOpen = false;
                if (ok) redirectToProductsTab();
            })
            .catch((err) => {
                refreshPromptOpen = false;
                console.error('[TechPeck] Refresh guard failed', err);
                redirectToProductsTab();
            });
    }

    /* ═══════════════════════════════════════════════════════
       BINDING
       ═══════════════════════════════════════════════════════ */

    let handlerSeq = 0;

    /**
     * addEventListener that cannot double-bind.
     *
     * Every element carries a Set of "eventType|handlerId" keys it has
     * already been bound with. A node Turbo has just swapped in is a
     * brand-new object with no Set, so it gets bound; a node Turbo
     * morphed IN PLACE still carries its Set, so it is skipped. That is
     * what makes bindEvents() safe to re-run without ever stacking up
     * duplicate listeners.
     */
    function bindOnce(el, type, handler) {
        if (!el || typeof handler !== 'function') return;
        if (!handler.__tpId) handler.__tpId = ++handlerSeq;
        const key = type + '|' + handler.__tpId;

        let bound = el.__tpBound;
        if (!bound) bound = el.__tpBound = new Set();
        if (bound.has(key)) return;

        bound.add(key);
        el.addEventListener(type, handler);
    }

    // window/document listeners are attached to objects that are NEVER
    // replaced by a Turbo swap, so they must be bound exactly once for
    // the lifetime of the page — bindOnce's per-element Set would work
    // too, but this reads more plainly.
    let globalEventsBound = false;

    function bindEvents() {
        bindOnce(els.categorySelect, 'change', handleCategoryChange);
        bindOnce(els.typeSelect, 'change', handleTypeChange);
        bindOnce(els.intakeForm, 'submit', submitTechPackIntake);
        bindOnce(els.intakeBackBtn, 'click', backFromIntake);
        bindOnce(els.intakeCancelBtn, 'click', cancelTechPackIntake);
        bindOnce(els.builderBackBtn, 'click', handleBuilderBack);
        bindOnce(els.tabs, 'click', handleTabsClick);
        bindOnce(els.cancelBtn, 'click', handleCancelClick);
        bindOnce(els.prevBtn, 'click', handlePrevClick);
        bindOnce(els.nextBtn, 'click', handleNextClick);
        bindOnce(els.saveBtn, 'click', handleSaveClick);

        if (!globalEventsBound) {
            globalEventsBound = true;
            // Warn on browser refresh/close if the current step has
            // unsaved changes.
            window.addEventListener('beforeunload', handleBeforeUnload);
            // Intercept F5 / Ctrl+R / Cmd+R while the tech pack screen is
            // open so we can show our own Save-and-Continue dialogue and
            // leave for the Products tab. Capture phase, so a step module
            // that stops keydown propagation cannot swallow it.
            document.addEventListener('keydown', handleRefreshKey, true);
        }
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
    // EXISTING tech pack product. Opens the intake/form step first,
    // prefilled from the saved data, and hands off to
    // TechPackPersistence.loadExisting() to fetch progress, lock/
    // unlock tabs and remember the step to resume on.
    openForEdit: async function (productId) {
        // The Products tab may have been re-rendered by Turbo since this
        // module last cached its elements. Re-point at the live nodes
        // FIRST — otherwise every screen toggle below (and the Back
        // button) operates on detached DOM and you land on the empty
        // intake form instead of your saved step.
        rehydrate('openForEdit');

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
        state.editingProductId = productId;

        // Edit now ALWAYS starts on the form step (prefilled), instead
        // of jumping straight to the last step worked on.
        showIntakeScreen();

        if (window.TechPackPersistence && typeof window.TechPackPersistence.loadExisting === 'function') {
            const ok = await window.TechPackPersistence.loadExisting(productId, { showBuilder: false });
            if (!ok) {
                goToProductsList();
                return;
            }
            // Server-side gate: a product whose quote has been requested
            // (or that moved further down the pipeline) is not editable,
            // so a hand-typed builder URL can't be used to bypass the
            // disabled button.
            if (typeof window.TechPackPersistence.isEditable === 'function'
                && !window.TechPackPersistence.isEditable()) {
                alert('This tech pack can no longer be edited — a quote has already been requested for it.');
                goToProductsList();
                return;
            }
            prefillIntakeForm(state.intakeData);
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

    // Re-bind whenever Turbo swaps DOM in. These listeners sit on
    // `document`, which is never replaced, so they are registered once
    // here rather than inside bindEvents(). rehydrate() no-ops unless the
    // nodes were genuinely replaced, so firing on all three of these is
    // cheap and covers frame navigations, full page visits and restores
    // from the Turbo cache alike.
    [
        'turbo:frame-load',
        'turbo:frame-render',
        'turbo:load',
        'turbo:render'
    ].forEach((evt) => {
        document.addEventListener(evt, () => rehydrate(evt));
    });
})();