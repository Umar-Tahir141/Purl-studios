/**
 * resources/js/step-7.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Construction step
 *
 * Exposes a single global module: window.TPStep7
 * Loaded via @vite(['resources/js/step-7.js']) in techpeck.blade.php.
 *
 * NOTE ON NUMBERING: this module is called TPStep7 to avoid renaming
 * any of the existing TPStep1..TPStep6 modules. WHERE this step
 * visually appears in the builder (currently 4th, right after Trims)
 * is controlled entirely by include order in techpeck.blade.php and
 * state.tabIds/tabNames in techpeck.js.
 *
 * ─────────────────────────────────────────────────────────
 * WHAT CHANGED (this revision)
 * ─────────────────────────────────────────────────────────
 * 1. Pins → static chart images (previous revision).
 * 2. NOW: charts + point labels are keyed by VARIANT, not just
 *    product type — same system step-2.js already uses for
 *    MEASUREMENT_SETS (regularfit / boxyfit / raglonfit / polofit /
 *    polo_oversized / polo_raglan / hoodiefit / zipHoodie / etc).
 *    "Regular", "Oversized" and "Raglan" versions of the same product
 *    type now get their own chart image AND their own construction
 *    point labels (a raglan T-shirt has a raglan seam instead of a
 *    shoulder seam, for example).
 *
 * Variant detection uses the exact same mechanism as step-2.js:
 * techpeck.js stamps the PRODUCT_VARIANTS key onto
 * #tp-product-variant as `data-variant-key` the moment a product is
 * selected. detectVariantKey() below reads that first; if it's not
 * present yet (older/unstamped data) it falls back to fuzzy text/
 * image matching, same fallback style as step-2.js.
 *
 * `state.productType` (set via TPStep7.setProductType(), called from
 * techpeck.js on intake submit — unchanged contract) is kept
 * separately and ONLY used to sort the stitch-picker's "Recommended"
 * badge (stitches whose `usedFor` array includes that product type
 * label) — it no longer drives the chart image or point labels.
 *
 * WHAT THIS STEP DOES
 * ────────────────────
 * Left side  → the static construction chart image for the current
 *              variant (labels already drawn on the image).
 * Right side → an "Annotation" list — each row shows the label +
 *              whichever stitch the user has assigned, or a
 *              "Tap to select" placeholder if nothing is picked yet.
 * Clicking a right-side row → opens a popup with the full stitch
 * catalog (image + name) for that variant's category (Topwear /
 * Bottomwear). Clicking a stitch card assigns it to that point and
 * closes the popup.
 *
 * Called from techpeck.js:
 *   - TPStep7.init()             → whenever this tab becomes active
 *                                   (this is also where variant
 *                                   detection now happens, same as
 *                                   step-2.js's init())
 *   - TPStep7.setProductType()   → right after the intake form is
 *                                   submitted; only feeds the
 *                                   "Recommended" stitch sort now
 *   - TPStep7.setProductImage()  → kept for backward compatibility,
 *                                   no-op (see note on the function)
 *   - TPStep7.getData()          → when saving the tech pack
 *
 * Markup lives in: resources/views/techpeck-partials/step-7.blade.php
 * ─────────────────────────────────────────────────────────
 */

