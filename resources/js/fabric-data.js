/**
 * resources/js/fabric-data.js
 * Single source of truth for Tech Pack fabric data.
 * MUST be loaded (via @vite) BEFORE resources/js/step-1.js.
 * Do not duplicate this data in any other file.
 */

window.FABRIC_DATA = {
    single_jersey: {
        label: 'Single Jersey',
        usedFor: ['t-shirt', 'undershirt', 'sportswear'],
        gsm: { min: 120, max: 220 },
        compositions: ['100% Cotton', 'CVC', 'Polyester', 'Cotton-Spandex'],
    },
    pique: {
        label: 'Piqué',
        usedFor: ['polo'],
        gsm: { min: 180, max: 240 },
        compositions: ['Cotton', 'CVC', 'Polyester Blend', 'Cotton-Spandex Blend'],
    },
    interlock: {
        label: 'Interlock',
        usedFor: ['t-shirt', 'sportswear', 'babywear'],
        gsm: { min: 180, max: 300 },
        compositions: null,
    },
    rib_knit: {
        label: 'Rib Knit',
        usedFor: ['trim'],
        gsm: null,
        compositions: null,
    },
    french_terry: {
        label: 'French Terry',
        usedFor: ['hoodie', 'sweatshirt', 'joggers', 'shorts'],
        gsm: { min: 220, max: 350 },
        compositions: null,
    },
    fleece: {
        label: 'Fleece',
        usedFor: ['hoodie', 'sweatshirt', 'joggers'],
        gsm: { min: 250, max: null }, // no upper cutoff → matches "450+"
        compositions: null,
    },
    waffle: {
        label: 'Waffle / Thermal Knit',
        usedFor: ['thermal', 'sweatshirt', 'casualwear'],
        gsm: null,
        compositions: null,
    },
    jacquard: {
        label: 'Jacquard Knit',
        usedFor: ['sweater', 'polo'],
        gsm: null,
        compositions: null,
    },
    mesh: {
        label: 'Mesh',
        usedFor: ['sportswear', 'jersey', 'lining'],
        gsm: null,
        compositions: null,
    },
    tricot: {
        label: 'Tricot',
        usedFor: ['sportswear', 'lining', 'lingerie'],
        gsm: null,
        compositions: null,
    },
    sweater_knit: {
        label: 'Sweater Knit',
        usedFor: ['sweater', 'cardigan'],
        gsm: null,
        compositions: ['Wool', 'Acrylic', 'Wool Blend', 'Acrylic Blend'],
    },
    ponte: {
        label: 'Ponte / Double Knit',
        usedFor: ['pants', 'jacket', 'dress'],
        gsm: null,
        compositions: null,
    },
};

/**
 * Maps the EXISTING intake "Product Type" <select> values
 * (id="tpf-type" in techpeck.blade.php) to the usedFor tags above.
 * If a new <option> is ever added to that select, add its mapping
 * here — do not edit FABRIC_DATA itself to accommodate a product type.
 *
 * Any product type NOT listed here (including "Other") falls back to
 * showing every fabric rather than guessing at an unsupported mapping.
 */
window.FABRIC_PRODUCT_TYPE_TAGS = {
    'T-Shirt': ['t-shirt'],
    'V Neck': ['t-shirt'],
    'Drop Shoulder': ['t-shirt'],
    'Longsleeve shirt': ['t-shirt'],
    'Tank top': ['t-shirt'],
    'Polo': ['polo'],
    'Hoodie': ['hoodie'],
    'Zip hoodie': ['hoodie'],
    'Sweat shorts': ['shorts'],
    'Sweat pants': ['joggers', 'pants'],
    'Joggers': ['joggers', 'pants'],
};

window.FabricDataHelpers = (function () {
    function keyForLabel(label) {
        const entry = Object.entries(window.FABRIC_DATA).find(([, v]) => v.label === label);
        return entry ? entry[0] : null;
    }

    function configForLabel(label) {
        const key = keyForLabel(label);
        return key ? window.FABRIC_DATA[key] : null;
    }

    function fabricsForProductType(productType) {
        const tags = window.FABRIC_PRODUCT_TYPE_TAGS[productType];
        if (!tags || !tags.length) {
            return Object.values(window.FABRIC_DATA).map(f => f.label);
        }
        return Object.values(window.FABRIC_DATA)
            .filter(f => f.usedFor.some(tag => tags.includes(tag)))
            .map(f => f.label);
    }

    return { keyForLabel, configForLabel, fabricsForProductType };
})();