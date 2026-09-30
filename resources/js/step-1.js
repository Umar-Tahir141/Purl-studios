/**
 * resources/js/step-1.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Step 1: Fabric
 *
 * Exposes a single global module: window.TPStep1
 * Loaded via @vite(['resources/js/step-1.js']) in techpeck.blade.php.
 * Called from that same file:
 *   - TPStep1.init()                    → on first page load
 *   - TPStep1.reset()                    → every time a new tech pack is opened
 *   - TPStep1.setProductType(type)       → called by techpeck.js right after the
 *                                          intake form is submitted, so Fabric /
 *                                          Composition / Placement options only
 *                                          show what's relevant to the product
 *                                          the user picked (e.g. no "Cuffs" for
 *                                          a T-Shirt, no sleeve fields for shorts)
 *   - TPStep1.getPayload()               → when saving the tech pack
 *   - TPStep1.validateStep()             → called by techpeck.js before letting
 *                                          the user leave Step 1 going forward;
 *                                          requires a Body/Main fabric row
 *
 * Markup lives in: resources/views/techpeck-partials/step-1.blade.php
 * That file only provides empty containers — all row/palette HTML
 * below is generated here, so Fabric rows and Custom Material rows
 * share one render path and one set of field handlers.
 * ─────────────────────────────────────────────────────────
 */

