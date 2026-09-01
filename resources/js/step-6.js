/**
 * resources/js/step-6.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Step 6: Packaging & Finishing (final step)
 *
 * Exposes window.TPStep6 with the same contract as every other step
 * module (see step-5.js / step-7.js):
 *   - init()    → called by techpeck.js when this tab becomes active
 *   - reset()   → wipe selections when a new tech pack is opened
 *   - getData() → what saveTechPack() in techpeck.js reads on save
 *
 * Markup lives in: resources/views/techpeck-partials/step-6.blade.php
 * (mount point + CSS only — all HTML generated here, same pattern
 * as step-5.js).
 *
 * DATA SOURCE NOTE: every image path below was mapped 1:1 from the
 * exact filenames provided (screenshot of /images/ directory
 * listing). Filenames are used verbatim — including the two
 * pre-existing typos in your asset names ("ploybag", "cronerprotection")
 * and the literal double-dot in "tissuepaper..extra.jpg" — nothing
 * was renamed or normalized. Two items could not be resolved
 * confidently from the reference and are called out inline below.
 *
 * UPLOAD PREVIEW NOTE: when a user uploads their own file for a
 * card, the card's image is replaced with a live preview of that
 * upload (via a blob object URL) for image file types. Non-image
 * uploads (.pdf, .ai, .eps) can't be rendered as <img>, so those
 * cards keep showing the catalog image, with the filename chip
 * confirming the upload underneath.
 * ─────────────────────────────────────────────────────────
 */

