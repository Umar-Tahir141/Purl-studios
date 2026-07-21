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

    /**
     * Product variant definitions.
     * Each product type maps to an array of variant objects.
     * Variants contain: key, name, frontImg, backImg
     *
     * Images are served from the public directory.
     * Update the extension (.png / .jpg / .webp) to match your actual files.
     */
    const PRODUCT_VARIANTS = {
        'T-Shirt': [
            {
                key: 'regularfit',
                name: 'Regular',
                frontImg: '/images/regularfit-front-techpeck.png',
                backImg: '/images/regularfit-back-techpeck.png'
            },
            {
                key: 'boxyfit',
                name: 'Boxy',
                frontImg: '/images/boxyfit-front-techpeck.png',
                backImg: '/images/boxyfit-back-techpeck.png'
            },
            {
                key: 'raglon',
                name: 'Raglon',
                frontImg: '/images/raglonfit-front-teckpeck.png',
                backImg: '/images/raglon-back-techpeck.png'
            }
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
            {
                key: 'polofit',
                name: 'Polo',
                frontImg: '/images/polo-front-techpeck.png',
                backImg: '/images/polo-back-techpeck.png'
            }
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
        'Tank top': [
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
        'Tube top': [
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
        'Track suit': [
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
       DOM REFERENCES
       ═══════════════════════════════════════════════════════ */

    let els = {};

    function cacheElements() {
        // Intake screen
        els.intakeScreen = document.getElementById('tp-intake-screen');
        els.intakeForm = document.getElementById('tp-intake-form');
        els.intakeBackBtn = document.getElementById('tp-intake-back-btn');
        els.intakeCancelBtn = document.getElementById('tp-intake-cancel-btn');
        els.intakeSaveBtn = document.getElementById('tp-intake-save-btn');

        // Form fields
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

        // Builder screen
        els.builderScreen = document.getElementById('tp-builder-screen');
        els.techpackScreen = document.getElementById('techpack-screen');
        els.builderBackBtn = document.getElementById('tp-builder-back-btn');

        // Product info display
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

        // Progress
        els.progressFill = document.getElementById('tp-progress-fill');
        els.progressPct = document.getElementById('tp-progress-pct');

        // Tabs
        els.tabs = document.getElementById('tp-tabs');
        els.tabButtons = els.tabs ? els.tabs.querySelectorAll('.tp-tab') : [];
        els.panels = document.querySelectorAll('.tp-panel');

        // Footer buttons
        els.cancelBtn = document.getElementById('tp-cancel-btn');
        els.prevBtn = document.getElementById('tp-prev-btn');
        els.nextBtn = document.getElementById('tp-next-btn');
        els.saveBtn = document.getElementById('tp-save-btn');
    }

    /* ═══════════════════════════════════════════════════════
       UTILITY FUNCTIONS
       ═══════════════════════════════════════════════════════ */

    function getImageUrl(path) {
        // Images are in public/ directory, served from root
        // If path already starts with /, use as-is
        return path;
    }

    /* ═══════════════════════════════════════════════════════
       CATEGORY / TYPE FILTERING
       ═══════════════════════════════════════════════════════ */

    function handleCategoryChange() {
        const category = els.categorySelect.value;
        const options = els.typeSelect.querySelectorAll('option');

        // Reset type select
        els.typeSelect.value = '';
        els.typeSelect.disabled = !category;

        // Show/hide options based on category
        options.forEach(opt => {
            if (!opt.value) return;
            const optCat = opt.getAttribute('data-cat');
            if (category && optCat === category) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        });

        // Hide variant selector when category changes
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

    /**
     * Render variant cards — shows ONLY front image + name
     * No description text, no back image, no "Front" label
     */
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

            // Only front image + name — clean like the user's reference image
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
        // Clear previous selection
        clearVariantSelection();

        // Mark this card as selected
        cardElement.classList.add('selected');

        // Store selection
        state.selectedVariant = variant;
        if (els.variantInput) {
            els.variantInput.value = variant.key;
        }

        // Hide error if visible
        if (els.variantError) {
            els.variantError.style.display = 'none';
        }
    }

    /* ═══════════════════════════════════════════════════════
       INTAKE FORM
       ═══════════════════════════════════════════════════════ */

    function submitTechPackIntake(event) {
        event.preventDefault();

        // Validate variant selection
        if (!state.selectedVariant) {
            if (els.variantError) {
                els.variantError.style.display = 'block';
            }
            // Scroll to variant selector
            if (els.variantSelector) {
                els.variantSelector.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        // Gather form data
        const formData = new FormData(els.intakeForm);
        const data = Object.fromEntries(formData.entries());

        // Add variant info
        data.variant = state.selectedVariant;

        state.intakeData = data;

        // Populate builder header
        populateBuilderHeader(data);

        // Switch to builder screen
        showBuilderScreen();
    }

    function cancelTechPackIntake() {
        // FULL RESET: clear all form fields
        if (els.intakeForm) {
            els.intakeForm.reset();
        }

        // Reset category select to empty
        if (els.categorySelect) {
            els.categorySelect.value = '';
        }

        // Reset type select to empty and disable it
        if (els.typeSelect) {
            els.typeSelect.value = '';
            els.typeSelect.disabled = true;

            // Hide all type options again (they were shown by category filter)
            const options = els.typeSelect.querySelectorAll('option');
            options.forEach(opt => {
                if (opt.value) {
                    opt.style.display = 'none';
                }
            });
        }

        // Clear variant state and hide selector
        state.selectedVariant = null;
        hideVariantSelector();

        // Clear any error messages
        if (els.variantError) {
            els.variantError.style.display = 'none';
        }

        // Close techpack screen (call parent function if exists)
        closeTechPack();
    }

    /* ═══════════════════════════════════════════════════════
       BUILDER HEADER POPULATION
       ═══════════════════════════════════════════════════════ */

    function populateBuilderHeader(data) {
        if (!data) return;

        // Product name
        if (els.productName) {
            els.productName.textContent = data.name || 'New Product';
        }

        // Description
        if (els.productDesc) {
            els.productDesc.textContent = data.description || 'Product description will appear here once details are added.';
        }

        // Category
        if (els.productCategory) {
            els.productCategory.textContent = data.product_category || '—';
        }

        // Type
        if (els.productType) {
            els.productType.textContent = data.product_type || '—';
        }

        // Variant
        if (els.productVariant && data.variant) {
            els.productVariant.textContent = data.variant.name || '—';
        }

        // Gender
        if (els.productGender) {
            els.productGender.textContent = data.gender || '—';
        }

        // Collection
        if (els.productCollection) {
            const collectionText = els.collectionSelect?.options[els.collectionSelect.selectedIndex]?.text;
            els.productCollection.textContent = collectionText && collectionText !== 'No collection'
                ? collectionText
                : 'No collection';
        }

        // Set front/back images from selected variant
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

        // Initialize first tab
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

        // Reset everything
        resetBuilder();

        // Call parent close function if it exists (for compatibility)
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

        // Reset form fields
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
        let index;

        if (typeof indexOrId === 'string') {
            index = state.tabIds.indexOf(indexOrId);
        } else {
            index = indexOrId;
        }

        if (index < 0 || index >= state.totalTabs) return;

        state.currentTab = index;

        // Update tab buttons
        els.tabButtons.forEach((btn, i) => {
            btn.classList.remove('active');
            if (i === index) {
                btn.classList.add('active');
            }
            // Mark previous tabs as completed
            if (state.completedTabs.has(i)) {
                btn.classList.add('completed');
            } else {
                btn.classList.remove('completed');
            }
        });

        // Update panels
        els.panels.forEach((panel, i) => {
            panel.classList.remove('active');
            if (i === index) {
                panel.classList.add('active');
            }
        });

        updateProgress();
        updateStepperButtons();

        // Notify step modules
        notifyStepChange(index);
    }

    function stepTab(direction) {
        const newIndex = state.currentTab + direction;
        if (newIndex >= 0 && newIndex < state.totalTabs) {
            // Mark current tab as completed when moving forward
            if (direction > 0) {
                state.completedTabs.add(state.currentTab);
            }
            switchTab(newIndex);
        }
    }

    function notifyStepChange(index) {
        // Call step module init if available
        const stepModule = window['TPStep' + (index + 1)];
        if (stepModule && typeof stepModule.init === 'function') {
            stepModule.init();
        }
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
        if (els.prevBtn) {
            els.prevBtn.disabled = state.currentTab === 0;
        }
        if (els.nextBtn) {
            els.nextBtn.disabled = state.currentTab === state.totalTabs - 1;
            els.nextBtn.textContent = state.currentTab === state.totalTabs - 1 ? 'Finish' : 'Next →';
        }
    }

    /* ═══════════════════════════════════════════════════════
       SAVE
       ═══════════════════════════════════════════════════════ */

    function saveTechPack() {
        // Mark all tabs as completed
        for (let i = 0; i < state.totalTabs; i++) {
            state.completedTabs.add(i);
        }

        // Update UI
        els.tabButtons.forEach((btn, i) => {
            if (state.completedTabs.has(i)) {
                btn.classList.add('completed');
            }
        });

        // Gather all step data
        const payload = {
            intake: state.intakeData,
            steps: {}
        };

        for (let i = 1; i <= 6; i++) {
            const stepModule = window['TPStep' + i];
            if (stepModule && typeof stepModule.getData === 'function') {
                payload.steps['step' + i] = stepModule.getData();
            }
        }

        console.log('[TechPeck] Saving tech pack:', payload);

        // TODO: Send to server via fetch/AJAX
        // fetch('/api/techpack/save', { method: 'POST', body: JSON.stringify(payload) })

        // Show success feedback
        if (els.saveBtn) {
            const originalText = els.saveBtn.textContent;
            els.saveBtn.textContent = '✓ Saved';
            els.saveBtn.disabled = true;
            setTimeout(() => {
                els.saveBtn.textContent = originalText;
                els.saveBtn.disabled = false;
            }, 2000);
        }
    }

    function cancelTechPack() {
        if (confirm('Are you sure you want to cancel? All unsaved changes will be lost.')) {
            closeTechPack();
        }
    }

    /* ═══════════════════════════════════════════════════════
       EVENT BINDING
       ═══════════════════════════════════════════════════════ */

    function bindEvents() {
        // Category change → filter types
        if (els.categorySelect) {
            els.categorySelect.addEventListener('change', handleCategoryChange);
        }

        // Type change → show variants
        if (els.typeSelect) {
            els.typeSelect.addEventListener('change', handleTypeChange);
        }

        // Intake form submit
        if (els.intakeForm) {
            els.intakeForm.addEventListener('submit', submitTechPackIntake);
        }

        // Intake back button
        if (els.intakeBackBtn) {
            els.intakeBackBtn.addEventListener('click', cancelTechPackIntake);
        }

        // Intake cancel button
        if (els.intakeCancelBtn) {
            els.intakeCancelBtn.addEventListener('click', cancelTechPackIntake);
        }

        // Builder back button
        if (els.builderBackBtn) {
            els.builderBackBtn.addEventListener('click', showIntakeScreen);
        }

        // Tab buttons
        els.tabButtons.forEach((btn, i) => {
            btn.addEventListener('click', () => switchTab(i));
        });

        // Footer buttons
        if (els.cancelBtn) {
            els.cancelBtn.addEventListener('click', cancelTechPack);
        }
        if (els.prevBtn) {
            els.prevBtn.addEventListener('click', () => stepTab(-1));
        }
        if (els.nextBtn) {
            els.nextBtn.addEventListener('click', () => stepTab(1));
        }
        if (els.saveBtn) {
            els.saveBtn.addEventListener('click', saveTechPack);
        }
    }

    /* ═══════════════════════════════════════════════════════
       INITIALIZATION
       ═══════════════════════════════════════════════════════ */

    function init() {
        cacheElements();
        bindEvents();

        // Expose functions globally for any inline fallback or parent JS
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

        // Also expose individual functions for backward compatibility
        window.cancelTechPackIntake = cancelTechPackIntake;
        window.submitTechPackIntake = submitTechPackIntake;
        window.closeTechPack = closeTechPack;
        window.switchTab = switchTab;
        window.stepTab = stepTab;
        window.saveTechPack = saveTechPack;
        window.cancelTechPack = cancelTechPack;
        window.handleCategoryChange = handleCategoryChange;

        console.log('[TechPeck] Initialized');
    }

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();