window.TPStep7 = (function () {

    /* ═══════════════════════════════════════════════════════
       STITCH CATALOG
       Every image below lives in /images/<name>.png — filenames
       match exactly what design provided.
       ═══════════════════════════════════════════════════════ */

    const TOPWEAR_STITCHES = [
        // ── General stitching (relevant everywhere on a topwear garment) ──
        {
            key: 'single_needle_topstitch',
            name: 'Single-Needle Top Stitch',
            img: '/images/single-needle-stitch.png',
            group: 'general',
            code: '301',
            desc: 'Used for general stitching and decorative top stitching.'
        },
        {
            key: 'double_needle_topstitch',
            name: 'Double-Needle Top Stitch',
            img: '/images/double-needle-topstitch.png',
            group: 'general',
            code: '602',
            desc: 'Used on hems, cuffs and waistbands for durability and a clean look.'
        },
        {
            key: 'cover_stitch_flatlock',
            name: 'Cover Stitch (Flatlock)',
            img: '/images/flat-lock.png',
            group: 'general',
            code: '605/607',
            desc: 'Used for hemming and seaming — provides stretch and durability.'
        },
        {
            key: 'overlock_3thread',
            name: 'Overlock (3 Thread)',
            img: '/images/3-thread.png',
            group: 'general',
            code: '504',
            desc: 'Used to finish raw edges and prevent fraying — neat inside finish.'
        },
        {
            key: 'flatlock_seam',
            name: 'FlatLock Seam',
            img: '/images/flatlock-seam-s.png',
            group: 'general',
            code: '514',
            desc: 'Strong, flat seam used in activewear to prevent chafing.'
        },
        {
            key: 'chain_stitch_hem',
            name: 'Chain Stitch (Hem Stitch)',
            img: '/images/Hem-stich.png',
            group: 'general',
            code: '401',
            desc: 'Used for hemming T-shirts and lightweight knits — allows better stretch.'
        },

        // ── Special / product-specific stitching ──
        {
            key: 'raglan_seam',
            name: 'Raglan Seam',
            img: '/images/raglan-seam.png',
            group: 'special',
            usedFor: ['T-Shirt', 'Longsleeve shirt', 'Sweatshirt'],
            desc: 'Seam runs from neckline to underarm in one piece — ease and style.'
        },
        {
            key: 'binding_tape',
            name: 'Binding Tape',
            img: '/images/binding-tape.png',
            group: 'special',
            usedFor: ['T-Shirt', 'V Neck', 'Tank top'],
            desc: 'Used to finish the neckline for durability and a clean appearance.'
        },
        {
            key: 'shoulder_taping',
            name: 'Shoulder Taping',
            img: '/images/shoulder-taping.png',
            group: 'special',
            usedFor: ['T-Shirt', 'Hoodie', 'Sweatshirt', 'Zip hoodie'],
            desc: 'Taping on the shoulder seam prevents stretching and keeps shape.'
        },
        {
            key: 'rib_waistband_attachment',
            name: 'Waistband / Rib Attachment',
            img: '/images/rib-binding.png',
            group: 'special',
            usedFor: ['Hoodie', 'Sweatshirt', 'Zip hoodie'],
            desc: 'Rib binding attached at the hem — used as a hoodie waistband for elasticity.'
        },
        {
            key: 'cuff_attachment',
            name: 'Cuff Attachment',
            img: '/images/cuff-attachment.png',
            group: 'special',
            usedFor: ['Hoodie', 'Sweatshirt', 'Zip hoodie'],
            desc: 'Elastic rib cuff attached to the sleeve opening for a snug, comfortable fit.'
        },
        {
            key: 'kangaroo_pocket',
            name: 'Kangaroo Pocket Stitch',
            img: '/images/kangroo-pocket-stitch.png',
            group: 'special',
            usedFor: ['Hoodie', 'Zip hoodie'],
            desc: 'Pocket edges are top stitched and bartacked for strength and durability.'
        },
        {
            key: 'hood_attachment',
            name: 'Hood Attachment',
            img: '/images/hood-attachment.png',
            group: 'special',
            usedFor: ['Hoodie', 'Zip hoodie'],
            desc: 'Hood joined with cover stitch for strength.'
        },
        {
            key: 'single_hem_finish',
            name: 'Single Needle Hem',
            img: '/images/double-hem.png',
            group: 'special',
            usedFor: ['T-Shirt', 'Sweatshirt'],
            desc: 'Clean Hem with single needle stitching.'
        },
        {
            key: 'double_hem_finish',
            name: 'Double Needle Hem',
            img: '/images/single-hem.png',
            group: 'special',
            usedFor: ['V Neck'],
            desc: 'Durable hem with double needle stitching.'
        },
        {
            key: 'cover_hem_finish',
            name: 'Cover StitchHem',
            img: '/images/cover-hem.png',
            group: 'special',
            usedFor: ['V Neck'],
            desc: 'Professional finish with cover stitching.'
        },
        {
            key: 'wristband_rib',
            name: 'Wristband Rib',
            img: '/images/wristband-rib.png',
            group: 'special',
            usedFor: ['Hoodie', 'Sweatshirt', 'Zip hoodie'],
            desc: 'Rib attached at the sleeve end with stretch for comfort and fit.'
        },
        //  {
        //     key: 'side_pocket',
        //     name: 'Side Pocket',
        //     img: '/images/side-pocket.png',
        //     group: 'special',
        //     usedFor: ['Sweatpants', 'Sweatshorts', 'Joggers'],
        //     desc: 'Regular side pocket with clean finish.'
        // },
        // {
        //     key: 'zipper_pocket',
        //     name: 'Zipper Pocket',
        //     img: '/images/zipper-pocket.png',
        //     group: 'special',
        //     usedFor: ['Sweatpants', 'Sweatshorts', 'Joggers'],
        //     desc: 'Zipper pocket for a secure and convenient storage solution.'
        // },
        // {
        //     key: 'cargo_pocket',
        //     name: 'Cargo Pocket',
        //     img: '/images/cargo-pocket.png',
        //     group: 'special',
        //     usedFor: ['Sweatpants', 'Sweatshorts', 'Joggers'],
        //     desc: 'Cargo pocket with a flap and a stitch.'
        // },
        // {
        //     key: 'back_pocket',
        //     name: 'Back Pocket',
        //     img: '/images/back-pocket.png',
        //     group: 'special',
        //     usedFor: ['Sweatpants', 'Sweatshorts', 'Joggers'],
        //     desc: 'Patch pocket on back with topstitch.'
        // }
    ];

    const BOTTOMWEAR_STITCHES = [
        // ── General stitching ──
        {
            key: 'plain_seam',
            name: 'Plain Seam',
            img: '/images/plain-seam.png',
            group: 'general',
            code: '301',
            desc: 'Standard seam for general construction.'
        },
        {
            key: 'overlock_seam',
            name: 'Overlock Seam',
            img: '/images/overlockseam.png',
            group: 'general',
            code: '504/514',
            desc: 'Overlock for durability and a clean finish.'
        },
        {
            key: 'flatlock_seam_b',
            name: 'Flatlock Seam',
            img: '/images/flatlock-seam.png',
            group: 'general',
            code: '514',
            desc: 'Flat, strong and comfortable seam.'
        },
        {
            key: 'french_seam',
            name: 'French Seam',
            img: '/images/french-seam.png',
            group: 'general',
            desc: 'Enclosed seam for a premium finish.'
        },
        {
            key: 'bound_seam',
            name: 'Bound Seam',
            img: '/images/bound-seam.png',
            group: 'general',
            desc: 'Bound edge for a clean and durable inside finish.'
        },
        {
            key: 'felled_seam',
            name: 'Felled Seam',
            img: '/images/felled-seam.png',
            group: 'general',
            desc: 'Strong seam with an enclosed raw edge.'
        },
        {
            key: 'single_needle_hem',
            name: 'Single Needle Hem',
            img: '/images/single-needle-hem.png',
            group: 'general',
            desc: 'Clean hem with single needle stitching.'
        },
        {
            key: 'double_needle_hem',
            name: 'Double Needle Hem',
            img: '/images/double-needle-hem.png',
            group: 'general',
            code: '602',
            desc: 'Durable hem with double needle stitching.'
        },
        {
            key: 'cover_stitch_hem',
            name: 'Cover Stitch Hem',
            img: '/images/cover-stich-hem.png',
            group: 'general',
            code: '605',
            desc: 'Professional finish with cover stitching.'
        },
        {
            key: 'rib_hem',
            name: 'Rib Hem',
            img: '/images/wristband-rib.png',
            group: 'general',
            desc: 'Rib attached at the hem for a better fit — used as a jogger/sweatpant waistband or ankle cuff.'
        },

        // ── Pockets / special ──
        {
            key: 'side_pocket',
            name: 'Side Pocket',
            img: '/images/side-pocket.png',
            group: 'special',
            usedFor: ['Sweat pants', 'Joggers', 'Sweat shorts'],
            desc: 'Regular side pocket with clean finish.'
        },
        {
            key: 'back_pocket',
            name: 'Back Pocket',
            img: '/images/back-pocket.png',
            group: 'special',
            usedFor: ['Sweat pants', 'Joggers'],
            desc: 'Patch pocket on the back with top stitch.'
        },
        {
            key: 'zipper_pocket',
            name: 'Zipper Pocket',
            img: '/images/zipper-pocket.png',
            group: 'special',
            usedFor: ['Sweat pants', 'Joggers'],
            desc: 'Zipper pocket for secure storage.'
        },
        {
            key: 'cargo_pocket',
            name: 'Cargo Pocket',
            img: '/images/cargo-pocket.png',
            group: 'special',
            usedFor: ['Sweat pants', 'Joggers'],
            desc: 'Cargo pocket with flap and stitch.'
        }
    ];

    const STITCH_CATALOG = {
        topwear: TOPWEAR_STITCHES,
        bottomwear: BOTTOMWEAR_STITCHES
    };

    /* ═══════════════════════════════════════════════════════
       CONSTRUCTION DATA — keyed by VARIANT, exactly matching the
       keys used in step-2.js's MEASUREMENT_SETS (regularfit,
       boxyfit, raglonfit, polofit, polo_oversized, polo_raglan,
       hoodiefit, zipHoodie, etc). Each entry has:
         - label     : display name (for reference only)
         - category  : 'topwear' | 'bottomwear' — picks the stitch catalog
         - chart     : PLACEHOLDER path to the pre-made construction
                       chart image for this exact variant. Replace
                       with your real files — put them in
                       /public/images/construction-charts/ (or wherever
                       you like) and just update the path string.
         - points    : [{id, label}] — right-hand annotation list AND
                       stitch-modal title for this variant. Labels are
                       written per-variant so a Raglan garment shows
                       "Raglan seam" instead of "Shoulder seam", etc.
       ═══════════════════════════════════════════════════════ */

    const CONSTRUCTION_DATA = {

        // ── T-Shirt family ──────────────────────────────────
        regularfit: {
            label: 'Regular Fit',
            category: 'topwear',
            chart: '/images/T-regularfit-chart.png',
            points: [
                { id: 'A', label: 'Neckline / rib finish' },
                { id: 'B', label: 'Shoulder seam' },
                { id: 'C', label: 'Armhole seam' },
                { id: 'D', label: 'Sleeve hem' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve hem (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        boxyfit: {
            label: 'Boxy / Oversized Fit',
            category: 'topwear',
            chart: '/images/boxyfit-construction.jpeg',
            points: [
                { id: 'A', label: 'Neckline / rib finish' },
                { id: 'B', label: 'Dropped shoulder seam' },
                { id: 'C', label: 'Wide armhole seam' },
                { id: 'D', label: 'Sleeve hem' },
                { id: 'E', label: 'Boxy side seam' },
                { id: 'F', label: 'Sleeve hem (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        raglonfit: {
            label: 'Raglan Fit',
            category: 'topwear',
            chart: '/images/T-raglanfit-chart.png',
            points: [
                { id: 'A', label: 'Neckline / rib finish' },
                { id: 'B', label: 'Raglan seam (neck to underarm)' },
                { id: 'C', label: 'Raglan sleeve seam' },
                { id: 'D', label: 'Sleeve hem' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve hem (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },

        // ── Polo family ──────────────────────────────────────
        polofit: {
            label: 'Polo Regular',
            category: 'topwear',
            chart: '/images/polo-regular-con.png',
            points: [
                { id: 'A', label: 'Collar attachment' },
                { id: 'B', label: 'Placket & button stand' },
                { id: 'C', label: 'Shoulder seam' },
                { id: 'D', label: 'Armhole seam' },
                { id: 'E', label: 'Sleeve hem' },
                { id: 'F', label: 'Side seam' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        polo_oversized: {
            label: 'Polo Oversized',
            category: 'topwear',
            chart: '/images/polo-oversize-con.png',
            points: [
                { id: 'A', label: 'Collar attachment' },
                { id: 'B', label: 'Placket & button stand' },
                { id: 'C', label: 'Dropped shoulder seam' },
                { id: 'D', label: 'Wide armhole seam' },
                { id: 'E', label: 'Sleeve hem' },
                { id: 'F', label: 'Boxy side seam' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        polo_raglan: {
            label: 'Polo Raglan',
            category: 'topwear',
            chart: '/images/polo-raglan-con.png',
            points: [
                { id: 'A', label: 'Collar attachment' },
                { id: 'B', label: 'Placket & button stand' },
                { id: 'C', label: 'Raglan seam (neck to underarm)' },
                { id: 'D', label: 'Raglan sleeve seam' },
                { id: 'E', label: 'Sleeve hem' },
                { id: 'F', label: 'Side seam' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },

        // ── Long Sleeve ──────────────────────────────────────
        longseleevefit: {
            label: 'Long Sleeve Regular',
            category: 'topwear',
            chart: '/images/long-sleeve-con.png',
            points: [
                { id: 'A', label: 'Neckline / rib finish' },
                { id: 'B', label: 'Shoulder seam' },
                { id: 'C', label: 'Armhole seam' },
                { id: 'D', label: 'Sleeve cuff' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve cuff (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        longsleeve_oversized: {
            label: 'Long Sleeve Oversized',
            category: 'topwear',
            chart: '/images/longsleeve-oversized-construction.jpeg',
            points: [
                { id: 'A', label: 'Neckline / rib finish' },
                { id: 'B', label: 'Dropped shoulder seam' },
                { id: 'C', label: 'Wide armhole seam' },
                { id: 'D', label: 'Sleeve cuff' },
                { id: 'E', label: 'Boxy side seam' },
                { id: 'F', label: 'Sleeve cuff (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        longsleeve_raglan: {
            label: 'Long Sleeve Raglan',
            category: 'topwear',
            chart: '/images/longsleeve-vneck-construction.jpeg',
            points: [
                { id: 'A', label: 'Neckline / rib finish' },
                { id: 'B', label: 'Raglan seam (neck to underarm)' },
                { id: 'C', label: 'Raglan sleeve seam' },
                { id: 'D', label: 'Sleeve cuff' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve cuff (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },

        // ── Hoodie / Zip Hoodie ──────────────────────────────
        hoodiefit: {
            label: 'Hoodie',
            category: 'topwear',
            chart: '/images/hoodie-con.png',
            points: [
                { id: 'A', label: 'Hood attachment' },
                { id: 'B', label: 'Shoulder seam' },
                { id: 'C', label: 'Armhole seam' },
                { id: 'D', label: 'Cuff attachment' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Kangaroo pocket' },
                { id: 'G', label: 'Waistband / rib hem' },
                { id: 'H', label: 'Sleeve seam' },
            ],
        },
        zipHoodie: {
            label: 'Zip Hoodie',
            category: 'topwear',
            chart: '/images/zipper-hoodie-con.png',
            points: [
                { id: 'A', label: 'Hood attachment' },
                { id: 'B', label: 'Zipper & placket' },
                { id: 'C', label: 'Shoulder seam' },
                { id: 'D', label: 'Armhole seam' },
                { id: 'E', label: 'Cuff attachment' },
                { id: 'F', label: 'Side seam' },
                { id: 'G', label: 'Kangaroo pocket' },
                { id: 'H', label: 'Waistband / rib hem' },
            ],
        },

        // ── Sweatshirt family ────────────────────────────────
        sweatshirt_regular: {
            label: 'Sweatshirt Regular',
            category: 'topwear',
            chart: '/images/sweatshirt-regular-con.png',
            points: [
                { id: 'A', label: 'Neck rib finish' },
                { id: 'B', label: 'Shoulder seam' },
                { id: 'C', label: 'Armhole seam' },
                { id: 'D', label: 'Cuff attachment' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve seam' },
                { id: 'G', label: 'Waistband / rib hem' },
            ],
        },
        sweatshirt_oversized: {
            label: 'Sweatshirt Oversized',
            category: 'topwear',
            chart: '/images/sweatshirt-oversize-con.png',
            points: [
                { id: 'A', label: 'Neck rib finish' },
                { id: 'B', label: 'Dropped shoulder seam' },
                { id: 'C', label: 'Wide armhole seam' },
                { id: 'D', label: 'Cuff attachment' },
                { id: 'E', label: 'Boxy side seam' },
                { id: 'F', label: 'Sleeve seam' },
                { id: 'G', label: 'Waistband / rib hem' },
            ],
        },
        sweatshirt_raglan: {
            label: 'Sweatshirt Raglan',
            category: 'topwear',
            chart: '/images/sweatshirt-raglan-con.png',
            points: [
                { id: 'A', label: 'Neck rib finish' },
                { id: 'B', label: 'Raglan seam (neck to underarm)' },
                { id: 'C', label: 'Raglan sleeve seam' },
                { id: 'D', label: 'Cuff attachment' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve seam' },
                { id: 'G', label: 'Waistband / rib hem' },
            ],
        },

        // ── V Neck family ────────────────────────────────────
        vneck_regular: {
            label: 'V-Neck Regular',
            category: 'topwear',
            chart: '/images/vneck-regular-con.png',
            points: [
                { id: 'A', label: 'V-neck rib finish' },
                { id: 'B', label: 'Shoulder seam' },
                { id: 'C', label: 'Armhole seam' },
                { id: 'D', label: 'Sleeve hem' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve hem (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        vneck_oversized: {
            label: 'V-Neck Oversized',
            category: 'topwear',
            chart: '/images/vneck-oversized-chart.png',
            points: [
                { id: 'A', label: 'V-neck rib finish' },
                { id: 'B', label: 'Dropped shoulder seam' },
                { id: 'C', label: 'Wide armhole seam' },
                { id: 'D', label: 'Sleeve hem' },
                { id: 'E', label: 'Boxy side seam' },
                { id: 'F', label: 'Sleeve hem (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        vneck_raglan: {
            label: 'V-Neck Raglan',
            category: 'topwear',
            chart: '/images/vneck-raglan-con.png',
            points: [
                { id: 'A', label: 'V-neck rib finish' },
                { id: 'B', label: 'Raglan seam (neck to underarm)' },
                { id: 'C', label: 'Raglan sleeve seam' },
                { id: 'D', label: 'Sleeve hem' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve hem (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },

        // ── Drop Shoulder family ─────────────────────────────
        dropshoulderfit: {
            label: 'Drop Shoulder Regular',
            category: 'topwear',
            chart: '/images/dropshoulder-regular-chart.png',
            points: [
                { id: 'A', label: 'Neckline finish' },
                { id: 'B', label: 'Dropped shoulder seam' },
                { id: 'C', label: 'Armhole seam' },
                { id: 'D', label: 'Sleeve hem' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve hem (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        dropshoulder_oversized: {
            label: 'Drop Shoulder Oversized',
            category: 'topwear',
            chart: '/images/dropshoulder-oversized-chart.png',
            points: [
                { id: 'A', label: 'Neckline finish' },
                { id: 'B', label: 'Extra-dropped shoulder seam' },
                { id: 'C', label: 'Wide armhole seam' },
                { id: 'D', label: 'Sleeve hem' },
                { id: 'E', label: 'Boxy side seam' },
                { id: 'F', label: 'Sleeve hem (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },
        dropshoulder_raglan: {
            label: 'Drop Shoulder Raglan',
            category: 'topwear',
            chart: '/images/dropshoulder-raglan-con.png',
            points: [
                { id: 'A', label: 'Neckline finish' },
                { id: 'B', label: 'Raglan seam (neck to underarm)' },
                { id: 'C', label: 'Raglan sleeve seam' },
                { id: 'D', label: 'Sleeve hem' },
                { id: 'E', label: 'Side seam' },
                { id: 'F', label: 'Sleeve hem (opposite)' },
                { id: 'G', label: 'Bottom hem' },
            ],
        },

        // ── Tank Top ─────────────────────────────────────────
        tanktopfit: {
            label: 'Tank Top',
            category: 'topwear',
            chart: '/images/tank-con.png',
            points: [
                { id: 'A', label: 'Collar / neck binding' },
                { id: 'B', label: 'Shoulder strap seam' },
                { id: 'C', label: 'Armhole binding' },
                { id: 'D', label: 'Side seam' },
                { id: 'E', label: 'Bottom hem' },
            ],
        },

        // ── Bottoms ──────────────────────────────────────────
        sweatpantsfit: {
            label: 'Sweatpants',
            category: 'bottomwear',
            chart: '/images/sweatpant-con.png',
            points: [
                { id: 'A', label: 'Waistband' },
                { id: 'B', label: 'Side pocket' },
                { id: 'C', label: 'Side seam' },
                { id: 'D', label: 'Back pocket' },
                { id: 'E', label: 'Inseam' },
                { id: 'F', label: 'Leg opening / rib cuff' },
            ],
        },
        joggersfit: {
            label: 'Joggers',
            category: 'bottomwear',
            chart: '/images/jogger-con.png',
            points: [
                { id: 'A', label: 'Waistband' },
                { id: 'B', label: 'Side pocket' },
                { id: 'C', label: 'Side seam' },
                { id: 'D', label: 'Back pocket' },
                { id: 'E', label: 'Inseam' },
                { id: 'F', label: 'Ankle cuff / rib hem' },
            ],
        },
        shortsfit: {
            label: 'Sweat Shorts',
            category: 'bottomwear',
            chart: '/images/sweatshort-con.png',
            points: [
                { id: 'A', label: 'Waistband' },
                { id: 'B', label: 'Side pocket' },
                { id: 'C', label: 'Side seam' },
                { id: 'D', label: 'Inseam' },
                { id: 'E', label: 'Leg hem' },
            ],
        },
    };

    const DEFAULT_VARIANT_KEY = 'regularfit';

    /* ═══════════════════════════════════════════════════════
       STATE
       ═══════════════════════════════════════════════════════ */

    let state = {
        productType: null,     // set via setProductType() — only used for
                                // "Recommended" stitch sorting now
        variantKey: null,      // drives chart image + point labels
        category: 'topwear',
        chartImg: null,
        points: [],             // [{id,label}]
        assignments: {}          // { pointId: stitchKey }
    };

    let els = {};
    let activePointId = null;

    /* ═══════════════════════════════════════════════════════
       DOM CACHING
       ═══════════════════════════════════════════════════════ */

    function cacheElements() {
        els.imageWrap = document.getElementById('tp-con-image-wrap');
        els.chartImg = document.getElementById('tp-con-chart-img');
        els.list = document.getElementById('tp-con-list');
        els.modalRoot = document.getElementById('tp-con-modal-root');
        els.emptyState = document.getElementById('tp-con-empty');
    }

    function findStitch(key) {
        if (!key) return null;
        const list = STITCH_CATALOG[state.category] || [];
        return list.find(s => s.key === key) || null;
    }

    /* ═══════════════════════════════════════════════════════
       VARIANT DETECTION
       Same mechanism as step-2.js's detectVariantKey(): reads the
       stamped data-variant-key off #tp-product-variant first (set by
       techpeck.js the moment a product is selected), then falls back
       to fuzzy text/image matching for older/unstamped data.
       ═══════════════════════════════════════════════════════ */

    function detectVariantKey() {
        const variantEl = document.getElementById('tp-product-variant');

        const stampedKey = variantEl ? variantEl.dataset.variantKey : '';
        if (stampedKey && CONSTRUCTION_DATA[stampedKey]) {
            return stampedKey;
        }

        const text = variantEl ? variantEl.textContent.trim().toLowerCase() : '';
        if (text.includes('boxy') || text.includes('oversized')) {
            if (text.includes('polo')) return 'polo_oversized';
            if (text.includes('drop')) return 'dropshoulder_oversized';
            if (text.includes('long')) return 'longsleeve_oversized';
            if (text.includes('sweatshirt')) return 'sweatshirt_oversized';
            if (text.includes('v neck') || text.includes('vneck')) return 'vneck_oversized';
            return 'boxyfit';
        }
        if (text.includes('raglan') || text.includes('raglon')) {
            if (text.includes('polo')) return 'polo_raglan';
            if (text.includes('drop')) return 'dropshoulder_raglan';
            if (text.includes('long')) return 'longsleeve_raglan';
            if (text.includes('sweatshirt')) return 'sweatshirt_raglan';
            if (text.includes('v neck') || text.includes('vneck')) return 'vneck_raglan';
            return 'raglonfit';
        }
        if (text.includes('polo')) return 'polofit';
        if (text.includes('longseleeve') || text.includes('long sleeve')) return 'longseleevefit';
        if (text.includes('zip hoodie') || text.includes('ziphoodie')) return 'zipHoodie';
        if (text.includes('hoodie')) return 'hoodiefit';
        if (text.includes('sweatshirt')) return 'sweatshirt_regular';
        if (text.includes('v neck') || text.includes('vneck')) return 'vneck_regular';
        if (text.includes('dropshoulder') || text.includes('drop shoulder')) return 'dropshoulderfit';
        if (text.includes('sweatpant')) return 'sweatpantsfit';
        if (text.includes('jogger')) return 'joggersfit';
        if (text.includes('tank')) return 'tanktopfit';
        if (text.includes('short')) return 'shortsfit';
        if (text.includes('regular')) return 'regularfit';

        const imgEl = document.getElementById('tp-product-img-front');
        const src = imgEl ? (imgEl.getAttribute('src') || '').toLowerCase() : '';
        if (src.includes('boxy')) return 'boxyfit';
        if (src.includes('raglan') || src.includes('raglon')) return 'raglonfit';
        if (src.includes('polo')) return 'polofit';
        if (src.includes('longseleeve')) return 'longseleevefit';
        if (src.includes('hoodie')) return 'hoodiefit';
        if (src.includes('dropshoulder')) return 'dropshoulderfit';
        if (src.includes('sweatpant')) return 'sweatpantsfit';
        if (src.includes('jogger')) return 'joggersfit';
        if (src.includes('tanktop')) return 'tanktopfit';
        if (src.includes('short')) return 'shortsfit';
        if (src.includes('regular')) return 'regularfit';

        return DEFAULT_VARIANT_KEY;
    }

    /* ═══════════════════════════════════════════════════════
       PUBLIC: PRODUCT / VARIANT SYNC (called from techpeck.js)
       ═══════════════════════════════════════════════════════ */

    /**
     * Still called from techpeck.js right after intake submit — kept
     * for the "Recommended" stitch-sort in the modal (which matches
     * against product type labels like 'Hoodie', 'T-Shirt' in each
     * stitch's usedFor array). No longer drives the chart or points —
     * that's now handled by buildForVariant()/detectVariantKey(),
     * mirroring step-2.js.
     */
    function setProductType(productType) {
        state.productType = productType || null;
    }

    /**
     * KEPT FOR BACKWARD COMPATIBILITY ONLY.
     * The left-side image is driven entirely by CONSTRUCTION_DATA via
     * variant detection now, not by the product's uploaded/variant
     * photo. This function is now a no-op so any existing call to it
     * from techpeck.js doesn't error.
     */
    function setProductImage(imgSrc) {
        // Intentionally does nothing now.
    }

    function buildForVariant(variantKey) {
        const data = CONSTRUCTION_DATA[variantKey] || CONSTRUCTION_DATA[DEFAULT_VARIANT_KEY];
        const resolvedKey = CONSTRUCTION_DATA[variantKey] ? variantKey : DEFAULT_VARIANT_KEY;

        const changed = state.variantKey !== resolvedKey;

        state.variantKey = resolvedKey;
        state.category = data.category;
        state.chartImg = data.chart;
        state.points = data.points.map(p => ({ ...p }));

        // Reset assignments only when the variant actually changed, so a
        // stale stitch from a different garment/variant can't linger.
        if (changed) {
            state.assignments = {};
        }

        render();
    }

    /* ═══════════════════════════════════════════════════════
       PUBLIC: LIFECYCLE
       ═══════════════════════════════════════════════════════ */

    function init() {
        cacheElements();

        const detected = detectVariantKey();

        if (detected !== state.variantKey) {
            buildForVariant(detected);
        } else if (!state.points.length) {
            buildForVariant(detected);
        } else {
            render();
        }
    }

    function reset() {
        state.assignments = {};
        render();
    }

    function getData() {
        return {
            productType: state.productType,
            variant: state.variantKey,
            category: state.category,
            points: state.points.map(p => {
                const stitch = findStitch(state.assignments[p.id]);
                return {
                    id: p.id,
                    label: p.label,
                    stitchKey: stitch ? stitch.key : null,
                    stitchName: stitch ? stitch.name : null,
                    stitchImg: stitch ? stitch.img : null
                };
            })
        };
    }

    /* ═══════════════════════════════════════════════════════
       RENDER — construction chart image + right-hand annotation list
       ═══════════════════════════════════════════════════════ */

    function render() {
        if (!els.list) return;

        // Construction chart image
        if (els.chartImg) {
            if (state.chartImg) {
                els.chartImg.src = state.chartImg;
                els.chartImg.style.display = '';
                els.chartImg.onerror = function () {
                    this.style.display = 'none';
                    if (els.imageWrap) els.imageWrap.classList.add('tp-con-img-placeholder');
                };
                if (els.imageWrap) els.imageWrap.classList.remove('tp-con-img-placeholder');
            } else {
                els.chartImg.removeAttribute('src');
                els.chartImg.style.display = 'none';
                if (els.imageWrap) els.imageWrap.classList.add('tp-con-img-placeholder');
            }
        }

        // Empty state (no product/variant selected yet)
        if (els.emptyState) {
            els.emptyState.style.display = state.points.length ? 'none' : 'flex';
        }

        // Right-hand annotation list
        els.list.innerHTML = '';
        state.points.forEach(point => {
            const stitch = findStitch(state.assignments[point.id]);

            const row = document.createElement('div');
            row.className = 'tp-con-row';
            row.dataset.pointId = point.id;

            row.innerHTML = `
                <div class="tp-con-row-badge">${point.id}</div>
                <div class="tp-con-row-thumb${stitch ? '' : ' empty'}">
                    ${stitch
                        ? `<img src="${stitch.img}" alt="${stitch.name}" onerror="this.style.display='none'">`
                        : ''}
                </div>
                <div class="tp-con-row-text">
                    <div class="tp-con-row-label">${point.label}</div>
                    <div class="tp-con-row-value${stitch ? '' : ' placeholder'}">
                        ${stitch ? stitch.name : 'Tap to select a stitch'}
                    </div>
                </div>
                <div class="tp-con-row-arrow">›</div>
            `;

            row.addEventListener('click', () => openStitchModal(point.id));
            els.list.appendChild(row);
        });
    }

    /* ═══════════════════════════════════════════════════════
       STITCH PICKER MODAL
       ═══════════════════════════════════════════════════════ */

    function closeModal() {
        if (els.modalRoot) els.modalRoot.innerHTML = '';
        activePointId = null;
        document.removeEventListener('keydown', handleModalKeydown);
    }

    function handleModalKeydown(e) {
        if (e.key === 'Escape') closeModal();
    }

    function openStitchModal(pointId) {
        if (!els.modalRoot) return;
        activePointId = pointId;

        const point = state.points.find(p => p.id === pointId);
        if (!point) return;

        const catalog = STITCH_CATALOG[state.category] || [];
        const generalStitches = catalog.filter(s => s.group === 'general');
        const specialStitches = catalog.filter(s => s.group === 'special')
            .sort((a, b) => {
                const aRec = a.usedFor && a.usedFor.includes(state.productType) ? 0 : 1;
                const bRec = b.usedFor && b.usedFor.includes(state.productType) ? 0 : 1;
                return aRec - bRec;
            });

        const currentKey = state.assignments[point.id] || null;

        const overlay = document.createElement('div');
        overlay.className = 'tp-con-modal-overlay';
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal();
        });

        overlay.innerHTML = `
            <div class="tp-con-modal" role="dialog" aria-modal="true">
                <div class="tp-con-modal-head">
                    <div>
                        <h4>Select stitch — ${point.id}. ${point.label}</h4>
                        <p>Choose the stitch type to use at this point.</p>
                    </div>
                    <button type="button" class="tp-con-modal-close" aria-label="Close">&times;</button>
                </div>
                <div class="tp-con-modal-body">
                    ${sectionHtml('General Stitching', generalStitches, currentKey)}
                    ${specialStitches.length ? sectionHtml('Special Construction', specialStitches, currentKey, state.productType) : ''}
                </div>
                ${currentKey ? `<div class="tp-con-modal-foot"><button type="button" class="btn-outline" id="tp-con-clear-btn">Clear selection</button></div>` : ''}
            </div>
        `;

        els.modalRoot.innerHTML = '';
        els.modalRoot.appendChild(overlay);

        overlay.querySelector('.tp-con-modal-close').addEventListener('click', closeModal);

        const clearBtn = overlay.querySelector('#tp-con-clear-btn');
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                delete state.assignments[point.id];
                closeModal();
                render();
            });
        }

        overlay.querySelectorAll('.tp-con-stitch-card').forEach(card => {
            card.addEventListener('click', () => {
                const key = card.dataset.stitchKey;
                state.assignments[point.id] = key;
                closeModal();
                render();
            });
        });

        document.addEventListener('keydown', handleModalKeydown);
    }

    function sectionHtml(title, stitches, currentKey, productType) {
        const cards = stitches.map(s => {
            const recommended = productType && s.usedFor && s.usedFor.includes(productType);
            return `
                <div class="tp-con-stitch-card${s.key === currentKey ? ' selected' : ''}" data-stitch-key="${s.key}" role="button" tabindex="0">
                    ${recommended ? '<div class="tp-con-stitch-badge">Recommended</div>' : ''}
                    <div class="tp-con-stitch-img">
                        <img src="${s.img}" alt="${s.name}" loading="lazy" onerror="this.style.display='none'">
                    </div>
                    <div class="tp-con-stitch-name">${s.name}${s.code ? ` <span class="tp-con-stitch-code">${s.code}</span>` : ''}</div>
                    <div class="tp-con-stitch-desc">${s.desc}</div>
                </div>
            `;
        }).join('');

        return `
            <div class="tp-con-modal-section">
                <h5>${title}</h5>
                <div class="tp-con-stitch-grid">${cards}</div>
            </div>
        `;
    }

    /* ═══════════════════════════════════════════════════════
       BOOT
       ═══════════════════════════════════════════════════════ */

    document.addEventListener('DOMContentLoaded', init);

    return {
        init,
        reset,
        getData,
        setProductType,
        setProductImage
    };
})();