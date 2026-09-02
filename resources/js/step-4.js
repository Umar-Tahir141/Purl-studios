/**
 * resources/js/step-4.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Step 4: Embellishment (logo / print editor)
 *
 * Built on Konva.js (loaded via CDN in step-4.blade.php, exposed
 * globally as `window.Konva`).
 *
 * Exposes a single global module: window.TPStep4
 * Called from resources/js/techpeck.js:
 *   - TPStep4.init()             → every time the user lands on this tab
 *   - TPStep4.reset()            → when a brand new tech pack is started
 *   - TPStep4.getData()          → when saving the tech pack
 *   - TPStep4.setProductType(t)  → whenever the product type is known/changes
 *   - TPStep4.setGarmentVariant(v) → whenever the garment fit/variant is
 *     known/changes (Regular / Oversized / Raglan). Used only to pick the
 *     correct Sleeve Right / Sleeve Left images — see SLEEVE IMAGES below.
 *   (getPayload() is kept as an alias of getData() for compatibility
 *   with the original placeholder's naming.)
 *
 * How it gets the garment images:
 *   techpeck.js writes the selected variant's front/back photos into
 *   #tp-product-img-front / #tp-product-img-back as soon as the user
 *   finishes the intake form (see populateBuilderHeader() /
 *   updateBuilderImages()). This module simply reads those <img> src
 *   values each time init() runs — no extra wiring needed elsewhere.
 *
 * Placement guide:
 *   A static reference photo is shown in the right column so users can
 *   see common logo/print placement zones before they start dragging.
 *   Two variants exist — one for top wear, one for bottom wear — and
 *   the correct one is chosen based on the product type passed in via
 *   setProductType(). It's shown in full (object-fit: contain — never
 *   cropped) and can be clicked to open a full-size lightbox.
 *   Purely visual — not tied to any design/state data.
 *
 *   NOTE: setProductType() currently does simple keyword matching on
 *   whatever string is passed in (see isBottomWear() below) to decide
 *   top vs. bottom. If techpeck.js actually passes a fixed enum/ID
 *   instead of a free-text label, swap that function for an exact
 *   match against your real values.
 *
 * Sleeve images (NEW):
 *   The editor now has four views: Front, Back, Sleeve Right and
 *   Sleeve Left. Sleeve Right/Left are just two more entries in the
 *   same `sides` state object used by Front/Back — same designs array,
 *   same referenceFiles array, same Konva rendering path, same
 *   getPayload() shape. The only thing unique to them is how their
 *   background image is picked: instead of coming from the intake-form
 *   header photos, it's looked up from SLEEVE_IMAGE_RULES using the
 *   garment type (from setProductType()) and the garment variant/fit
 *   (from setGarmentVariant() — or, if techpeck.js instead passes the
 *   variant as part of the setProductType() object/second argument,
 *   that's read too). See getSleeveImages() / updateSleeveImages().
 *
 * Printing / Embellishment Type (NEW):
 *   Each individually placed artwork can now carry its own
 *   `printingType` (e.g. Screen Printing, Embroidery, DTF...), picked
 *   from a dedicated modal. This is stored per-artwork — not globally
 *   for the garment — and is completely independent of position,
 *   size, rotation and the uploaded image itself. See PRINTING_METHODS
 *   below for the master list, and openPrintingModal() /
 *   selectPrintingType() / updatePrintingCardUI() for the UI wiring.
 *
 * Markup lives in: resources/views/techpeck-partials/step-4.blade.php
 * That file only provides an empty mount point (#tp-step4-content) —
 * all HTML for this step is generated here, same pattern as
 * resources/js/step-1.js.
 * ─────────────────────────────────────────────────────────
 */

