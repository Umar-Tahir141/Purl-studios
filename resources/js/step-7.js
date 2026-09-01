/**
 * resources/js/step-7.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Construction step
 *
 * Exposes window.TPStep7.
 *
 * ─────────────────────────────────────────────────────────
 * WHAT CHANGED (this revision — UI restructuring only)
 * ─────────────────────────────────────────────────────────
 * "X — Collar Style" and "Y — Washes & Finishes" used to sit
 * together inside one combined "Garment Style & Finishing" card
 * grid. They are now two fully separate sections in
 * step-7.blade.php:
 *   - "Washes & Finishes" (Y) is its own standalone, more
 *     prominent section (#tp-con-wash-section) placed above
 *     everything else.
 *   - "Collar Style" (X) is its own standalone section
 *     (#tp-con-collar-section) placed below the "Construction
 *     Details" headline and above the annotation layout.
 * Both cards now show a round blue badge with an icon (instead
 * of a plain "X"/"Y" letter).
 *
 * Nothing about the underlying data or business logic changed:
 *   - They are still entries in state.points (ids 'X' and 'Y')
 *     and state.assignments (keys 'collar' / 'wash').
 *   - buildForVariant() still appends them exactly as before, so
 *     collar-family filtering (getAllowedCollars) and the
 *     unconditional-for-every-product wash annotation are both
 *     unchanged.
 *   - getData() output is byte-for-byte the same shape as before.
 *   - openCollarModal() / openWashModal() are UNCHANGED — same
 *     modal shell, same single-select-by-overwrite behavior. The
 *     cards just call them directly instead of going through a
 *     row click.
 * Only new/changed code: the ICON_COLLAR / ICON_WASH constants,
 * buildStyleCardInnerHtml() now takes an icon + a size variant
 * instead of a plain badge letter, and renderStyleCards() now
 * also toggles the two wrapping section elements. render()'s
 * split of state.points into "annotation points" vs the X/Y
 * points is unchanged. Everything else — catalogs,
 * getTapeAnnotations, collar rules, hood attachment, all special
 * construction predicates — is unchanged from your last version.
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
    key: 'binding_tape_neck',
    name: 'Binding Tape (Neckline)',
    img: '/images/binding-tape.png',
    group: 'special',
    desc: 'Tape binds the raw neckline edge for durability and a clean finish.',
    showAt: (point) => point.id === 'A',
    showFor: (ctx) => [
        'regularfit', 'boxyfit', 'raglonfit',
        'polofit', 'polo_oversized', 'polo_raglan',
        'vneck_regular', 'vneck_oversized', 'vneck_raglan',
        'dropshoulderfit', 'dropshoulder_oversized', 'dropshoulder_raglan',
        'sweatshirt_regular', 'sweatshirt_oversized', 'sweatshirt_raglan',
        'longseleevefit', 'longsleeve_oversized', 'longsleeve_raglan'
    ].includes(ctx.variantKey)
},
        {
            key: 'shoulder_taping',
            name: 'Shoulder Tape',
            img: '/images/shoulder-taping.png',
            group: 'special',
            desc: 'Taping on the shoulder seam prevents stretching and keeps shape.',
            // Resolved from the single product+variant→annotation-id
            // table below.
            showAt: (point, ctx) => {
                const t = getTapeAnnotations(ctx.variantKey);
                return !!t && point.id === t.shoulder;
            }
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
            showAt: (point) => /kangaroo pocket/i.test(point.label),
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
        // NOTE: 'hood_attachment' lives in HOOD_ATTACHMENT_OPTIONS below,
        // rendered as its own dedicated section inside the stitch modal
        // (gated by product type + neck-type annotation), unchanged.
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
       COLLAR STYLES — master list of 15. Untouched.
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

    /**
     * Centralized product-family → allowed-collar-id mapping for the
     * "X — COLLAR STYLE" card. Single source of truth. Unchanged.
     */
    const COLLAR_STYLE_RULES = {
        crew_neck: ['crew_neck', 'ribbed_collar', 'henley_collar'],
        polo: ['polo_collar', 'spread_collar', 'button_down_collar', 'cuban_collar', 'camp_collar', 'peter_pan_collar', 'mandarin_collar'],
        sweatshirt: ['v_neck', 'crew_neck', 'mock_neck', 'turtleneck'],
        vneck: ['point_collar'], // "point_collar" is this app's existing id for "Deep V-Neck Collar"
        longsleeve: 'ALL'
    };

    /**
     * Maps an internal CONSTRUCTION_DATA variant key to the product
     * family used by COLLAR_STYLE_RULES. Returns null for product
     * types with no defined collar rule (hoodie, zip hoodie, drop
     * shoulder, tank top, all bottomwear) — those get no Collar
     * Style card at all (see getAllowedCollars / renderStyleCards).
     */
    function getCollarFamily(variantKey) {
        if (['regularfit', 'boxyfit', 'raglonfit'].includes(variantKey)) return 'crew_neck';
        if (['polofit', 'polo_oversized', 'polo_raglan'].includes(variantKey)) return 'polo';
        if (['sweatshirt_regular', 'sweatshirt_oversized', 'sweatshirt_raglan'].includes(variantKey)) return 'sweatshirt';
        if (['vneck_regular', 'vneck_oversized', 'vneck_raglan'].includes(variantKey)) return 'vneck';
        if (['longseleevefit', 'longsleeve_oversized', 'longsleeve_raglan'].includes(variantKey)) return 'longsleeve';
        return null;
    }

    /** Resolves the filtered collar list for the given variant. */
    function getAllowedCollars(variantKey) {
        const family = getCollarFamily(variantKey);
        if (!family) return [];
        const rule = COLLAR_STYLE_RULES[family];
        if (rule === 'ALL') return COLLAR_STYLES.slice();
        return COLLAR_STYLES.filter(c => rule.includes(c.id));
    }

    /* ═══════════════════════════════════════════════════════
       HOOD ATTACHMENT — hoodie / zip hoodie only. Unchanged.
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
       WASHES & FINISHES — unchanged. All 10 always render for
       every product; never filtered by product/variant.
       ═══════════════════════════════════════════════════════ */

    const WASH_TYPES = [
        {
            id: 'basic',
            name: 'Basic / Standard Wash',
            image: '/images/wash-basic-standard.jpg',
            detailLabel: 'Description',
            details: [
                'Removes impurities and gives a clean, soft hand feel.',
                'Common for cotton T-shirts, polos and sweatshirts.',
                'Gives relatively even color.'
            ]
        },
        {
            id: 'enzyme',
            name: 'Enzyme Wash',
            image: '/images/wash-enzyme.jpg',
            detailLabel: 'Description',
            details: [
                'Makes fabric softer and smoother.',
                'Gives a slightly worn-in appearance.',
                'Very common for cotton jersey and fleece.'
            ]
        },
        {
            id: 'stone',
            name: 'Stone Wash',
            image: '/images/wash-stone.jpg',
            detailLabel: 'Description',
            details: [
                'Creates a vintage/faded look.',
                'Gives more variation and character to the garment.',
                'Often used for fashion T-shirts and sweatshirts.'
            ]
        },
        {
            id: 'acid',
            name: 'Acid Wash',
            image: '/images/wash-acid.jpg',
            detailLabel: 'Description',
            details: [
                'Produces a strong cloudy, high-low or marble effect.',
                'Popular for oversized and streetwear garments.',
                'Can be done in different levels of contrast.'
            ]
        },
        {
            id: 'pigment',
            name: 'Pigment Wash',
            image: '/images/wash-pigment.jpg',
            detailLabel: 'Description',
            details: [
                'Creates a soft, faded/vintage appearance.',
                'Color gradually becomes lighter with washing and wear.',
                'Excellent for casual and premium-looking garments.'
            ]
        },
        {
            id: 'garment_dye',
            name: 'Garment Dye + Wash',
            image: '/images/wash-garment-dye.jpg',
            detailLabel: 'Description',
            details: [
                'Garment is dyed after stitching.',
                'Gives a unique, slightly uneven fashion appearance.',
                'Common in premium casualwear.'
            ]
        },
        {
            id: 'bleach',
            name: 'Bleach Wash',
            image: '/images/wash-bleach.jpg',
            detailLabel: 'Description',
            details: [
                'Lightens the original color.',
                'Can create overall fading or controlled effects.',
                'Needs careful processing to avoid fabric damage.'
            ]
        },
        {
            id: 'light',
            name: 'Light Wash',
            image: '/images/wash-light.jpg',
            detailLabel: 'Specifications',
            details: [
                'Enzyme: 0.5–1%',
                'Softener: 1–2%',
                'Low fading / soft hand feel'
            ]
        },
        {
            id: 'medium',
            name: 'Medium Wash',
            image: '/images/wash-medium.jpg',
            detailLabel: 'Specifications',
            details: [
                'Enzyme: 1–1.5%',
                'Stone: 10–20%',
                'Softener: 1.5–2.5%',
                'Noticeable vintage/faded effect'
            ]
        },
        {
            id: 'heavy',
            name: 'Heavy Wash',
            image: '/images/wash-heavy.jpg',
            detailLabel: 'Specifications',
            details: [
                'Enzyme: 1.5–2%',
                'Stone: 20–30%',
                'Stronger fading and worn appearance',
                'Higher risk of GSM loss, strength loss and shade variation'
            ]
        }
    ];

    const WASH_RECOMMENDATIONS = {
        tshirt_polo: {
            title: 'Recommended / Common Washes for T-Shirts & Polos',
            items: [
                'Enzyme wash – 1%',
                'Enzyme + softener – 1% + 2%',
                'Stone wash – 15–20% stone',
                'Pigment/vintage wash – for fashion effect',
                'Acid wash – for strong streetwear effect'
            ]
        },
        sweatshirt_hoodie: {
            title: 'Recommended / Common Washes for Sweatshirts & Hoodies',
            items: [
                'Enzyme wash – 1–1.5%',
                'Stone wash – 15–25%',
                'Acid wash – for marble effect',
                'Vintage wash – enzyme + softener combination',
                'Pigment/garment dye wash – for premium faded appearance'
            ]
        }
    };

    /* ═══════════════════════════════════════════════════════
       CONSTRUCTION DATA — unchanged.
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
                { id: 'I', label: 'Kangaroo Pocket' },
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
                { id: 'I', label: 'Kangaroo Pocket' },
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
       STYLE CARD ICONS — used on the round badges of the
       standalone "Collar Style" (X) and "Washes & Finishes" (Y)
       cards. Plain inline SVG, currentColor-based so they inherit
       whatever text color the badge sets.
       ═══════════════════════════════════════════════════════ */

    const ICON_COLLAR = `
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8 4L12 7L16 4L20 8L17 10.2V20H7V10.2L4 8L8 4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>
            <path d="M9.5 5.2L12 7L14.5 5.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    `;

    const ICON_WASH = `
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 3C12 3 6 10.7 6 15.2A6 6 0 0 0 18 15.2C18 10.7 12 3 12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M9 15.2A3 3 0 0 0 12 18.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
    `;

    /* ═══════════════════════════════════════════════════════
       PRODUCT / ANNOTATION CLASSIFICATION HELPERS
       ═══════════════════════════════════════════════════════ */

    function isRaglanVariant(variantKey) {
        return variantKey === 'raglonfit' || /_raglan$/.test(variantKey || '');
    }

    function isHoodieVariant(variantKey) {
        return variantKey === 'hoodiefit' || variantKey === 'zipHoodie';
    }

    /** Neckline-type annotation — gate for Hood Attachment. */
    function isNeckAnnotation(point) {
        return /neck|collar/i.test(point.label);
    }

    /**
     * Single source of truth for Shoulder Tape visibility. Keyed by
     * the exact CONSTRUCTION_DATA variant key; value is the
     * annotation id it's allowed at. Variant keys with no entry
     * (hoodie, zip hoodie, drop shoulder, tank top, bottomwear)
     * never show it.
     */
    function getTapeAnnotations(variantKey) {
        const TABLE = {
            regularfit:            { shoulder: 'C', neck: 'A' },
            boxyfit:                { shoulder: 'C', neck: 'A' },
            raglonfit:              { shoulder: 'C', neck: 'A' },
            polofit:                { shoulder: 'C', neck: 'A' },
            polo_oversized:         { shoulder: 'C', neck: 'A' },
            polo_raglan:            { shoulder: 'C', neck: 'A' },
            vneck_regular:          { shoulder: 'C', neck: 'A' },
            vneck_oversized:        { shoulder: 'C', neck: 'A' },
            vneck_raglan:           { shoulder: 'C', neck: 'A' },
            longseleevefit:         { shoulder: 'C', neck: 'A' },
            longsleeve_oversized:   { shoulder: 'D', neck: 'A' },
            longsleeve_raglan:      { shoulder: 'D', neck: 'A' },
            sweatshirt_regular:     { shoulder: 'C', neck: 'A' },
            sweatshirt_oversized:   { shoulder: 'C', neck: 'A' },
            sweatshirt_raglan:      { shoulder: 'C', neck: 'A' }
        };
        return TABLE[variantKey] || null;
    }

    /** Does this special-construction item apply at this point, for this product? */
    function specialStitchAvailable(item, point, ctx) {
        if (typeof item.showFor === 'function' && !item.showFor(ctx)) return false;
        if (typeof item.showAt === 'function' && !item.showAt(point, ctx)) return false;
        return true;
    }

    function getWashRecommendationGroup() {
        const pt = (state.productType || '').trim().toLowerCase();
        if (pt === 't-shirt' || pt === 'polo') return WASH_RECOMMENDATIONS.tshirt_polo;
        if (pt === 'sweatshirt' || pt === 'hoodie' || pt === 'zip hoodie') return WASH_RECOMMENDATIONS.sweatshirt_hoodie;
        return null;
    }

    /* ═══════════════════════════════════════════════════════
       STATE
       assignments[pointId] = { stitch, special, collar, hood, wash }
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
        // "Washes & Finishes" (Y) — standalone, prominent section.
        els.washSection = document.getElementById('tp-con-wash-section');
        els.styleY = document.getElementById('tp-con-style-y');
        // "Collar Style" (X) — standalone section, below the
        // "Construction Details" headline.
        els.collarSection = document.getElementById('tp-con-collar-section');
        els.styleX = document.getElementById('tp-con-style-x');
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

    function findWash(key) {
        if (!key) return null;
        return WASH_TYPES.find(w => w.id === key) || null;
    }

    /* ═══════════════════════════════════════════════════════
       VARIANT DETECTION — unchanged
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

        // "X — COLLAR STYLE" — still an entry in state.points (id
        // 'X'), same as before. Only added when this product/variant
        // has a defined collar rule. It is no longer rendered by the
        // annotation loop — render() pulls it out and hands it to
        // renderStyleCards() instead (see below).
        const allowedCollars = getAllowedCollars(resolvedKey);
        if (allowedCollars.length) {
            state.points.push({ id: 'X', label: 'COLLAR STYLE', isCollar: true });
        }

        // "Y — WASHES AND FINISHES" — same treatment, appended last
        // for every topwear AND bottomwear product, still id 'Y'.
        state.points.push({ id: 'Y', label: 'WASHES AND FINISHES', isWash: true });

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

        let detected = detectVariantKey();

        // If loadData() restored a saved product, its variant wins unless
        // the page is explicitly stamped with a known variant key. On
        // Edit/Continue the header chip often isn't re-stamped, so
        // detectVariantKey() falls back to a guess — and buildForVariant()
        // clears assignments whenever the variant changes, which would
        // throw the restored selections away on this tab entry.
        if (restored && restored.variantKey && !stampedVariantKey()) {
            detected = restored.variantKey;
        }

        if (detected !== state.variantKey) {
            buildForVariant(detected);
        } else if (!state.points.length) {
            buildForVariant(detected);
        } else {
            render();
        }

        // Put the restored selections back if we're on the restored
        // product's variant and nothing is selected (i.e. buildForVariant()
        // just reset them, or init() ran after loadData()).
        if (restored && restored.variantKey === state.variantKey && !hasAnySelection()) {
            applyAssignments(restored.assignments);
            render();
        }
    }

    function reset() {
        restored = null;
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
                const wash = findWash(a.wash);
                return {
                    id: p.id,
                    label: p.label,
                    stitch: stitch ? { key: stitch.key, name: stitch.name, img: stitch.img } : null,
                    special: special ? { key: special.key, name: special.name, img: special.img } : null,
                    collar: collar ? { key: collar.id, name: collar.name, img: collar.img } : null,
                    hood: hood ? { key: hood.key, name: hood.name, img: hood.img } : null,
                    wash: wash ? { key: wash.id, name: wash.name, img: wash.image } : null,
                    // Legacy fields — kept so any older code reading these still works.
                    stitchKey: stitch ? stitch.key : null,
                    stitchName: stitch ? stitch.name : null,
                    stitchImg: stitch ? stitch.img : null
                };
            })
        };
    }

    /* ═══════════════════════════════════════════════════════
       PUBLIC: LOAD SAVED DATA (Edit / Continue)
       ─────────────────────────────────────────────────────
       techpack-persistence.js calls mod.loadData(savedData) with
       EXACTLY what getData() returned:

         { productType, variant, category,
           points: [ { id, label,
                       stitch:  { key, name, img } | null,
                       special: { key, name, img } | null,
                       collar:  { key, name, img } | null,
                       hood:    { key, name, img } | null,
                       wash:    { key, name, img } | null,
                       stitchKey, stitchName, stitchImg } ] }

       getData() FLATTENS state.assignments into each point, so
       restoring means folding those objects back into the internal
       shape this module actually works with:

         state.assignments[pointId] = {
             stitch:  <stitch key>,     // key from STITCH_CATALOG
             special: <stitch key>,     // key from STITCH_CATALOG
             collar:  <collar id>,      // COLLAR_STYLES[].id
             hood:    <hood key>,       // HOOD_ATTACHMENT_OPTIONS[].key
             wash:    <wash id>         // WASH_TYPES[].id
         }

       …with only the categories that are actually selected present,
       exactly like the modals write them.

       Deliberately total: null / undefined / {} / a JSON string / a
       partial or foreign payload can never throw; it is safe before
       init(); and calling it twice leaves the same state.
       ═══════════════════════════════════════════════════════ */

    const ASSIGNMENT_CATS = ['stitch', 'special', 'collar', 'hood', 'wash'];

    /**
     * What the last successful loadData() restored. techpeck.js
     * re-runs init() on every entry to this tab, and init() re-detects
     * the variant from the DOM — when the page header has not been
     * stamped with the saved variant (as on Edit/Continue),
     * buildForVariant() would clear the restored assignments. This
     * lets init() put them back.
     */
    let restored = null; // { variantKey, assignments }

    /** The explicitly stamped variant key on the page, if it's known. */
    function stampedVariantKey() {
        const variantEl = document.getElementById('tp-product-variant');
        const key = variantEl ? variantEl.dataset.variantKey : '';
        return key && CONSTRUCTION_DATA[key] ? key : null;
    }

    /** Accepts an object, a JSON string, or a { data: … } wrapper. */
    function coercePayload(payload, depth) {
        const level = depth || 0;
        if (level > 3 || payload === null || payload === undefined) return null;

        if (typeof payload === 'string') {
            const text = payload.trim();
            if (!text || (text[0] !== '{' && text[0] !== '[')) return null;
            let parsed;
            try { parsed = JSON.parse(text); } catch (e) { return null; }
            return coercePayload(parsed, level + 1);
        }
        if (Array.isArray(payload)) return { points: payload };
        if (typeof payload !== 'object') return null;

        const looksLikeStep = ('points' in payload) || ('variant' in payload) ||
                              ('variantKey' in payload) || ('productType' in payload);
        if (!looksLikeStep && payload.data) return coercePayload(payload.data, level + 1);

        return payload;
    }

    /** Reads a key out of one flattened getData() field ({key} | 'key'). */
    function readAssignmentKey(value) {
        if (typeof value === 'string') return value.trim() || null;
        if (value && typeof value === 'object') {
            const key = value.key || value.id || null;
            return typeof key === 'string' && key.trim() ? key.trim() : null;
        }
        return null;
    }

    /** getData()-style flattened points → state.assignments shape. */
    function extractAssignments(points) {
        const out = {};
        if (!Array.isArray(points)) return out;

        points.forEach(p => {
            if (!p || typeof p !== 'object') return;
            const id = (p.id === 0 || p.id) ? String(p.id) : '';
            if (!id) return;

            const picked = {};
            ASSIGNMENT_CATS.forEach(cat => {
                const key = readAssignmentKey(p[cat]);
                if (key) picked[cat] = key;
            });
            // Legacy flat fields, in case an older payload only has those.
            if (!picked.stitch) {
                const legacy = readAssignmentKey(p.stitchKey);
                if (legacy) picked.stitch = legacy;
            }

            if (Object.keys(picked).length) out[id] = picked;
        });

        return out;
    }

    /** Fallback point list when the saved variant isn't in CONSTRUCTION_DATA. */
    function pointsFromPayload(points) {
        const out = [];
        if (!Array.isArray(points)) return out;

        points.forEach(p => {
            if (!p || typeof p !== 'object') return;
            const id = (p.id === 0 || p.id) ? String(p.id) : '';
            if (!id) return;
            const point = { id, label: typeof p.label === 'string' && p.label ? p.label : id };
            if (p.isCollar || id === 'X') point.isCollar = true;
            if (p.isWash || id === 'Y') point.isWash = true;
            out.push(point);
        });

        return out;
    }

    function cloneAssignments(map) {
        const out = {};
        Object.keys(map || {}).forEach(id => {
            out[id] = Object.assign({}, map[id]);
        });
        return out;
    }

    /** Merges a normalized assignment map into state.assignments. */
    function applyAssignments(map) {
        Object.keys(map || {}).forEach(id => {
            const src = map[id] || {};
            const dest = getAssignment(id);
            ASSIGNMENT_CATS.forEach(cat => {
                if (typeof src[cat] === 'string' && src[cat]) dest[cat] = src[cat];
            });
        });
    }

    /** True when at least one point has something selected. */
    function hasAnySelection() {
        return Object.keys(state.assignments).some(id => {
            const a = state.assignments[id] || {};
            return ASSIGNMENT_CATS.some(cat => !!a[cat]);
        });
    }

    function loadData(payload) {
        try {
            const data = coercePayload(payload);
            if (!data) return;

            const productType = typeof data.productType === 'string' ? data.productType
                              : (typeof data.product_type === 'string' ? data.product_type : '');
            if (productType.trim()) state.productType = productType;

            const savedVariant = typeof data.variant === 'string' && data.variant
                ? data.variant
                : (typeof data.variantKey === 'string' && data.variantKey ? data.variantKey : null);

            const assignments = extractAssignments(data.points);
            const knownVariant = !!(savedVariant && CONSTRUCTION_DATA[savedVariant]);
            const fallbackPoints = knownVariant ? [] : pointsFromPayload(data.points);

            // Nothing restorable in this payload ({}, no points, no
            // usable variant) — leave the current state untouched rather
            // than clearing whatever is already on screen.
            if (!knownVariant && !fallbackPoints.length && !Object.keys(assignments).length) return;

            if (knownVariant) {
                // Canonical path — rebuild this variant's points, labels,
                // chart, collar filtering and the X/Y entries from
                // CONSTRUCTION_DATA, then lay the saved selections on top.
                buildForVariant(savedVariant);
            } else if (fallbackPoints.length) {
                // Unknown / missing variant: reconstruct just enough from
                // the payload so the saved points still render.
                state.points = fallbackPoints;
                if (savedVariant) state.variantKey = savedVariant;
                if (typeof data.category === 'string' && STITCH_CATALOG[data.category]) {
                    state.category = data.category;
                }
            }

            // Idempotent: a second loadData() with the same payload
            // produces exactly the same assignments.
            state.assignments = {};
            applyAssignments(assignments);

            if (knownVariant || Object.keys(assignments).length) {
                restored = {
                    variantKey: state.variantKey,
                    assignments: cloneAssignments(assignments)
                };
            }

            // Safe when called before init() — cacheElements() is just
            // getElementById lookups, and render() no-ops without them.
            if (!els.list) cacheElements();
            render();
        } catch (err) {
            console.warn('[TPStep7] loadData: ignored unusable payload', err);
        }
    }

    /* ═══════════════════════════════════════════════════════
       RENDER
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
        const wash = findWash(a.wash);
        if (wash) tags.push({ cat: 'wash', name: wash.name, img: wash.image });
        return tags;
    }

    /**
     * Builds the inner HTML for one standalone style card ("Collar
     * Style" or "Washes & Finishes"). `title` is the card heading,
     * `info` is { selected, name, img } describing the current
     * selection (or lack of one), `iconSvg` is the SVG markup shown
     * inside the round badge, and `variant` ('collar' | 'wash')
     * picks the size/layout modifier class.
     */
    function buildStyleCardInnerHtml(title, info, iconSvg, variant) {
        const variantClass = variant === 'wash'
            ? 'tp-con-style-card-inner--wash'
            : 'tp-con-style-card-inner--collar';
        return `
            <div class="tp-con-style-card-inner ${variantClass}${info.selected ? ' has-selection' : ''}">
                <div class="tp-con-style-card-top">
                    <div class="tp-con-style-badge">${iconSvg}</div>
                    <div class="tp-con-style-title">${title}</div>
                </div>
                <div class="tp-con-style-body">
                    ${info.selected
                        ? `<img class="tp-con-style-thumb" src="${info.img}" alt="${info.name}" onerror="this.style.display='none'">
                           <div>
                               <div class="tp-con-style-selected-label">Selected</div>
                               <div class="tp-con-style-selected-name">${info.name}</div>
                           </div>`
                        : `<div class="tp-con-style-empty">Not selected yet</div>`}
                </div>
                <button type="button" class="tp-con-style-btn">${info.selected ? 'Edit Selection' : 'Configure'}</button>
            </div>
        `;
    }

    /**
     * Paints the two standalone style cards and shows/hides their
     * wrapping sections. collarPoint / washPoint are the 'X' / 'Y'
     * entries pulled out of state.points by render() (collarPoint is
     * null when this product/variant has no collar rule — the whole
     * "Collar Style" section is hidden in that case; washPoint is
     * always present, per buildForVariant()).
     */
    function renderStyleCards(collarPoint, washPoint) {
        // "Collar Style" (X) — its own section below the
        // "Construction Details" headline.
        if (els.collarSection) {
            els.collarSection.style.display = collarPoint ? '' : 'none';
        }
        if (els.styleX) {
            if (collarPoint) {
                const a = getAssignment(collarPoint.id);
                const collar = findCollar(a.collar);
                els.styleX.innerHTML = buildStyleCardInnerHtml('Collar Style', {
                    selected: !!collar,
                    name: collar ? collar.name : null,
                    img: collar ? collar.img : null
                }, ICON_COLLAR, 'collar');
                els.styleX.onclick = () => openCollarModal(collarPoint.id);
            } else {
                els.styleX.innerHTML = '';
                els.styleX.onclick = null;
            }
        }

        // "Washes & Finishes" (Y) — standalone, more prominent
        // section placed above everything else.
        if (els.washSection) {
            els.washSection.style.display = washPoint ? '' : 'none';
        }
        if (els.styleY) {
            if (washPoint) {
                const a = getAssignment(washPoint.id);
                const wash = findWash(a.wash);
                els.styleY.innerHTML = buildStyleCardInnerHtml('Washes & Finishes', {
                    selected: !!wash,
                    name: wash ? wash.name : null,
                    img: wash ? wash.image : null
                }, ICON_WASH, 'wash');
                els.styleY.onclick = () => openWashModal(washPoint.id);
            } else {
                els.styleY.innerHTML = '';
                els.styleY.onclick = null;
            }
        }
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

        // Split state.points: X/Y go to the standalone style cards,
        // every other point (A, B, C...) keeps rendering into
        // #tp-con-list exactly as before.
        const annotationPoints = state.points.filter(p => !p.isCollar && !p.isWash);
        const collarPoint = state.points.find(p => p.isCollar) || null;
        const washPoint = state.points.find(p => p.isWash) || null;

        renderStyleCards(collarPoint, washPoint);

        if (els.emptyState) {
            els.emptyState.style.display = annotationPoints.length ? 'none' : 'flex';
        }

        els.list.innerHTML = '';
        annotationPoints.forEach(point => {
            const tags = buildTags(point);
            const placeholderText = 'Tap to select construction';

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
                        : `<div class="tp-con-row-value placeholder">${placeholderText}</div>`}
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
       MODAL DISPATCH
       ═══════════════════════════════════════════════════════ */

    /* ─────────────────────────────────────────────────────────
       MODAL PORTAL + BACKGROUND SCROLL LOCK
       ─────────────────────────────────────────────────────────
       The overlays used to be appended to #tp-con-modal-root, which
       lives INSIDE .tp-panel. That panel keeps a CSS transform (its
       enter animation uses fill-mode: forwards), a backdrop-filter
       AND overflow: hidden — each of those makes .tp-panel the
       containing block for position: fixed children, and the last
       one clips them. So `inset: 0` on .tp-con-modal-overlay resolved
       against the panel's full height instead of the viewport: the
       modal was centered far down the page and cut off.

       Fix (JS-only, no CSS/Blade change, no restyling): mount the
       overlay on <body> — a real viewport containing block, outside
       the clip — and lock background scrolling while it is open.
       .tp-con-modal already has max-height: 85vh and
       .tp-con-modal-body already has overflow-y: auto, so a tall
       modal scrolls inside itself once it is positioned correctly.

       techpeck.js is growing a shared pair of helpers for exactly
       this; use them when present, otherwise do it locally.
       ───────────────────────────────────────────────────────── */

    // The one overlay currently mounted on <body>, or null.
    let openOverlay = null;

    function portalOpenOverlay(el) {
        if (window.TechPeck && typeof window.TechPeck.openModalEl === 'function') {
            window.TechPeck.openModalEl(el);
        } else {
            document.body.appendChild(el);
            document.body.style.overflow = 'hidden';
        }
    }

    function portalCloseOverlay(el) {
        if (window.TechPeck && typeof window.TechPeck.closeModalEl === 'function') {
            window.TechPeck.closeModalEl(el);
        } else {
            el.remove();
            document.body.style.overflow = '';
        }
    }

    /**
     * Unmounts whatever construction overlay is currently open and
     * always gives the background its scrolling back. Safe to call
     * when nothing is open, and safe to call twice.
     */
    function unmountOverlay() {
        const el = openOverlay;
        openOverlay = null;
        if (el) portalCloseOverlay(el);

        // Safety net: never leave a stray overlay (or a locked page)
        // behind — e.g. a leftover in the old in-panel mount point, or
        // closeModal() being called twice.
        if (els.modalRoot) els.modalRoot.innerHTML = '';
        document.querySelectorAll('.tp-con-modal-overlay').forEach(n => n.remove());
        document.body.style.overflow = '';
    }

    /**
     * Mounts an overlay as the one and only open modal. All of the
     * modal's listeners are bound to the overlay (or to elements
     * inside it) rather than delegated from a panel container, so
     * they are unaffected by the move to <body> — whether they were
     * bound before or after this call.
     */
    function mountOverlay(overlay) {
        if (!overlay) return;
        unmountOverlay();          // only ever one modal open at a time
        openOverlay = overlay;
        portalOpenOverlay(overlay);
    }

    function closeModal() {
        unmountOverlay();
        activePointId = null;
        document.removeEventListener('keydown', handleModalKeydown);
    }

    function handleModalKeydown(e) {
        if (e.key === 'Escape') closeModal();
    }

    function openStitchModal(pointId) {
        const point = state.points.find(p => p.id === pointId);
        if (!point) return;

        // Kept as a safety net in case anything else still calls
        // openStitchModal('X'/'Y') directly — routes to the same
        // modals the style cards use.
        if (point.isWash) {
            openWashModal(pointId);
            return;
        }
        if (point.isCollar) {
            openCollarModal(pointId);
            return;
        }

        // NOTE: no longer gated on #tp-con-modal-root — the overlay is
        // mounted on <body> (see mountOverlay).
        document.removeEventListener('keydown', handleModalKeydown); // avoid stacking on re-render
        activePointId = pointId;

        const a = getAssignment(pointId);
        const ctx = { variantKey: state.variantKey, productType: state.productType };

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
                    ${showHood ? categorySectionHtml('hood', 'Hood Attachment', HOOD_ATTACHMENT_OPTIONS.map(h => ({ key: h.key, name: h.name, img: h.img, desc: h.desc })), a.hood) : ''}
                    ${sectionHtml('General Stitching', generalStitches, a.stitch, 'stitch')}
                    ${specialStitches.length ? sectionHtml('Special Construction', specialStitches, a.special, 'special') : ''}
                </div>
            </div>
        `;

        mountOverlay(overlay);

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

    /**
     * "Y — WASHES AND FINISHES" modal — unchanged. Opened directly
     * from the standalone Washes & Finishes card instead of a row
     * click, but the modal itself, its single-select behavior and
     * its DOM/classes are identical to before.
     */
    function openWashModal(pointId) {
        // Overlay goes to <body>, not #tp-con-modal-root (see mountOverlay).
        document.removeEventListener('keydown', handleModalKeydown);
        activePointId = pointId;

        const point = state.points.find(p => p.id === pointId);
        if (!point) return;

        const a = getAssignment(pointId);
        const recommendation = getWashRecommendationGroup();

        const overlay = document.createElement('div');
        overlay.className = 'tp-con-modal-overlay';
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal();
        });

        const recommendationHtml = recommendation
            ? `
                <div class="tp-con-wash-recommend">
                    <p class="tp-con-wash-recommend-title">${recommendation.title}</p>
                    <ol class="tp-con-wash-recommend-list">
                        ${recommendation.items.map(i => `<li>${i}</li>`).join('')}
                    </ol>
                </div>
            `
            : `
                <div class="tp-con-wash-recommend tp-con-wash-recommend-neutral">
                    <p class="tp-con-wash-recommend-title">Available wash options</p>
                </div>
            `;

        const cardsHtml = WASH_TYPES.map(w => {
            const selected = w.id === a.wash;
            return `
                <div class="tp-con-stitch-card tp-con-wash-card${selected ? ' selected' : ''}" data-wash-key="${w.id}" role="button" tabindex="0" aria-pressed="${selected}">
                    <div class="tp-con-stitch-img">
                        <img src="${w.image}" alt="${w.name}" loading="lazy" onerror="this.style.display='none'; this.parentElement.classList.add('tp-con-stitch-img-broken')">
                    </div>
                    <div class="tp-con-stitch-name">${w.name}</div>
                    <div class="tp-con-wash-detail-label">${w.detailLabel}</div>
                    <ul class="tp-con-wash-detail-list">
                        ${w.details.map(d => `<li>${d}</li>`).join('')}
                    </ul>
                </div>
            `;
        }).join('');

        overlay.innerHTML = `
            <div class="tp-con-modal tp-con-wash-modal" role="dialog" aria-modal="true">
                <div class="tp-con-modal-head">
                    <div>
                        <h4>WASHES AND FINISHES</h4>
                        <p>${point.id}. ${point.label} — select one wash. Only a single wash can be applied per product.</p>
                    </div>
                    <button type="button" class="tp-con-modal-close" aria-label="Close">&times;</button>
                </div>
                <div class="tp-con-modal-body">
                    ${recommendationHtml}
                    <div class="tp-con-modal-section">
                        <h5>All Wash Options${a.wash ? `<button type="button" class="tp-con-modal-section-clear" data-clear-cat="wash">&times; Clear</button>` : ''}</h5>
                        <div class="tp-con-stitch-grid tp-con-wash-grid">${cardsHtml}</div>
                    </div>
                </div>
            </div>
        `;

        mountOverlay(overlay);

        overlay.querySelector('.tp-con-modal-close').addEventListener('click', closeModal);

        overlay.querySelectorAll('[data-clear-cat]').forEach(btn => {
            btn.addEventListener('click', () => {
                delete a[btn.dataset.clearCat];
                render();
                openWashModal(pointId);
            });
        });

        overlay.querySelectorAll('.tp-con-wash-card').forEach(card => {
            card.addEventListener('click', () => {
                a.wash = card.dataset.washKey;
                closeModal();
                render();
            });
        });

        document.addEventListener('keydown', handleModalKeydown);
    }

    /**
     * "X — COLLAR STYLE" modal — unchanged. Opened directly from the
     * standalone Collar Style card instead of a row click.
     */
    function openCollarModal(pointId) {
        // Overlay goes to <body>, not #tp-con-modal-root (see mountOverlay).
        document.removeEventListener('keydown', handleModalKeydown);
        activePointId = pointId;

        const point = state.points.find(p => p.id === pointId);
        if (!point) return;

        const a = getAssignment(pointId);
        const allowed = getAllowedCollars(state.variantKey);

        const overlay = document.createElement('div');
        overlay.className = 'tp-con-modal-overlay';
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal();
        });

        const cardsHtml = allowed.map(c => {
            const selected = c.id === a.collar;
            return `
                <div class="tp-con-stitch-card${selected ? ' selected' : ''}" data-collar-key="${c.id}" role="button" tabindex="0" aria-pressed="${selected}">
                    <div class="tp-con-stitch-img">
                        <img src="${c.img}" alt="${c.name}" loading="lazy" onerror="this.style.display='none'; this.parentElement.classList.add('tp-con-stitch-img-broken')">
                    </div>
                    <div class="tp-con-stitch-name">${c.name}</div>
                    <div class="tp-con-stitch-desc">${c.desc}</div>
                </div>
            `;
        }).join('');

        overlay.innerHTML = `
            <div class="tp-con-modal" role="dialog" aria-modal="true">
                <div class="tp-con-modal-head">
                    <div>
                        <h4>COLLAR STYLE</h4>
                        <p>${point.id}. ${point.label} — select one collar style. Only styles that apply to the selected product are shown.</p>
                    </div>
                    <button type="button" class="tp-con-modal-close" aria-label="Close">&times;</button>
                </div>
                <div class="tp-con-modal-body">
                    <div class="tp-con-modal-section">
                        <h5>Available Collar Styles${a.collar ? `<button type="button" class="tp-con-modal-section-clear" data-clear-cat="collar">&times; Clear</button>` : ''}</h5>
                        <div class="tp-con-stitch-grid">${cardsHtml}</div>
                    </div>
                </div>
            </div>
        `;

        mountOverlay(overlay);

        overlay.querySelector('.tp-con-modal-close').addEventListener('click', closeModal);

        overlay.querySelectorAll('[data-clear-cat]').forEach(btn => {
            btn.addEventListener('click', () => {
                delete a[btn.dataset.clearCat];
                render();
                openCollarModal(pointId);
            });
        });

        overlay.querySelectorAll('[data-collar-key]').forEach(card => {
            card.addEventListener('click', () => {
                a.collar = card.dataset.collarKey;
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

    /** Same card markup as sectionHtml, for Hood Attachment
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
        loadData,
        setProductType,
        setProductImage
    };
})();
 