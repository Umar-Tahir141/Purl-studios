/**
 * resources/js/step-7.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Construction step
 *
 * Exposes window.TPStep7. See original header comments for the
 * numbering rationale (unchanged) — this revision extends the
 * existing annotation/stitch-picker system, it does not replace it.
 *
 * ─────────────────────────────────────────────────────────
 * WHAT CHANGED (this revision)
 * ─────────────────────────────────────────────────────────
 * 1. Collar Style + Hood Attachment sections added to the existing
 *    stitch-picker modal (Special Construction area), topwear-only,
 *    shown on neckline-type annotations only (see isNeckAnnotation).
 * 2. Special construction items (Binding Tape, Raglan Seam,
 *    Waistband/Rib, Cuff/Wristband, Kangaroo Stitch) now declare
 *    optional `showAt(point)` / `showFor(ctx)` predicates so they
 *    only appear on the annotation(s) they actually belong to.
 *    Items WITHOUT these predicates behave exactly as before
 *    (shown at every annotation for the category) — nothing about
 *    existing bottomwear behavior changed.
 * 3. Per-point assignments changed from a single stitch key to
 *    { stitch, special, collar, hood } so a general stitch/seam
 *    style and a special construction item (± collar/hood) can
 *    coexist in the same annotation box, each with its own X/remove.
 * ─────────────────────────────────────────────────────────
 */