window.TPStep4 = (function () {
    'use strict';

    /* ═══════════════════════════════════════════════════════
       CONFIG
       ═══════════════════════════════════════════════════════ */

    // Approximate flat garment width (cm) used ONLY to scale the
    // on-screen canvas preview. The cm values shown/typed in the
    // side panel are the real source of truth (see the info banner
    // in step-4.blade.php) — this constant never changes what gets
    // saved, only how big things look on screen.
    const GARMENT_WIDTH_CM = 55;
    const CANVAS_SIZE = 560; // px, square stage
    const PX_PER_CM = CANVAS_SIZE / GARMENT_WIDTH_CM;

    // New artwork starts at this size (its longest side, in cm)
    const DEFAULT_DESIGN_CM = 12;
    const MIN_DESIGN_PX = 12; // floor for resize handles

    const RENDERABLE_EXT = ['png', 'jpg', 'jpeg', 'svg'];
    const REFERENCE_ONLY_EXT = ['ai', 'eps'];

    // Static reference photos showing common logo/print placement zones.
    // Which one is displayed depends on the product type (see
    // setProductType() / isBottomWear() / getGuideImgSrc() below).
    const PLACEMENT_GUIDE_IMG_TOP = '/images/embellishment-example.jpeg';
    const PLACEMENT_GUIDE_IMG_BOTTOM = '/images/bottom-embellishments.jpeg';

    // Keywords used to detect a "bottom wear" product type string.
    // Adjust this list (or replace isBottomWear() entirely) to match
    // whatever values techpeck.js actually passes into setProductType().
    const BOTTOM_WEAR_KEYWORDS = [
        'bottom', 'pant', 'trouser', 'short', 'skirt', 'jean', 'jogger', 'legging',
        'sweatpant', 'sweat pant', 'sweat short', 'sweatshort'
    ];

    // Keywords used to detect a product type that has no sleeves at all
    // even though it's topwear (so isBottomWear() alone would miss it).
    // Currently just Tank Top — add more here if other sleeveless top
    // types are ever introduced. Kept separate from BOTTOM_WEAR_KEYWORDS
    // on purpose: a tank top is still topwear for the placement-guide
    // image (getGuideImgSrc()/isBottomWear()), it just has no sleeves.
    const NO_SLEEVE_TOP_KEYWORDS = ['tank'];

    // ── Sleeve images — garment type + variant → { right, left } (NEW) ──
    // `types` and `variants` are matched case/space/hyphen-insensitively
    // (see normalizeKey()). `variants: null` means "matches every variant
    // for this garment type" (used for Polo, Sweatshirt and Hoodie, which
    // are "ALL variants" per the spec). Rules are checked in order and the
    // first full match wins, so keep more specific rules above broader
    // catch-alls if this list ever grows.
    //
    // IMPORTANT — garment-type naming: the design spec talks about "Crew
    // Neck" and "Long Sleeves", but PRODUCT_VARIANTS in techpeck.js
    // actually calls those product types "T-Shirt" and "Longsleeve shirt"
    // respectively. Both spellings are listed below so this keeps working
    // however the product type ends up being labeled.
    //
    // IMPORTANT — with-rib-halfright.png: the file that actually exists
    // in /public/images is named "with-rib-halftright.png" (note the
    // extra "t" after "half"). Pointed at that exact filename below so
    // the image actually loads. If that's an unintentional typo on disk,
    // either rename the file to "with-rib-halfright.png" or update the
    // path below to match — just keep the two in sync.
    const SLEEVE_IMAGE_RULES = [
        // A) Half sleeve WITH rib — Polo (all variants), and Crew Neck /
        //    V-Neck / Drop Shoulder when the variant is Raglan.
        {
            types: ['polo'],
            variants: null,
            right: '/images/with-rib-halftright.png',
            left: '/images/with-rib-halfleft.png'
        },
        {
            types: ['crewneck', 'tshirt', 'vneck', 'dropshoulder'],
            variants: ['raglan'],
            right: '/images/with-rib-halftright.png',
            left: '/images/with-rib-halfleft.png'
        },
        // B) Half sleeve WITHOUT rib — Crew Neck / V-Neck / Drop Shoulder
        //    when the variant is Regular or Oversized.
        {
            types: ['crewneck', 'tshirt', 'vneck', 'dropshoulder'],
            variants: ['regular', 'oversized'],
            right: '/images/without-rib-halfright.png',
            left: '/images/without-rib-halfleft.png'
        },
        // C) Full long sleeve WITHOUT rib — Long Sleeves, Regular variant.
        {
            types: ['longsleeves', 'longsleeveshirt'],
            variants: ['regular'],
            right: '/images/without-rib-fullright.png',
            left: '/images/without-rib-fullleft.png'
        },
        // D) Full long sleeve WITH rib — Long Sleeves (Raglan/Oversized)
        //    and Sweatshirts (all variants).
        {
            types: ['longsleeves', 'longsleeveshirt'],
            variants: ['raglan', 'oversized'],
            right: '/images/with-rib-fullright.png',
            left: '/images/with-rib-fullleft.png'
        },
        {
            types: ['sweatshirts', 'sweatshirt'],
            variants: null,
            right: '/images/with-rib-fullright.png',
            left: '/images/with-rib-fullleft.png'
        },
        // NEW — Hoodie (single "Hoodie" variant in PRODUCT_VARIANTS, so
        // this matches regardless of variant, same as Polo/Sweatshirt).
        // Filenames as provided: hoodie-right.png exists on disk already;
        // hoode-left.png is spelled exactly as given — rename either the
        // file or this path if that's actually meant to say "hoodie-left".
        {
            types: ['hoodie', 'ziphoodie'],
            variants: null,
            right: '/images/hoodie-right.png',
            left: '/images/hoode-left.png'
        }
    ];

    // ── Printing / Embellishment Type — central methods config ──
    // Single source of truth for every selectable method. Artworks only
    // store a small { id, name } reference (see createDesign()) — the
    // image/description/category live here so nothing is duplicated
    // per-artwork. Swap/extend `image` paths to match wherever you keep
    // real thumbnails; a text-initials fallback renders automatically
    // if an image 404s (see methodImageSrc() / methodInitials()).
    const PRINTING_METHODS = [
        // Printing methods
        { id: 'screen-printing', name: 'Screen Printing', category: 'Printing',
            description: 'High-quality ink printing for bold designs and large production runs.',
            image: '/images/screen-printing.jpg' },
        { id: 'dtg', name: 'DTG (Direct-to-Garment)', category: 'Printing',
            description: 'Digital printing directly onto fabric, ideal for detailed, full-color artwork.',
            image: '/images/dtg.jpg' },
        { id: 'dtf', name: 'DTF (Direct-to-Film)', category: 'Printing',
            description: 'Printed onto film and transferred to the garment with excellent detail and versatility.',
            image: '/images/dtf.jpg' },
        { id: 'heat-transfer-vinyl', name: 'Heat Transfer / Vinyl', category: 'Printing',
            description: 'Heat-applied transfer suitable for graphics, names, numbers and custom designs.',
            image: '/images/heat-transfer-vinyl.jpg' },
        { id: 'sublimation', name: 'Sublimation Printing', category: 'Printing',
            description: 'Dye-based printing ideal for polyester garments and vibrant all-over designs.',
            image: '/images/sublimation.jpg' },
        { id: 'discharge-printing', name: 'Discharge Printing', category: 'Printing',
            description: 'Removes the garment dye and replaces it with ink for a soft, integrated finish.',
            image: '/images/discharge-printing.jpg' },
        { id: 'plastisol-printing', name: 'Plastisol Printing', category: 'Printing',
            description: 'Durable ink printing with vibrant colors and strong opacity.',
            image: '/images/plastisol-printing.jpg' },
        { id: 'water-based-printing', name: 'Water-Based Printing', category: 'Printing',
            description: 'Soft-feel printing where the ink absorbs naturally into the fabric.',
            image: '/images/water-based-printing.jpg' },
        { id: 'puff-printing', name: 'Puff Printing', category: 'Printing',
            description: 'Special ink that expands when heated to create a raised 3D effect.',
            image: '/images/puff-printing.jpg' },
        { id: 'foil-printing', name: 'Foil Printing', category: 'Printing',
            description: 'Metallic foil finish applied to selected artwork areas.',
            image: '/images/foil-printing.jpg' },
        { id: 'reflective-printing', name: 'Reflective Printing', category: 'Printing',
            description: 'Special printing that reflects light for visibility and visual effects.',
            image: '/images/reflective-printing.jpg' },

        // Embellishment methods
        { id: 'embroidery', name: 'Embroidery', category: 'Embellishment',
            description: 'Thread-based stitching that creates a premium, durable, textured finish.',
            image: '/images/embroidery.jpg' },
        { id: '3d-puff-embroidery', name: '3D Puff Embroidery', category: 'Embellishment',
            description: 'Raised embroidery using foam underneath the stitching for a three-dimensional effect.',
            image: '/images/3d-puff-embroidery.jpg' },
        { id: 'chenille-embroidery', name: 'Chenille Embroidery', category: 'Embellishment',
            description: 'Soft, textured embroidery commonly used for varsity and premium fashion designs.',
            image: '/images/chenille-embroidery.jpg' },
        { id: 'applique', name: 'Appliqué', category: 'Embellishment',
            description: 'Fabric pieces stitched onto the garment to create layered designs.',
            image: '/images/applique.jpg' },
        { id: 'patch-woven-patch', name: 'Patch / Woven Patch', category: 'Embellishment',
            description: 'A separate embroidered or woven patch attached to the garment.',
            image: '/images/patch-woven-patch.jpg' },
        { id: 'rhinestones-crystals', name: 'Rhinestones / Crystals', category: 'Embellishment',
            description: 'Decorative stones or crystals applied to create a premium, sparkling effect.',
            image: '/images/rhinestones-crystals.jpg' },
        { id: 'sequins', name: 'Sequins', category: 'Embellishment',
            description: 'Decorative reflective elements stitched or attached to the garment.',
            image: '/images/sequins.jpg' }
    ];

    /* ═══════════════════════════════════════════════════════
       STATE
       ═══════════════════════════════════════════════════════ */

    let mounted = false;
    let stage = null;
    let layer = null;
    let transformer = null;
    let bgImageNode = null;
    let currentSide = 'front';
    let idCounter = 0;
    let lockAspect = true;
    let selectedDesignId = null;

    // Product type as last reported via setProductType(); drives which
    // placement-guide image is shown.
    let currentProductType = null;

    // NEW — garment type/variant used only to resolve which Sleeve
    // Right / Sleeve Left images to load (see SLEEVE_IMAGE_RULES).
    // currentGarmentType is derived from setProductType() (same value
    // used for the placement guide); currentGarmentVariant comes from
    // setGarmentVariant(), or from setProductType()'s optional second
    // argument / object shape if techpeck.js prefers to send both at once.
    let currentGarmentType = null;
    let currentGarmentVariant = null;

    // Views: front/back keep their original data contract exactly.
    // sleeveRight/sleeveLeft reuse the SAME shape (imgSrc/designs/
    // referenceFiles) so every existing render/save/switch code path
    // already works for them without any special-casing.
    const sides = {
        front: { imgSrc: '', designs: [], referenceFiles: [] },
        back: { imgSrc: '', designs: [], referenceFiles: [] },
        sleeveRight: { imgSrc: '', designs: [], referenceFiles: [] },
        sleeveLeft: { imgSrc: '', designs: [], referenceFiles: [] }
    };

    // Every view key, in tab order — used by loadData() (see below).
    const SIDE_KEYS = ['front', 'back', 'sleeveRight', 'sleeveLeft'];

    // Set when loadData() restores saved artwork *before* this tab has
    // ever been opened (no Konva stage yet); init() paints it once the
    // stage exists. See loadData() / repaintSide().
    let pendingRestorePaint = false;

    let els = {};

    /* ═══════════════════════════════════════════════════════
       PUBLIC LIFECYCLE
       ═══════════════════════════════════════════════════════ */

    function init() {
        const container = document.getElementById('tp-step4-content');
        if (!container) return; // step 4 markup not mounted yet

        if (!window.Konva) {
            container.innerHTML = konvaMissingMarkup();
            return;
        }

        if (!mounted) {
            render(container);
            initKonva();
            bindEvents();
            mounted = true;
            updateGuideImage(); // in case setProductType() was already called before this tab was opened
            updateSleeveImages(); // same idea, for the sleeve views (NEW)
            updateSideTabVisibility(); // hide Sleeve tabs on bottom wear (see updateSideTabVisibility)
        }

        syncProductImages();
        renderLayers();

        // If loadData() ran before this tab was ever opened there was no
        // stage to draw on yet — paint the restored artwork now.
        if (pendingRestorePaint) {
            pendingRestorePaint = false;
            repaintSide(currentSide);
        }
    }

    /** Call whenever a fresh tech pack is opened so Step 4 starts clean */
    function reset() {
        if (mounted) {
            ['front', 'back', 'sleeveRight', 'sleeveLeft'].forEach((side) => {
                sides[side].designs.forEach((d) => d.node && d.node.destroy());
            });
            if (transformer) transformer.nodes([]);
            if (layer) layer.batchDraw();
        }

        sides.front = { imgSrc: '', designs: [], referenceFiles: [] };
        sides.back = { imgSrc: '', designs: [], referenceFiles: [] };
        sides.sleeveRight = { imgSrc: '', designs: [], referenceFiles: [] };
        sides.sleeveLeft = { imgSrc: '', designs: [], referenceFiles: [] };
        selectedDesignId = null;
        currentSide = 'front';
        pendingRestorePaint = false; // nothing left to restore after a wipe

        if (mounted) {
            els.sideTabs.forEach((btn) => btn.classList.toggle('active', btn.dataset.side === 'front'));
            syncPropsPanel(null);
            renderLayers();
            loadBackground('front');
            updateSleeveImages(); // repopulate sleeveRight/sleeveLeft imgSrc for later switching (NEW)
        }
    }

    /** Data handed to saveTechPack() in techpeck.js */
    function getPayload() {
        const buildSide = (side) =>
            sides[side].designs.map((d) => ({
                id: d.id,
                name: d.name,
                // `savedImage` only exists on artwork restored by loadData()
                // whose persisted image wasn't a usable src (e.g. only a
                // filename survived) — keeping it here means re-saving the
                // step doesn't throw that reference away.
                image: d.dataUrl || d.savedImage || null,
                widthCm: round1(d.width / PX_PER_CM),
                heightCm: round1(d.height / PX_PER_CM),
                horizontalCm: round1(d.x / PX_PER_CM),
                verticalCm: round1(d.y / PX_PER_CM),
                rotation: Math.round(d.rotation || 0),
                // NEW — per-artwork printing/embellishment method (safe default: null)
                printingType: d.printingType || null
            }));

        return {
            front: buildSide('front'),
            back: buildSide('back'),
            // NEW — same shape as front/back
            sleeveRight: buildSide('sleeveRight'),
            sleeveLeft: buildSide('sleeveLeft'),
            referenceOnlyFiles: {
                front: sides.front.referenceFiles.map((f) => f.name),
                back: sides.back.referenceFiles.map((f) => f.name),
                sleeveRight: sides.sleeveRight.referenceFiles.map((f) => f.name),
                sleeveLeft: sides.sleeveLeft.referenceFiles.map((f) => f.name)
            }
        };
    }

    function round1(n) {
        return Math.round(n * 10) / 10;
    }

    /* ═══════════════════════════════════════════════════════
       LOAD SAVED DATA (Edit / Continue an unfinished product)

       techpack-persistence.js calls TPStep4.loadData(savedData) with
       EXACTLY what getPayload() produced, i.e.
         { front: [...], back: [...], sleeveRight: [...],
           sleeveLeft: [...], referenceOnlyFiles: { front: [names] ... } }
       …so this is the mirror image of getPayload(): cm values are
       converted back to canvas px, artwork images are re-decoded and
       re-added to the Konva layer for whichever side is on screen.

       Deliberately total-failure-proof: accepts null/undefined/{}/a JSON
       string/partial or malformed shapes, can be called before init()
       (nothing is drawn until the stage exists — see pendingRestorePaint)
       and can be called repeatedly without duplicating artwork.
       ═══════════════════════════════════════════════════════ */

    function loadData(payload) {
        try {
            const data = normalizeSavedPayload(payload);
            if (!data) return; // nothing recognizable — leave current state alone

            bumpIdCounterFrom(data);

            // Wipe current state/canvas first so repeat calls replace
            // rather than stack up.
            SIDE_KEYS.forEach((side) => {
                sides[side].designs.forEach((d) => {
                    if (d.node) {
                        d.node.destroy();
                        d.node = null;
                    }
                });
            });
            if (transformer) transformer.nodes([]);
            selectedDesignId = null;

            const usedIds = new Set();
            SIDE_KEYS.forEach((side) => {
                sides[side].designs = savedDesignsFor(data, side)
                    .map((item) => designFromSaved(item, usedIds))
                    .filter(Boolean);
                sides[side].referenceFiles = savedRefsFor(data, side);
            });

            if (mounted) {
                repaintSide(currentSide);
            } else {
                pendingRestorePaint = true;
            }

            // Artwork bitmaps decode asynchronously; each one draws itself
            // when ready if its side happens to be the visible one.
            SIDE_KEYS.forEach((side) => {
                sides[side].designs.forEach((d) => hydrateDesignImage(d, side));
            });
        } catch (err) {
            // Never let a bad/legacy payload break the builder.
            if (window.console && console.warn) {
                console.warn('[TPStep4] loadData: saved embellishment data could not be restored.', err);
            }
        }
    }

    /**
     * Accepts the payload in any of the shapes it realistically arrives
     * in — object, JSON string, or a `{ data: {...} }` wrapper — and
     * returns a plain object, or null when there's nothing to load (so
     * callers can no-op instead of wiping good state).
     */
    function normalizeSavedPayload(payload) {
        let data = payload;

        if (typeof data === 'string') {
            const trimmed = data.trim();
            if (!trimmed) return null;
            try {
                data = JSON.parse(trimmed);
            } catch (e) {
                return null;
            }
        }

        if (!data || typeof data !== 'object' || Array.isArray(data)) return null;

        const hasOwnShape = SIDE_KEYS.some((side) => data[side] !== undefined) ||
            data.referenceOnlyFiles !== undefined;

        if (!hasOwnShape) {
            const inner = data.data;
            if (inner && (typeof inner === 'object' || typeof inner === 'string')) {
                return normalizeSavedPayload(inner);
            }
            return null; // `{}` / unrelated object — nothing to restore
        }

        return data;
    }

    function savedDesignsFor(data, side) {
        const list = data[side];
        return Array.isArray(list) ? list : [];
    }

    function savedRefsFor(data, side) {
        const refs = data.referenceOnlyFiles;
        const list = refs && typeof refs === 'object' && !Array.isArray(refs) ? refs[side] : null;
        if (!Array.isArray(list)) return [];

        return list
            .map((f) => {
                const name = typeof f === 'string' ? f : (f && f.name ? String(f.name) : '');
                return name ? { id: nextId(), name: name } : null;
            })
            .filter(Boolean);
    }

    /** Keeps nextId() from re-issuing an id that restored artwork already uses */
    function bumpIdCounterFrom(data) {
        SIDE_KEYS.forEach((side) => {
            savedDesignsFor(data, side).forEach((item) => {
                if (!item || item.id === undefined || item.id === null) return;
                const match = /^art_(\d+)$/.exec(String(item.id));
                if (match) idCounter = Math.max(idCounter, parseInt(match[1], 10));
            });
        });
    }

    function toNumOrNull(v) {
        const n = typeof v === 'number' ? v : parseFloat(v);
        return isFinite(n) ? n : null;
    }

    /**
     * Is this persisted `image` value something an <img>/canvas can
     * actually load? Data URLs, blob URLs, absolute URLs and paths are;
     * a bare "logo.png" (all that survived in some older saves) isn't.
     */
    function isRenderableSrc(v) {
        if (typeof v !== 'string' || v === '') return false;
        if (/^(data:|blob:|https?:)/i.test(v)) return true;
        return v.charAt(0) === '/' || v.indexOf('/') !== -1;
    }

    /** Maps a saved printingType back onto the PRINTING_METHODS master list */
    function printingTypeFromSaved(v) {
        if (!v) return null;
        const id = typeof v === 'string' ? v : (typeof v === 'object' ? v.id : null);
        const method = PRINTING_METHODS.find((m) => m.id === id);
        if (method) return { id: method.id, name: method.name };
        if (v && typeof v === 'object' && v.id) {
            return { id: String(v.id), name: String(v.name || v.id) }; // unknown method — keep it as-is
        }
        return null;
    }

    function uniqueDesignId(rawId, usedIds) {
        let id = '';
        if (typeof rawId === 'string') id = rawId.trim();
        else if (typeof rawId === 'number') id = 'art_' + rawId;

        if (!id || usedIds.has(id)) id = nextId();
        usedIds.add(id);
        return id;
    }

    /** One saved artwork entry → the internal design object shape */
    function designFromSaved(item, usedIds) {
        if (!item || typeof item !== 'object') return null;

        const rawImage = typeof item.image === 'string' ? item.image : '';
        const widthCm = toNumOrNull(item.widthCm);
        const heightCm = toNumOrNull(item.heightCm);
        const hCm = toNumOrNull(item.horizontalCm);
        const vCm = toNumOrNull(item.verticalCm);
        const rotation = toNumOrNull(item.rotation);

        const hasSize = widthCm !== null && widthCm > 0 && heightCm !== null && heightCm > 0;
        const width = hasSize
            ? Math.max(MIN_DESIGN_PX, widthCm * PX_PER_CM)
            : DEFAULT_DESIGN_CM * PX_PER_CM;
        const height = hasSize
            ? Math.max(MIN_DESIGN_PX, heightCm * PX_PER_CM)
            : DEFAULT_DESIGN_CM * PX_PER_CM;

        return {
            id: uniqueDesignId(item.id, usedIds),
            name: typeof item.name === 'string' && item.name ? item.name : 'Artwork',
            dataUrl: isRenderableSrc(rawImage) ? rawImage : '',
            // Un-renderable references are kept here so getPayload() can
            // still hand them back to the backend untouched.
            savedImage: rawImage || null,
            imgEl: null,
            x: hCm === null ? (CANVAS_SIZE - width) / 2 : hCm * PX_PER_CM,
            y: vCm === null ? CANVAS_SIZE * 0.32 : vCm * PX_PER_CM,
            width: width,
            height: height,
            rotation: rotation === null ? 0 : rotation,
            printingType: printingTypeFromSaved(item.printingType),
            node: null,
            // Only true when the save had no usable cm size — the real
            // size is then derived from the image once it decodes.
            autoSize: !hasSize
        };
    }

    /**
     * Decodes a restored artwork's image and, if its side is currently on
     * screen, adds it to the Konva layer. Missing/broken images simply
     * never get a node — the artwork still exists in state with all of
     * its cm values and printing type, so nothing else is lost.
     */
    function hydrateDesignImage(design, side) {
        if (!design || design.imgEl || !design.dataUrl) return;

        const stillPresent = () => !!sides[side] && sides[side].designs.indexOf(design) !== -1;

        const imgEl = new Image();
        imgEl.onload = () => {
            if (!stillPresent()) return; // reset()/another loadData() happened meanwhile
            design.imgEl = imgEl;

            if (design.autoSize) {
                sizeDesignFromImage(design, imgEl);
                design.autoSize = false;
            }

            if (mounted && side === currentSide && !design.node) {
                addNodeToLayer(design);
                if (transformer) transformer.moveToTop();
                if (layer) layer.batchDraw();
                renderLayers();
                updateHint();
            }
        };
        imgEl.onerror = () => {
            if (!stillPresent()) return;
            design.imgEl = null; // degrade gracefully: keep the record, draw nothing
        };
        imgEl.src = design.dataUrl;
    }

    /** Same default sizing rule as createDesign(), for partial saves */
    function sizeDesignFromImage(design, imgEl) {
        const maxPx = DEFAULT_DESIGN_CM * PX_PER_CM;
        const naturalW = imgEl.width || 200;
        const naturalH = imgEl.height || 200;
        const scale = maxPx / Math.max(naturalW, naturalH);
        design.width = Math.max(MIN_DESIGN_PX, naturalW * scale);
        design.height = Math.max(MIN_DESIGN_PX, naturalH * scale);
        if (design.node) design.node.setAttrs({ width: design.width, height: design.height });
    }

    /**
     * Rebuilds the canvas for one side from `sides[side]` state — used
     * after loadData(). Mirrors what switchSide() does for the incoming
     * side, without touching the other sides' state.
     */
    function repaintSide(side) {
        if (!mounted || !sides[side]) return;

        sides[side].designs.forEach((d) => {
            if (d.node) {
                d.node.destroy();
                d.node = null;
            }
        });
        if (transformer) transformer.nodes([]);
        selectedDesignId = null;

        loadBackground(side);
        sides[side].designs.forEach((d) => {
            if (d.imgEl) addNodeToLayer(d);
        });
        if (transformer) transformer.moveToTop();
        if (layer) layer.batchDraw();

        syncPropsPanel(null);
        renderLayers();
        updateHint();
    }

    /* ═══════════════════════════════════════════════════════
       RENDER — builds the editor shell (once)
       ═══════════════════════════════════════════════════════ */

    function konvaMissingMarkup() {
        return `
            <div class="tp-dev-note">
                Konva.js failed to load. Check your internet connection / CDN
                access, or run <code>npm install konva</code> and import it
                directly at the top of resources/js/step-4.js.
            </div>`;
    }

    function render(container) {
        container.innerHTML = `
            <div class="tp-editor">
                <div class="tp-editor-banner">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
                    </svg>
                    <p>The <strong>Width &amp; Height</strong> values and the <strong>Horizontal &amp; Vertical</strong> positioning (in cm) are the source of truth. The canvas preview is for visual reference only.</p>
                </div>

                <div class="tp-editor-guide" id="tp-editor-guide">
                            <p class="tp-editor-guide-title">Placement guide</p>
                            <div class="tp-editor-guide-img-wrap" id="tp-editor-guide-img-wrap" role="button" tabindex="0" aria-label="View placement guide full size">
                                <img src="${getGuideImgSrc()}" alt="Example logo and print placement zones on a garment" id="tp-editor-guide-img" loading="lazy">
                                <span class="tp-editor-guide-zoom">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                        <line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>
                                    </svg>
                                </span>
                            </div>
                            <p class="tp-editor-guide-sub">Common placement zones for logos &amp; prints. Tap the image to enlarge.</p>
                        </div>

                <div class="tp-editor-body">
                    <div class="tp-editor-canvas-col">
                        <div class="tp-editor-side-tabs" id="tp-editor-side-tabs">
                            <button type="button" class="tp-editor-side-tab active" data-side="front">
                                <img id="tp-editor-thumb-front" alt="Front">
                                <span>Front</span>
                            </button>
                            <button type="button" class="tp-editor-side-tab" data-side="back">
                                <img id="tp-editor-thumb-back" alt="Back">
                                <span>Back</span>
                            </button>
                            <button type="button" class="tp-editor-side-tab" data-side="sleeveRight">
                                <img id="tp-editor-thumb-sleeveRight" alt="Sleeve Right">
                                <span>Sleeve Right</span>
                            </button>
                            <button type="button" class="tp-editor-side-tab" data-side="sleeveLeft">
                                <img id="tp-editor-thumb-sleeveLeft" alt="Sleeve Left">
                                <span>Sleeve Left</span>
                            </button>
                        </div>

                        <div class="tp-editor-canvas-wrap" id="tp-editor-canvas-wrap">
                            <div id="tp-editor-stage"></div>
                            <div class="tp-editor-canvas-hint" id="tp-editor-canvas-hint">Drop artwork here, or use "Browse files" &rarr;</div>
                        </div>
                    </div>

                    <div class="tp-editor-side-col">
                        <div class="tp-editor-upload" id="tp-editor-upload">
                            <div class="tp-editor-upload-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                            </div>
                            <p class="tp-editor-upload-title">Upload artwork</p>
                            <p class="tp-editor-upload-sub">Supported: .SVG, .AI, .EPS, .PNG &middot; Max 25 MB</p>
                            <button type="button" class="btn-primary" id="tp-editor-browse-btn">Browse files</button>
                            <input type="file" id="tp-editor-file-input" accept=".png,.jpg,.jpeg,.svg,.ai,.eps" multiple hidden>
                        </div>

                        

                        <div class="tp-editor-props" id="tp-editor-props" style="display:none;">
                            <div class="tp-editor-props-head">
                                <img class="tp-editor-props-thumb" id="tp-editor-props-thumb" alt="">
                                <span class="tp-editor-props-name" id="tp-editor-props-name">—</span>
                                <button type="button" class="tp-editor-props-delete" id="tp-editor-props-delete" title="Delete this artwork">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                        <path d="M10 11v6"/><path d="M14 11v6"/>
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="tp-editor-field-row">
                                <div class="tp-editor-field">
                                    <label for="tp-editor-width">Width</label>
                                    <div class="tp-editor-input-unit">
                                        <input type="number" id="tp-editor-width" min="0.5" step="0.1">
                                    </div>
                                </div>
                                <div class="tp-editor-field">
                                    <label for="tp-editor-height">Height</label>
                                    <div class="tp-editor-input-unit">
                                        <input type="number" id="tp-editor-height" min="0.5" step="0.1">
                                    </div>
                                </div>
                            </div>

                            <div class="tp-editor-printing-section">
                                <label class="tp-editor-printing-label">Printing / Embellishment Type</label>
                                <button type="button" class="tp-editor-printing-card" id="tp-editor-printing-card">
                                    <div class="tp-editor-printing-card-content" id="tp-editor-printing-card-content">
                                        <span class="tp-editor-printing-placeholder">Select Printing / Embellishment Type</span>
                                    </div>
                                    <svg class="tp-editor-printing-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                                    </svg>
                                </button>
                            </div>

                            <label class="tp-editor-lock-row">
                                <input type="checkbox" id="tp-editor-lock-aspect" checked>
                                Lock aspect ratio
                            </label>

                            <div class="tp-editor-field-row" style="margin-top:12px;">
                                <div class="tp-editor-field">
                                    <label for="tp-editor-h-pos">Horizontal</label>
                                    <div class="tp-editor-input-unit">
                                        <input type="number" id="tp-editor-h-pos" step="0.1">
                                    </div>
                                </div>
                                <div class="tp-editor-field">
                                    <label for="tp-editor-v-pos">Vertical</label>
                                    <div class="tp-editor-input-unit">
                                        <input type="number" id="tp-editor-v-pos" step="0.1">
                                    </div>
                                </div>
                            </div>

                            <div class="tp-editor-field tp-editor-field-deg">
                                <label for="tp-editor-rotation">Rotation</label>
                                <div class="tp-editor-input-unit">
                                    <input type="number" id="tp-editor-rotation" step="1">
                                </div>
                            </div>
                        </div>

                        <div class="tp-editor-layers">
                            <p class="tp-editor-layers-title">Placed artwork (<span id="tp-editor-layers-count">0</span>)</p>
                            <div class="tp-editor-layers-list" id="tp-editor-layers-list"></div>
                        </div>
                    </div>
                </div>

                <div class="tp-editor-guide-modal-overlay" id="tp-editor-guide-modal-overlay">
                    <div class="tp-editor-guide-modal">
                        <button type="button" class="tp-editor-guide-modal-close" id="tp-editor-guide-modal-close" aria-label="Close placement guide">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                        <img src="${getGuideImgSrc()}" alt="Example logo and print placement zones on a garment — full size" id="tp-editor-guide-modal-img">
                    </div>
                </div>

                <div class="tp-editor-printing-modal-overlay" id="tp-editor-printing-modal-overlay">
                    <div class="tp-editor-printing-modal">
                        <div class="tp-editor-printing-modal-head">
                            <div>
                                <h4>Printing / Embellishment Type</h4>
                                <p>Choose the production method for this artwork</p>
                            </div>
                            <button type="button" class="tp-editor-printing-modal-close" id="tp-editor-printing-modal-close" aria-label="Close">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                                </svg>
                            </button>
                        </div>
                        <div class="tp-editor-printing-modal-body" id="tp-editor-printing-modal-body"></div>
                    </div>
                </div>
            </div>`;

        cacheElements();
    }

    function cacheElements() {
        els.wrap = document.getElementById('tp-editor-canvas-wrap');
        els.hint = document.getElementById('tp-editor-canvas-hint');
        els.stageContainer = document.getElementById('tp-editor-stage');

        els.sideTabsWrap = document.getElementById('tp-editor-side-tabs');
        els.sideTabs = Array.from(els.sideTabsWrap.querySelectorAll('.tp-editor-side-tab'));
        els.thumbFront = document.getElementById('tp-editor-thumb-front');
        els.thumbBack = document.getElementById('tp-editor-thumb-back');
        // NEW
        els.thumbSleeveRight = document.getElementById('tp-editor-thumb-sleeveRight');
        els.thumbSleeveLeft = document.getElementById('tp-editor-thumb-sleeveLeft');

        els.uploadZone = document.getElementById('tp-editor-upload');
        els.browseBtn = document.getElementById('tp-editor-browse-btn');
        els.fileInput = document.getElementById('tp-editor-file-input');

        els.guideImgWrap = document.getElementById('tp-editor-guide-img-wrap');
        els.guideImg = document.getElementById('tp-editor-guide-img');
        els.guideModalOverlay = document.getElementById('tp-editor-guide-modal-overlay');
        els.guideModalImg = document.getElementById('tp-editor-guide-modal-img');
        els.guideModalClose = document.getElementById('tp-editor-guide-modal-close');

        els.props = document.getElementById('tp-editor-props');
        els.propsThumb = document.getElementById('tp-editor-props-thumb');
        els.propsName = document.getElementById('tp-editor-props-name');
        els.propsDelete = document.getElementById('tp-editor-props-delete');

        els.widthInput = document.getElementById('tp-editor-width');
        els.heightInput = document.getElementById('tp-editor-height');
        els.lockAspect = document.getElementById('tp-editor-lock-aspect');
        els.hInput = document.getElementById('tp-editor-h-pos');
        els.vInput = document.getElementById('tp-editor-v-pos');
        els.rotInput = document.getElementById('tp-editor-rotation');

        els.layersCount = document.getElementById('tp-editor-layers-count');
        els.layersList = document.getElementById('tp-editor-layers-list');

        // NEW — Printing / Embellishment Type card + modal
        els.printingCard = document.getElementById('tp-editor-printing-card');
        els.printingCardContent = document.getElementById('tp-editor-printing-card-content');
        els.printingModalOverlay = document.getElementById('tp-editor-printing-modal-overlay');
        els.printingModalClose = document.getElementById('tp-editor-printing-modal-close');
        els.printingModalBody = document.getElementById('tp-editor-printing-modal-body');
    }

    /* ═══════════════════════════════════════════════════════
       PLACEMENT GUIDE — image selection (top vs. bottom wear)
       and full-size lightbox
       ═══════════════════════════════════════════════════════ */

    /**
     * Pulls a plain, comparable string out of whatever setProductType()
     * was handed. Handles the common cases:
     *   - a plain string:              "Sweatpants"
     *   - a number/ID:                 12
     *   - an object with a label prop: { id: 12, name: "Sweatpants" }
     * Add more property names to the fallback chain below if your
     * product-type object uses a different key.
     */
    function extractTypeString(type) {
        if (type === null || type === undefined) return '';
        if (typeof type === 'string') return type;
        if (typeof type === 'number') return String(type);
        if (typeof type === 'object') {
            return String(
                type.slug || type.value || type.name || type.label || type.type || type.category || ''
            );
        }
        return String(type);
    }

    /**
     * Decides whether a given product-type value counts as "bottom wear".
     * Matches case-insensitively against BOTTOM_WEAR_KEYWORDS as a
     * substring, so it tolerates values like "Bottoms", "bottom-wear",
     * "Sweatpants", "Sweat Shorts", "Joggers", "Cargo Pants", etc.
     *
     * If techpeck.js instead passes a fixed category ID/enum with no
     * usable text (e.g. just the number 3), replace this with a direct
     * equality/lookup check against your real category IDs instead.
     */
    function isBottomWear(type) {
        const raw = extractTypeString(type).toLowerCase();
        if (!raw) return false;
        return BOTTOM_WEAR_KEYWORDS.some((kw) => raw.includes(kw));
    }

    /**
     * Decides whether a product-type value is a topwear style that has
     * no sleeves (currently: Tank Top). Deliberately kept separate from
     * isBottomWear() — this only ever affects Sleeve Right/Left tab
     * visibility (see updateSideTabVisibility()); it must NOT change
     * which placement-guide photo is shown (a tank top still uses the
     * top-wear guide image), so getGuideImgSrc()/isBottomWear() are
     * left untouched.
     */
    function isNoSleeveTop(type) {
        const raw = extractTypeString(type).toLowerCase();
        if (!raw) return false;
        return NO_SLEEVE_TOP_KEYWORDS.some((kw) => raw.includes(kw));
    }

    function getGuideImgSrc() {
        return isBottomWear(currentProductType) ? PLACEMENT_GUIDE_IMG_BOTTOM : PLACEMENT_GUIDE_IMG_TOP;
    }

    /** Re-points both the inline guide image and the lightbox image at the correct src */
    function updateGuideImage() {
        const src = getGuideImgSrc();
        if (els.guideImg) els.guideImg.src = src;
        if (els.guideModalImg) els.guideModalImg.src = src;
    }

    /* ═══════════════════════════════════════════════════════
       MODAL PORTAL HELPERS

       Both modals in this step are authored inside .tp-panel, which
       carries a persisting `transform` (animation with fill-mode:
       forwards), a `backdrop-filter` and `overflow: hidden`. Any one of
       those makes the panel the containing block for `position: fixed`,
       so the overlay sized itself against the (very tall) panel instead
       of the viewport — it got clipped and the modal ended up far down
       the page rather than centered.

       Fix: move the overlay element to <body> when it opens (escaping
       both the containing block and the clip) and lock background
       scroll. techpeck.js is gaining shared TechPeck.openModalEl /
       closeModalEl helpers for exactly this — use them when present,
       otherwise do the same thing inline.

       Only positioning/scrolling changes: no colors, sizes or radii are
       touched, and because listeners are bound directly to the overlay,
       its close button and its (re-rendered) inner method cards,
       appendChild carries every listener across unchanged.
       ═══════════════════════════════════════════════════════ */

    function openModalOverlay(overlayEl) {
        if (!overlayEl) return;

        if (window.TechPeck && typeof window.TechPeck.openModalEl === 'function') {
            window.TechPeck.openModalEl(overlayEl);
            return;
        }

        if (overlayEl.parentNode !== document.body) document.body.appendChild(overlayEl);
        overlayEl.classList.add('tp-open');
        document.body.style.overflow = 'hidden';
    }

    function closeModalOverlay(overlayEl) {
        if (!overlayEl) return;

        if (window.TechPeck && typeof window.TechPeck.closeModalEl === 'function') {
            window.TechPeck.closeModalEl(overlayEl);
            return;
        }

        overlayEl.classList.remove('tp-open');
        document.body.style.overflow = '';
    }

    function openGuideModal() {
        openModalOverlay(els.guideModalOverlay);
    }

    function closeGuideModal() {
        closeModalOverlay(els.guideModalOverlay);
    }

    /* ═══════════════════════════════════════════════════════
       SLEEVE IMAGES — garment type + variant → Sleeve Right /
       Sleeve Left background images (NEW)
       ═══════════════════════════════════════════════════════ */

    /** Lowercases and strips spaces/hyphens/underscores for loose matching */
    function normalizeKey(str) {
        return String(str || '').toLowerCase().replace(/[\s\-_]/g, '');
    }

    /**
     * Looks up the Right/Left sleeve image pair for a garment type +
     * variant against SLEEVE_IMAGE_RULES. Returns null if the
     * combination isn't recognized yet (e.g. garment type/variant not
     * set) so callers can safely no-op instead of showing a broken image.
     */
    function getSleeveImages(garmentType, garmentVariant) {
        const typeKey = normalizeKey(garmentType);
        const variantKey = normalizeKey(garmentVariant);
        if (!typeKey) return null;

        for (let i = 0; i < SLEEVE_IMAGE_RULES.length; i++) {
            const rule = SLEEVE_IMAGE_RULES[i];
            if (rule.types.indexOf(typeKey) === -1) continue;
            if (rule.variants && rule.variants.indexOf(variantKey) === -1) continue;
            return { right: rule.right, left: rule.left };
        }
        return null;
    }

    /**
     * Resolves sides.sleeveRight.imgSrc / sides.sleeveLeft.imgSrc from
     * the current garment type + variant and, if one of the sleeve
     * views is on screen right now, repaints the canvas background to
     * match. Safe to call any time (before mount, before the garment
     * type/variant is known, etc.) — it just no-ops until it has enough
     * information to resolve a real image pair.
     */
    function updateSleeveImages() {
        const imgs = getSleeveImages(currentGarmentType, currentGarmentVariant);
        if (!imgs) return;

        sides.sleeveRight.imgSrc = imgs.right;
        sides.sleeveLeft.imgSrc = imgs.left;

        if (els.thumbSleeveRight) els.thumbSleeveRight.src = imgs.right;
        if (els.thumbSleeveLeft) els.thumbSleeveLeft.src = imgs.left;

        if (mounted && (currentSide === 'sleeveRight' || currentSide === 'sleeveLeft')) {
            loadBackground(currentSide);
        }
    }

    /* ═══════════════════════════════════════════════════════
       PRINTING / EMBELLISHMENT TYPE — card + modal (NEW)
       Everything below only ever touches design.printingType.
       It never reads or writes x/y/width/height/rotation/image.
       ═══════════════════════════════════════════════════════ */

    function methodImageSrc(method) {
        return method.image || `/images/printing-methods/${method.id}.jpg`;
    }

    function methodInitials(name) {
        return name
            .split(/\s+/)
            .filter(Boolean)
            .slice(0, 2)
            .map((w) => w[0].toUpperCase())
            .join('');
    }

    function methodThumbMarkup(method, extraClass) {
        return `
            <span class="tp-editor-printing-thumb${extraClass ? ' ' + extraClass : ''}" data-fallback="${escapeHtml(methodInitials(method.name))}">
                <img src="${methodImageSrc(method)}" alt="" loading="lazy"
                     onerror="this.onerror=null;this.remove();this.parentElement.classList.add('tp-editor-printing-thumb-fallback');">
            </span>`;
    }

    /** Right-side card: placeholder state, or populated state with thumb/name/desc + "Change Method" */
    function updatePrintingCardUI(design) {
        if (!els.printingCard) return;

        const method = design && design.printingType
            ? PRINTING_METHODS.find((m) => m.id === design.printingType.id)
            : null;

        els.printingCard.classList.toggle('has-selection', !!method);

        if (!method) {
            els.printingCardContent.innerHTML =
                '<span class="tp-editor-printing-placeholder">Select Printing / Embellishment Type</span>';
            return;
        }

        els.printingCardContent.innerHTML = `
            ${methodThumbMarkup(method)}
            <span class="tp-editor-printing-card-text">
                <span class="tp-editor-printing-card-name">${escapeHtml(method.name)}</span>
                <span class="tp-editor-printing-card-desc">${escapeHtml(method.description)}</span>
                <span class="tp-editor-printing-card-change">Change Method</span>
            </span>`;
    }

    function renderPrintingModalBody(design) {
        const selectedId = design && design.printingType ? design.printingType.id : null;

        const groupMarkup = (label, category) => {
            const items = PRINTING_METHODS.filter((m) => m.category === category);
            return `
                <p class="tp-editor-printing-group-label">${label}</p>
                <div class="tp-editor-printing-grid">
                    ${items.map((m) => `
                        <button type="button"
                                class="tp-editor-printing-method-card${m.id === selectedId ? ' selected' : ''}"
                                data-method-id="${m.id}">
                            ${methodThumbMarkup(m, 'tp-editor-printing-method-thumb')}
                            <span class="tp-editor-printing-method-info">
                                <span class="tp-editor-printing-method-name">${escapeHtml(m.name)}</span>
                                <span class="tp-editor-printing-method-desc">${escapeHtml(m.description)}</span>
                            </span>
                            ${m.id === selectedId ? `
                                <span class="tp-editor-printing-method-check">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </span>` : ''}
                        </button>
                    `).join('')}
                </div>`;
        };

        els.printingModalBody.innerHTML =
            groupMarkup('Printing Methods', 'Printing') +
            groupMarkup('Embellishment Methods', 'Embellishment');

        Array.from(els.printingModalBody.querySelectorAll('.tp-editor-printing-method-card')).forEach((card) => {
            card.addEventListener('click', () => selectPrintingType(card.dataset.methodId));
        });
    }

    function openPrintingModal() {
        const design = getSelectedDesign();
        if (!design) return; // card is only visible/clickable while an artwork is selected

        renderPrintingModalBody(design);
        openModalOverlay(els.printingModalOverlay);
    }

    function closePrintingModal() {
        closeModalOverlay(els.printingModalOverlay);
    }

    /**
     * Selection handler. Deliberately touches ONLY design.printingType —
     * position, size, rotation, image and node all stay exactly as they
     * were, and no re-render of the Konva layer happens here.
     */
    function selectPrintingType(methodId) {
        const design = getSelectedDesign();
        if (!design) {
            closePrintingModal();
            return;
        }

        const method = PRINTING_METHODS.find((m) => m.id === methodId);
        if (!method) return;

        design.printingType = { id: method.id, name: method.name };

        updatePrintingCardUI(design);
        closePrintingModal();
    }

    /* ═══════════════════════════════════════════════════════
       KONVA SETUP
       ═══════════════════════════════════════════════════════ */

    function initKonva() {
        stage = new Konva.Stage({
            container: 'tp-editor-stage',
            width: CANVAS_SIZE,
            height: CANVAS_SIZE
        });

        layer = new Konva.Layer();
        stage.add(layer);

        bgImageNode = new Konva.Image({ image: null, listening: false });
        layer.add(bgImageNode);

        transformer = new Konva.Transformer({
            rotateEnabled: true,
            enabledAnchors: ['top-left', 'top-right', 'bottom-left', 'bottom-right'],
            boundBoxFunc: (oldBox, newBox) => {
                if (Math.abs(newBox.width) < MIN_DESIGN_PX || Math.abs(newBox.height) < MIN_DESIGN_PX) {
                    return oldBox;
                }
                return newBox;
            }
        });
        layer.add(transformer);

        stage.on('click tap', (e) => {
            if (e.target === stage || e.target === bgImageNode) {
                selectDesign(null);
            }
        });

        layer.draw();
    }

    function loadBackground(side) {
        const src = sides[side].imgSrc;
        if (!src) {
            bgImageNode.image(null);
            bgImageNode.size({ width: 0, height: 0 });
            layer.batchDraw();
            return;
        }
        const imgEl = new Image();
        imgEl.crossOrigin = 'anonymous';
        imgEl.onload = () => {
            const scale = Math.min(CANVAS_SIZE / imgEl.width, CANVAS_SIZE / imgEl.height);
            const w = imgEl.width * scale;
            const h = imgEl.height * scale;
            bgImageNode.setAttrs({
                image: imgEl,
                width: w,
                height: h,
                x: (CANVAS_SIZE - w) / 2,
                y: (CANVAS_SIZE - h) / 2
            });
            bgImageNode.moveToBottom();
            layer.batchDraw();
        };
        imgEl.src = src;
    }

    /* ═══════════════════════════════════════════════════════
       PRODUCT IMAGE SYNC (reads from the builder header)
       ═══════════════════════════════════════════════════════ */

    function syncProductImages() {
        const frontEl = document.getElementById('tp-product-img-front');
        const backEl = document.getElementById('tp-product-img-back');
        const frontSrc = frontEl && frontEl.getAttribute('src') ? frontEl.src : '';
        const backSrc = backEl && backEl.getAttribute('src') ? backEl.src : '';

        if (frontSrc && frontSrc !== sides.front.imgSrc) {
            sides.front.imgSrc = frontSrc;
            if (currentSide === 'front') loadBackground('front');
        }
        if (backSrc && backSrc !== sides.back.imgSrc) {
            sides.back.imgSrc = backSrc;
            if (currentSide === 'back') loadBackground('back');
        }

        if (els.thumbFront && frontSrc) els.thumbFront.src = frontSrc;
        if (els.thumbBack && backSrc) els.thumbBack.src = backSrc;

        // First run: make sure the currently visible side actually paints
        if (!bgImageNode.image() && sides[currentSide].imgSrc) {
            loadBackground(currentSide);
        }
    }

    /* Allow techpeck.js to push images directly too, mirroring the
       TPStep7.setProductImage() hook, in case that wiring is added later. */
    function setProductImages(frontSrc, backSrc) {
        if (frontSrc) sides.front.imgSrc = frontSrc;
        if (backSrc) sides.back.imgSrc = backSrc;
        if (mounted) loadBackground(currentSide);
    }

    /**
     * Called by techpeck.js whenever the product type is known or
     * changes (e.g. from the Step 1 intake form). Used to pick the
     * correct placement-guide reference photo (top wear vs. bottom
     * wear) — has no effect on garment images, designs, or saved data.
     *
     * NEW — also drives Sleeve Right/Left image selection. Pass the
     * garment variant/fit as the optional second argument if you have
     * it at the same time (`setProductType(type, variant)`); otherwise
     * this also accepts a `type` object that already carries the
     * variant under `variant`/`fit`/`style`/`subtype`, and you can call
     * setGarmentVariant() separately whenever it becomes known.
     */
    function setProductType(type, variant) {
        currentProductType = type;
        currentGarmentType = extractTypeString(type);

        if (variant !== undefined) {
            currentGarmentVariant = variant;
        } else if (type && typeof type === 'object') {
            currentGarmentVariant = type.variant || type.fit || type.style || type.subtype || currentGarmentVariant;
        }

        if (mounted) {
            updateGuideImage();
            updateSleeveImages();
            updateSideTabVisibility(); // top wear ⇄ bottom wear changes which side tabs apply
        }
    }

    /**
     * Called by techpeck.js whenever the garment variant/fit (Regular /
     * Oversized / Raglan) is known or changes, independently of
     * setProductType(). Only affects Sleeve Right/Left image selection.
     */
    function setGarmentVariant(variant) {
        currentGarmentVariant = variant;
        if (mounted) updateSleeveImages();
    }

    /* ═══════════════════════════════════════════════════════
       SIDE SWITCHING
       ═══════════════════════════════════════════════════════ */

    /**
     * Bottom-wear products (Joggers, Sweatpants, Sweat Shorts, …) have no
     * sleeves, so the Sleeve Right / Sleeve Left tabs are hidden — not
     * removed — whenever the current product type is bottom wear, and
     * shown again for top wear. Detection reuses the existing
     * isBottomWear() helper + currentProductType, so it re-evaluates
     * automatically from setProductType().
     *
     * FIXED — Tank Top is topwear (isBottomWear() correctly returns
     * false for it), but it genuinely has no sleeves either, so it was
     * still showing the Sleeve Right/Left tabs. isNoSleeveTop() now
     * covers that case too, without touching isBottomWear() itself or
     * getGuideImgSrc() (the placement-guide image still treats a tank
     * top as topwear, which is correct).
     *
     * `hidden` alone isn't enough here: .tp-editor-side-tab sets
     * `display: flex` in the step-4 stylesheet, which beats the UA
     * [hidden] rule — hence the inline display too. Clearing it back to
     * '' restores the stylesheet's own value for top wear.
     */
    function updateSideTabVisibility() {
        if (!mounted || !els.sideTabs) return;

        const hideSleeves = isBottomWear(currentProductType) || isNoSleeveTop(currentProductType);

        els.sideTabs.forEach((btn) => {
            const side = btn.dataset.side;
            if (side !== 'sleeveRight' && side !== 'sleeveLeft') return;
            btn.hidden = hideSleeves;
            btn.style.display = hideSleeves ? 'none' : '';
        });

        // Never leave the editor sitting on a side the user can't see.
        if (hideSleeves && (currentSide === 'sleeveRight' || currentSide === 'sleeveLeft')) {
            switchSide('front');
        }
    }

    function switchSide(side) {
        if (side === currentSide || !sides[side]) return;

        sides[currentSide].designs.forEach((d) => {
            if (d.node) {
                d.node.destroy();
                d.node = null;
            }
        });
        transformer.nodes([]);
        selectedDesignId = null;

        currentSide = side;

        els.sideTabs.forEach((btn) => btn.classList.toggle('active', btn.dataset.side === side));

        loadBackground(side);
        sides[side].designs.forEach((d) => addNodeToLayer(d));
        transformer.moveToTop();
        layer.batchDraw();

        syncPropsPanel(null);
        renderLayers();
        updateHint();
    }

    /* ═══════════════════════════════════════════════════════
       FILE HANDLING
       ═══════════════════════════════════════════════════════ */

    function handleFiles(fileList, dropPoint) {
        Array.from(fileList).forEach((file, i) => {
            const ext = (file.name.split('.').pop() || '').toLowerCase();

            if (REFERENCE_ONLY_EXT.includes(ext)) {
                sides[currentSide].referenceFiles.push({ id: nextId(), name: file.name });
                renderLayers();
                return;
            }

            if (!RENDERABLE_EXT.includes(ext)) {
                alert(`"${file.name}" isn't a supported file type. Please upload PNG, SVG, AI or EPS.`);
                return;
            }

            readFileAsDataURL(file).then((dataUrl) => {
                const imgEl = new Image();
                imgEl.onload = () => {
                    const design = createDesign(imgEl, dataUrl, file.name, dropPoint && i === 0 ? dropPoint : null);
                    sides[currentSide].designs.push(design);
                    addNodeToLayer(design);
                    selectDesign(design.id);
                    layer.batchDraw();
                    renderLayers();
                    updateHint();
                };
                imgEl.onerror = () => alert(`Couldn't read "${file.name}" — the file may be corrupted.`);
                imgEl.src = dataUrl;
            });
        });
    }

    function readFileAsDataURL(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = () => resolve(reader.result);
            reader.onerror = reject;
            reader.readAsDataURL(file);
        });
    }

    function createDesign(imgEl, dataUrl, name, dropPoint) {
        const maxPx = DEFAULT_DESIGN_CM * PX_PER_CM;
        const naturalW = imgEl.width || 200;
        const naturalH = imgEl.height || 200;
        const scale = maxPx / Math.max(naturalW, naturalH);
        const width = naturalW * scale;
        const height = naturalH * scale;

        const x = dropPoint ? dropPoint.x - width / 2 : (CANVAS_SIZE - width) / 2;
        const y = dropPoint ? dropPoint.y - height / 2 : CANVAS_SIZE * 0.32;

        return {
            id: nextId(),
            name,
            dataUrl,
            imgEl,
            x,
            y,
            width,
            height,
            rotation: 0,
            // NEW — per-artwork printing/embellishment method. Old saved
            // artworks that predate this feature simply won't have this
            // key set on load, and every read path (updatePrintingCardUI,
            // getPayload) already treats a missing/null value as "none".
            printingType: null,
            node: null
        };
    }

    function nextId() {
        idCounter += 1;
        return 'art_' + idCounter;
    }

    /* ═══════════════════════════════════════════════════════
       CANVAS NODES
       ═══════════════════════════════════════════════════════ */

    function addNodeToLayer(design) {
        const node = new Konva.Image({
            image: design.imgEl,
            x: design.x,
            y: design.y,
            width: design.width,
            height: design.height,
            rotation: design.rotation,
            draggable: true
        });

        node.on('click tap', () => selectDesign(design.id));

        node.on('dragmove', () => {
            design.x = node.x();
            design.y = node.y();
            if (selectedDesignId === design.id) syncPropsPanel(design);
        });

        node.on('transformend', () => {
            const newWidth = Math.max(MIN_DESIGN_PX, node.width() * node.scaleX());
            const newHeight = Math.max(MIN_DESIGN_PX, node.height() * node.scaleY());
            node.setAttrs({ width: newWidth, height: newHeight, scaleX: 1, scaleY: 1 });
            design.width = newWidth;
            design.height = newHeight;
            design.rotation = node.rotation();
            design.x = node.x();
            design.y = node.y();
            syncPropsPanel(design);
            renderLayers();
        });

        node.on('dragend', () => renderLayers());

        layer.add(node);
        design.node = node;
        transformer.moveToTop();
    }

    function selectDesign(id) {
        selectedDesignId = id;
        const design = getSelectedDesign();

        if (design && design.node) {
            transformer.nodes([design.node]);
        } else {
            transformer.nodes([]);
        }
        layer.batchDraw();

        syncPropsPanel(design);
        highlightActiveLayerRow();
    }

    function getSelectedDesign() {
        return sides[currentSide].designs.find((d) => d.id === selectedDesignId) || null;
    }

    function deleteDesign(id) {
        const design = sides[currentSide].designs.find((d) => d.id === id);
        if (!design) return;

        if (design.node) design.node.destroy();
        if (selectedDesignId === id) {
            transformer.nodes([]);
            selectedDesignId = null;
        }
        sides[currentSide].designs = sides[currentSide].designs.filter((d) => d.id !== id);

        layer.batchDraw();
        syncPropsPanel(null);
        renderLayers();
        updateHint();
    }

    function removeReferenceFile(id) {
        sides[currentSide].referenceFiles = sides[currentSide].referenceFiles.filter((f) => f.id !== id);
        renderLayers();
    }

    /* ═══════════════════════════════════════════════════════
       PROPERTIES PANEL (cm inputs ↔ canvas)
       ═══════════════════════════════════════════════════════ */

    function syncPropsPanel(design) {
        if (!design) {
            els.props.style.display = 'none';
            updatePrintingCardUI(null); // reset card to placeholder state
            return;
        }
        els.props.style.display = 'block';
        els.propsThumb.src = design.dataUrl;
        els.propsName.textContent = design.name;
        els.widthInput.value = round1(design.width / PX_PER_CM);
        els.heightInput.value = round1(design.height / PX_PER_CM);
        els.hInput.value = round1(design.x / PX_PER_CM);
        els.vInput.value = round1(design.y / PX_PER_CM);
        els.rotInput.value = Math.round(design.rotation || 0);
        updatePrintingCardUI(design); // NEW — reflect this artwork's own printing type
    }

    function applyDimensionChange(which) {
        const design = getSelectedDesign();
        if (!design) return;

        const raw = which === 'width' ? els.widthInput.value : els.heightInput.value;
        const cm = parseFloat(raw);
        if (isNaN(cm) || cm <= 0) return;
        const px = Math.max(MIN_DESIGN_PX, cm * PX_PER_CM);
        const aspect = design.width / design.height;

        if (which === 'width') {
            design.width = px;
            if (lockAspect) design.height = px / aspect;
        } else {
            design.height = px;
            if (lockAspect) design.width = px * aspect;
        }

        if (design.node) {
            design.node.width(design.width);
            design.node.height(design.height);
            layer.batchDraw();
        }
        syncPropsPanel(design);
        renderLayers();
    }

    function applyPositionChange(axis) {
        const design = getSelectedDesign();
        if (!design) return;

        const raw = axis === 'x' ? els.hInput.value : els.vInput.value;
        const cm = parseFloat(raw);
        if (isNaN(cm)) return;
        const px = cm * PX_PER_CM;

        design[axis] = px;
        if (design.node) {
            if (axis === 'x') design.node.x(px);
            else design.node.y(px);
            layer.batchDraw();
        }
    }

    function applyRotationChange() {
        const design = getSelectedDesign();
        if (!design) return;
        const deg = parseFloat(els.rotInput.value);
        if (isNaN(deg)) return;
        design.rotation = deg;
        if (design.node) {
            design.node.rotation(deg);
            layer.batchDraw();
        }
    }

    /* ═══════════════════════════════════════════════════════
       LAYERS LIST
       ═══════════════════════════════════════════════════════ */

    function renderLayers() {
        const designs = sides[currentSide].designs;
        const refFiles = sides[currentSide].referenceFiles;
        els.layersCount.textContent = designs.length + refFiles.length;

        if (designs.length === 0 && refFiles.length === 0) {
            els.layersList.innerHTML = '<p class="tp-editor-layers-empty">No artwork placed on this side yet.</p>';
            return;
        }

        els.layersList.innerHTML = '';

        designs.forEach((d) => {
            const row = document.createElement('div');
            row.className = 'tp-editor-layer-row' + (d.id === selectedDesignId ? ' active' : '');
            row.dataset.id = d.id;
            row.innerHTML = `
                <img class="tp-editor-layer-thumb" src="${d.dataUrl}" alt="">
                <span class="tp-editor-layer-name">${escapeHtml(d.name)}</span>
                <button type="button" class="tp-editor-layer-remove" title="Remove">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>`;
            row.addEventListener('click', (e) => {
                if (e.target.closest('.tp-editor-layer-remove')) return;
                selectDesign(d.id);
            });
            row.querySelector('.tp-editor-layer-remove').addEventListener('click', () => deleteDesign(d.id));
            els.layersList.appendChild(row);
        });

        refFiles.forEach((f) => {
            const row = document.createElement('div');
            row.className = 'tp-editor-layer-row';
            row.innerHTML = `
                <span class="tp-editor-layer-badge">FILE</span>
                <span class="tp-editor-layer-name">${escapeHtml(f.name)} <span style="color:var(--text-light);font-weight:500;">(preview unavailable)</span></span>
                <button type="button" class="tp-editor-layer-remove" title="Remove">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>`;
            row.querySelector('.tp-editor-layer-remove').addEventListener('click', () => removeReferenceFile(f.id));
            els.layersList.appendChild(row);
        });
    }

    function highlightActiveLayerRow() {
        els.layersList.querySelectorAll('.tp-editor-layer-row').forEach((row) => {
            row.classList.toggle('active', row.dataset.id === selectedDesignId);
        });
    }

    function updateHint() {
        const hasArt = sides[currentSide].designs.length > 0;
        els.hint.classList.toggle('tp-hidden', hasArt);
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    /* ═══════════════════════════════════════════════════════
       EVENT BINDING
       ═══════════════════════════════════════════════════════ */

    function bindEvents() {
        els.sideTabs.forEach((btn) => {
            btn.addEventListener('click', () => switchSide(btn.dataset.side));
        });

        els.browseBtn.addEventListener('click', () => els.fileInput.click());
        els.uploadZone.addEventListener('click', (e) => {
            if (e.target === els.browseBtn) return;
            els.fileInput.click();
        });
        els.fileInput.addEventListener('change', (e) => {
            if (e.target.files && e.target.files.length) handleFiles(e.target.files);
            e.target.value = '';
        });

        ['dragenter', 'dragover'].forEach((evt) => {
            els.uploadZone.addEventListener(evt, (e) => {
                e.preventDefault();
                els.uploadZone.classList.add('tp-dragover');
            });
            els.wrap.addEventListener(evt, (e) => {
                e.preventDefault();
                els.wrap.classList.add('tp-dragover');
            });
        });
        ['dragleave', 'drop'].forEach((evt) => {
            els.uploadZone.addEventListener(evt, () => els.uploadZone.classList.remove('tp-dragover'));
            els.wrap.addEventListener(evt, () => els.wrap.classList.remove('tp-dragover'));
        });

        els.uploadZone.addEventListener('drop', (e) => {
            e.preventDefault();
            if (e.dataTransfer.files && e.dataTransfer.files.length) handleFiles(e.dataTransfer.files);
        });

        els.wrap.addEventListener('drop', (e) => {
            e.preventDefault();
            if (!e.dataTransfer.files || !e.dataTransfer.files.length) return;
            const rect = els.stageContainer.getBoundingClientRect();
            const dropPoint = { x: e.clientX - rect.left, y: e.clientY - rect.top };
            handleFiles(e.dataTransfer.files, dropPoint);
        });

        // Placement guide — open/close the full-size lightbox
        els.guideImgWrap.addEventListener('click', openGuideModal);
        els.guideImgWrap.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openGuideModal();
            }
        });
        els.guideModalClose.addEventListener('click', closeGuideModal);
        els.guideModalOverlay.addEventListener('click', (e) => {
            if (e.target === els.guideModalOverlay) closeGuideModal();
        });

        // NEW — Printing / Embellishment Type card + modal
        els.printingCard.addEventListener('click', openPrintingModal);
        els.printingModalClose.addEventListener('click', closePrintingModal);
        els.printingModalOverlay.addEventListener('click', (e) => {
            if (e.target === els.printingModalOverlay) closePrintingModal();
        });

        els.widthInput.addEventListener('input', () => applyDimensionChange('width'));
        els.heightInput.addEventListener('input', () => applyDimensionChange('height'));
        els.hInput.addEventListener('input', () => applyPositionChange('x'));
        els.vInput.addEventListener('input', () => applyPositionChange('y'));
        els.rotInput.addEventListener('input', () => applyRotationChange());
        els.lockAspect.addEventListener('change', () => {
            lockAspect = els.lockAspect.checked;
        });

        els.propsDelete.addEventListener('click', () => {
            if (selectedDesignId) deleteDesign(selectedDesignId);
        });

        document.addEventListener('keydown', (e) => {
            if (!mounted) return;

            if (e.key === 'Escape' && els.printingModalOverlay.classList.contains('tp-open')) {
                closePrintingModal();
                return;
            }

            if (e.key === 'Escape' && els.guideModalOverlay.classList.contains('tp-open')) {
                closeGuideModal();
                return;
            }

            if (!selectedDesignId) return;
            const tag = (e.target.tagName || '').toLowerCase();
            if (tag === 'input' || tag === 'textarea') return;
            if (e.key === 'Delete' || e.key === 'Backspace') {
                e.preventDefault();
                deleteDesign(selectedDesignId);
            }
        });
    }

    /* ═══════════════════════════════════════════════════════
       BOOT
       ═══════════════════════════════════════════════════════ */

    // Step 4 is initialized on-demand by techpeck.js (via
    // notifyStepChange → TPStep4.init()) whenever the user switches to
    // this tab, so there's no DOMContentLoaded auto-init here — the
    // #tp-step4-content mount point may not even exist yet at load time.

    return {
        init,
        reset,
        getData: getPayload,
        getPayload,
        // Restores a previously saved payload (Edit / Continue) — mirror
        // of getPayload(). Called by techpack-persistence.js.
        loadData,
        setProductImages,
        setProductType,
        // NEW
        setGarmentVariant
    };
})();