window.TPStep6 = (function () {

    /* ═══════════════════════════════════════════════════════
       PACKAGING SECTIONS — the 6 sections from the reference image,
       exact section names preserved. Centralized so new items/
       sections can be added here without touching render logic.
       ═══════════════════════════════════════════════════════ */

    const PACKAGING_SECTIONS = [
        {
            key: 'individual_garment_packing',
            title: 'Individual Garments Packing',
            items: [
                { key: 'polybag_plastic_bag',    name: 'Polybag / Plastic Bag',        img: '/images/polybag-plasticbag.jpg' },
                { key: 'recycled_polybag',       name: 'Recycled Polybag',             img: '/images/recycled-polybag.jpg' },
                { key: 'biodegradable_polybag',  name: 'Biodegradable Polybag',        img: '/images/biodegradeable-ploybag.jpg' },
                { key: 'self_adhesive_polybag',  name: 'Self-Adhesive Polybag',        img: '/images/selfadhesive-polybag.jpg' },
                { key: 'ziplock_polybag',        name: 'Zip-Lock Polybag',             img: '/images/ziplock-polybag.jpg' },
                { key: 'tissue_paper',           name: 'Tissue Paper',                 img: '/images/tissuepaper.jpg' },
                { key: 'butter_paper',           name: 'Butter Paper',                 img: '/images/butterpaper.jpg' },
                { key: 'silica_gel',             name: 'Silica Gel / Moisture Absorber', img: '/images/silica-gel.jpg' },
                { key: 'size_sticker',           name: 'Size Sticker',                 img: '/images/size-sticker.jpg' },
                { key: 'barcode_sticker',        name: 'Barcode Sticker',              img: '/images/barcode-sticker.jpg' },
                { key: 'price_sticker',          name: 'Price Sticker',                img: '/images/price-sticker.jpg' },
                { key: 'warning_care_sticker',   name: 'Warning / Care Sticker',       img: '/images/care-sticker.jpg' },
            ]
        },
        {
            key: 'garment_presentation_accessories',
            title: 'Garment Presentation Accessories',
            items: [
                { key: 'hangtag',                name: 'Hangtag',        img: '/images/hangtag.jpg' },
                { key: 'brand_tag',              name: 'Brand Tag',      img: '/images/brand-tag.jpg' },
                { key: 'size_tag',               name: 'Size Tag',       img: '/images/size-tag.jpg' },
                { key: 'price_tag',              name: 'Price Tag',      img: '/images/price-tag.jpg' },
                { key: 'barcode_tag',            name: 'Barcode Tag',    img: '/images/barcode-tag.jpg' },
                { key: 'swing_tag_string',       name: 'Swing Tag String', img: '/images/swing-tagstring.jpg' },
                { key: 'tag_pin',                name: 'Tag Pin',        img: '/images/tag-pin.jpg' },
                { key: 'ribbon',                 name: 'Ribbon',         img: '/images/ribbon.jpg' },
                // AMBIGUOUS — "Tissue Paper" appears a 2nd time here in the
                // reference image; only one other tissue-paper-family file
                // exists besides the one used in section 1, so it's used here.
                { key: 'tissue_paper_presentation', name: 'Tissue Paper', img: '/images/tissuepaper..extra.jpg' },
                { key: 'sticker_seal',           name: 'Sticker Seal',   img: '/images/sticker-seal.jpg' },
            ]
        },
        {
            key: 'folding_shape_protection',
            title: 'Folding & Shape Protection',
            items: [
                { key: 'collar_support',         name: 'Collar Support',              img: '/images/collar-support.jpg' },
                { key: 'collar_band',            name: 'Collar Band',                 img: '/images/collar-band.jpg' },
                { key: 'collar_insert',          name: 'Collar Insert',               img: '/images/collar-insert.jpg' },
                { key: 'plastic_collar_stays',   name: 'Plastic Collar Stays',        img: '/images/plastic-collar.jpg' },
                { key: 'paper_board',            name: 'Paper Board / Folding Board', img: '/images/paper-board.jpg' },
                { key: 'cardboard_insert',       name: 'Cardboard Insert',            img: '/images/cardboard-insert.jpg' },
                { key: 'tissue_paper_filler',    name: 'Tissue / Paper Filler',       img: '/images/tissuepaper-filler.jpg' },
                { key: 'foam_protection',        name: 'Foam Protection',             img: '/images/foam-protection.jpg' },
            ]
        },
        {
            key: 'carton_packing',
            title: 'Carton Packing',
            items: [
                { key: 'export_carton',          name: 'Export Carton',            img: '/images/export-carton.jpg' },
                { key: 'inner_carton',           name: 'Inner Carton',             img: '/images/inner-carton.jpg' },
                { key: 'master_carton',          name: 'Master Carton',            img: '/images/master-carton.jpg' },
                { key: 'carton_divider',         name: 'Carton Divider',           img: '/images/carton-divider.jpg' },
                { key: 'carton_sheet',           name: 'Carton Sheet',             img: '/images/carton-sheet.jpg' },
                { key: 'carton_tape',            name: 'Carton Tape',              img: '/images/carton-tape.jpg' },
                { key: 'strapping_tape',         name: 'Strapping Tape',           img: '/images/strapping-tape.jpg' },
                { key: 'pp_strap',                name: 'PP Strap',                 img: '/images/pp-strap.jpg' },
                // Filename preserves the pre-existing typo "croner" — not changed.
                { key: 'carton_corner_protection', name: 'Carton Corner Protection', img: '/images/carton-cronerprotection.jpg' },
            ]
        },
        {
            key: 'carton_identification',
            title: 'Carton Identification',
            items: [
                { key: 'shipping_mark',          name: 'Shipping Mark',           img: '/images/shipping-mark.jpg' },
                { key: 'carton_sticker',         name: 'Carton Sticker',          img: '/images/carton-sticker.jpg' },
                { key: 'size_color_sticker',     name: 'Size / Color Sticker',    img: '/images/color-sticker.jpg' },
                { key: 'barcode_label',          name: 'Barcode Label',           img: '/images/barcode-carton-label.jpg' },
                { key: 'po_number_label',        name: 'PO Number Label',         img: '/images/po-numberlabel.jpg' },
                { key: 'style_number_label',     name: 'Style Number Label',      img: '/images/style-number.jpg' },
                { key: 'carton_number',          name: 'Carton Number',           img: '/images/carton-number.jpg' },
                { key: 'made_in_country_label',  name: 'Made in Country Label',   img: '/images/madein-label.jpg' },
            ]
        },
        {
            key: 'special_packing',
            title: 'Special Packing',
            items: [
                { key: 'hanger',                 name: 'Hanger',           img: '/images/hanger.jpg' },
                { key: 'hanger_cover',           name: 'Hanger Cover',     img: '/images/hanger-cover.jpg' },
                { key: 'garment_cover',          name: 'Garment Cover',    img: '/images/garment-cover.jpg' },
                { key: 'vacuum_bag',             name: 'Vacuum Bag',       img: '/images/vaccum-polo.jpg' },
                // MISSING — no matching filename found in the provided
                // screenshot for "Dust Bag". Card renders with a
                // placeholder and remains fully selectable/uploadable;
                // swap `img` to a real path once the file exists.
                { key: 'drawstring_bag',         name: 'Drawstring Bag',   img: '/images/drawstring-bag.jpg' },
            ]
        },
    ];

    /* ═══════════════════════════════════════════════════════
       BASIC PACKING SET — 7th section, product-specific.
       The reference image only shows ONE combined set (for Polo /
       T-Shirt / Hoodie / Sweatshirt). Hoodie & Polo Shirt below use
       that exact 6-item set. Joggers has NO reference in the image
       or filename list — the set below is a reasonable bottomwear
       adaptation (collar-related item dropped) and should be treated
       as a placeholder composition until real Joggers crops exist.
       ═══════════════════════════════════════════════════════ */

    const TOPWEAR_BASIC_SET_ITEMS = [
        { key: 'hangtag',        name: 'Hangtag',                                   img: '/images/hangtag.jpg' },
        // AMBIGUOUS — reference shows a black "BRAND" tag for this slot,
        // matching brand-tag.jpg rather than size-tag.jpg.
        { key: 'size_brand_label', name: 'Size / Brand Label',                      img: '/images/brand-tag.jpg' },
        { key: 'polybag',        name: 'Polybag',                                   img: '/images/polybag-plasticbag.jpg' },
        { key: 'barcode_sticker', name: 'Barcode / Sticker',                        img: '/images/barcode-sticker.jpg' },
        { key: 'tissue_collar_support', name: 'Tissue / Collar Support (if required)', img: '/images/tissuepaper-filler.jpg' },
        // Reference shows this as a single combined icon — kept as one
        // card here; split into 3 separate cards later if you prefer,
        // the data structure supports it directly.
        { key: 'master_carton_set', name: 'Master Carton + Carton Marking + PP Strap', img: '/images/master-carton.jpg' },
    ];

    const JOGGERS_BASIC_SET_ITEMS = [
        { key: 'hangtag',        name: 'Hangtag',                                   img: '/images/hangtag.jpg' },
        { key: 'size_brand_label', name: 'Size / Brand Label',                      img: '/images/brand-tag.jpg' },
        { key: 'polybag',        name: 'Polybag',                                   img: '/images/polybag-plasticbag.jpg' },
        { key: 'barcode_sticker', name: 'Barcode / Sticker',                        img: '/images/barcode-sticker.jpg' },
        { key: 'master_carton_set', name: 'Master Carton + Carton Marking + PP Strap', img: '/images/master-carton.jpg' },
    ];

    const BASIC_PACKING_SETS = {
        hoodie:  { label: 'Hoodie',     items: TOPWEAR_BASIC_SET_ITEMS },
        joggers: { label: 'Joggers',    items: JOGGERS_BASIC_SET_ITEMS },
        polo:    { label: 'Polo Shirt', items: TOPWEAR_BASIC_SET_ITEMS },
    };

    /* ═══════════════════════════════════════════════════════
       STATE
       selections[stateKey] = {
         selected: bool,
         uploadName: string|null,
         uploadDataUrl: string|null,     // base64 copy — this is what persists
         uploadPreviewUrl: string|null   // blob: URL for image uploads
       }
       stateKey is namespaced so section items and basic-packing-set
       items (which repeat across products) never collide:
         "sec:<sectionKey>:<itemKey>"
         "basic:<product>:<itemKey>"
       ═══════════════════════════════════════════════════════ */

    let state = {
        activeProduct: 'hoodie',
        selections: {}
    };

    /* ═══════════════════════════════════════════════════════
       PUBLIC: LIFECYCLE
       ═══════════════════════════════════════════════════════ */

    function init() {
        render();
    }

    function reset() {
        // Revoke any live preview object URLs before wiping state,
        // otherwise they leak for the lifetime of the page.
        revokeAllPreviewUrls();
        state = { activeProduct: 'hoodie', selections: {} };
        render();
    }

    function getData() {
        const sections = {};
        PACKAGING_SECTIONS.forEach(sec => {
            sections[sec.key] = {};
            sec.items.forEach(item => {
                const k = sectionStateKey(sec.key, item.key);
                const s = state.selections[k];
                if (s && (s.selected || s.uploadName)) {
                    sections[sec.key][item.key] = {
                        selected: !!s.selected,
                        uploadName: s.uploadName || null,
                        // base64 copy of an uploaded image, so loadData()
                        // can show the thumbnail again (blob: URLs can't).
                        uploadDataUrl: s.uploadDataUrl || null
                    };
                }
            });
        });

        const basicPackingSet = { activeProduct: state.activeProduct };
        Object.keys(BASIC_PACKING_SETS).forEach(product => {
            basicPackingSet[product] = {};
            BASIC_PACKING_SETS[product].items.forEach(item => {
                const k = basicStateKey(product, item.key);
                const s = state.selections[k];
                if (s && (s.selected || s.uploadName)) {
                    basicPackingSet[product][item.key] = {
                        selected: !!s.selected,
                        uploadName: s.uploadName || null,
                        uploadDataUrl: s.uploadDataUrl || null
                    };
                }
            });
        });

        return { sections, basicPackingSet };
    }

    /**
     * Restores this step from previously-saved data when the user comes
     * back to an unfinished/existing product (Edit / Continue).
     *
     * Called by techpack-persistence.js as TPStep6.loadData(savedData),
     * where savedData is EXACTLY what getData() produced:
     *   {
     *     sections: { <sectionKey>: { <itemKey>: { selected, uploadName, uploadDataUrl } } },
     *     basicPackingSet: {
     *       activeProduct: 'hoodie'|'joggers'|'polo',
     *       <product>: { <itemKey>: { selected, uploadName, uploadDataUrl } }
     *     }
     *   }
     *
     * Notes:
     *  - Purely additive: it only repopulates the same state.selections map
     *    the cards already read, then calls the existing render().
     *  - uploadDataUrl is the persisted base64 copy of an uploaded image and
     *    doubles as the restored uploadPreviewUrl, so the card shows its
     *    thumbnail again (the blob: URL made at upload time cannot survive a
     *    page load). Payloads saved before uploadDataUrl existed — and
     *    non-image uploads, which never get one — keep their filename chip
     *    and fall back to the catalog image, exactly as before.
     *  - Fully defensive: null / undefined / {} / a JSON string / partial or
     *    missing fields never throw. Safe to call before init().
     *  - Idempotent: state.selections is rebuilt from scratch on every call.
     */
    function loadData(payload) {
        let data = payload;

        // The saved step may come back as a JSON string rather than an object.
        if (typeof data === 'string') {
            try { data = JSON.parse(data); } catch (e) { data = null; }
        }
        if (!data || typeof data !== 'object') data = {};

        // Turns one saved item into a state entry, tolerating a bare boolean
        // in place of the { selected, uploadName, uploadDataUrl } object.
        const entryFrom = (raw) => {
            if (raw === null || typeof raw === 'undefined') return null;
            if (typeof raw === 'boolean') {
                return { selected: raw, uploadName: null, uploadDataUrl: null, uploadPreviewUrl: null };
            }
            if (typeof raw !== 'object') return null;
            const name = (raw.uploadName === null || typeof raw.uploadName === 'undefined' || raw.uploadName === '')
                ? null
                : String(raw.uploadName);
            const dataUrl = savedImageDataUrl(raw.uploadDataUrl);
            return {
                selected: !!raw.selected,
                uploadName: name,
                uploadDataUrl: dataUrl,
                // The persisted base64 copy is a valid <img src>, so it also
                // serves as the preview. null (older payloads / non-image
                // uploads) keeps the catalog image, as it always did.
                uploadPreviewUrl: dataUrl
            };
        };

        const nextSelections = {};

        const savedSections = data.sections;
        if (savedSections && typeof savedSections === 'object') {
            Object.keys(savedSections).forEach(sectionKey => {
                const items = savedSections[sectionKey];
                if (!items || typeof items !== 'object') return;
                Object.keys(items).forEach(itemKey => {
                    const entry = entryFrom(items[itemKey]);
                    if (entry) nextSelections[sectionStateKey(sectionKey, itemKey)] = entry;
                });
            });
        }

        let nextActiveProduct = state.activeProduct;
        const savedBasic = data.basicPackingSet;
        if (savedBasic && typeof savedBasic === 'object') {
            Object.keys(savedBasic).forEach(product => {
                if (product === 'activeProduct') return; // a string, not an item map
                const items = savedBasic[product];
                if (!items || typeof items !== 'object') return;
                Object.keys(items).forEach(itemKey => {
                    const entry = entryFrom(items[itemKey]);
                    if (entry) nextSelections[basicStateKey(product, itemKey)] = entry;
                });
            });

            // Only honour a product that actually has a tab — basicPackingSetHtml()
            // indexes BASIC_PACKING_SETS directly.
            if (savedBasic.activeProduct && BASIC_PACKING_SETS[savedBasic.activeProduct]) {
                nextActiveProduct = savedBasic.activeProduct;
            }
        }

        // Drop any live blob: previews before swapping the map out, so repeat
        // calls cannot leak object URLs.
        revokeAllPreviewUrls();

        state.selections = nextSelections;
        state.activeProduct = BASIC_PACKING_SETS[nextActiveProduct] ? nextActiveProduct : 'hoodie';

        render();
    }

    /**
     * Accepts a saved uploadDataUrl only if it is a base64 image data URL —
     * i.e. something that is safe to inline in an <img src> and to hand back
     * to the backend untouched. Anything else (a stray path, a non-image
     * upload, junk from a corrupt row) becomes null, which just means the
     * card falls back to its catalog image.
     */
    function savedImageDataUrl(value) {
        try {
            return (typeof value === 'string' && /^data:image\/[a-z0-9.+-]+;base64,[a-z0-9+/=\s]*$/i.test(value))
                ? value
                : null;
        } catch (err) {
            return null;
        }
    }

    /* ═══════════════════════════════════════════════════════
       STATE KEY HELPERS + MUTATIONS
       ═══════════════════════════════════════════════════════ */

    function sectionStateKey(sectionKey, itemKey) {
        return `sec:${sectionKey}:${itemKey}`;
    }
    function basicStateKey(product, itemKey) {
        return `basic:${product}:${itemKey}`;
    }

    function getEntry(key) {
        if (!state.selections[key]) {
            state.selections[key] = { selected: false, uploadName: null, uploadDataUrl: null, uploadPreviewUrl: null };
        }
        return state.selections[key];
    }

    function toggleSelected(key) {
        const entry = getEntry(key);
        entry.selected = !entry.selected;
        render();
    }

    function setUpload(key, file) {
        const entry = getEntry(key);

        // Revoke the previous preview URL (if any) before creating a new
        // one, so re-uploading on the same card doesn't leak blob URLs.
        // A restored preview is a data: URL, which has nothing to revoke.
        if (entry.uploadPreviewUrl && entry.uploadPreviewUrl.indexOf('blob:') === 0) {
            URL.revokeObjectURL(entry.uploadPreviewUrl);
        }

        entry.uploadName = file.name;
        // A new file invalidates the base64 copy of the previous one;
        // readUploadDataUrl() fills it back in a tick later.
        entry.uploadDataUrl = null;

        const isImage = !!(file.type && file.type.startsWith('image/'));

        // Only image files can be rendered as an <img> preview. Other
        // accepted types (.pdf, .ai, .eps) fall back to the catalog
        // image — the filename chip still confirms the upload.
        entry.uploadPreviewUrl = isImage
            ? URL.createObjectURL(file)
            : null;

        // The blob: URL above is instant but dies with the page, so the
        // image is ALSO read into a base64 data URL — that copy is what
        // getData() persists and loadData() turns back into a preview
        // (same approach step-4.js uses for embellishment artwork).
        if (isImage) {
            readUploadDataUrl(file, (dataUrl) => {
                // Ignore a read that lands after reset()/loadData() replaced
                // the map, or after another file was picked for this card.
                if (state.selections[key] !== entry || entry.uploadName !== file.name) return;
                entry.uploadDataUrl = dataUrl;
            });
        }

        render();
    }

    // A data URL is ~33% bigger than the file it encodes, so anything
    // above this keeps its filename only and the JSONB row stays sane.
    const MAX_UPLOAD_DATA_URL_BYTES = 4 * 1024 * 1024; // 4 MB
    let oversizeUploadWarned = false;

    /**
     * Reads `file` into a base64 data URL and hands it to `onDone`.
     * Fire-and-forget: nothing waits on it, and an oversized / unreadable
     * / corrupt file simply never calls back — the card keeps its filename
     * chip and its live blob preview, exactly as before. Never throws.
     */
    function readUploadDataUrl(file, onDone) {
        try {
            if (!file || typeof FileReader === 'undefined') return;

            if (file.size > MAX_UPLOAD_DATA_URL_BYTES) {
                if (!oversizeUploadWarned) {
                    oversizeUploadWarned = true;
                    console.warn('[TPStep6] Upload larger than 4 MB is not embedded in the saved payload — only its filename is kept.');
                }
                return;
            }

            const reader = new FileReader();
            reader.onload = () => {
                try {
                    if (typeof reader.result === 'string' && reader.result) onDone(reader.result);
                } catch (err) {
                    console.warn('[TPStep6] upload data URL skipped:', err);
                }
            };
            reader.onerror = () => console.warn('[TPStep6] Could not read upload file:', file.name);
            reader.readAsDataURL(file);
        } catch (err) {
            console.warn('[TPStep6] upload data URL skipped:', err);
        }
    }

    function revokeAllPreviewUrls() {
        Object.keys(state.selections).forEach(key => {
            const entry = state.selections[key];
            // Restored previews are data: URLs — only blob: URLs need revoking.
            if (entry && entry.uploadPreviewUrl && entry.uploadPreviewUrl.indexOf('blob:') === 0) {
                URL.revokeObjectURL(entry.uploadPreviewUrl);
            }
        });
    }

    /* ═══════════════════════════════════════════════════════
       RENDER
       ═══════════════════════════════════════════════════════ */

    function render() {
        const container = document.getElementById('tp-step6-content');
        if (!container) return;

        const sectionsHtml = PACKAGING_SECTIONS.map(sec => sectionHtml(sec)).join('');
        const basicHtml = basicPackingSetHtml();

        container.innerHTML = `
            ${sectionsHtml}
            ${basicHtml}
        `;

        bindEvents(container);
    }

    function sectionHtml(sec) {
        return `
            <div class="tp-pkg-section" data-section="${sec.key}">
                <div class="tp-pkg-section-head">
                    <p class="tp-pkg-section-title">${sec.title}</p>
                    <span class="tp-pkg-section-count">${sec.items.length} items</span>
                </div>
                <div class="tp-pkg-grid">
                    ${sec.items.map(item => cardHtml(sectionStateKey(sec.key, item.key), item)).join('')}
                </div>
            </div>
        `;
    }

    function basicPackingSetHtml() {
        const activeSet = BASIC_PACKING_SETS[state.activeProduct];
        const items = activeSet.items;

        const rowHtml = items.map((item, i) => {
            const card = cardHtml(basicStateKey(state.activeProduct, item.key), item);
            const plus = i < items.length - 1 ? `<span class="tp-pkg-plus">+</span>` : '';
            return card + plus;
        }).join('');

        return `
            <div class="tp-pkg-section tp-pkg-basic-section" data-section="basic_packing_set">
                <div class="tp-pkg-section-head">
                    <p class="tp-pkg-section-title">Basic Packing Set</p>
                </div>

                <div class="tp-pkg-product-tabs" id="tp-pkg-product-tabs">
                    ${Object.keys(BASIC_PACKING_SETS).map(product => `
                        <button type="button" class="tp-pkg-product-tab${product === state.activeProduct ? ' active' : ''}" data-product="${product}">
                            ${BASIC_PACKING_SETS[product].label}
                        </button>
                    `).join('')}
                </div>

                <div class="tp-pkg-basic-row">
                    ${rowHtml}
                </div>

                <p class="tp-pkg-basic-note">
                    The "+" is a visual separator only — each component above is selected independently.
                </p>
            </div>
        `;
    }

    function cardHtml(stateKey, item) {
        const entry = getEntry(stateKey);
        const selected = entry.selected;
        const uploadName = entry.uploadName;
        const previewUrl = entry.uploadPreviewUrl;

        // Prefer the user's uploaded preview over the catalog image.
        const displaySrc = previewUrl || item.img;

        const imgInner = displaySrc
            ? `<img src="${displaySrc}" alt="${item.name}" loading="lazy" onerror="this.style.display='none'; this.parentElement.classList.add('tp-pkg-img-broken')">`
            : `<div class="tp-pkg-card-img-missing">Image pending</div>`;

        return `
            <div class="tp-pkg-card${selected ? ' selected' : ''}" data-key="${stateKey}" role="button" tabindex="0" aria-pressed="${selected}" aria-label="${item.name}">
                <div class="tp-pkg-card-img-wrap">
                    ${imgInner}
                    <div class="tp-pkg-selected-badge">✓</div>
                    <button type="button" class="tp-pkg-upload-btn${uploadName ? ' has-upload' : ''}" data-upload-for="${stateKey}" aria-label="Upload design for ${item.name}" title="Upload design (optional)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg>
                    </button>
                    <input type="file" class="tp-pkg-upload-input" data-upload-input-for="${stateKey}" accept=".png,.jpg,.jpeg,.svg,.ai,.eps,.pdf">
                </div>
                <p class="tp-pkg-card-name">${item.name}</p>
                ${uploadName ? `<span class="tp-pkg-upload-chip"><span>${escapeHtml(uploadName)}</span></span>` : ''}
            </div>
        `;
    }

    /* ═══════════════════════════════════════════════════════
       EVENTS
       ═══════════════════════════════════════════════════════ */

    function bindEvents(container) {
        // Product selector for Basic Packing Set
        const tabsWrap = container.querySelector('#tp-pkg-product-tabs');
        if (tabsWrap) {
            tabsWrap.querySelectorAll('.tp-pkg-product-tab').forEach(btn => {
                btn.addEventListener('click', () => {
                    state.activeProduct = btn.dataset.product;
                    render();
                });
            });
        }

        // Card click → toggle selection (ignore clicks on the upload button/input)
        container.querySelectorAll('.tp-pkg-card').forEach(card => {
            const key = card.dataset.key;

            card.addEventListener('click', (e) => {
                if (e.target.closest('.tp-pkg-upload-btn') || e.target.closest('.tp-pkg-upload-input')) return;
                toggleSelected(key);
            });
            card.addEventListener('keydown', (e) => {
                if ((e.key === 'Enter' || e.key === ' ') && !e.target.closest('.tp-pkg-upload-btn')) {
                    e.preventDefault();
                    toggleSelected(key);
                }
            });
        });

        // Upload button → opens file picker without selecting/deselecting the card
        container.querySelectorAll('.tp-pkg-upload-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const key = btn.dataset.uploadFor;
                const input = container.querySelector(`.tp-pkg-upload-input[data-upload-input-for="${key}"]`);
                if (input) input.click();
            });
        });

        container.querySelectorAll('.tp-pkg-upload-input').forEach(input => {
            input.addEventListener('click', (e) => e.stopPropagation());
            input.addEventListener('change', (e) => {
                const file = e.target.files && e.target.files[0];
                if (!file) return;
                const key = input.dataset.uploadInputFor;
                setUpload(key, file);
            });
        });
    }

    function escapeHtml(str) {
        const d = document.createElement('div');
        d.textContent = str == null ? '' : String(str);
        return d.innerHTML;
    }

    /* ═══════════════════════════════════════════════════════
       BOOT
       ═══════════════════════════════════════════════════════ */

    document.addEventListener('DOMContentLoaded', init);

    return {
        init,
        reset,
        getData,
        loadData
    };
})();