window.TPStep7 = (function () {

    /* ═══════════════════════════════════════════════════════
       STITCH CATALOG
       ═══════════════════════════════════════════════════════ */

    const TOPWEAR_STITCHES = [
        // ── General stitching (unchanged) ──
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
            desc: 'Seam runs from neckline to underarm in one piece — ease and style.',
            // Only for raglan-variant products, and only at the Raglan Seam annotation.
            showAt: (point) => /raglan seam/i.test(point.label),
            showFor: (ctx) => isRaglanVariant(ctx.variantKey)
        },
        {
            key: 'binding_tape_shoulder',
            name: 'Binding Tape (Shoulder Seam)',
            img: '/images/binding-tape.png',
            group: 'special',
            desc: 'Stabilizing tape bound into the shoulder seam to prevent stretching.',
            showAt: (point) => point.label.trim().toLowerCase() === 'shoulder seam'
        },
        {
            key: 'binding_tape_neck',
            name: 'Binding Tape (Neckline)',
            img: '/images/binding-tape.png',
            group: 'special',
            desc: 'Tape binds the raw neckline edge for durability and a clean finish.',
            showAt: (point) => point.label.trim().toLowerCase() === 'back neck drop'
        },
        {
            key: 'shoulder_taping',
            name: 'Shoulder Taping',
            img: '/images/shoulder-taping.png',
            group: 'special',
            usedFor: ['T-Shirt', 'Hoodie', 'Sweatshirt', 'Zip hoodie'],
            desc: 'Taping on the shoulder seam prevents stretching and keeps shape.'
            // No showAt/showFor — unchanged legacy behavior (shown everywhere).
        },
        {
            key: 'rib_waistband_attachment',
            name: 'Waistband / Rib Attachment',
            img: '/images/rib-binding.png',
            group: 'special',
            desc: 'Rib binding attached at the hem — used as a hoodie waistband for elasticity.',
            // Hoodies only, and only at the Bottom Hem / Bottom Band annotation.
            showAt: (point) => /bottom (hem|band)/i.test(point.label),
            showFor: (ctx) => isHoodieVariant(ctx.variantKey)
        },
        {
            key: 'cuff_attachment',
            name: 'Cuff Attachment',
            img: '/images/cuff-attachment.png',
            group: 'special',
            desc: 'Elastic rib cuff attached to the sleeve opening for a snug, comfortable fit.',
            showAt: (point) => /sleeve (hem|cuff)/i.test(point.label),
            showFor: (ctx) => isHoodieVariant(ctx.variantKey) || (ctx.variantKey || '').startsWith('sweatshirt')
        },
        {
            key: 'kangaroo_pocket',
            name: 'Kangaroo Stitch',
            img: '/images/kangroo-pocket-stitch.png',
            group: 'special',
            desc: 'Pocket edges are top stitched and bartacked for strength and durability.',
            showAt: (point) => /bottom (hem|band)/i.test(point.label),
            showFor: (ctx) => isHoodieVariant(ctx.variantKey)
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
            img: '/images/double-hem.png',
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
            desc: 'Rib attached at the sleeve end with stretch for comfort and fit.',
            showAt: (point) => /sleeve (hem|cuff)/i.test(point.label),
            showFor: (ctx) => isHoodieVariant(ctx.variantKey) || (ctx.variantKey || '').startsWith('sweatshirt')
        }
        // NOTE: 'hood_attachment' moved out of this catalog — it now lives
        // in HOOD_ATTACHMENT_OPTIONS below, rendered as its own dedicated
        // section (same treatment as Collar Style), since it's gated by
        // product type (Hoodie/Zip hoodie) rather than being a general
        // pickable stitch.
    ];

    const BOTTOMWEAR_STITCHES = [
        // ── Unchanged — bottomwear keeps showing at every annotation ──
        {
            key: 'plain_seam', name: 'Plain Seam', img: '/images/plain-seam.png',
            group: 'general', code: '301', desc: 'Standard seam for general construction.'
        },
        {
            key: 'overlock_seam', name: 'Overlock Seam', img: '/images/overlockseam.png',
            group: 'general', code: '504/514', desc: 'Overlock for durability and a clean finish.'
        },
        {
            key: 'flatlock_seam_b', name: 'Flatlock Seam', img: '/images/flatlock-seam.png',
            group: 'general', code: '514', desc: 'Flat, strong and comfortable seam.'
        },
        {
            key: 'french_seam', name: 'French Seam', img: '/images/french-seam.png',
            group: 'general', desc: 'Enclosed seam for a premium finish.'
        },
        {
            key: 'bound_seam', name: 'Bound Seam', img: '/images/bound-seam.png',
            group: 'general', desc: 'Bound edge for a clean and durable inside finish.'
        },
        {
            key: 'felled_seam', name: 'Felled Seam', img: '/images/felled-seam.png',
            group: 'general', desc: 'Strong seam with an enclosed raw edge.'
        },
        {
            key: 'single_needle_hem', name: 'Single Needle Hem', img: '/images/single-needle-hem.png',
            group: 'general', desc: 'Clean hem with single needle stitching.'
        },
        {
            key: 'double_needle_hem', name: 'Double Needle Hem', img: '/images/double-needle-hem.png',
            group: 'general', code: '602', desc: 'Durable hem with double needle stitching.'
        },
        {
            key: 'cover_stitch_hem', name: 'Cover Stitch Hem', img: '/images/cover-stich-hem.png',
            group: 'general', code: '605', desc: 'Professional finish with cover stitching.'
        },
        {
            key: 'rib_hem', name: 'Rib Hem', img: '/images/wristband-rib.png',
            group: 'general', desc: 'Rib attached at the hem for a better fit — used as a jogger/sweatpant waistband or ankle cuff.'
        },
        {
            key: 'side_pocket', name: 'Side Pocket', img: '/images/side-pocket.png',
            group: 'special', usedFor: ['Sweat pants', 'Joggers', 'Sweat shorts'],
            desc: 'Regular side pocket with clean finish.'
        },
        {
            key: 'back_pocket', name: 'Back Pocket', img: '/images/back-pocket.png',
            group: 'special', usedFor: ['Sweat pants', 'Joggers'],
            desc: 'Patch pocket on the back with top stitch.'
        },
        {
            key: 'zipper_pocket', name: 'Zipper Pocket', img: '/images/zipper-pocket.png',
            group: 'special', usedFor: ['Sweat pants', 'Joggers'],
            desc: 'Zipper pocket for secure storage.'
        },
        {
            key: 'cargo_pocket', name: 'Cargo Pocket', img: '/images/cargo-pocket.png',
            group: 'special', usedFor: ['Sweat pants', 'Joggers'],
            desc: 'Cargo pocket with flap and stitch.'
        }
    ];

    const STITCH_CATALOG = {
        topwear: TOPWEAR_STITCHES,
        bottomwear: BOTTOMWEAR_STITCHES
    };

    /* ═══════════════════════════════════════════════════════
       COLLAR STYLES — topwear only. Placeholder images live under
       /public/images/collars/ — drop in a real file with the SAME
       filename shown below and it replaces the placeholder
       automatically (onerror hides it gracefully until then).
       ═══════════════════════════════════════════════════════ */

    const COLLAR_STYLES = [
        { id: 'crew_neck', name: 'Crew Neck', img: '/images/collar-crew-neck.jpg',
          desc: 'Round, close-fitting neckline finished with rib knit — the classic T-shirt collar.' },
        { id: 'v_neck', name: 'V-Neck', img: '/images/collar-v-neck.jpg',
          desc: 'V-shaped neckline that elongates the chest line; a versatile alternative to crew neck.' },
        { id: 'polo_collar', name: 'Polo Collar', img: '/images/collar-polo.jpg',
          desc: 'Folded knit collar with a short button placket — signature of the polo shirt.' },
        { id: 'ribbed_collar', name: 'Ribbed Collar', img: '/images/collar-ribbed.jpg',
          desc: 'Stretch rib-knit collar that holds its shape and recovers well over repeated wear.' },
        { id: 'mock_neck', name: 'Mock Neck', img: '/images/collar-mock-neck.jpg',
          desc: 'Short, unfolded standing collar that sits close to the neck without turning over.' },
        { id: 'turtleneck', name: 'Turtleneck', img: '/images/collar-turtleneck.jpg',
          desc: 'Tall, folded-over collar that covers the neck for warmth and a sleek silhouette.' },
        { id: 'mandarin_collar', name: 'Mandarin Collar', img: '/images/collar-mandarin.jpg',
          desc: 'Short standing collar with no fold, giving a clean, contemporary finish.' },
        { id: 'henley_collar', name: 'Henley Collar', img: '/images/collar-henley.jpg',
          desc: 'Round placket neckline with a short button closure — casual, sporty look.' },
        { id: 'spread_collar', name: 'Spread Collar', img: '/images/collar-spread.jpg',
          desc: 'Shirt collar with points spread wide apart, suited to wider tie knots and a formal look.' },
        { id: 'point_collar', name: 'Deep V-Neck Collar', img: '/images/collar-deepvneck.jpg',
          desc: 'Traditional shirt collar with narrow, straight points — neat and versatile.' },
        { id: 'button_down_collar', name: 'Button-Down Collar', img: '/images/collar-button-down.jpg',
          desc: 'Collar points fasten to the shirt body with small buttons for a neat, casual look.' },
        { id: 'cuban_collar', name: 'Cuban Collar', img: '/images/collar-cuban.jpg',
          desc: 'Open, relaxed camp-style collar that lies flat against the shoulders.' },
        { id: 'camp_collar', name: 'Camp Collar', img: '/images/collar-camp.jpg',
          desc: 'Open, unstructured collar with a notch, worn unbuttoned at the top — resort style.' },
        { id: 'peter_pan_collar', name: 'Peter Pan Collar', img: '/images/collar-peter-pan.jpg',
          desc: 'Small, rounded flat collar with a soft, youthful silhouette.' },
        { id: 'shawl_collar', name: 'Shawl Collar', img: '/images/collar-shawl.jpg',
          desc: 'Rounded collar that folds back continuously into the front — common on cardigans and jackets.' }
    ];

    /* ═══════════════════════════════════════════════════════
       HOOD ATTACHMENT — hoodie / zip hoodie only.
       Same placeholder-swap convention as collars.
       ═══════════════════════════════════════════════════════ */

    const HOOD_ATTACHMENT_OPTIONS = [
        {
            key: 'hood_attachment',
            name: 'Hood Attachment',
            img: '/images/hood-attachment.png',
            desc: 'Hood joined to the body with cover stitch for strength — hoodie / zip hoodie only.'
        }
    ];

    /* ═══════════════════════════════════════════════════════
       CONSTRUCTION DATA — unchanged from the existing file.
       (kept in full so this file is a drop-in replacement)
       ═══════════════════════════════════════════════════════ */

    const CONSTRUCTION_DATA = {
        regularfit: {
            label: 'Regular Fit', category: 'topwear', chart: '/images/T-regularfit-chart.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Front Neck Drop (or Neck Rib)' },
                { id: 'C', label: 'Shoulder Seam' },
                { id: 'D', label: 'Armhole Seam' },
                { id: 'E', label: 'Sleeve Hem' },
                { id: 'F', label: 'Bottom Hem' },
                { id: 'G', label: 'Side Seam' },
            ],
        },
        boxyfit: {
            label: 'Boxy / Oversized Fit', category: 'topwear', chart: '/images/boxyfit-construction.jpeg',
            points: [
                { id: 'A', label: 'Neck Rib' },
                { id: 'B', label: 'Front Neck Drop' },
                { id: 'C', label: 'Raglan Sleeve Panel' },
                { id: 'D', label: 'Raglan Seam' },
                { id: 'E', label: 'Side Seam' },
                { id: 'F', label: 'Sleeve Hem' },
                { id: 'G', label: 'Bottom Hem' },
            ],
        },
        raglonfit: {
            label: 'Raglan Fit', category: 'topwear', chart: '/images/T-raglanfit-chart.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Front Neck Drop (or Neck Rib)' },
                { id: 'C', label: 'Raglan Sleeve Panel' },
                { id: 'D', label: 'Raglan Seam' },
                { id: 'E', label: 'Sleeve Hem' },
                { id: 'F', label: 'Side Seam' },
                { id: 'G', label: 'Bottom Hem' },
            ],
        },
        polofit: {
            label: 'Polo Regular', category: 'topwear', chart: '/images/polo-regular-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Collar' },
                { id: 'C', label: 'Shoulder Seam' },
                { id: 'D', label: 'Front Placket' },
                { id: 'E', label: 'Sleeve Cuff (Sleeve Hem)' },
                { id: 'F', label: 'Armhole Seam' },
                { id: 'G', label: 'Side Seam' },
                { id: 'H', label: 'Bottom Hem' },
            ],
        },
        polo_oversized: {
            label: 'Polo Oversized', category: 'topwear', chart: '/images/polo-oversize-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Collar' },
                { id: 'C', label: 'Shoulder Seam' },
                { id: 'D', label: 'Front Placket' },
                { id: 'E', label: 'Armhole Seam (Drop Shoulder Seam)' },
                { id: 'F', label: 'Side Seam' },
                { id: 'G', label: 'Sleeve Hem' },
                { id: 'H', label: 'Bottom Hem' },
            ],
        },
        polo_raglan: {
            label: 'Polo Raglan', category: 'topwear', chart: '/images/polo-raglan-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Collar' },
                { id: 'C', label: 'Raglan Sleeve Panel' },
                { id: 'D', label: 'Raglan Seam' },
                { id: 'E', label: 'Front Placket' },
                { id: 'F', label: 'Sleeve Hem' },
                { id: 'G', label: 'Side Seam' },
                { id: 'H', label: 'Bottom Hem' },
            ],
        },
        longseleevefit: {
            label: 'Long Sleeve Regular', category: 'topwear', chart: '/images/long-sleeve-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop (Center Back Neck)' },
                { id: 'B', label: 'Front Neck Drop' },
                { id: 'C', label: 'Shoulder Seam' },
                { id: 'D', label: 'Armhole Seam' },
                { id: 'E', label: 'Sleeve Hem' },
                { id: 'F', label: 'Side Seam' },
                { id: 'G', label: 'Underarm Seam' },
                { id: 'H', label: 'Bottom Hem' },
            ],
        },
        longsleeve_oversized: {
            label: 'Long Sleeve Oversized', category: 'topwear', chart: '/images/longsleeve-oversized-construction.jpeg',
            points: [
                { id: 'A', label: 'Neck Rib' },
                { id: 'B', label: 'Front Neck Drop' },
                { id: 'C', label: 'Raglan Seam' },
                { id: 'D', label: 'Drop Shoulder Seam' },
                { id: 'E', label: 'Side Seam' },
                { id: 'F', label: 'Sleeve Cuff' },
                { id: 'G', label: 'Bottom Hem' },
            ],
        },
        longsleeve_raglan: {
            label: 'Long Sleeve Raglan', category: 'topwear', chart: '/images/longsleeve-vneck-construction.jpeg',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'V-Neck Rib' },
                { id: 'C', label: 'Raglan Seam' },
                { id: 'D', label: 'Raglan Sleeve Panel' },
                { id: 'E', label: 'Side Seam' },
                { id: 'F', label: 'Sleeve Cuff' },
                { id: 'G', label: 'Bottom Hem' },
            ],
        },
        hoodiefit: {
            label: 'Hoodie', category: 'topwear', chart: '/images/hoodie-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop (Center Back Neck)' },
                { id: 'B', label: 'Front Neck Drop' },
                { id: 'C', label: 'Shoulder Seam' },
                { id: 'D', label: 'Armhole Seam' },
                { id: 'E', label: 'Underarm Seam' },
                { id: 'F', label: 'Side Seam' },
                { id: 'G', label: 'Sleeve Cuff' },
                { id: 'H', label: 'Bottom Band (Bottom Hem)' },
            ],
        },
        zipHoodie: {
            label: 'Zip Hoodie', category: 'topwear', chart: '/images/zipper-hoodie-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Shoulder Seam' },
                { id: 'C', label: 'Center Front Zipper' },
                { id: 'D', label: 'Armhole Seam' },
                { id: 'E', label: 'Sleeve Cuff' },
                { id: 'F', label: 'Side Seam' },
                { id: 'G', label: 'Underarm Seam' },
                { id: 'H', label: 'Bottom Band' },
            ],
        },
        sweatshirt_regular: {
            label: 'Sweatshirt Regular', category: 'topwear', chart: '/images/sweatshirt-regular-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Neck Rib' },
                { id: 'C', label: 'Armhole Seam' },
                { id: 'D', label: 'Side Seam' },
                { id: 'E', label: 'Sleeve Cuff' },
                { id: 'F', label: 'Bottom Band' },
            ],
        },
        sweatshirt_oversized: {
            label: 'Sweatshirt Oversized', category: 'topwear', chart: '/images/sweatshirt-oversize-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Neck Rib' },
                { id: 'C', label: 'Drop Shoulder Seam' },
                { id: 'D', label: 'Side Seam' },
                { id: 'E', label: 'Sleeve Cuff' },
                { id: 'F', label: 'Bottom Band (or Bottom Hem)' },
            ],
        },
        sweatshirt_raglan: {
            label: 'Sweatshirt Raglan', category: 'topwear', chart: '/images/sweatshirt-raglan-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Neck Rib' },
                { id: 'C', label: 'Raglan Sleeve Panel' },
                { id: 'D', label: 'Raglan Seam' },
                { id: 'E', label: 'Sleeve Cuff' },
                { id: 'F', label: 'Bottom Band' },
                { id: 'G', label: 'Side Seam' },
            ],
        },
        vneck_regular: {
            label: 'V-Neck Regular', category: 'topwear', chart: '/images/vneck-regular-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'V-Neck Rib' },
                { id: 'C', label: 'Shoulder Seam' },
                { id: 'D', label: 'Armhole Seam' },
                { id: 'E', label: 'Sleeve Hem' },
                { id: 'F', label: 'Side Seam' },
                { id: 'G', label: 'Underarm Seam' },
                { id: 'H', label: 'Bottom Hem' },
            ],
        },
        vneck_oversized: {
            label: 'V-Neck Oversized', category: 'topwear', chart: '/images/vneck-oversized-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'V-Neck Rib' },
                { id: 'C', label: 'Shoulder Seam' },
                { id: 'D', label: 'Armhole Seam' },
                { id: 'E', label: 'Sleeve Hem' },
                { id: 'F', label: 'Side Seam' },
                { id: 'G', label: 'Underarm Seam' },
                { id: 'H', label: 'Bottom Hem' },
            ],
        },
        vneck_raglan: {
            label: 'V-Neck Raglan', category: 'topwear', chart: '/images/vneck-raglan-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'V-Neck Rib' },
                { id: 'C', label: 'Drop Shoulder Seam' },
                { id: 'D', label: 'Raglan Seam' },
                { id: 'E', label: 'Sleeve Hem' },
                { id: 'F', label: 'Side Seam' },
                { id: 'G', label: 'Bottom Hem' },
            ],
        },
        dropshoulderfit: {
            label: 'Drop Shoulder Regular', category: 'topwear', chart: '/images/dropshoulder-regular-chart.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Front Neck Drop' },
                { id: 'C', label: 'Shoulder Seam' },
                { id: 'D', label: 'Armhole Seam (Drop Shoulder Seam)' },
                { id: 'E', label: 'Sleeve Hem' },
                { id: 'F', label: 'Underarm' },
                { id: 'G', label: 'Side Seam' },
                { id: 'H', label: 'Bottom Hem' },
            ],
        },
        dropshoulder_oversized: {
            label: 'Drop Shoulder Oversized', category: 'topwear', chart: '/images/dropshoulder-oversized-chart.png',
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
            label: 'Drop Shoulder Raglan', category: 'topwear', chart: '/images/dropshoulder-raglan-con.png',
            points: [
                { id: 'A', label: 'Neck Rib' },
                { id: 'B', label: 'Front Neck Drop' },
                { id: 'C', label: 'Drop Shoulder Seam' },
                { id: 'D', label: 'Raglan Seam' },
                { id: 'E', label: 'Side Seam' },
                { id: 'F', label: 'Bottom Hem' },
                { id: 'G', label: 'Sleeve Hem' },
            ],
        },
        tanktopfit: {
            label: 'Tank Top', category: 'topwear', chart: '/images/tank-con.png',
            points: [
                { id: 'A', label: 'Back Neck Drop' },
                { id: 'B', label: 'Front Neck Drop (or Neck Binding)' },
                { id: 'C', label: 'Armhole (or Armhole Binding)' },
                { id: 'D', label: 'Side Seam' },
                { id: 'E', label: 'Bottom Hem' },
            ],
        },
        sweatpantsfit: {
            label: 'Sweatpants', category: 'bottomwear', chart: '/images/sweatpant-con.png',
            points: [
                { id: 'A', label: 'Waistband' },
                { id: 'B', label: 'Front Rise (or Crotch Seam)' },
                { id: 'C', label: 'Side Pocket' },
                { id: 'D', label: 'Inseam' },
                { id: 'E', label: 'Outseam (or Side Seam)' },
                { id: 'F', label: 'Bottom Hem' },
            ],
        },
        joggersfit: {
            label: 'Joggers', category: 'bottomwear', chart: '/images/jogger-con.png',
            points: [
                { id: 'A', label: 'Waistband' },
                { id: 'B', label: 'Side Pocket (Zipper Pocket)' },
                { id: 'C', label: 'Outseam (Side Seam)' },
                { id: 'D', label: 'Front Rise (Crotch Seam)' },
                { id: 'E', label: 'Inseam' },
                { id: 'F', label: 'Leg Cuff (Ankle Cuff)' },
            ],
        },
        shortsfit: {
            label: 'Sweat Shorts', category: 'bottomwear', chart: '/images/sweatshort-con.png',
            points: [
                { id: 'A', label: 'Waistband' },
                { id: 'B', label: 'Side Pocket (or Zipper Pocket)' },
                { id: 'C', label: 'Front Rise (or Crotch Seam)' },
                { id: 'D', label: 'Outseam (or Side Seam)' },
                { id: 'E', label: 'Inseam' },
                { id: 'F', label: 'Leg Opening Hem (or Bottom Hem)' },
            ],
        },
    };

    const DEFAULT_VARIANT_KEY = 'regularfit';

    /* ═══════════════════════════════════════════════════════
       PRODUCT / ANNOTATION CLASSIFICATION HELPERS
       Centralized here so filtering logic isn't scattered.
       ═══════════════════════════════════════════════════════ */

    function isRaglanVariant(variantKey) {
        return variantKey === 'raglonfit' || /_raglan$/.test(variantKey || '');
    }

    function isHoodieVariant(variantKey) {
        return variantKey === 'hoodiefit' || variantKey === 'zipHoodie';
    }

    /** Neckline-type annotation — gate for Collar Style / Hood Attachment. */
    function isNeckAnnotation(point) {
        return /neck|collar/i.test(point.label);
    }

    /** Does this special-construction item apply at this point, for this product? */
    function specialStitchAvailable(item, point, ctx) {
        if (typeof item.showFor === 'function' && !item.showFor(ctx)) return false;
        if (typeof item.showAt === 'function' && !item.showAt(point)) return false;
        return true;
    }

    /* ═══════════════════════════════════════════════════════
       STATE
       assignments[pointId] = { stitch, special, collar, hood }
       — any subset of these keys can be set at once, letting a
       general stitch + a special construction (± collar/hood)
       coexist in the same annotation box.
       ═══════════════════════════════════════════════════════ */

    let state = {
        productType: null,
        variantKey: null,
        category: 'topwear',
        chartImg: null,
        points: [],
        assignments: {}
    };

    let els = {};
    let activePointId = null;

    function cacheElements() {
        els.imageWrap = document.getElementById('tp-con-image-wrap');
        els.chartImg = document.getElementById('tp-con-chart-img');
        els.list = document.getElementById('tp-con-list');
        els.modalRoot = document.getElementById('tp-con-modal-root');
        els.emptyState = document.getElementById('tp-con-empty');
    }

    function getAssignment(pointId) {
        if (!state.assignments[pointId]) state.assignments[pointId] = {};
        return state.assignments[pointId];
    }

    function findStitch(key) {
        if (!key) return null;
        const list = STITCH_CATALOG[state.category] || [];
        return list.find(s => s.key === key) || null;
    }

    function findCollar(key) {
        if (!key) return null;
        return COLLAR_STYLES.find(c => c.id === key) || null;
    }

    function findHoodOption(key) {
        if (!key) return null;
        return HOOD_ATTACHMENT_OPTIONS.find(h => h.key === key) || null;
    }

    /* ═══════════════════════════════════════════════════════
       VARIANT DETECTION — unchanged from the existing file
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
       PUBLIC: PRODUCT / VARIANT SYNC
       ═══════════════════════════════════════════════════════ */

    function setProductType(productType) {
        state.productType = productType || null;
    }

    function setProductImage(imgSrc) {
        // Intentionally a no-op — kept for backward compatibility.
    }

    function buildForVariant(variantKey) {
        const data = CONSTRUCTION_DATA[variantKey] || CONSTRUCTION_DATA[DEFAULT_VARIANT_KEY];
        const resolvedKey = CONSTRUCTION_DATA[variantKey] ? variantKey : DEFAULT_VARIANT_KEY;
        const changed = state.variantKey !== resolvedKey;

        state.variantKey = resolvedKey;
        state.category = data.category;
        state.chartImg = data.chart;
        state.points = data.points.map(p => ({ ...p }));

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
                const a = state.assignments[p.id] || {};
                const stitch = findStitch(a.stitch);
                const special = findStitch(a.special);
                const collar = findCollar(a.collar);
                const hood = findHoodOption(a.hood);
                return {
                    id: p.id,
                    label: p.label,
                    stitch: stitch ? { key: stitch.key, name: stitch.name, img: stitch.img } : null,
                    special: special ? { key: special.key, name: special.name, img: special.img } : null,
                    collar: collar ? { key: collar.id, name: collar.name, img: collar.img } : null,
                    hood: hood ? { key: hood.key, name: hood.name, img: hood.img } : null,
                    // Legacy fields — kept so any older code reading these still works.
                    stitchKey: stitch ? stitch.key : null,
                    stitchName: stitch ? stitch.name : null,
                    stitchImg: stitch ? stitch.img : null
                };
            })
        };
    }

    /* ═══════════════════════════════════════════════════════
       RENDER — chart image + right-hand annotation list
       ═══════════════════════════════════════════════════════ */

    function buildTags(point) {
        const a = state.assignments[point.id] || {};
        const tags = [];
        const stitch = findStitch(a.stitch);
        if (stitch) tags.push({ cat: 'stitch', name: stitch.name, img: stitch.img });
        const special = findStitch(a.special);
        if (special) tags.push({ cat: 'special', name: special.name, img: special.img });
        const collar = findCollar(a.collar);
        if (collar) tags.push({ cat: 'collar', name: collar.name, img: collar.img });
        const hood = findHoodOption(a.hood);
        if (hood) tags.push({ cat: 'hood', name: hood.name, img: hood.img });
        return tags;
    }

    function render() {
        if (!els.list) return;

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

        if (els.emptyState) {
            els.emptyState.style.display = state.points.length ? 'none' : 'flex';
        }

        els.list.innerHTML = '';
        state.points.forEach(point => {
            const tags = buildTags(point);

            const row = document.createElement('div');
            row.className = 'tp-con-row';
            row.dataset.pointId = point.id;

            row.innerHTML = `
                <div class="tp-con-row-badge">${point.id}</div>
                <div class="tp-con-row-body">
                    <div class="tp-con-row-label">${point.label}</div>
                    ${tags.length
                        ? `<div class="tp-con-row-tags">
                            ${tags.map(t => `
                                <span class="tp-con-tag">
                                    <img class="tp-con-tag-thumb" src="${t.img}" alt="${t.name}" onerror="this.style.display='none'">
                                    <span class="tp-con-tag-name">${t.name}</span>
                                    <button type="button" class="tp-con-tag-remove" data-cat="${t.cat}" data-point="${point.id}" aria-label="Remove ${t.name}">&times;</button>
                                </span>
                            `).join('')}
                           </div>`
                        : `<div class="tp-con-row-value placeholder">Tap to select construction</div>`}
                </div>
                <div class="tp-con-row-arrow">›</div>
            `;

            row.addEventListener('click', (e) => {
                if (e.target.closest('.tp-con-tag-remove')) return;
                openStitchModal(point.id);
            });

            row.querySelectorAll('.tp-con-tag-remove').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const cat = btn.dataset.cat;
                    const pid = btn.dataset.point;
                    if (state.assignments[pid]) {
                        delete state.assignments[pid][cat];
                    }
                    render();
                });
            });

            els.list.appendChild(row);
        });
    }

    /* ═══════════════════════════════════════════════════════
       STITCH / CONSTRUCTION PICKER MODAL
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
        document.removeEventListener('keydown', handleModalKeydown); // avoid stacking on re-render
        activePointId = pointId;

        const point = state.points.find(p => p.id === pointId);
        if (!point) return;

        const a = getAssignment(pointId);
        const ctx = { variantKey: state.variantKey, productType: state.productType };

        const showCollar = state.category === 'topwear' && isNeckAnnotation(point);
        const showHood = state.category === 'topwear' && isHoodieVariant(state.variantKey) && isNeckAnnotation(point);

        const catalog = STITCH_CATALOG[state.category] || [];
        const generalStitches = catalog.filter(s => s.group === 'general');
        const specialStitches = catalog.filter(s => s.group === 'special' && specialStitchAvailable(s, point, ctx));

        const overlay = document.createElement('div');
        overlay.className = 'tp-con-modal-overlay';
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal();
        });

        overlay.innerHTML = `
            <div class="tp-con-modal" role="dialog" aria-modal="true">
                <div class="tp-con-modal-head">
                    <div>
                        <h4>Select construction — ${point.id}. ${point.label}</h4>
                        <p>Pick everything that applies here — a stitch/seam style and a special construction can both be selected.</p>
                    </div>
                    <button type="button" class="tp-con-modal-close" aria-label="Close">&times;</button>
                </div>
                <div class="tp-con-modal-body">
                    ${showCollar ? categorySectionHtml('collar', 'Collar Style', COLLAR_STYLES.map(c => ({ key: c.id, name: c.name, img: c.img, desc: c.desc })), a.collar) : ''}
                    ${showHood ? categorySectionHtml('hood', 'Hood Attachment', HOOD_ATTACHMENT_OPTIONS.map(h => ({ key: h.key, name: h.name, img: h.img, desc: h.desc })), a.hood) : ''}
                    ${sectionHtml('General Stitching', generalStitches, a.stitch, 'stitch')}
                    ${specialStitches.length ? sectionHtml('Special Construction', specialStitches, a.special, 'special') : ''}
                </div>
            </div>
        `;

        els.modalRoot.innerHTML = '';
        els.modalRoot.appendChild(overlay);

        overlay.querySelector('.tp-con-modal-close').addEventListener('click', closeModal);

        overlay.querySelectorAll('[data-clear-cat]').forEach(btn => {
            btn.addEventListener('click', () => {
                delete a[btn.dataset.clearCat];
                render();
                openStitchModal(pointId); // refresh modal contents in place
            });
        });

        overlay.querySelectorAll('.tp-con-stitch-card').forEach(card => {
            card.addEventListener('click', () => {
                const cat = card.dataset.cat;
                const key = card.dataset.stitchKey;
                a[cat] = key;
                closeModal();
                render();
            });
        });

        document.addEventListener('keydown', handleModalKeydown);
    }

    function sectionHtml(title, stitches, currentKey, cat) {
        const cards = stitches.map(s => {
            const recommended = !s.showAt && !s.showFor && s.usedFor && s.usedFor.includes(state.productType);
            return `
                <div class="tp-con-stitch-card${s.key === currentKey ? ' selected' : ''}" data-stitch-key="${s.key}" data-cat="${cat}" role="button" tabindex="0">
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
                <h5>${title}${currentKey ? `<button type="button" class="tp-con-modal-section-clear" data-clear-cat="${cat}">&times; Clear</button>` : ''}</h5>
                <div class="tp-con-stitch-grid">${cards}</div>
            </div>
        `;
    }

    /** Same card markup as sectionHtml, for Collar Style / Hood Attachment
     *  (plain {key,name,img,desc} items, no code/recommended badge). */
    function categorySectionHtml(cat, title, items, currentKey) {
        const cards = items.map(it => `
            <div class="tp-con-stitch-card${it.key === currentKey ? ' selected' : ''}" data-stitch-key="${it.key}" data-cat="${cat}" role="button" tabindex="0">
                <div class="tp-con-stitch-img">
                    <img src="${it.img}" alt="${it.name}" loading="lazy" onerror="this.style.display='none'">
                </div>
                <div class="tp-con-stitch-name">${it.name}</div>
                <div class="tp-con-stitch-desc">${it.desc}</div>
            </div>
        `).join('');

        return `
            <div class="tp-con-modal-section">
                <h5>${title}${currentKey ? `<button type="button" class="tp-con-modal-section-clear" data-clear-cat="${cat}">&times; Clear</button>` : ''}</h5>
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