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
     * IMPORTANT: `key` here must exactly match a key in
     * MEASUREMENT_SETS inside step-2.js. techpeck.js stamps this
     * key onto the builder header (#tp-product-variant, as a data
     * attribute) so step-2.js can load the correct size chart
     * directly instead of guessing from the visible name/image —
     * see detectVariantKey() in step-2.js.
     *
     * Images are served from the public directory.
     * Update the extension (.png / .jpg / .webp) to match your actual files.
     *
     * NOTE: Several style images below are marked TODO — they
     * currently fall back to the "Regular" photo for that product
     * because no dedicated Oversized/Raglan photo exists yet.
     * Swap in the real files whenever they're ready; nothing else
     * needs to change.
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
                name: 'Oversized',
                frontImg: '/images/boxyfit-front-techpeck.png',
                backImg: '/images/boxyfit-back-techpeck.png'
            },
            {
                key: 'raglonfit',
                name: 'Raglan',
                frontImg: '/images/raglonfit-front-teckpeck.png',
                backImg: '/images/raglon-back-techpeck.png'
            }
        ],
        'Longsleeve shirt': [
            {
                key: 'longseleevefit',
                name: 'Regular',
                frontImg: '/images/longseleeves-front-techpeck.png',
                backImg: '/images/longseleeves-back-techpeck.png'
            },
            {
                key: 'longsleeve_oversized',
                name: 'Oversized',
                // TODO: swap in the real oversized long-sleeve photo once available
                frontImg: '/images/longsleeve-oversized-front.png',
                backImg: '/images/longsleeve-oversized-back.png'
            },
            {
                key: 'longsleeve_raglan',
                name: 'Raglan',
                // TODO: swap in the real raglan long-sleeve photo once available
                frontImg: '/images/longsleeve-raglan-front.png',
                backImg: '/images/longsleeve-raglan-back.png'
            }
        ],
        'Hoodie': [
            {
                key: 'hoodiefit',
                name: 'Hoodie',
                frontImg: '/images/hoodie-front-techpeck.jpeg',
                backImg: '/images/hoodie-back-techpeck.jpeg'
            }
        ],
        'Polo': [
            {
                key: 'polofit',
                name: 'Regular',
                frontImg: '/images/polo-front-techpeck.jpeg',
                backImg: '/images/polo-back-techpeck.jpeg'
            },
            {
                key: 'polo_oversized',
                name: 'Oversized',
                // TODO: swap in the real oversized polo photo once available
                frontImg: '/images/raglan-oversized-front.jpeg',
                backImg: '/images/raglan-oversized-back.jpeg'
            },
            {
                key: 'polo_raglan',
                name: 'Raglan',
                // TODO: swap in the real raglan polo photo once available
                frontImg: '/images/polo-raglan-front.jpeg',
                backImg: '/images/polo-raglan-back.jpeg'
            }
        ],
        'Zip hoodie': [
            {
                key: 'zipHoodie',
                name: 'Zip hoodie',
                frontImg: '/images/zipper-hoodie-front.jpeg',
                backImg: '/images/zipper-hoodie-back.jpeg'
            }
        ],
        'V Neck': [
            {
                key: 'vneck_regular',
                name: 'Regular',
                frontImg: '/images/vneck-front-techpeck.png',
                backImg: '/images/vneck-back-techpeck.png'
            },
            {
                key: 'vneck_oversized',
                name: 'Oversized',
                // TODO: swap in the real oversized v-neck photo once available
                frontImg: '/images/vneck-front-techpeckO.png',
                backImg: '/images/vneck-back-techpeck.png'
            },
            {
                key: 'vneck_raglan',
                name: 'Raglan',
                // TODO: swap in the real raglan v-neck photo once available
                frontImg: '/images/raglan-vneck-front.jpeg',
                backImg: '/images/raglan-vneck-back.jpeg'
            }
        ],
        'Tank top': [
            {
                key: 'tanktopfit',
                name: 'Regular',
                frontImg: '/images/tanktop-front-techpeck.jpeg',
                backImg: '/images/tanktop-back-techpeck.jpeg'
            }
        ],
        'Drop Shoulder': [
            {
                key: 'dropshoulderfit',
                name: 'Regular',
                frontImg: '/images/dropshoulder-front-techpeck.png',
                backImg: '/images/dropshoulder-back-techpeck.png'
            },
            {
                key: 'dropshoulder_oversized',
                name: 'Oversized',
                // TODO: swap in the real oversized drop-shoulder photo once available
                frontImg: '/images/dropshoulder-front-techpeck.png',
                backImg: '/images/dropshoulder-back-techpeck.png'
            },
            {
                key: 'dropshoulder_raglan',
                name: 'Raglan',
                // TODO: swap in the real raglan drop-shoulder photo once available
                frontImg: '/images/dropshoulderR-front-techpeck.png',
                backImg: '/images/dropshoulderR-back-techpeck.png'
            }
        ],
        'Sweatshirt': [
            {
                key: 'sweatshirt_regular',
                name: 'Regular',
                // TODO: swap in the real sweatshirt photos once available
                frontImg: '/images/Sweatshirt-front-techpeck.png',
                backImg: '/images/Sweatshirt-back-techpeck.png'
            },
            {
                key: 'sweatshirt_oversized',
                name: 'Oversized',
                frontImg: '/images/Sweatshirt-oversized-front.png',
                backImg: '/images/Sweatshirt-oversized-back.png'
            },
            {
                key: 'sweatshirt_raglan',
                name: 'Raglan',
                frontImg: '/images/SWraglonfit-front-teckpeck.png',
                backImg: '/images/SWraglon-back-techpeck.png'
            }
        ],
        'Sweat shorts': [
            {
                key: 'shortsfit',
                name: 'Shorts',
                frontImg: '/images/shorts-front-techpeck.jpeg',
                backImg: '/images/shorts-back-techpeck.jpeg'
            }
        ],
        'Sweat pants': [
            {
                key: 'sweatpantsfit',
                name: 'Sweatpants',
                frontImg: '/images/sweatpants-front-techpeck.png',
                backImg: '/images/sweatpants-back-techpeck.png'
            }
        ],
        'Joggers': [
            {
                key: 'joggersfit',
                name: 'joggers',
                frontImg: '/images/joggers-front-techpeck.jpeg',
                backImg: '/images/joggers-back-techpeck.jpeg'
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

        // Maps each tab position (left→right, matching the .tp-tab / .tp-panel
    // order in techpeck.blade.php) to the TPStepN module that owns it.
    // Construction is still "TPStep7" internally (see step-7.js header
    // comment) but visually sits 4th, right after Trims.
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

    /**
     * Push the currently selected product_type into Step 1 so its
     * Fabric / Composition / Placement dropdowns only show options
     * relevant to that product (e.g. no "Cuffs" for a plain tee).
     * Safe to call even if TPStep1 hasn't finished loading yet.
     */
    function syncStep1ProductType(productType) {
        if (window.TPStep1 && typeof window.TPStep1.setProductType === 'function') {
            window.TPStep1.setProductType(productType || null);
        }
    }

    /**
 * Push the currently selected product_type into Step 7 (Construction
 * annotation tool) so its annotation points and stitch catalog match
 * the chosen product (Topwear vs Bottomwear, hoodie vs tee, etc).
 * Safe to call even if TPStep7 hasn't finished loading yet.
 */
function syncStep7ProductType(productType) {
    if (window.TPStep7 && typeof window.TPStep7.setProductType === 'function') {
        window.TPStep7.setProductType(productType || null);
    }
}

    /**
     * Push the currently selected product_type into Step 3 (Trims)
     * so it only shows the accessory categories relevant to that
     * product — e.g. Tank top only shows Fabric Badge, Hoodie shows
     * the full zippers/buttons/rubber badge/fabric badge/shoulder
     * pad/eyelets/hooks/elastics/tipping set, and so on (see
     * PRODUCT_TRIM_CONFIG in step-3.js). Safe to call even if
     * TPStep3 hasn't finished loading yet.
     */
    function syncStep3ProductType(productType) {
        if (window.TPStep3 && typeof window.TPStep3.setProductType === 'function') {
            window.TPStep3.setProductType(productType || null);
        }
    }

    /**
     * Push the currently selected product_type into Step 4
     * (Embellishment) so it can pick the correct placement-guide
     * reference photo (top wear vs. bottom wear). Safe to call even
     * if TPStep4 hasn't finished loading yet.
     *
     * NOTE: this was previously missing — TPStep4.setProductType()
     * existed but nothing ever called it, so the Embellishment tab's
     * placement guide always fell back to the top-wear image
     * regardless of the selected product.
     */
    function syncStep4Product(productType, variant) {
    if (!window.TPStep4) return;

    const variantName = variant
        ? (variant.name || null)
        : null;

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


        // Let Step 1 know which product was picked so its Fabric /
        // Composition / Placement options only show what's relevant
        // to that product (e.g. Polo shows Cuffs, a plain tee doesn't).
        syncStep1ProductType(data.product_type);

        // Let Step 3 (Trims) know which product was picked so it only
        // shows the accessory categories relevant to that product
        // (e.g. Tank top shows only Fabric Badge, Hoodie shows the
        // full trim set, bottoms show zippers/rubber badge/eyelets/
        // tipping/elastics/hooks, etc).
        syncStep3ProductType(data.product_type);


        // Let Step 7 (Construction) know the product type + the front
        // photo so it can render the right annotation points and use
        // the actual garment photo as the pin background.
        syncStep7ProductType(data.product_type);
        if (window.TPStep7 && typeof window.TPStep7.setProductImage === 'function') {
            window.TPStep7.setProductImage(data.variant ? data.variant.frontImg : null);
        }

        // Let Step 4 (Embellishment) know the product type so its
        // placement guide shows the correct top-wear/bottom-wear
        // reference photo.
        syncStep4Product(data.product_type, data.variant);

        // Populate builder header
        populateBuilderHeader(data);

        // Switch to builder screen
        showBuilderScreen();
    }

    function cancelTechPackIntake() {
        // Reset form
        if (els.intakeForm) {
            els.intakeForm.reset();
        }
        state.selectedVariant = null;
        hideVariantSelector();

    // Return to "Upload vs Build" choice screen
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

        // Variant — store the raw variant key + product type as data
        // attributes too, so step modules (e.g. step-2.js) can match
        // the exact measurement set instead of guessing from text.
        if (els.productVariant && data.variant) {
            els.productVariant.textContent = data.variant.name || '—';
            els.productVariant.dataset.variantKey = data.variant.key || '';
            els.productVariant.dataset.productType = data.product_type || '';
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

        // Clear the stamped variant key / product type so a stale
        // value can't leak into the next product's Step 2.
        if (els.productVariant) {
            els.productVariant.dataset.variantKey = '';
            els.productVariant.dataset.productType = '';
        }

        // Clear Step 1's, Step 3's, Step 4's, and Step 7's product-
        // specific field config so they fall back to defaults until a
        // new product is selected.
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
        // Call step module init if available. Uses STEP_MODULE_ORDER
        // instead of "TPStep" + (index+1) because panel order and
        // TPStep numbering no longer match 1:1 (Construction is
        // TPStep7 but visually the 4th panel).
        const moduleName = STEP_MODULE_ORDER[index];
        const stepModule = moduleName ? window[moduleName] : null;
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

    /**
     * Cancel & Save are hidden while stepping through the builder
     * (see the CSS rule in techpeck.blade.php). Only Prev/Next are
     * shown — and on the final tab, Next turns into the Save action
     * so the user never loses access to saving.
     */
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
        // Gather all step data
        const payload = {
            intake: state.intakeData,
            steps: {}
        };

        // Mark all tabs as completed
        STEP_MODULE_ORDER.forEach((moduleName) => {
            const stepModule = window[moduleName];
            if (stepModule && typeof stepModule.getData === 'function') {
                payload.steps[moduleName] = stepModule.getData();
            }
        });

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

        console.log('[TechPeck] Saving tech pack:', payload);

        // TODO: Send to server via fetch/AJAX
        // fetch('/api/techpack/save', { method: 'POST', body: JSON.stringify(payload) })

        // Show success feedback. When triggered from the repurposed
        // Next button (last step), flash the Next button instead of
        // the now-hidden Save button.
        const feedbackBtn = (els.saveBtn && els.saveBtn.offsetParent !== null) ? els.saveBtn : els.nextBtn;
        if (feedbackBtn) {
            const originalText = feedbackBtn.textContent;
            feedbackBtn.textContent = '✓ Saved';
            feedbackBtn.disabled = true;
            setTimeout(() => {
                feedbackBtn.textContent = originalText;
                feedbackBtn.disabled = false;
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
    els.builderBackBtn.addEventListener('click', () => {
        // From builder, back goes to intake form (not all the way to choice)
        showIntakeScreen();
    });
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
            els.nextBtn.addEventListener('click', () => {
                // On the last step, Next doubles as Save (Cancel/Save
                // are hidden while stepping — see techpeck.blade.php CSS).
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
        // window.closeTechPack = closeTechPack;
        // window.switchTab = switchTab;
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