window.TPStep1 = (function () {

    // ── Reference data (fallback / default set) ────────────
    // Used for any product_type that doesn't have its own entry in
    // PRODUCT_FIELD_CONFIG below, so nothing breaks while new
    // products are still being configured.

    const FABRIC_TYPES = [
        'Single Jersey',
        'Pique',
        'Interlock',
        'Rib Knit',
        'French Terry',
        'Fleece',
        'Waffle / Thermal Knit',
        'Jacquard Knit',
        'Mesh',
        'Tricot',
        'Sweater Knit',
        'Ponte / Double Knit',
    ];

    const COMPOSITIONS = [
        '100% Cotton',
        '100% Polyester',
        '100% Viscose',
        '100% Linen',
        '100% Wool',
        '100% Silk',
        '100% Nylon',
        '100% Acrylic',
        '100% Spandex / Elastane',
        '95% Cotton / 5% Elastane',
        '95% Cotton / 5% Spandex',
        '90% Cotton / 10% Polyester',
        '80% Cotton / 20% Polyester',
        '65% Polyester / 35% Cotton',
        '50% Cotton / 50% Polyester',
        '60% Cotton / 40% Polyester',
        '70% Polyester / 30% Cotton',
        '52% Cotton / 48% Polyester',
        '85% Polyester / 15% Cotton',
        '60% Viscose / 40% Polyester',
        '70% Viscose / 30% Linen',
        '55% Linen / 45% Cotton',
        '80% Wool / 20% Nylon',
        '70% Wool / 30% Acrylic',
        '60% Acrylic / 40% Wool',
        '92% Polyester / 8% Spandex',
        '88% Nylon / 12% Spandex',
        'Other / Custom',
    ];

    const GSM_OPTIONS = [
        { label: 'Lightweight — 120 gsm', value: '120' },
        { label: 'Lightweight — 140 gsm', value: '140' },
        { label: 'Lightweight — 160 gsm', value: '160' },
        { label: 'Lightweight — 180 gsm', value: '180' },
        { label: 'Mid-weight — 200 gsm', value: '200' },
        { label: 'Mid-weight — 220 gsm', value: '220' },
        { label: 'Mid-weight — 240 gsm', value: '240' },
        { label: 'Mid-weight — 260 gsm', value: '260' },
        { label: 'Mid-weight — 280 gsm', value: '280' },
        { label: 'Heavyweight — 300 gsm', value: '300' },
        { label: 'Heavyweight — 320 gsm', value: '320' },
        { label: 'Heavyweight — 350 gsm', value: '350' },
        { label: 'Heavyweight — 380 gsm', value: '380' },
        { label: 'Heavyweight — 400 gsm', value: '400' },
        { label: 'Heavyweight — 450 gsm', value: '450' },
        { label: 'Heavyweight — 500 gsm', value: '500' },
        { label: 'Other / Custom', value: 'custom' },
    ];

    const PLACEMENTS = [
        'Body / Main Fabric',
        'Sleeves',
        'Collar',
        'Cuffs',
        'Collar & Cuffs',
        'Lining',
        'Binding',
        'Others',
    ];

    // Rib is its own dedicated section (separate from the Fabric rows
    // above), so it only ever needs these two placement options.
    // Rib-only select — rib is described by its ratio, not the fabric
    // composition list used for regular Fabric rows. Shown in the UI under
    // the label "Size"; the underlying field is still row.composition, so
    // nothing downstream (saving, the tech pack sheet) has to change.
    const RIB_COMPOSITIONS = [
        '1x1',
        '2x2',
    ];

    // ── Per-product Fabric / Composition / Placement config ─
    //
    // HOW TO ADD A NEW PRODUCT:
    //   1. Either reuse an existing CONFIG_* object below (if the
    //      new product should show the exact same options), or
    //      define a new one following the same shape:
    //        { fabrics: [...], compositions: [...], placements: [...] }
    //   2. Add an entry to PRODUCT_FIELD_CONFIG whose key EXACTLY
    //      matches the <option value="..."> used for that product
    //      in #tpf-type (techpeck.blade.php).
    //   3. Nothing else needs to change — Step 1 will automatically
    //      pick it up as soon as techpeck.js calls
    //      TPStep1.setProductType('Your Product Type').
    //
    // Any product_type NOT listed here falls back to the full
    // DEFAULT_FIELD_CONFIG (original master lists) so the builder
    // never breaks for a product that hasn't been configured yet.
    //
    // IMPORTANT: every placements list below MUST include a Body/Main
    // option (any of 'Body/Main', 'Body / Main', 'Body / Main Fabric'
    // are recognized — see isBodyMainPlacement()), since Step 1
    // validation requires it before the user can move on.

    const CONFIG_TOPS_BASIC = {
        fabrics: [
            'Single Jersey',
            'Pique',
            'Interlock',
            'Jacquard Knit',
            'Mesh',
            'Polyester',
        ],
        compositions: [
            '100% Cotton',
            '100% Combed Cotton',
            '95% Cotton / 5% Elastane',
            '92% Cotton / 8% Elastane',
            '60% Cotton / 40% Polyester',
            '65% Polyester / 35% Cotton',
            '100% Polyester',
            '50% Cotton / 50% Polyester',
        ],
        placements: [
            'Body/Main',
            'Collar',
        ],
    };

    const CONFIG_POLO = {
        // Polo shares the same fabric & composition list as the basic tops —
        // point at the same arrays so updating one updates both.
        fabrics: CONFIG_TOPS_BASIC.fabrics,
        compositions: CONFIG_TOPS_BASIC.compositions,
        placements: [
            'Body/Main',
            'Cuffs',
            'Collar',
        ],
    };

    const CONFIG_HOODIE = {
        fabrics: [
            'Fleece',
            'French Terry',
            'Single Jersey',
            'Interlock',
            'Double Jersey',
            '3-Thread Fleece',
            '2-Thread Fleece',
            'Polyester Performance',
            'Cotton/Polyester Blend',
            'Rib Fabric',
        ],
        compositions: [
            '80% Cotton / 20% Polyester',
            '100% Cotton',
            '95% Cotton / 5% Elastane',
            '70% Cotton / 30% Polyester',
            '60% Cotton / 40% Polyester',
            '100% Cotton Fleece',
            '100% Polyester',
        ],
        placements: [
            'Body / Main',
            'Hood',
            'Sleeves',
            'Cuffs',
            'Waistband / Hem',
            'Pocket',
            'Hood Opening',
        ],
    };

    const CONFIG_SWEATSHIRTS = {
        fabrics: [
            'Fleece',
            'French Terry',
            'LSF',
            'Double Jersey',
            '3-Thread Fleece',
            '2-Thread Fleece',
            'Polyester Performance',
            'Cotton/Polyester Blend',
            'Rib Fabric',
        ],
        compositions: [
            '80% Cotton / 20% Polyester',
            '100% Cotton',
            '95% Cotton / 5% Elastane',
            '70% Cotton / 30% Polyester',
            '60% Cotton / 40% Polyester',
            '100% Cotton Fleece',
            '100% Polyester',
        ],
        placements: [
            'Body / Main',
            'Sleeves',
            'Cuffs',
            'Waistband / Hem',
        ],
    };

    const CONFIG_BOTTOMS = {
        // Bottom wears (shorts / sweatpants / joggers) share the same
        // fabric & composition list as the Hoodie config above — point
        // at the same arrays so updating one updates both.
        fabrics: CONFIG_HOODIE.fabrics,
        compositions: CONFIG_HOODIE.compositions,
        placements: [
            'Body/Main',
        ],
    };

    // Tank top — same fabric & composition list as the basic tops, but
    // placement is restricted to Body/Main only (no collar/cuffs, and
    // no Rib section — see the `showRib` check in render() below).
    const CONFIG_TANKTOP = {
        fabrics: CONFIG_TOPS_BASIC.fabrics,
        compositions: CONFIG_TOPS_BASIC.compositions,
        placements: [
            'Body/Main',
        ],
    };

    /**
     * Maps a product_type value (the <option value="..."> from
     * #tpf-type in the intake form) to its Fabric / Composition /
     * Placement option set.
     */
    const PRODUCT_FIELD_CONFIG = {
        'T-Shirt': CONFIG_TOPS_BASIC,          // Crew Neck Tee
        'V Neck': CONFIG_TOPS_BASIC,
        'Drop Shoulder': CONFIG_TOPS_BASIC,
        'Longsleeve shirt': CONFIG_TOPS_BASIC,
        'Sweatshirt': CONFIG_SWEATSHIRTS,       // "Sweat shirt"
        'Polo': CONFIG_POLO,
        'Hoodie': CONFIG_HOODIE,
        'Zip hoodie': CONFIG_HOODIE,           // shares the same set as Hoodie
        'Sweat shorts': CONFIG_BOTTOMS,
        'Sweat pants': CONFIG_BOTTOMS,
        'Joggers': CONFIG_BOTTOMS,
        'Tank top': CONFIG_TANKTOP,

        // Add more product types here as their data is provided.
    };

    // Fallback for any product_type not yet added above.
    const DEFAULT_FIELD_CONFIG = {
        fabrics: FABRIC_TYPES,
        compositions: COMPOSITIONS,
        placements: PLACEMENTS,
    };

    /** Returns the {fabrics, compositions, placements} set for the
     *  currently selected product, or the default set if that
     *  product hasn't been configured yet. */
    function getActiveFieldConfig() {
        return PRODUCT_FIELD_CONFIG[currentProductType] || DEFAULT_FIELD_CONFIG;
    }

    /**
     * Pantone TCX color palette with full codes and names.
     * Format: { code: '19-4052', name: 'Classic Blue', hex: '#0F4C81' }
     */
    const TCX_COLORS = [
        { code: '11-0601', name: 'Bright White', hex: '#FFFFFF' },
        { code: '11-0602', name: 'Snow White', hex: '#F2F0EB' },
        { code: '11-4301', name: 'Marshmallow', hex: '#F0EEE9' },
        { code: '11-4201', name: 'Cloud Dancer', hex: '#F0EEE9' },
        { code: '12-0000', name: 'Gardenia', hex: '#F1E8DF' },
        { code: '12-0104', name: 'Pastel Parchment', hex: '#E5DED6' },
        { code: '13-0000', name: 'White Swan', hex: '#E3DED1' },
        { code: '13-0905', name: 'Sandshell', hex: '#D8CFC4' },
        { code: '13-1006', name: 'Tapioca', hex: '#D6C6B4' },
        { code: '14-1118', name: 'Peyote', hex: '#C5bba9' },
        { code: '14-1116', name: 'Fossil', hex: '#C2B6A5' },
        { code: '15-1214', name: 'Silver Mink', hex: '#9E8E7E' },
        { code: '16-1318', name: 'Timber Wolf', hex: '#8D8076' },
        { code: '16-1210', name: 'Taupe Gray', hex: '#8E7E72' },
        { code: '17-1210', name: 'Iron', hex: '#7A6961' },
        { code: '18-1016', name: 'Brindle', hex: '#665951' },
        { code: '18-1112', name: 'Walnut', hex: '#5A4A42' },
        { code: '19-1118', name: 'Coffee Bean', hex: '#4A3B32' },
        { code: '19-0915', name: 'Major Brown', hex: '#59443E' },
        { code: '19-0810', name: 'Chocolate Chip', hex: '#4A3B2A' },
        { code: '19-1116', name: 'Carafe', hex: '#3B2B2A' },
        { code: '19-1112', name: 'Black Coffee', hex: '#3B2F2F' },
        { code: '19-4005', name: 'Caviar', hex: '#292A2D' },
        { code: '19-0303', name: 'Jet Black', hex: '#2D2C2F' },
        { code: '19-0506', name: 'Black Beauty', hex: '#26262A' },
        { code: '19-4006', name: 'Black Onyx', hex: '#2B272B' },
        { code: '19-4007', name: 'Pirate Black', hex: '#363838' },
        { code: '19-4217', name: 'Turbulence', hex: '#4E545B' },
        { code: '18-4005', name: 'Charcoal Gray', hex: '#6C6868' },
        { code: '17-0000', name: 'Frost Gray', hex: '#848283' },
        { code: '16-0000', name: 'Paloma', hex: '#9F9C99' },
        { code: '14-4102', name: 'Glacier Gray', hex: '#C5C6C7' },
        { code: '13-4303', name: 'Lunar Rock', hex: '#C5C5C5' },
        { code: '12-4302', name: 'Vapor Blue', hex: '#BDC6C6' },
        { code: '11-4303', name: 'Morning Mist', hex: '#CFD9D9' },
        { code: '13-4403', name: 'Silver Birch', hex: '#C0C6C8' },
        { code: '14-4500', name: 'Micro Chip', hex: '#BDC0C0' },
        { code: '15-4305', name: 'Quarry', hex: '#9E9E9E' },
        { code: '16-5106', name: 'Sedona Sage', hex: '#7A848B' },
        { code: '18-4011', name: 'China Blue', hex: '#546E7A' },
        { code: '19-4023', name: 'Midnight Navy', hex: '#2B3A42' },
        { code: '19-4052', name: 'Classic Blue', hex: '#0F4C81' },
        { code: '18-3949', name: 'Royal Blue', hex: '#4A5D8A' },
        { code: '17-3938', name: 'Veronica', hex: '#6F74B6' },
        { code: '16-3929', name: 'Serenity', hex: '#91A8D0' },
        { code: '15-3919', name: 'Placid Blue', hex: '#8CADD3' },
        { code: '14-4112', name: 'Powder Blue', hex: '#B0C4DE' },
        { code: '13-4304', name: 'Baby Blue', hex: '#A2C8E8' },
        { code: '12-4604', name: 'Clearwater', hex: '#AAD5DB' },
        { code: '14-4514', name: 'Aquamarine', hex: '#9DC3D4' },
        { code: '15-5217', name: 'Blue Turquoise', hex: '#53B0AE' },
        { code: '16-5421', name: 'Lapis Blue', hex: '#0067A5' },
        { code: '18-4043', name: 'French Blue', hex: '#0072B5' },
        { code: '19-4057', name: 'True Blue', hex: '#1E4D8C' },
        { code: '19-3953', name: 'Sodalite Blue', hex: '#253668' },
        { code: '19-4024', name: 'Peacoat', hex: '#2B2E43' },
        { code: '19-4025', name: 'Navy Blazer', hex: '#282D3C' },
        { code: '19-4056', name: 'Dark Sapphire', hex: '#262B37' },
        { code: '18-3838', name: 'Ultra Violet', hex: '#5F4B8B' },
        { code: '17-3834', name: 'Purple Rose', hex: '#6D5E7C' },
        { code: '16-3520', name: 'Orchid Bloom', hex: '#9E7CB8' },
        { code: '15-3716', name: 'Lilac', hex: '#B666D2' },
        { code: '14-3612', name: 'Pastel Lilac', hex: '#C5A3C2' },
        { code: '13-3406', name: 'Orchid Haze', hex: '#D1B3D3' },
        { code: '12-2903', name: 'Orchid Tint', hex: '#DAD4E5' },
        { code: '16-3116', name: 'Radiant Orchid', hex: '#AD5E99' },
        { code: '17-3023', name: 'Spring Crocus', hex: '#BA69A1' },
        { code: '18-3027', name: 'Magenta Purple', hex: '#6C244C' },
        { code: '19-2434', name: 'Purple Potion', hex: '#692D54' },
        { code: '19-2429', name: 'Grapeade', hex: '#5A2E4E' },
        { code: '19-2524', name: 'Amethyst', hex: '#6D4773' },
        { code: '18-3011', name: 'Dusty Lavender', hex: '#8B7E8E' },
        { code: '17-3619', name: 'Corsican Blue', hex: '#646F9B' },
        { code: '16-3920', name: 'Persian Jewel', hex: '#6E81BE' },
        { code: '15-3920', name: 'Wedgwood', hex: '#7E9EC2' },
        { code: '14-4115', name: 'Dusk Blue', hex: '#7DA1BF' },
        { code: '13-4111', name: 'Plume', hex: '#A5B3CC' },
        { code: '12-4301', name: 'Arctic Ice', hex: '#B0B9C1' },
        { code: '11-4202', name: 'Starlight Blue', hex: '#B9C3C8' },
        { code: '14-4512', name: 'Misty Blue', hex: '#A0BACC' },
        { code: '15-4712', name: 'Aqua Sky', hex: '#7FCDCD' },
        { code: '16-5127', name: 'Limpet Shell', hex: '#98DDDE' },
        { code: '14-4811', name: 'Eggshell Blue', hex: '#A4C8D9' },
        { code: '13-4909', name: 'Crystal Blue', hex: '#A1C8DB' },
        { code: '12-5202', name: 'Ice Blue', hex: '#B8D3E4' },
        { code: '14-5413', name: 'Blue Glow', hex: '#B2D4DD' },
        { code: '15-5215', name: 'Beach Glass', hex: '#96DFD8' },
        { code: '16-5421', name: 'Capri Breeze', hex: '#53B0AE' },
        { code: '17-5421', name: 'Biscay Bay', hex: '#097988' },
        { code: '18-4930', name: 'Deep Teal', hex: '#194855' },
        { code: '19-4916', name: 'Atlantic Deep', hex: '#274E55' },
        { code: '19-5220', name: 'Shaded Spruce', hex: '#00585E' },
        { code: '18-5611', name: 'Mallard Green', hex: '#405E5C' },
        { code: '17-6212', name: 'Ultramarine Green', hex: '#006B54' },
        { code: '16-6340', name: 'Vibrant Green', hex: '#00A550' },
        { code: '15-6340', name: 'Classic Green', hex: '#39A845' },
        { code: '14-6340', name: 'Mint', hex: '#3EB489' },
        { code: '13-6000', name: 'Neo Mint', hex: '#A3E8D6' },
        { code: '12-6208', name: 'Pastel Green', hex: '#B4D3B2' },
        { code: '14-6319', name: 'Misty Jade', hex: '#A8C8B0' },
        { code: '15-6316', name: 'Celadon', hex: '#B8CCBA' },
        { code: '16-6318', name: 'Basil', hex: '#8F9E76' },
        { code: '17-6219', name: 'Sage', hex: '#728C69' },
        { code: '18-0119', name: 'Chive', hex: '#4A5335' },
        { code: '19-0323', name: 'Forest Biome', hex: '#394830' },
        { code: '19-6311', name: 'Eden', hex: '#264E36' },
        { code: '19-6110', name: 'Jungle Green', hex: '#3D4D3A' },
        { code: '18-0116', name: 'Olive Branch', hex: '#5E5B3C' },
        { code: '17-0535', name: 'Martini Olive', hex: '#716A4D' },
        { code: '16-0632', name: 'Kelp', hex: '#8E8055' },
        { code: '15-0636', name: 'Antique Moss', hex: '#B9A66B' },
        { code: '14-0636', name: 'Endive', hex: '#D2C694' },
        { code: '13-0632', name: 'Sunny Lime', hex: '#DFD87E' },
        { code: '12-0740', name: 'Lemon Drop', hex: '#F6E27A' },
        { code: '13-0755', name: 'Primrose Yellow', hex: '#F6D155' },
        { code: '14-0756', name: 'Meadowlark', hex: '#E8D54A' },
        { code: '15-0953', name: 'Ceylon Yellow', hex: '#D4AE40' },
        { code: '16-0953', name: 'Tinsel', hex: '#C39F4E' },
        { code: '17-1048', name: 'Icicle', hex: '#A89F91' },
        { code: '18-1033', name: 'Bistre', hex: '#98754A' },
        { code: '19-1116', name: 'Carafe', hex: '#3B2B2A' },
        { code: '19-0912', name: 'Demitasse', hex: '#3C2D2A' },
        { code: '18-1015', name: 'Cub', hex: '#6E5C4B' },
        { code: '17-1113', name: 'Tobacco Brown', hex: '#8B634B' },
        { code: '16-1334', name: 'Camel', hex: '#C19A6B' },
        { code: '15-1220', name: 'Warm Sand', hex: '#C5AE91' },
        { code: '14-1118', name: 'Peyote', hex: '#C5BBA9' },
        { code: '13-1014', name: 'Cream Gold', hex: '#DEC395' },
        { code: '12-0716', name: 'Mellow Yellow', hex: '#F0E3B0' },
        { code: '11-0616', name: 'Vanilla Ice', hex: '#F3E5AB' },
        { code: '12-0825', name: 'Popcorn', hex: '#EFD19C' },
        { code: '13-0831', name: 'Impala', hex: '#E2B865' },
        { code: '14-1036', name: 'Amber Yellow', hex: '#D6AF66' },
        { code: '15-1147', name: 'Honey', hex: '#D0982A' },
        { code: '16-1142', name: 'Nugget Gold', hex: '#C89720' },
        { code: '17-1045', name: 'Buckthorn Brown', hex: '#A67B2D' },
        { code: '18-0937', name: 'Bone Brown', hex: '#7B5C2D' },
        { code: '19-1118', name: 'Coffee Liqueur', hex: '#4A3B32' },
        { code: '18-1248', name: 'Cinnamon Stick', hex: '#9C4724' },
        { code: '17-1341', name: 'Adobe', hex: '#A3623B' },
        { code: '16-1432', name: 'Coral Gold', hex: '#D27D56' },
        { code: '15-1433', name: 'Shell Coral', hex: '#EA9575' },
        { code: '14-1521', name: 'Blossom', hex: '#F6C4C4' },
        { code: '13-1520', name: 'Rose Quartz', hex: '#F7CAC9' },
        { code: '12-1706', name: 'Pink Dogwood', hex: '#F7D1D1' },
        { code: '13-2808', name: 'Sweet Lilac', hex: '#E8B5CE' },
        { code: '14-2710', name: 'Orchid Pink', hex: '#D8A1C4' },
        { code: '15-2215', name: 'Aurora Pink', hex: '#E881A6' },
        { code: '16-2120', name: 'Hot Pink', hex: '#E55982' },
        { code: '17-1928', name: 'Rapture Rose', hex: '#C34C5C' },
        { code: '18-1755', name: 'Viva Magenta', hex: '#BB2649' },
        { code: '19-1763', name: 'Tango Red', hex: '#9B2335' },
        { code: '19-1762', name: 'Samba', hex: '#A2242F' },
        { code: '19-1664', name: 'True Red', hex: '#BF1932' },
        { code: '18-1662', name: 'Flame Scarlet', hex: '#CD212A' },
        { code: '17-1664', name: 'Cherry Tomato', hex: '#EB3C27' },
        { code: '16-1546', name: 'Living Coral', hex: '#FF6F61' },
        { code: '15-1540', name: 'Coral Pink', hex: '#E8A798' },
        { code: '14-1521', name: 'Peach Pink', hex: '#F6C4C4' },
        { code: '13-1520', name: 'Rose Quartz', hex: '#F7CAC9' },
        { code: '14-1316', name: 'Peach Nougat', hex: '#E6AF91' },
        { code: '15-1231', name: 'Bisque', hex: '#EDC5A3' },
        { code: '16-1328', name: 'Sandstone', hex: '#D4B996' },
        { code: '17-1230', name: 'Mocha Mousse', hex: '#A47864' },
        { code: '18-1239', name: 'Toffee', hex: '#755139' },
        { code: '19-1223', name: 'Cognac', hex: '#8B4513' },
        { code: '19-1116', name: 'Carafe', hex: '#3B2B2A' },
        { code: '18-1016', name: 'Brindle', hex: '#665951' },
        { code: '17-1410', name: 'Pine Bark', hex: '#7A6657' },
        { code: '16-1126', name: 'Nomad', hex: '#A19986' },
        { code: '15-1214', name: 'Peyote', hex: '#C5BBA9' },
        { code: '14-1118', name: 'Silver Mink', hex: '#9E8E7E' },
        { code: '13-0905', name: 'Sandshell', hex: '#D8CFC4' },
        { code: '12-0000', name: 'Gardenia', hex: '#F1E8DF' },
        { code: '11-0601', name: 'Bright White', hex: '#FFFFFF' },
        { code: '19-4005', name: 'Caviar', hex: '#292A2D' },
        { code: '19-0303', name: 'Jet Black', hex: '#2D2C2F' },
        { code: '18-4005', name: 'Charcoal Gray', hex: '#6C6868' },
        { code: '17-0000', name: 'Frost Gray', hex: '#848283' },
        { code: '16-0000', name: 'Paloma', hex: '#9F9C99' },
        { code: '15-4305', name: 'Quarry', hex: '#9E9E9E' },
        { code: '14-4102', name: 'Glacier Gray', hex: '#C5C6C7' },
        { code: '13-4303', name: 'Lunar Rock', hex: '#C5C5C5' },
        { code: '12-4302', name: 'Vapor Blue', hex: '#BDC6C6' },
        { code: '11-4303', name: 'Morning Mist', hex: '#CFD9D9' },
        { code: '13-4403', name: 'Silver Birch', hex: '#C0C6C8' },
        { code: '14-4500', name: 'Micro Chip', hex: '#BDC0C0' },
        { code: '15-4305', name: 'Quarry', hex: '#9E9E9E' },
        { code: '16-5106', name: 'Sedona Sage', hex: '#7A848B' },
        { code: '17-5102', name: 'Monument', hex: '#84898C' },
        { code: '18-4005', name: 'Charcoal Gray', hex: '#6C6868' },
        { code: '19-3906', name: 'Turbulence', hex: '#4E545B' },
        { code: '19-4005', name: 'Caviar', hex: '#292A2D' },
        { code: '19-0303', name: 'Jet Black', hex: '#2D2C2F' },
        { code: '19-4006', name: 'Black Onyx', hex: '#2B272B' },
        { code: '19-4007', name: 'Pirate Black', hex: '#363838' },
        { code: '18-3838', name: 'Ultra Violet', hex: '#5F4B8B' },
        { code: '17-3938', name: 'Veronica', hex: '#6F74B6' },
        { code: '16-3929', name: 'Serenity', hex: '#91A8D0' },
        { code: '15-3919', name: 'Placid Blue', hex: '#8CADD3' },
        { code: '14-4112', name: 'Powder Blue', hex: '#B0C4DE' },
        { code: '13-4304', name: 'Baby Blue', hex: '#A2C8E8' },
        { code: '12-4604', name: 'Clearwater', hex: '#AAD5DB' },
        { code: '14-4514', name: 'Aquamarine', hex: '#9DC3D4' },
        { code: '15-5217', name: 'Blue Turquoise', hex: '#53B0AE' },
        { code: '16-5421', name: 'Lapis Blue', hex: '#0067A5' },
        { code: '18-4043', name: 'French Blue', hex: '#0072B5' },
        { code: '19-4057', name: 'True Blue', hex: '#1E4D8C' },
        { code: '19-3953', name: 'Sodalite Blue', hex: '#253668' },
        { code: '19-4024', name: 'Peacoat', hex: '#2B2E43' },
        { code: '19-4025', name: 'Navy Blazer', hex: '#282D3C' },
        { code: '19-4056', name: 'Dark Sapphire', hex: '#262B37' },
        { code: '18-3838', name: 'Ultra Violet', hex: '#5F4B8B' },
        { code: '17-3834', name: 'Purple Rose', hex: '#6D5E7C' },
        { code: '16-3520', name: 'Orchid Bloom', hex: '#9E7CB8' },
        { code: '15-3716', name: 'Lilac', hex: '#B666D2' },
        { code: '14-3612', name: 'Pastel Lilac', hex: '#C5A3C2' },
        { code: '13-3406', name: 'Orchid Haze', hex: '#D1B3D3' },
        { code: '12-2903', name: 'Orchid Tint', hex: '#DAD4E5' },
        { code: '16-3116', name: 'Radiant Orchid', hex: '#AD5E99' },
        { code: '17-3023', name: 'Spring Crocus', hex: '#BA69A1' },
        { code: '18-3027', name: 'Magenta Purple', hex: '#6C244C' },
        { code: '19-2434', name: 'Purple Potion', hex: '#692D54' },
        { code: '19-2429', name: 'Grapeade', hex: '#5A2E4E' },
        { code: '19-2524', name: 'Amethyst', hex: '#6D4773' },
        { code: '18-3011', name: 'Dusty Lavender', hex: '#8B7E8E' },
        { code: '17-3619', name: 'Corsican Blue', hex: '#646F9B' },
        { code: '16-3920', name: 'Persian Jewel', hex: '#6E81BE' },
        { code: '15-3920', name: 'Wedgwood', hex: '#7E9EC2' },
        { code: '14-4115', name: 'Dusk Blue', hex: '#7DA1BF' },
        { code: '13-4111', name: 'Plume', hex: '#A5B3CC' },
        { code: '12-4301', name: 'Arctic Ice', hex: '#B0B9C1' },
        { code: '11-4202', name: 'Starlight Blue', hex: '#B9C3C8' },
        { code: '14-4512', name: 'Misty Blue', hex: '#A0BACC' },
        { code: '15-4712', name: 'Aqua Sky', hex: '#7FCDCD' },
        { code: '16-5127', name: 'Limpet Shell', hex: '#98DDDE' },
        { code: '14-4811', name: 'Eggshell Blue', hex: '#A4C8D9' },
        { code: '13-4909', name: 'Crystal Blue', hex: '#A1C8DB' },
        { code: '12-5202', name: 'Ice Blue', hex: '#B8D3E4' },
        { code: '14-5413', name: 'Blue Glow', hex: '#B2D4DD' },
        { code: '15-5215', name: 'Beach Glass', hex: '#96DFD8' },
        { code: '16-5421', name: 'Capri Breeze', hex: '#53B0AE' },
        { code: '17-5421', name: 'Biscay Bay', hex: '#097988' },
        { code: '18-4930', name: 'Deep Teal', hex: '#194855' },
        { code: '19-4916', name: 'Atlantic Deep', hex: '#274E55' },
        { code: '19-5220', name: 'Shaded Spruce', hex: '#00585E' },
        { code: '18-5611', name: 'Mallard Green', hex: '#405E5C' },
        { code: '17-6212', name: 'Ultramarine Green', hex: '#006B54' },
        { code: '16-6340', name: 'Vibrant Green', hex: '#00A550' },
        { code: '15-6340', name: 'Classic Green', hex: '#39A845' },
        { code: '14-6340', name: 'Mint', hex: '#3EB489' },
        { code: '13-6000', name: 'Neo Mint', hex: '#A3E8D6' },
        { code: '12-6208', name: 'Pastel Green', hex: '#B4D3B2' },
        { code: '14-6319', name: 'Misty Jade', hex: '#A8C8B0' },
        { code: '15-6316', name: 'Celadon', hex: '#B8CCBA' },
        { code: '16-6318', name: 'Basil', hex: '#8F9E76' },
        { code: '17-6219', name: 'Sage', hex: '#728C69' },
        { code: '18-0119', name: 'Chive', hex: '#4A5335' },
        { code: '19-0323', name: 'Forest Biome', hex: '#394830' },
        { code: '19-6110', name: 'Jungle Green', hex: '#3D4D3A' },
        { code: '18-0116', name: 'Olive Branch', hex: '#5E5B3C' },
        { code: '17-0535', name: 'Martini Olive', hex: '#716A4D' },
        { code: '16-0632', name: 'Kelp', hex: '#8E8055' },
        { code: '15-0636', name: 'Antique Moss', hex: '#B9A66B' },
        { code: '14-0636', name: 'Endive', hex: '#D2C694' },
        { code: '13-0632', name: 'Sunny Lime', hex: '#DFD87E' },
        { code: '12-0740', name: 'Lemon Drop', hex: '#F6E27A' },
        { code: '13-0755', name: 'Primrose Yellow', hex: '#F6D155' },
        { code: '14-0756', name: 'Meadowlark', hex: '#E8D54A' },
        { code: '15-0953', name: 'Ceylon Yellow', hex: '#D4AE40' },
        { code: '16-0953', name: 'Tinsel', hex: '#C39F4E' },
        { code: '17-1048', name: 'Icicle', hex: '#A89F91' },
        { code: '18-1033', name: 'Bistre', hex: '#98754A' },
        { code: '19-1118', name: 'Coffee Liqueur', hex: '#4A3B32' },
        { code: '19-0912', name: 'Demitasse', hex: '#3C2D2A' },
        { code: '18-1015', name: 'Cub', hex: '#6E5C4B' },
        { code: '17-1113', name: 'Tobacco Brown', hex: '#8B634B' },
        { code: '16-1334', name: 'Camel', hex: '#C19A6B' },
        { code: '15-1220', name: 'Warm Sand', hex: '#C5AE91' },
        { code: '14-1118', name: 'Peyote', hex: '#C5BBA9' },
        { code: '13-1014', name: 'Cream Gold', hex: '#DEC395' },
        { code: '12-0716', name: 'Mellow Yellow', hex: '#F0E3B0' },
        { code: '11-0616', name: 'Vanilla Ice', hex: '#F3E5AB' },
        { code: '12-0825', name: 'Popcorn', hex: '#EFD19C' },
        { code: '13-0831', name: 'Impala', hex: '#E2B865' },
        { code: '14-1036', name: 'Amber Yellow', hex: '#D6AF66' },
        { code: '15-1147', name: 'Honey', hex: '#D0982A' },
        { code: '16-1142', name: 'Nugget Gold', hex: '#C89720' },
        { code: '17-1045', name: 'Buckthorn Brown', hex: '#A67B2D' },
        { code: '18-0937', name: 'Bone Brown', hex: '#7B5C2D' },
        { code: '19-1118', name: 'Coffee Liqueur', hex: '#4A3B32' },
        { code: '18-1248', name: 'Cinnamon Stick', hex: '#9C4724' },
        { code: '17-1341', name: 'Adobe', hex: '#A3623B' },
        { code: '16-1432', name: 'Coral Gold', hex: '#D27D56' },
        { code: '15-1433', name: 'Shell Coral', hex: '#EA9575' },
        { code: '14-1521', name: 'Blossom', hex: '#F6C4C4' },
        { code: '13-1520', name: 'Rose Quartz', hex: '#F7CAC9' },
        { code: '12-1706', name: 'Pink Dogwood', hex: '#F7D1D1' },
        { code: '13-2808', name: 'Sweet Lilac', hex: '#E8B5CE' },
        { code: '14-2710', name: 'Orchid Pink', hex: '#D8A1C4' },
        { code: '15-2215', name: 'Aurora Pink', hex: '#E881A6' },
        { code: '16-2120', name: 'Hot Pink', hex: '#E55982' },
        { code: '17-1928', name: 'Rapture Rose', hex: '#C34C5C' },
        { code: '18-1755', name: 'Viva Magenta', hex: '#BB2649' },
        { code: '19-1763', name: 'Tango Red', hex: '#9B2335' },
        { code: '19-1762', name: 'Samba', hex: '#A2242F' },
        { code: '19-1664', name: 'True Red', hex: '#BF1932' },
        { code: '18-1662', name: 'Flame Scarlet', hex: '#CD212A' },
        { code: '17-1664', name: 'Cherry Tomato', hex: '#EB3C27' },
        { code: '16-1546', name: 'Living Coral', hex: '#FF6F61' },
        { code: '15-1540', name: 'Coral Pink', hex: '#E8A798' },
        { code: '14-1521', name: 'Peach Pink', hex: '#F6C4C4' },
        { code: '13-1520', name: 'Rose Quartz', hex: '#F7CAC9' },
        { code: '14-1316', name: 'Peach Nougat', hex: '#E6AF91' },
        { code: '15-1231', name: 'Bisque', hex: '#EDC5A3' },
        { code: '16-1328', name: 'Sandstone', hex: '#D4B996' },
        { code: '17-1230', name: 'Mocha Mousse', hex: '#A47864' },
        { code: '18-1239', name: 'Toffee', hex: '#755139' },
        { code: '19-1223', name: 'Cognac', hex: '#8B4513' },
        { code: '19-1116', name: 'Carafe', hex: '#3B2B2A' },
        { code: '18-1016', name: 'Brindle', hex: '#665951' },
        { code: '17-1410', name: 'Pine Bark', hex: '#7A6657' },
        { code: '16-1126', name: 'Nomad', hex: '#A19986' },
        { code: '15-1214', name: 'Peyote', hex: '#C5BBA9' },
        { code: '14-1118', name: 'Silver Mink', hex: '#9E8E7E' },
        { code: '13-0905', name: 'Sandshell', hex: '#D8CFC4' },
        { code: '12-0000', name: 'Gardenia', hex: '#F1E8DF' },
        { code: '11-0601', name: 'Bright White', hex: '#FFFFFF' },
    ];

    // ── State ───────────────────────────────────────────────
    let rows = [];              // committed Fabric + Custom Material rows
    let ribRows = [];           // committed Rib rows (separate section from Fabric)
    let draft = null;           // in-progress Custom Material row (not yet submitted)
    let draftOpen = false;

    // Custom material is only offered on orders of 500+ pieces (see the
    // Terms & Conditions, clause 14). techpeck.js pushes the intake form's
    // quantity in through setOrderQuantity().
    const CUSTOM_MATERIAL_MIN_QTY = 500;
    let orderQuantity = 0;

    function customMaterialAllowed() {
        return orderQuantity >= CUSTOM_MATERIAL_MIN_QTY;
    }

    function syncCustomMaterialButton() {
        const btn = document.getElementById('tp-custom-material-btn');
        const note = document.getElementById('tp-custom-material-note');
        const allowed = customMaterialAllowed();
        if (btn) {
            btn.disabled = !allowed;
            btn.setAttribute('aria-disabled', allowed ? 'false' : 'true');
            btn.title = allowed ? '' : 'Custom material is available on orders of ' + CUSTOM_MATERIAL_MIN_QTY + '+ pieces';
        }
        if (note) note.style.display = allowed ? 'none' : 'block';
    }

    /** Called by techpeck.js with the quantity from the intake form. */
    function setOrderQuantity(quantity) {
        const qty = parseInt(quantity, 10);
        orderQuantity = isNaN(qty) || qty < 0 ? 0 : qty;
        if (!customMaterialAllowed() && draftOpen) {
            draftOpen = false;
            draft = null;
            if (openPaletteId === 'draft') openPaletteId = null;
            render();
        }
        syncCustomMaterialButton();
    }
    let openPaletteId = null;   // id of the row whose color palette is open
    let rowIdCounter = 1;
    let ribRowIdCounter = 1;
    let currentProductType = null; // set via TPStep1.setProductType()

    // Per-field validation messages, keyed { rowId: { field: message } }.
    // Populated by validateStep() and painted under the offending control by
    // rowHtml(). validationAttempted stays true once the user has tried to
    // move on, so render() keeps re-checking and a field clears its own error
    // the moment it is filled in.
    let fieldErrors = {};
    let validationAttempted = false;

    // Tank top has no Rib (cuffs/collar) — used to hide the whole
    // Rib section in render() and to keep ribRows out of the saved
    // payload for that product.
    function ribApplies() {
        return currentProductType !== 'Tank top';
    }

    function newRow(kind) {
        let id;
        if (kind === 'draft-custom') id = 'draft';
        else if (kind === 'rib') id = 'rib_' + (ribRowIdCounter++);
        else id = 'row_' + (rowIdCounter++);

        return {
            id,
            kind: kind === 'draft-custom' ? 'custom' : kind, // 'fabric' | 'custom' | 'rib'
            name: '',          // fabric/rib type (select) OR custom material name (text)
            composition: '',   // e.g. "100% Cotton"
            gsm: '',           // fabric weight
            placement: '',
            color: null,       // { type:'predefined', code, name, hex } | { type:'custom', code }
        };
    }

    function getRowRef(id) {
        if (draft && draft.id === id) return draft;
        return rows.find(r => r.id === id) || ribRows.find(r => r.id === id) || null;
    }

    // ── Public: lifecycle ──────────────────────────────────

    function init() {
        rows = [newRow('fabric')];
        ribRows = [newRow('rib')];
        draft = null;
        draftOpen = false;
        openPaletteId = null;
        fieldErrors = {};
        validationAttempted = false;
        render();
    }

    /** Call whenever a fresh tech pack is opened so Step 1 starts clean.
     *  Optionally pass the product_type to also refresh which
     *  Fabric/Composition/Placement options are shown. */
    function reset(productType) {
        if (typeof productType !== 'undefined') {
            currentProductType = productType || null;
        }
        init();
    }

    /**
     * Called by techpeck.js right after the intake form is submitted
     * (with data.product_type), so Step 1 only shows Fabric /
     * Composition / Placement options relevant to that product.
     * This clears any rows already filled in, since their values may
     * no longer be valid for the newly selected product.
     */
    function setProductType(productType) {
        reset(productType);
    }

    /** Data handed to saveTechPack() in techpeck.blade.php */
    function getPayload() {
        // Tank top has no Rib section, so its (unused/default) ribRows
        // are excluded from the saved payload.
        const combined = ribApplies() ? [...rows, ...ribRows] : [...rows];
        return combined.map(r => ({
            kind: r.kind,               // 'fabric' | 'custom' | 'rib'
            name: r.name,
            composition: r.composition,
            gsm: r.gsm,
            placement: r.placement,
            color: r.color,             // null, or { type, code, name?, hex? }
        }));
    }

    /**
     * Restores Step 1 from data that was previously saved by
     * getPayload() above — used when someone re-opens an unfinished
     * tech pack (Edit / Continue), where techpack-persistence.js hands
     * each step's stored data back via `mod.loadData(data)`.
     *
     * Expects the same shape getPayload() produces: an array of
     * { kind, name, composition, gsm, placement, color } objects,
     * where `kind` is 'fabric' | 'custom' | 'rib' and `color` is null
     * or { type, code, name?, hex? }.
     *
     * Deliberately forgiving — null / undefined / [] / a JSON string /
     * rows with missing or partial fields are all tolerated and it
     * never throws, so one bad payload can't stop the other steps from
     * loading. Safe to call before init() has run (state is stored and
     * render() simply no-ops until the markup is mounted) and safe to
     * call more than once: state is replaced, never appended to.
     */
    function loadData(payload) {
        // Re-opening a saved draft starts clean: nothing should be red until
        // the user actually tries to move on again.
        fieldErrors = {};
        validationAttempted = false;

        try {
            // ── 1. Work out what we were actually handed ──────────
            let list = payload;

            if (typeof list === 'string') {
                const trimmed = list.trim();
                if (!trimmed) return;
                try { list = JSON.parse(trimmed); } catch (parseError) { return; }
            }

            // Tolerate the array arriving wrapped in an object
            // (e.g. { data: [...] }) or as a single bare row object.
            if (list && !Array.isArray(list) && typeof list === 'object') {
                const nested = [list.data, list.rows, list.fabrics, list.items, list.payload]
                    .find(v => Array.isArray(v));
                if (nested) {
                    list = nested;
                } else if ('kind' in list || 'name' in list || 'placement' in list) {
                    list = [list];
                }
            }

            if (!Array.isArray(list) || !list.length) return; // nothing to restore

            // ── 2. Rebuild rows from the saved values ─────────────
            // Everything is coerced to a string because the render
            // helpers compare against string option values (e.g.
            // gsm '240') and drop values straight into markup.
            const toText = (v) => (v === null || v === undefined) ? '' : String(v);

            const loadedRows = [];      // fabric + custom
            const loadedRibRows = [];   // rib
            let rowSeq = 0;
            let ribSeq = 0;

            list.forEach((saved) => {
                if (!saved || typeof saved !== 'object' || Array.isArray(saved)) return;

                const kind = (saved.kind === 'rib' || saved.kind === 'custom') ? saved.kind : 'fabric';
                const isRib = kind === 'rib';

                // Colors: keep a predefined swatch only when we have a
                // hex to paint with (looking the code up in TCX_COLORS
                // if hex/name weren't stored), otherwise fall back to
                // the custom-code chip so colorButtonHtml() is happy.
                let color = null;
                const savedColor = saved.color;
                if (savedColor && typeof savedColor === 'object' && !Array.isArray(savedColor)) {
                    const code = toText(savedColor.code);
                    const swatch = code ? TCX_COLORS.find(c => c.code === code) : null;
                    const looksPredefined = savedColor.type === 'predefined'
                        || (savedColor.type !== 'custom' && (savedColor.hex || swatch));
                    const hex = savedColor.hex ? toText(savedColor.hex) : ((swatch && swatch.hex) || '');

                    if (looksPredefined && hex) {
                        color = {
                            type: 'predefined',
                            code,
                            name: savedColor.name ? toText(savedColor.name) : ((swatch && swatch.name) || ''),
                            hex,
                        };
                    } else if (code) {
                        color = { type: 'custom', code };
                    }
                }

                const row = {
                    id: isRib ? 'rib_' + (++ribSeq) : 'row_' + (++rowSeq),
                    kind,
                    name: toText(saved.name),
                    composition: toText(saved.composition),
                    gsm: toText(saved.gsm),
                    placement: toText(saved.placement),
                    color,
                };

                (isRib ? loadedRibRows : loadedRows).push(row);
            });

            // Payload held nothing usable — leave the current state as is.
            if (!loadedRows.length && !loadedRibRows.length) return;

            // ── 3. Commit + repaint ──────────────────────────────
            // Plain assignment (never push) is what keeps repeat calls
            // idempotent; the id counters are re-based past the
            // restored ids so later Add Row clicks can't collide.
            rowIdCounter = rowSeq + 1;
            ribRowIdCounter = ribSeq + 1;

            // Keep one blank Fabric / Rib row if the payload had none,
            // matching init() so neither section is left empty
            // (Tank top payloads carry no rib rows by design).
            rows = loadedRows.length ? loadedRows : [newRow('fabric')];
            ribRows = loadedRibRows.length ? loadedRibRows : [newRow('rib')];
            draft = null;
            draftOpen = false;
            openPaletteId = null;

            render();
        } catch (err) {
            // Never let a malformed payload break the caller — it is
            // restoring the other steps in the same loop.
            if (window.console && window.console.warn) {
                window.console.warn('TPStep1.loadData: ignoring unusable payload', err);
            }
        }
    }

    // ── Public: row management ─────────────────────────────

    function addFabricRow() {
        rows.push(newRow('fabric'));
        render();
    }

    function addRibRow() {
        ribRows.push(newRow('rib'));
        render();
    }

    // Works for Fabric/Custom rows and Rib rows — figures out which
    // array the id belongs to and removes it from there.
    function removeRow(id) {
        const isRib = ribRows.some(r => r.id === id);
        if (isRib) {
            ribRows = ribRows.filter(r => r.id !== id);
        } else {
            rows = rows.filter(r => r.id !== id);
        }
        if (openPaletteId === id) openPaletteId = null;
        render();
    }

    // ── Public: field updates ──────────────────────────────
    // Text inputs update state WITHOUT a full re-render, so the user
    // never loses focus/cursor position while typing.

    /**
     * Drops the red state from one control without repainting the row.
     * A full render() here would steal focus from a half-typed text input.
     */
    function clearFieldErrorDom(id, field) {
        const wrap = document.querySelector(
            '.tp-field[data-row-id="' + id + '"][data-field="' + field + '"]'
        );
        if (!wrap) return;
        wrap.classList.remove('tp-field-invalid');
        const msg = wrap.querySelector('.tp-field-error');
        if (msg) {
            msg.textContent = '';
            msg.style.display = 'none';
        }
    }

    function updateField(id, field, value) {
        const row = getRowRef(id);
        if (!row) return;
        row[field] = value;

        // If this field was flagged and now has a value, un-flag it straight
        // away rather than making the user press Next again to find out.
        if (errFor(id, field) && !collectRowErrors(row)[field]) {
            delete fieldErrors[id][field];
            clearFieldErrorDom(id, field);
        }

        // Rib's Fabric + GSM mirror the main Fabric row, so when either
        // of those change up there, re-render to refresh Rib's synced
        // (disabled) display. Other field changes stay render-free so
        // text inputs don't lose focus while typing.
        if (row.kind === 'fabric' && (field === 'name' || field === 'gsm')) {
            render();
        }
    }

    // Placement changes need a re-render, since every other row's
    // placement <select> must refresh its disabled options.
    function updatePlacement(id, value) {
        const row = getRowRef(id);
        if (!row) return;
        row.placement = value;
        render();
    }

    // ── Public: color palette ──────────────────────────────

    function togglePalette(id) {
        openPaletteId = (openPaletteId === id) ? null : id;
        render();
    }

    function selectPredefinedColor(id, code) {
        const row = getRowRef(id);
        const swatch = TCX_COLORS.find(c => c.code === code);
        if (!row || !swatch) return;
        row.color = { type: 'predefined', code: swatch.code, name: swatch.name, hex: swatch.hex };
        openPaletteId = null;
        render();
    }

    function useCustomTcx(id) {
        const row = getRowRef(id);
        const input = document.getElementById('tp-fab-tcx-' + id);
        if (!row || !input) return;
        const value = input.value.trim();
        if (!value) { input.focus(); return; }
        row.color = { type: 'custom', code: value };
        openPaletteId = null;
        render();
    }

    function clearColor(id, event) {
        if (event) event.stopPropagation();
        const row = getRowRef(id);
        if (!row) return;
        row.color = null;
        render();
    }

    // ── Public: Custom Material draft flow ─────────────────

    function toggleCustomMaterialDraft() {
        if (!draftOpen && !customMaterialAllowed()) {
            syncCustomMaterialButton();
            return;
        }
        draftOpen = !draftOpen;
        draft = draftOpen ? newRow('custom') : null;
        if (openPaletteId === 'draft') openPaletteId = null;
        render();
        if (draftOpen) {
            const nameInput = document.getElementById('tp-fab-name-draft');
            if (nameInput) nameInput.focus();
        }
    }

    function cancelCustomMaterialDraft() {
        draftOpen = false;
        draft = null;
        if (openPaletteId === 'draft') openPaletteId = null;
        render();
    }

    function submitCustomMaterialDraft() {
        const errorEl = document.getElementById('tp-custom-material-error');
        if (!draft || !draft.name.trim() || !draft.placement) {
            if (errorEl) errorEl.style.display = 'block';
            return;
        }
        if (errorEl) errorEl.style.display = 'none';

        rows.push(draft);
        draft = null;
        draftOpen = false;
        render();
    }

    // ── Public: validation ──────────────────────────────────
    //
    // Body/Main is the one placement every product needs before the
    // user can move on to later steps — everything else (collar,
    // cuffs, sleeves, etc.) is optional coverage. The label itself
    // differs slightly per product config ('Body/Main', 'Body / Main',
    // 'Body / Main Fabric'), so this normalizes rather than doing an
    // exact string match, and it will keep working automatically if a
    // future PRODUCT_FIELD_CONFIG entry phrases it slightly differently.

    /**
     * Which fields a row has to have before the tech pack can move on.
     *
     * Rib carries its own Composition and Color, but its Fabric and GSM are
     * mirrored from the main Fabric row and rendered disabled, so they are
     * not asked for again here - they are satisfied as soon as the main row
     * is filled in.
     */
    function collectRowErrors(row) {
        const errors = {};
        if (!row) return errors;

        const isCustom = row.kind === 'custom';
        const isRib = row.kind === 'rib';
        const blank = v => !v || !String(v).trim();

        if (!isRib && blank(row.name)) {
            errors.name = isCustom ? 'Enter a material name.' : 'Select a fabric.';
        }
        if (blank(row.composition)) {
            // Rib's composition field is labelled "Size" in the UI (1x1 / 2x2),
            // so its message has to match what the user actually sees.
            errors.composition = isCustom ? 'Enter the composition.'
                : isRib ? 'Select a size.'
                : 'Select a composition.';
        }
        if (blank(row.gsm) && !isRib) {
            errors.gsm = isCustom ? 'Enter the GSM.' : 'Select a GSM.';
        }
        if (!isRib && blank(row.placement)) {
            errors.placement = 'Select a placement.';
        }
        if (!row.color) {
            errors.color = 'Select a color.';
        }
        return errors;
    }

    /** Rebuilds fieldErrors across every visible row. Returns how many it found. */
    function computeFieldErrors() {
        fieldErrors = {};
        let count = 0;

        const all = rows.concat(ribApplies() ? ribRows : []);

        all.forEach(row => {
            const errors = collectRowErrors(row);
            const keys = Object.keys(errors);
            if (keys.length) {
                fieldErrors[row.id] = errors;
                count += keys.length;
            }
        });

        return count;
    }

    function isBodyMainPlacement(placement) {
        if (!placement) return false;
        const normalized = String(placement).toLowerCase().replace(/[\s/]+/g, '');
        return normalized.indexOf('body') !== -1 && normalized.indexOf('main') !== -1;
    }

    function findBodyMainRow() {
        return rows.find(r => isBodyMainPlacement(r.placement)) || null;
    }

    /**
     * Called by techpeck.js before it lets the user leave Step 1 going
     * forward (Next button, or clicking a later tab directly).
     * Returns { valid: true } or { valid: false, message }.
     * Never throws, so a bad call site can't accidentally block
     * navigation forever.
     */
    function validateStep() {
        try {
            // Mark the individual fields FIRST, so every failure path below
            // paints red outlines. The banner says how many are missing; the
            // per-field messages say which, which the banner alone never did.
            validationAttempted = true;
            const missing = computeFieldErrors();
            render();

            const bodyMainRow = findBodyMainRow();

            if (!bodyMainRow) {
                return {
                    valid: false,
                    message: 'Please add a fabric row for the Body/Main placement before continuing.',
                };
            }
            if (!bodyMainRow.name || !String(bodyMainRow.name).trim()) {
                return {
                    valid: false,
                    message: 'Please select a fabric for the Body/Main row before continuing.',
                };
            }

            if (missing > 0) {
                return {
                    valid: false,
                    message: missing === 1
                        ? 'One required field is still empty — it is highlighted in red below.'
                        : missing + ' required fields are still empty — they are highlighted in red below.',
                };
            }

            // Custom material rows added earlier stay only while the order
            // is 500+ pieces (e.g. the quantity was edited down afterwards).
            if (!customMaterialAllowed() && rows.some((r) => r.kind === 'custom')) {
                return {
                    valid: false,
                    message: 'Custom material is only available on orders of ' + CUSTOM_MATERIAL_MIN_QTY
                        + '+ pieces. Remove the custom material row or increase the order quantity.',
                };
            }

            validationAttempted = false;
            clearStepError();
            return { valid: true };
        } catch (err) {
            // Fail open rather than trap the user on the step forever if
            // something unexpected happens here.
            if (window.console && window.console.warn) {
                window.console.warn('TPStep1.validateStep: validation error, allowing navigation', err);
            }
            return { valid: true };
        }
    }

    function showStepError(message) {
        const el = document.getElementById('tp-step1-error');
        if (!el) return;
        el.textContent = message;
        el.style.display = 'block';
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function clearStepError() {
        const el = document.getElementById('tp-step1-error');
        if (!el) return;
        el.style.display = 'none';
    }

    // ── Rendering ───────────────────────────────────────────

    function isPlacementTakenElsewhere(placement, currentId) {
        if (!placement) return false;
        return rows.some(r => r.id !== currentId && r.placement === placement)
            || (draft && draft.id !== currentId && draft.placement === placement);
    }

    function placementOptionsHtml(row) {
        const config = getActiveFieldConfig();
        let html = '<option value="">Select placement…</option>';
        config.placements.forEach(p => {
            const taken = isPlacementTakenElsewhere(p, row.id);
            const selected = row.placement === p ? 'selected' : '';
            const disabled = (taken && row.placement !== p) ? 'disabled' : '';
            html += `<option value="${p}" ${selected} ${disabled}>${p}${taken && row.placement !== p ? ' (in use)' : ''}</option>`;
        });
        return html;
    }

    function fabricTypeOptionsHtml(row) {
        const config = getActiveFieldConfig();
        let html = '<option value="">Select fabric…</option>';
        config.fabrics.forEach(f => {
            const selected = row.name === f ? 'selected' : '';
            html += `<option value="${f}" ${selected}>${f}</option>`;
        });
        return html;
    }

    function compositionOptionsHtml(row) {
        const config = getActiveFieldConfig();
        let html = '<option value="">Select composition…</option>';
        config.compositions.forEach(c => {
            const selected = row.composition === c ? 'selected' : '';
            html += `<option value="${c}" ${selected}>${c}</option>`;
        });
        return html;
    }

    function gsmOptionsHtml(row) {
        let html = '<option value="">Select GSM…</option>';
        GSM_OPTIONS.forEach(g => {
            const selected = row.gsm === g.value ? 'selected' : '';
            html += `<option value="${g.value}" ${selected}>${g.label}</option>`;
        });
        return html;
    }

    // Rib-only Composition select.
    function ribCompositionOptionsHtml(row) {
        let html = '<option value="">Select size…</option>';
        RIB_COMPOSITIONS.forEach(c => {
            const selected = row.composition === c ? 'selected' : '';
            html += `<option value="${c}" ${selected}>${c}</option>`;
        });
        return html;
    }

    function colorButtonHtml(row) {
        if (!row.color) {
            return `
                <button type="button" class="tp-color-trigger" onclick="TPStep1.togglePalette('${row.id}')">
                    <span class="tp-color-trigger-dot tp-color-trigger-dot--empty"></span>
                    Select Color
                </button>`;
        }

        const isPredefined = row.color.type === 'predefined';
        const swatchStyle = isPredefined ? `background:${row.color.hex};` : 'border:1.5px dashed var(--text-light);';
        const label = isPredefined
            ? `TCX ${row.color.code} — ${row.color.name}`
            : `TCX ${row.color.code.replace(/^TCX\s*/i, '')}`;

        return `
            <button type="button" class="tp-color-trigger tp-color-trigger--filled" onclick="TPStep1.togglePalette('${row.id}')">
                <span class="tp-color-trigger-dot" style="${swatchStyle}"></span>
                <span class="tp-color-trigger-label">${label}</span>
                <span class="tp-color-trigger-clear" onclick="TPStep1.clearColor('${row.id}', event)" title="Clear color">✕</span>
            </button>`;
    }

    function palettePanelHtml(row) {
        if (openPaletteId !== row.id) return '';

        const swatches = TCX_COLORS.map(c => {
            const isWhite = c.hex.toUpperCase() === '#FFFFFF';
            const selected = row.color && row.color.type === 'predefined' && row.color.code === c.code;
            return `
                <button type="button"
                    class="tp-tcx-swatch ${selected ? 'selected' : ''}"
                    style="background:${c.hex};${isWhite ? 'border-color:var(--border);' : ''}"
                    title="TCX ${c.code} — ${c.name}"
                    onclick="TPStep1.selectPredefinedColor('${row.id}', '${c.code}')">
                </button>`;
        }).join('');

        return `
            <div class="tp-color-palette">
                <div class="tp-color-palette-head">
                    <h5>Choose a Pantone TCX Color</h5>
                    <button type="button" class="tp-palette-close" onclick="TPStep1.togglePalette('${row.id}')">✕</button>
                </div>

                <div class="tp-color-palette-section">
                    <p class="tp-palette-label">Predefined TCX Palette</p>
                    <div class="tp-tcx-swatch-grid">${swatches}</div>
                </div>

                <div class="tp-color-palette-section tp-color-palette-custom">
                    <p class="tp-palette-label">Or enter a custom TCX code</p>
                    <div class="tp-inline-input-row">
                        <input type="text" id="tp-fab-tcx-${row.id}" class="form-input" placeholder="e.g. 19-4052"
                            onkeydown="if(event.key==='Enter'){event.preventDefault();TPStep1.useCustomTcx('${row.id}');}">
                        <button type="button" class="btn-outline tp-add-btn" onclick="TPStep1.useCustomTcx('${row.id}')">Use This Code</button>
                    </div>
                </div>
            </div>`;
    }

    // Red asterisk, matching the one Fabric/Placement already used.
    const REQ = ' <span style="color:#ef4444;">*</span>';

    /** The message queued for a given row/field, or '' if that field is fine. */
    function errFor(rowId, field) {
        return (fieldErrors[rowId] && fieldErrors[rowId][field]) || '';
    }

    /**
     * Wraps one control with its label, a red-outline state and the message
     * underneath. data-row-id/data-field let updateField() clear a single
     * field without repainting the row, which would steal focus from a
     * half-typed text input.
     */
    function fieldHtml(row, field, labelHtml, controlHtml) {
        const message = errFor(row.id, field);
        return `
            <div class="tp-field${message ? ' tp-field-invalid' : ''}"
                 data-row-id="${row.id}" data-field="${field}">
                <label class="form-label">${labelHtml}</label>
                ${controlHtml}
                <p class="tp-field-error"${message ? '' : ' style="display:none;"'}>${message}</p>
            </div>`;
    }

    function rowHtml(row, deletable) {
        const isCustom = row.kind === 'custom';
        const isRib = row.kind === 'rib';

        const nameFieldHtml = isCustom
            ? fieldHtml(row, 'name', 'Custom Material' + REQ,
                `<input type="text" id="tp-fab-name-${row.id}" class="form-input" value="${row.name}"
                       placeholder="e.g. Recycled Poly Mesh"
                       oninput="TPStep1.updateField('${row.id}','name',this.value)">`)
            : isRib
                // Mirrored from the main Fabric row and disabled, so no asterisk.
                ? `<div class="tp-field">
                       <label class="form-label">Rib Fabric <span style="font-size:9px;color:var(--text-light);">(same as main fabric)</span></label>
                       <select class="form-input" disabled>
                           <option selected>${row.name || 'Select fabric above…'}</option>
                       </select>
                   </div>`
                : fieldHtml(row, 'name', 'Fabric' + REQ,
                    `<select class="form-input" onchange="TPStep1.updateField('${row.id}','name',this.value)">
                           ${fabricTypeOptionsHtml(row)}
                       </select>`);

        // Custom Material rows let the user type their own composition
        // and GSM info directly instead of picking from the standard
        // Fabric-row select lists (those lists don't necessarily apply
        // to a one-off custom material). Rib rows use their own short
        // ratio list (1x1 / 2x2) instead of the full composition list.
        const compositionFieldHtml = isCustom
            ? `<input type="text" class="form-input" value="${row.composition}"
                   placeholder="e.g. 80% Recycled Poly / 20% Elastane"
                   oninput="TPStep1.updateField('${row.id}','composition',this.value)">`
            : isRib
                ? `<select class="form-input" onchange="TPStep1.updateField('${row.id}','composition',this.value)">
                       ${ribCompositionOptionsHtml(row)}
                   </select>`
                : `<select class="form-input" onchange="TPStep1.updateField('${row.id}','composition',this.value)">
                       ${compositionOptionsHtml(row)}
                   </select>`;

        // Rib's GSM mirrors whatever GSM was picked on the main Fabric
        // row above, so it renders as a disabled/synced select rather
        // than an independent choice.
        const gsmFieldHtml = isCustom
            ? `<input type="text" class="form-input" value="${row.gsm}"
                   placeholder="e.g. 240"
                   oninput="TPStep1.updateField('${row.id}','gsm',this.value)">`
            : isRib
                ? `<select class="form-input" disabled>
                       <option selected>${(GSM_OPTIONS.find(g => g.value === row.gsm) || {}).label || 'Select GSM above…'}</option>
                   </select>`
                : `<select class="form-input" onchange="TPStep1.updateField('${row.id}','gsm',this.value)">
                       ${gsmOptionsHtml(row)}
                   </select>`;

        return `
            <div class="tp-fabric-row" data-row-id="${row.id}">
                <div class="tp-fabric-row-grid">
                    ${nameFieldHtml}

                    ${fieldHtml(row, 'composition', (isRib ? 'Size' : 'Composition') + REQ, compositionFieldHtml)}

                    ${isRib
                        // Mirrored from the main Fabric row and disabled.
                        ? `<div class="tp-field">
                               <label class="form-label">GSM <span style="font-size:9px;color:var(--text-light);">(same as main fabric)</span></label>
                               ${gsmFieldHtml}
                           </div>`
                        : fieldHtml(row, 'gsm', 'GSM' + REQ, gsmFieldHtml)}

                    ${!isRib
                        ? fieldHtml(row, 'placement', 'Placement' + REQ,
                            `<select class="form-input" onchange="TPStep1.updatePlacement('${row.id}', this.value)">
                            ${placementOptionsHtml(row)}
                        </select>`)
                        : ''}

                    ${fieldHtml(row, 'color', 'Color' + REQ, colorButtonHtml(row))}

                    <div class="tp-fabric-row-actions">
                        ${deletable ? `
                            <button type="button" class="tp-row-delete" onclick="TPStep1.removeRow('${row.id}')" title="Remove this row">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                            </button>` : ''}
                    </div>
                </div>

                ${palettePanelHtml(row)}
            </div>`;
    }

    function draftHtml() {
        if (!draftOpen || !draft) return '';

        return `
            <div class="tp-custom-material-box">
                <div class="tp-panel-head" style="margin-bottom:16px;">
                    <h3 style="font-size:15px;">Custom Material</h3>
                    <p>Add a material outside the standard fabric list. Once submitted it joins the list above like any other fabric.</p>
                </div>

                ${rowHtml(draft, false).replace('<div class="tp-fabric-row"', '<div class="tp-fabric-row tp-fabric-row--draft"')}

                <p class="tp-form-error" id="tp-custom-material-error" style="display:none;">
                    Please name the material and choose a placement before submitting.
                </p>

                <div class="tp-footer-actions" style="margin-top:16px;">
                    <button type="button" class="btn-outline" onclick="TPStep1.cancelCustomMaterialDraft()">Cancel</button>
                    <button type="button" class="btn-primary" onclick="TPStep1.submitCustomMaterialDraft()">Submit Request</button>
                </div>
            </div>`;
    }

    function render() {
        const rowsContainer = document.getElementById('tp-fabric-rows');
        const draftContainer = document.getElementById('tp-custom-material-draft');
        const ribRowsContainer = document.getElementById('tp-rib-rows');
        const ribSection = document.getElementById('tp-rib-section');
        if (!rowsContainer || !draftContainer) return; // Step 1 markup not mounted yet
        syncCustomMaterialButton();

        // Any edit repaints the row list, which means the previous
        // validation error (if any) may no longer apply — clear it and
        // let the next validateStep() call re-flag it if it's still true.
        clearStepError();

        // Once the user has tried to move on, keep the per-field marks
        // honest on every repaint so a field stops being red as soon as it
        // is filled in, without waiting for another Next.
        if (validationAttempted) {
            computeFieldErrors();
        }

        // Tank top has no Rib (cuffs/collar) — hide the whole section.
        const showRib = ribApplies();
        if (ribSection) {
            ribSection.style.display = showRib ? '' : 'none';
        }

        // Keep Rib's Fabric + GSM mirrored to the main (first) Fabric
        // row, so Rib never drifts out of sync with whatever was
        // picked up there.
        const mainFabricRow = rows.find(r => r.kind === 'fabric');
        if (mainFabricRow) {
            ribRows.forEach(r => {
                r.name = mainFabricRow.name;
                r.gsm = mainFabricRow.gsm;
            });
        }

        const deletable = rows.length > 1;
        rowsContainer.innerHTML = rows.map(r => rowHtml(r, deletable)).join('');

        draftContainer.innerHTML = draftHtml();
        draftContainer.style.display = draftOpen ? 'block' : 'none';

        // Rib rows follow the same rule as Fabric rows: the delete
        // button only appears once there's more than one row. Skip
        // rendering entirely when Rib doesn't apply (e.g. Tank top).
        if (ribRowsContainer && showRib) {
            const ribDeletable = ribRows.length > 1;
            ribRowsContainer.innerHTML = ribRows.map(r => rowHtml(r, ribDeletable)).join('');
        }
    }

    // ── Boot ────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', init);

    return {
        init,
        reset,
        setProductType,
        getPayload,
        loadData,
        addFabricRow,
        addRibRow,
        removeRow,
        updateField,
        updatePlacement,
        togglePalette,
        selectPredefinedColor,
        useCustomTcx,
        clearColor,
        toggleCustomMaterialDraft,
        setOrderQuantity,
        cancelCustomMaterialDraft,
        submitCustomMaterialDraft,
        validateStep,
        showStepError,
        clearStepError,
    };
})();