/**
 * resources/js/step-3.js
 * Tech Pack Builder — Step 3: Trims
 * Exposes window.TPStep3 with init(), reset(), setProductType(), getPayload().
 */

window.TPStep3 = (function () {

    const TRIM_CATEGORIES = [
        { key: 'zippers', label: 'Zippers', image: 'zippers', children: [
            { key: 'nylon', label: 'Nylon', image: 'zippers-nylon' },
            { key: 'pullers', label: 'Pullers', image: 'pullers' },
            { key: 'metal', label: 'Metal', image: 'zippers-metal' }
        ]},
        { key: 'buttons', label: 'Buttons', image: 'buttons', children: [
            { key: 'metal', label: 'Metal', image: 'buttons-metal' },
            { key: 'plastic', label: 'Plastic', image: 'buttons-plastic' },
            { key: 'snap', label: 'Snap-Buttons', image: 'buttons-snap' }
        ]},
        { key: 'hooks', label: 'Hooks', image: 'hooks', children: [
            { key: 'metal', label: 'Metal', image: 'hooks-metal' },
            { key: 'plastic', label: 'Plastic', image: 'hooks-plastic' }
        ]},
        { key: 'shoulder_pad', label: 'Shoulder Pad', image: 'shoulder-pad', children: [] },
        { key: 'elastics', label: 'Elastics', image: 'elastics', children: [] },
        { key: 'rubber_badge', label: 'Rubber Badge', image: 'rubber-badge', children: [] },
        { key: 'fabric_badge', label: 'Fabric Badge', image: 'fabric-badge', children: [] },
        { key: 'eyelets', label: 'Eyelets', image: 'eyelets', children: [] },
        { key: 'tipping', label: 'Tipping', image: 'tipping', children: [
            { key: 'rubber', label: 'Rubber', image: 'tipping-rubber' },
            { key: 'metal', label: 'Metal', image: 'tipping-metal' }
        ]},
        // NEW — Draw Cords. Visibility is scoped via CATEGORIES_HOODIE /
        // PRODUCT_TRIM_CONFIG below (Hoodie + Zip hoodie only) — this
        // master list entry alone does not make it visible everywhere.
        { key: 'draw_cords', label: 'Draw Cords', image: 'draw-cords', children: [
            { key: 'flat_braided', label: 'Flat Braided Cord', image: 'draw-cords-flat-braided' },
            { key: 'round_cotton', label: 'Round Cotton Cord', image: 'draw-cords-round-cotton' },
            { key: 'elastic_bungee', label: 'Elastic Bungee Cord', image: 'draw-cords-elastic-bungee' }
        ]}
    ];

    // ── Per-product accessory config ────────────────────────
    //
    // Each product type only shows the trim categories relevant to
    // it (e.g. Tank top only shows Fabric Badge). Lists reference
    // TRIM_CATEGORIES keys above by name.
    //
    // HOW TO ADD/ADJUST A PRODUCT:
    //   1. Reuse one of the CATEGORIES_* arrays below, or define a
    //      new one listing the TRIM_CATEGORIES keys that product
    //      should show.
    //   2. Add/update an entry in PRODUCT_TRIM_CONFIG whose key
    //      EXACTLY matches the <option value="..."> used for that
    //      product in #tpf-type (techpeck.blade.php).
    //   3. Nothing else needs to change — this step automatically
    //      picks it up as soon as techpeck.js calls
    //      TPStep3.setProductType('Your Product Type').
    //
    // Any product_type NOT listed here shows every category (the
    // original, unfiltered behavior), so nothing breaks for a
    // product that hasn't been configured yet.

    const CATEGORIES_SHIRTS = ['buttons', 'shoulder_pad', 'fabric_badge', 'rubber_badge'];

    const CATEGORIES_POLO = ['zippers', 'buttons', 'rubber_badge', 'fabric_badge', 'shoulder_pad', 'hooks'];

    // NEW — 'draw_cords' added here only. This array is used by both
    // 'Hoodie' and 'Zip hoodie' in PRODUCT_TRIM_CONFIG below, so Draw
    // Cords will only ever appear for those two product types, via the
    // exact same existing filtering mechanism (getActiveCategories()).
    const CATEGORIES_HOODIE = ['zippers', 'buttons', 'rubber_badge', 'fabric_badge', 'shoulder_pad', 'eyelets', 'hooks', 'elastics', 'tipping', 'draw_cords'];

    const CATEGORIES_TANKTOP = ['fabric_badge'];

    const CATEGORIES_BOTTOMS = ['zippers', 'rubber_badge', 'eyelets', 'tipping', 'elastics', 'hooks', 'draw_cords'];

    const PRODUCT_TRIM_CONFIG = {
        'T-Shirt': CATEGORIES_SHIRTS,          // Crew Neck Tee
        'V Neck': CATEGORIES_SHIRTS,
        'Drop Shoulder': CATEGORIES_SHIRTS,
        'Longsleeve shirt': CATEGORIES_SHIRTS,
        'Sweatshirt': CATEGORIES_SHIRTS,       // "Sweat shirt"
        'Polo': CATEGORIES_POLO,
        'Hoodie': CATEGORIES_HOODIE,
        'Zip hoodie': CATEGORIES_HOODIE,       // shares the same set as Hoodie
        'Tank top': CATEGORIES_TANKTOP,
        'Sweat shorts': CATEGORIES_BOTTOMS,
        'Sweat pants': CATEGORIES_BOTTOMS,
        'Joggers': CATEGORIES_BOTTOMS,

        // Add more product types here as their data is provided.
    };

    /** Returns the TRIM_CATEGORIES entries relevant to the currently
     *  selected product, or every category if that product hasn't
     *  been configured yet. */
    function getActiveCategories() {
        var allowedKeys = PRODUCT_TRIM_CONFIG[currentProductType];
        if (!allowedKeys) return TRIM_CATEGORIES; // fallback: show everything
        return TRIM_CATEGORIES.filter(function (cat) {
            return allowedKeys.indexOf(cat.key) !== -1;
        });
    }

    const TRIM_IMAGES = {
        'zippers': 'zipper-metal',
        'zippers-nylon': 'zipper-nylon',
        'pullers': 'pullers',
        'zippers-metal': 'zipper-metal',
        'buttons': 'span-btn',
        'buttons-metal': 'metal-btn',
        'buttons-plastic': 'plastic-btn',
        'buttons-snap': 'snap-btn2',
        'hooks': 'metal-hooks',
        'hooks-metal': 'metal-hooks',
        'hooks-plastic': 'plastic-hooks',
        'shoulder-pad': 'shoulder-pad',
        'elastics': 'elastics',
        'rubber-badge': 'rubber-badge',
        'fabric-badge': 'fabric-badge',
        'eyelets': 'eyelets',
        'tipping': 'metal-tipping',
        'tipping-rubber': 'plastic-tipping',
        'tipping-metal': 'metal-tipping',
        // NEW — Draw Cords images. imageSrc() builds the final URL as
        // IMAGE_BASE + filename + IMAGE_EXT, i.e. '/images/' + filename + '.jpeg',
        // so these filenames resolve to exactly the paths requested:
        //   /images/flat-braided-cord.jpeg
        //   /images/round-cotton-cord.jpeg
        //   /images/elastic-bungee-cord.jpeg
        // The category header tile reuses the first option's image since
        // no separate "group" icon was provided.
        'draw-cords': 'flat-braided-cord',
        'draw-cords-flat-braided': 'flat-braided-cord',
        'draw-cords-round-cotton': 'round-cotton-cord',
        'draw-cords-elastic-bungee': 'elastic-bungee-cord'
    };

    var IMAGE_BASE = '/images/';
    var IMAGE_EXT = '.jpeg';
    var DUMMY_IMAGE = '/images/dummy-image.png';

    function imageSrc(imageKey) {
        var filename = TRIM_IMAGES[imageKey];
        return filename ? (IMAGE_BASE + filename + IMAGE_EXT) : DUMMY_IMAGE;
    }

    var expanded = new Set();
    var selections = {};
    var uploads = {};
    var currentProductType = null; // set via TPStep3.setProductType()

    // Tracks whether selections/uploads/expanded have been initialized
    // for the current tech pack session. techpeck.js calls init() on
    // EVERY tab switch (see notifyStepChange in techpeck.js), so init()
    // must NOT wipe state on repeat calls — only reset()/setProductType()
    // (an intentional "start over" action) should clear it.
    var initialized = false;

    function init() {
        if (!initialized) {
            expanded = new Set();
            selections = {};
            uploads = {};
            initialized = true;
        }
        render();
    }

    /** Call whenever a fresh tech pack is opened so Step 3 starts clean.
     *  Optionally pass the product_type to also refresh which trim
     *  categories are shown. */
    function reset(productType) {
        if (typeof productType !== 'undefined') {
            currentProductType = productType || null;
        }
        expanded = new Set();
        selections = {};
        uploads = {};
        initialized = true;
        render();
    }

    /**
     * Called by techpeck.js right after the intake form is submitted
     * (with data.product_type), so Step 3 only shows the accessory
     * categories relevant to that product (e.g. Tank top only shows
     * Fabric Badge). This clears any selections already made, since
     * they may no longer be valid for the newly selected product.
     */
    function setProductType(productType) {
        reset(productType);
    }

    function getPayload() {
        var selectedTrims = Object.keys(selections).map(function (k) {
            var row = selections[k];
            return {
                category: row.category,
                categoryLabel: row.categoryLabel,
                option: row.option,
                optionLabel: row.optionLabel
            };
        });

        var referenceUploads = Object.keys(uploads).map(function (catKey) {
            var u = uploads[catKey];
            return {
                category: catKey,
                uploadedImage: u.image,
                uploadedFileName: u.fileName
            };
        });

        return {
            selectedTrims: selectedTrims,
            referenceUploads: referenceUploads
        };
    }

    /**
     * Restores this step from previously-saved data when the user comes
     * back to an unfinished/existing product (Edit / Continue).
     *
     * Called by techpack-persistence.js as TPStep3.loadData(savedData),
     * where savedData is EXACTLY what getPayload() produced:
     *   {
     *     selectedTrims:    [{ category, categoryLabel, option, optionLabel }],
     *     referenceUploads: [{ category, uploadedImage, uploadedFileName }]
     *   }
     *
     * Notes:
     *  - Purely additive: it only repopulates the same `selections` /
     *    `uploads` / `expanded` state the UI already reads, then calls the
     *    existing render(), so no markup or behaviour changes.
     *  - Fully defensive: null / undefined / {} / a JSON string / partial or
     *    missing fields never throw.
     *  - Idempotent: state is rebuilt from scratch on every call.
     *  - Safe to call before init(): it flips `initialized` so the init()
     *    that runs on the next tab switch does not wipe what was restored.
     */
    function loadData(payload) {
        var data = payload;

        // The saved step may come back as a JSON string rather than an object.
        if (typeof data === 'string') {
            try { data = JSON.parse(data); } catch (e) { data = null; }
        }
        if (!data || typeof data !== 'object') data = {};

        // Accept a normal array, or an object map of rows (as PHP/JSON
        // sometimes produces for a non-sequential array).
        function rowsOf(value) {
            if (Array.isArray(value)) return value;
            if (value && typeof value === 'object') {
                return Object.keys(value).map(function (k) { return value[k]; });
            }
            return [];
        }

        function findCat(catKey) {
            for (var i = 0; i < TRIM_CATEGORIES.length; i++) {
                if (TRIM_CATEGORIES[i].key === catKey) return TRIM_CATEGORIES[i];
            }
            return null;
        }

        function findChild(cat, childKey) {
            var children = (cat && cat.children) || [];
            for (var i = 0; i < children.length; i++) {
                if (children[i].key === childKey) return children[i];
            }
            return null;
        }

        var nextSelections = {};
        var nextUploads = {};
        var nextExpanded = new Set();

        rowsOf(data.selectedTrims).forEach(function (row) {
            if (!row || typeof row !== 'object') return;

            var catKey = (row.category === null || typeof row.category === 'undefined')
                ? '' : String(row.category);
            if (!catKey) return;

            // getPayload() stores `option` as the child key, or null for a
            // category with no children — mirror that back into the option
            // key format renderOption()/selections use.
            var childKey = (row.option === null || typeof row.option === 'undefined' || String(row.option) === '')
                ? null : String(row.option);

            var cat = findCat(catKey);
            var child = childKey ? findChild(cat, childKey) : null;
            var optionKey = childKey ? (catKey + '.' + childKey) : catKey;

            nextSelections[optionKey] = {
                category: catKey,
                categoryLabel: (row.categoryLabel === null || typeof row.categoryLabel === 'undefined')
                    ? (cat ? cat.label : catKey)
                    : row.categoryLabel,
                option: childKey,
                optionLabel: (row.optionLabel === null || typeof row.optionLabel === 'undefined')
                    ? (child ? child.label : null)
                    : row.optionLabel
            };

            // Open the category so the restored selection is actually visible.
            nextExpanded.add(catKey);
        });

        rowsOf(data.referenceUploads).forEach(function (row) {
            if (!row || typeof row !== 'object') return;

            var catKey = (row.category === null || typeof row.category === 'undefined')
                ? '' : String(row.category);
            if (!catKey) return;

            var image = row.uploadedImage;
            var fileName = row.uploadedFileName;

            // Nothing to show for a completely empty row.
            if (!image && !fileName) return;

            nextUploads[catKey] = {
                image: image || DUMMY_IMAGE,
                fileName: fileName || ''
            };
            nextExpanded.add(catKey);
        });

        selections = nextSelections;
        uploads = nextUploads;
        expanded = nextExpanded;
        initialized = true;

        render();
    }

    function render() {
        var container = document.getElementById('tp-step3-content');
        if (!container) return;

        var categories = getActiveCategories();

        var html = '<div class="tp-trims">';
        for (var i = 0; i < categories.length; i++) {
            html += renderCategory(categories[i]);
        }
        html += '</div>';

        container.innerHTML = html;
        bindEvents(container);
    }

    function renderCategory(cat) {
        var isOpen = expanded.has(cat.key);
        var hasChildren = cat.children.length > 0;
        var selectedCount = countSelectedInCategory(cat.key);

        var optionsHtml = '';
        if (hasChildren) {
            for (var i = 0; i < cat.children.length; i++) {
                optionsHtml += renderOption(cat, cat.children[i]);
            }
        } else {
            optionsHtml += renderOption(cat, null);
        }

        var countHtml = selectedCount > 0
            ? '<span class="tp-trim-count">' + selectedCount + '</span>'
            : '';

        return (
            '<div class="tp-trim-cat ' + (isOpen ? 'is-open' : '') + '" data-cat="' + cat.key + '">' +
                '<button type="button" class="tp-trim-cat-head" data-toggle-cat="' + cat.key + '">' +
                    imageTileHTML(cat.image, 'sm', cat.label) +
                    '<span class="tp-trim-cat-label">' + cat.label + '</span>' +
                    countHtml +
                    '<svg class="tp-trim-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
                        '<path d="M6 9l6 6 6-6"></path>' +
                    '</svg>' +
                '</button>' +
                '<div class="tp-trim-cat-body" ' + (isOpen ? '' : 'hidden') + '>' +
                    '<div class="tp-trim-options-left">' + optionsHtml + '</div>' +
                    '<div class="tp-trim-upload-right">' + renderUploadTile(cat) + '</div>' +
                '</div>' +
            '</div>'
        );
    }

    function renderOption(cat, child) {
        var optionKey = child ? (cat.key + '.' + child.key) : cat.key;
        var label = child ? child.label : cat.label;
        var image = child ? child.image : cat.image;
        var isChecked = !!selections[optionKey];
        var childKey = child ? child.key : '';
        var childLabel = child ? child.label : '';

        return (
            '<label class="tp-trim-option ' + (isChecked ? 'is-checked' : '') + '" data-option="' + optionKey + '">' +
                '<input type="checkbox" data-select-option="' + optionKey + '" ' +
                    'data-cat-key="' + cat.key + '" data-cat-label="' + cat.label + '" ' +
                    'data-child-key="' + childKey + '" data-child-label="' + childLabel + '" ' +
                    (isChecked ? 'checked' : '') + ' />' +
                imageTileHTML(image, 'lg', label) +
                '<span class="tp-trim-option-label">' + label + '</span>' +
            '</label>'
        );
    }

    function imageTileHTML(imageKey, size, label) {
        return (
            '<span class="tp-trim-img tp-trim-img-' + size + '" data-image-key="' + imageKey + '">' +
                '<img src="' + imageSrc(imageKey) + '" alt="' + label + '" loading="lazy" ' +
                    'onerror="this.onerror=null;this.src=\'' + DUMMY_IMAGE + '\';" />' +
            '</span>'
        );
    }

    function renderUploadTile(cat) {
        var inputId = 'tp-upload-' + cat.key;
        var upload = uploads[cat.key];

        var inputHtml = '<input type="file" accept="image/*" id="' + inputId + '" class="tp-trim-upload-input" data-upload-option="' + cat.key + '" hidden />';

        if (upload) {
            return (
                '<div class="tp-trim-upload-tile has-file" data-upload-tile="' + cat.key + '">' +
                    inputHtml +
                    '<button type="button" class="tp-trim-upload-remove" data-remove-upload="' + cat.key + '" title="Remove">&times;</button>' +
                    '<label for="' + inputId + '" class="tp-trim-img tp-trim-img-lg tp-trim-upload-preview-img">' +
                        '<img src="' + upload.image + '" alt="' + upload.fileName + '" />' +
                    '</label>' +
                    '<span class="tp-trim-option-label tp-trim-upload-filename" title="' + upload.fileName + '">' +
                        upload.fileName +
                    '</span>' +
                '</div>'
            );
        }

        return (
            '<div class="tp-trim-upload-tile" data-upload-tile="' + cat.key + '">' +
                inputHtml +
                '<label for="' + inputId + '" class="tp-trim-img tp-trim-img-lg tp-trim-upload-dashed">' +
                    '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
                        '<path d="M12 16V4M12 4l-4 4M12 4l4 4"></path>' +
                        '<path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>' +
                    '</svg>' +
                '</label>' +
                '<label for="' + inputId + '" class="tp-trim-option-label tp-trim-upload-cta">Upload your own</label>' +
            '</div>'
        );
    }

    function bindEvents(container) {
        var toggleButtons = container.querySelectorAll('[data-toggle-cat]');
        toggleButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var key = btn.getAttribute('data-toggle-cat');
                if (expanded.has(key)) {
                    expanded.delete(key);
                } else {
                    expanded.add(key);
                }
                render();
            });
        });

        var selectInputs = container.querySelectorAll('[data-select-option]');
        selectInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                var optionKey = input.getAttribute('data-select-option');
                var catKey = input.getAttribute('data-cat-key');

                if (input.checked) {
                    Object.keys(selections).forEach(function (key) {
                        if (key === catKey || key.indexOf(catKey + '.') === 0) {
                            delete selections[key];
                        }
                    });

                    selections[optionKey] = {
                        category: catKey,
                        categoryLabel: input.getAttribute('data-cat-label'),
                        option: input.getAttribute('data-child-key') || null,
                        optionLabel: input.getAttribute('data-child-label') || null
                    };
                } else {
                    delete selections[optionKey];
                }
                render();
            });
        });

        var uploadInputs = container.querySelectorAll('[data-upload-option]');
        uploadInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                var catKey = input.getAttribute('data-upload-option');
                var file = input.files && input.files[0];
                if (!file) return;

                var reader = new FileReader();
                reader.onload = function (e) {
                    uploads[catKey] = {
                        image: e.target.result,
                        fileName: file.name
                    };
                    render();
                };
                reader.readAsDataURL(file);
            });
        });

        var removeButtons = container.querySelectorAll('[data-remove-upload]');
        removeButtons.forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var catKey = btn.getAttribute('data-remove-upload');
                delete uploads[catKey];
                render();
            });
        });
    }

    function countSelectedInCategory(catKey) {
        return Object.keys(selections).filter(function (k) {
            return k === catKey || k.indexOf(catKey + '.') === 0;
        }).length;
    }

    document.addEventListener('DOMContentLoaded', init);

    return {
        init: init,
        reset: reset,
        setProductType: setProductType,
        getPayload: getPayload,
        loadData: loadData
    };
})();