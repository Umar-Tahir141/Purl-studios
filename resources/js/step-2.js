/**
 * step-2.js — Step 2: Measurement Pattern (Size Chart)
 * Location: C:\Purl-studios\resources\js\step-2.js
 *
 * Exposes window.TPStep2 = { init(), getData() } — called by
 * techpeck.js on every tab switch to this step (init) and on
 * Save (getData). Do not rename these two methods; techpeck.js
 * depends on that exact contract for every step module.
 *
 * Responsibilities:
 *   - Detect the selected product variant (Regular / Oversized /
 *     Raglan / etc.) from the builder header, and load the
 *     matching default size chart + measurement diagram.
 *   - Let the user pick which sizes are shown as table columns.
 *   - Let the user edit every cell.
 *   - Toggle between inches / cm for display, WITHOUT losing
 *     precision — all values are stored internally in inches;
 *     cm is a display+edit conversion layer only.
 *   - Let the user enter an order quantity (piece count) per
 *     selected size, and show a running total.
 */

(function () {
    "use strict";

    /* ═══════════════════════════════════════════════════════
       CONFIGURATION — Default size charts per variant
       All values are inches (matches the source spec sheets).

       NOTE: joggers / sweatpants / shorts / the polo & tank-top
       additions below were supplied in cm — they've been converted
       to inches here (rounded to 2 decimals) so every variant
       shares the same canonical inches storage.

       Each key here MUST match the corresponding `key` used in
       PRODUCT_VARIANTS inside techpeck.js — that's how Step 2 knows
       which chart to load (see detectVariantKey() below).
       ═══════════════════════════════════════════════════════ */

    const SIZES = ["XS", "S", "M", "L", "XL", "XXL"];

    const MEASUREMENT_SETS = {
        boxyfit: {
            label: "Boxy Fit",
            image: "/images/boxyfit-shirt-measurements.png",
            rows: [
    {
        key: "shoulder_width",
        label: "Shoulder Width",
        values: {
            XS: 19.26,
            S: 21.26,
            M: 22.05,
            L: 22.83,
            XL: 23.62,
            XXL: 24.41,
        },
    },
    {
        key: "sleeve_length",
        label: "Sleeve Length",
        values: {
            XS: 7.45,
            S: 9.45,
            M: 9.65,
            L: 9.84,
            XL: 10.04,
            XXL: 10.24,
        },
    },
    {
        key: "chest_width",
        label: "Chest Width",
        values: {
            XS: 20.05,
            S: 22.05,
            M: 22.83,
            L: 23.62,
            XL: 24.41,
            XXL: 25.20,
        },
    },
    {
        key: "body_length",
        label: "Body Length",
        values: {
            XS: 25.56,
            S: 27.56,
            M: 28.35,
            L: 29.13,
            XL: 29.92,
            XXL: 30.71,
        },
    },
    {
        key: "neck_opening",
        label: "Neck Opening",
        values: {
            XS: 4.69,
            S: 6.69,
            M: 6.89,
            L: 7.09,
            XL: 7.28,
            XXL: 7.48,
        },
    },
   
],
        },
        regularfit: {
            label: "Regular Fit",
            image: "/images/regularfit-shirt-measurements.png",
            rows: [
    {
        key: "shoulder_width",
        label: "Shoulder Width",
        values: {
            XS: 15.32,
            S: 17.32,
            M: 18.11,
            L: 18.90,
            XL: 19.69,
            XXL: 20.47,
        },
    },
    {
        key: "sleeve_length",
        label: "Sleeve Length",
        values: {
            XS: 5.87,
            S: 7.87,
            M: 8.27,
            L: 8.66,
            XL: 9.06,
            XXL: 9.45,
        },
    },
    {
        key: "half_chest",
        label: "Half Chest",
        values: {
            XS: 17.69,
            S: 19.69,
            M: 20.47,
            L: 21.26,
            XL: 22.05,
            XXL: 22.83,
        },
    },
    {
        key: "body_length",
        label: "Body Length (HPS to Bottom)",
        values: {
            XS: 25.56,
            S: 27.56,
            M: 28.35,
            L: 29.13,
            XL: 29.92,
            XXL: 30.71,
        },
    },
    {
        key: "neck_opening",
        label: "Neck Opening",
        values: {
            XS: 4.50,
            S: 6.50,
            M: 6.69,
            L: 6.89,
            XL: 7.09,
            XXL: 7.28,
        },
    },
    {
        key: "sleeve_opening",
        label: "Sleeve Opening",
        values: {
            XS: 4.69,
            S: 6.69,
            M: 6.89,
            L: 7.09,
            XL: 7.28,
            XXL: 7.48,
        },
    },
],
        },
        raglonfit: {
            label: "Raglan Fit",
            image: "/images/raglonfit-shirt-measurement.png",
            rows: [
    {
        key: "raglan_seam_length",
        label: "Raglan Seam Length",
        values: {
            XS: 10.99,
            S: 12.99,
            M: 13.39,
            L: 13.78,
            XL: 14.17,
            XXL: 14.57,
        },
    },
    {
        key: "sleeve_length",
        label: "Sleeve Length",
        values: {
            XS: 12.17,
            S: 14.17,
            M: 14.57,
            L: 14.96,
            XL: 15.35,
            XXL: 15.75,
        },
    },
    {
        key: "half_chest",
        label: "Half Chest",
        values: {
            XS: 17.69,
            S: 19.69,
            M: 20.47,
            L: 21.26,
            XL: 22.05,
            XXL: 22.83,
        },
    },
    {
        key: "body_length",
        label: "Body Length (HPS to Bottom)",
        values: {
            XS: 25.56,
            S: 27.56,
            M: 28.35,
            L: 29.13,
            XL: 29.92,
            XXL: 30.71,
        },
    },
    {
        key: "neck_opening",
        label: "Neck Opening",
        values: {
            XS: 4.50,
            S: 6.50,
            M: 6.69,
            L: 6.89,
            XL: 7.09,
            XXL: 7.28,
        },
    },
    {
        key: "sleeve_opening",
        label: "Sleeve Opening",
        values: {
            XS: 4.69,
            S: 6.69,
            M: 6.89,
            L: 7.09,
            XL: 7.28,
            XXL: 7.48,
        },
    },
],
        },
        polofit: {
            label: "Polo Regular",
            image: "/images/polo-shirt-measurements.jpeg",
            rows: [
                {
                    key: "collar_width",
                    label: "Collar Width",
                    values: { XS: 4.69, S: 6.69, M: 6.89, L: 7.09, XL: 7.28, XXL: 0.00 },
                },
                {
                    key: "shoulder_width",
                    label: "Shoulder Width",
                    values: { XS: 19.26, S: 16.93, M: 17.32, L: 17.72, XL: 18.11, XXL: 0.00 },
                },

                {
                    key: "half_chest",
                    label: "Half Chest (Pit to Pit)",
                    values: { XS: 17.72, S: 20.08, M: 20.87, L: 21.65, XL: 22.44, XXL: 23.62 },
                },
                {
                    key: "collar_depth",
                    label: "Collar Depth",
                    values: { XS: 0.76, S: 2.76, M: 2.83, L: 2.91, XL: 2.99, XXL: 0.00 },
                },
                {
                    key: "neck_opening",
                    label: "Neck Opening",
                    values: { XS: 4.69, S: 6.69, M: 6.89, L: 7.09, XL: 7.28, XXL: 7.09 },
                },
                {
                    key: "armhole",
                    label: "Armhole",
                    values: { XS: 7.45, S: 9.45, M: 9.84, L: 10.24, XL: 10.63, XXL: 14.76 },
                },
                {
                    key: "body_length",
                    label: "Body Length (HPS to Bottom)",
                    values: { XS: 25.17, S: 27.17, M: 27.95, L: 28.74, XL: 29.53, XXL: 29.53 },
                },
                {
                    key: "sleeve_length",
                    label: "Sleeve Length",
                    values: { XS: 6.61, S: 8.66, M: 9.06, L: 9.45, XL: 9.84, XXL: 15.75 },
                },
                {
                    key: "sleeve_opening",
                    label: "Sleeve Opening",
                    values: { XS: 4.69, S: 6.69, M: 7.09, L: 7.48, XL: 7.87, XXL: 8.07 },
                },
                {
                    key: "placket_length",
                    label: "Placket Length",
                    values: { XS: 3.91, S: 5.91, M: 6.10, L: 6.30, XL: 6.50, XXL: 6.50 },
                },
                {
                    key: "collar_point_edge",
                    label: "Collar Point / Edge",
                    values: { XS: 0.76, S: 2.76, M: 2.83, L: 2.91, XL: 2.99, XXL: 0.00 },
                },
            ],
        },
        // NEW — converted from the "Men's Oversized Plain Polo Shirt"
        // spec sheet (non-raglan / set-in sleeve). Only S–XL were
        // supplied, so XS/XXL are left at 0.00 until you have those sizes.
        polo_oversized: {
    label: "Polo Oversized",
    image: "/images/polo-oversized-measurement.jpeg",
    rows: [
        { key: "collar_width", label: "Collar Width", values: { XS: 4.50, S: 7.48, M: 7.68, L: 7.87, XL: 8.07, XXL: 10.07 } },
        { key: "shoulder_width", label: "Shoulder Width", values: { XS: 19.26, S: 22.44, M: 23.23, L: 24.02, XL: 24.80, XXL: 26.80 } },
        { key: "half_chest", label: "Half Chest", values: { XS: 25.56, S: 23.62, M: 24.41, L: 25.20, XL: 25.98, XXL: 27.98 } },
        { key: "collar_depth", label: "Collar Depth", values: { XS: 0.76, S: 2.95, M: 3.03, L: 3.11, XL: 3.19, XXL: 5.19 } },
        { key: "neck_opening", label: "Neck Opening", values: { XS: 4.50, S: 7.48, M: 7.68, L: 7.87, XL: 8.07, XXL: 10.07 } },
        { key: "armhole", label: "Armhole", values: { XS: 14.93, S: 16.93, M: 17.32, L: 17.72, XL: 18.11, XXL: 20.11 } },
        { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 26.35, S: 28.35, M: 29.13, L: 29.92, XL: 30.71, XXL: 32.71 } },
        { key: "sleeve_length", label: "Sleeve Length", values: { XS: 7.45, S: 9.45, M: 9.84, L: 10.24, XL: 10.63, XXL: 12.63 } },
        { key: "sleeve_opening", label: "Sleeve Opening", values: { XS: 5.87, S: 7.87, M: 8.07, L: 8.27, XL: 8.46, XXL: 10.46 } },
        { key: "placket_length", label: "Placket Length", values: { XS: 3.51, S: 5.51, M: 5.71, L: 5.91, XL: 6.10, XXL: 8.10 } },
        { key: "collar_point_edge", label: "Collar Point / Edge", values: { XS: 0.95, S: 2.95, M: 3.03, L: 3.11, XL: 3.19, XXL: 5.19 } },
    ],
},
        // NEW — converted from the "Men's Raglan Polo Shirt" spec
        // sheet. Only S–XL were supplied, so XS/XXL are left at 0.00.
        polo_raglan: {
    label: "Polo Raglan",
    image: "/images/polo-raglan-measurements.jpeg",
    rows: [
        { key: "collar_width", label: "Collar Width", values: { XS: 15.50, S: 17.50, M: 18.00, L: 18.50, XL: 19.00, XXL: 21.00 } },
        { key: "raglan_seam_length", label: "Raglan Seam Length", values: { XS: 23.00, S: 25.00, M: 26.00, L: 27.00, XL: 28.00, XXL: 30.00 } },
        { key: "half_chest", label: "Half Chest", values: { XS: 50.00, S: 52.00, M: 54.00, L: 56.00, XL: 58.00, XXL: 60.00 } },
        { key: "collar_depth", label: "Collar Depth", values: { XS: 5.00, S: 7.00, M: 7.20, L: 7.40, XL: 7.60, XXL: 9.60 } },
        { key: "neck_opening", label: "Neck Opening", values: { XS: 15.00, S: 17.50, M: 18.00, L: 18.50, XL: 19.00, XXL: 21.00 } },
        { key: "armhole", label: "Armhole", values: { XS: 22.00, S: 24.50, M: 25.50, L: 26.50, XL: 27.50, XXL: 0.00 } },
        { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 66.00, S: 68.00, M: 70.0, L: 72.0, XL: 74.0, XXL: 76.00 } },
        { key: "raglan_sleeve_length", label: "Raglan Sleeve Length", values: { XS: 34.00, S: 36.00, M: 37.00, L: 38.00, XL: 39.00, XXL: 41.00 } },
        { key: "sleeve_opening", label: "Sleeve Opening", values: { XS: 15.50, S: 17.50, M: 18.00, L: 18.50, XL: 19.00, XXL: 21.00 } },
        { key: "placket_length", label: "Placket Length", values: { XS: 11.50, S: 13.50, M: 14.00, L: 14.50, XL: 15.00, XXL: 17.00 } },
        { key: "collar_point_edge", label: "Collar Point / Edge", values: { XS: 5.00, S: 7.00, M: 7.20, L: 7.40, XL: 7.60, XXL: 9.60 } },
    ],
},
        longseleevefit: {
            label: "Long Sleeve Regular",
            image: "/images/longsleeve-measurement-techpeck.png",
            rows: [
{ key: "neck_width", label: "Neck Width", values: { XS: 7.09, S: 7.09, M: 7.09, L: 7.09, XL: 7.09, XXL: 7.09 } },
{ key: "shoulder_length", label: "Shoulder Length", values: { XS: 5.51, S: 5.71, M: 5.91, L: 6.11, XL: 6.31, XXL: 6.51 } },
{ key: "chest_width", label: "Chest Width", values: { XS: 17.72, S: 18.90, M: 20.08, L: 21.26, XL: 22.44, XXL: 23.62 } },
{ key: "body_length", label: "Body Length", values: { XS: 20.59, S: 26.38, M: 27.17, L: 27.95, XL: 28.74, XXL: 29.53 } },
{ key: "armhole_depth", label: "Armhole Depth", values: { XS: 11.81, S: 12.40, M: 12.99, L: 13.58, XL: 14.17, XXL: 14.76 } },
{ key: "bottom_width", label: "Bottom Width", values: { XS: 17.72, S: 18.90, M: 20.08, L: 21.26, XL: 22.44, XXL: 23.62 } },
{ key: "sleeve_length", label: "Sleeve Length", values: { XS: 11.81, S: 12.60, M: 13.39, L: 14.17, XL: 14.96, XXL: 15.75 } },
{ key: "front_neck_drop", label: "Neck Rib Length", values: { XS: 0.79, S: 0.79, M: 0.79, L: 0.79, XL: 0.79, XXL: 0.79 } },
{ key: "cuff_width", label: "Cuff Width", values: { XS: 7.09, S: 7.28, M: 7.48, L: 7.68, XL: 7.87, XXL: 8.07 } },
],
        },

        // UPDATED — converted from the latest "Men's Hoodie" spec
        // sheet. Only S–XL were supplied, so XS/XXL are left at 0.00.
        // Row set replaced entirely (old rows are gone).
        
        hoodiefit: {
    label: "Hoodie",
    image: "/images/hoodie-measurement.jpeg",
    rows: [
        { key: "shoulder_width", label: "Shoulder Width", values: { XS: 16.11, S: 18.11, M: 18.90, L: 19.69, XL: 20.47, XXL: 22.47 } },
        { key: "half_chest", label: "Half Chest", values: { XS:19.26, S: 21.26, M: 22.05, L: 22.83, XL: 23.62, XXL: 25.62 } },
        { key: "half_bottom", label: "Half Bottom / Hem", values: { XS: 14.93, S: 16.93, M: 17.72, L: 18.50, XL: 19.29, XXL: 21.29 } },
        { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 26.38, S: 26.38, M: 27.17, L: 27.95, XL: 28.74, XXL: 30.74 } },
        { key: "sleeve_length", label: "Sleeve Length", values: { XS: 22.41, S: 24.41, M: 24.80, L: 25.20, XL: 25.59, XXL: 27.59 } },
        { key: "hood_width", label: "Hood Width", values: { XS: 8.24, S: 10.24, M: 10.43, L: 10.63, XL: 10.83, XXL: 12.83 } },
        { key: "hood_height", label: "Hood Height", values: { XS: 13.78, S: 13.78, M: 13.98, L: 14.17, XL: 14.37, XXL: 16.37 } },
        { key: "bicep_width", label: "Bicep Width", values: { XS: 6.66, S: 8.66, M: 9.06, L: 9.45, XL: 9.84, XXL: 11.84 } },
        { key: "cuff_opening_half", label: "Cuff Opening (Half)", values: { XS: 1.74, S: 3.74, M: 3.94, L: 4.13, XL: 4.33, XXL: 6.33 } },
    ],
},
        zipHoodie: {
    label: "Zip hoodie",
    image: "/images/zipper-hoodie-measurement.jpeg",
    rows: [
        { key: "shoulder_width", label: "Shoulder Width", values: { XS: 16.11, S: 18.11, M: 18.90, L: 19.69, XL: 20.47, XXL: 22.47 } },
        { key: "half_chest", label: "Half Chest", values: { XS: 19.26, S: 21.26, M: 22.05, L: 22.83, XL: 23.62, XXL: 25.62 } },
        { key: "half_bottom", label: "Half Bottom / Hem", values: { XS: 14.93, S: 16.93, M: 17.72, L: 18.50, XL: 19.29, XXL: 21.29 } },
        { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 24.38, S: 26.38, M: 27.17, L: 27.95, XL: 28.74, XXL: 30.74 } },
        { key: "sleeve_length", label: "Sleeve Length", values: { XS: 22.41, S: 24.41, M: 24.80, L: 25.20, XL: 25.59, XXL: 27.59 } },
        { key: "hood_width", label: "Hood Width", values: { XS: 8.24, S: 10.24, M: 10.43, L: 10.63, XL: 10.83, XXL: 12.83 } },
        { key: "hood_height", label: "Hood Height", values: { XS: 11.78, S: 13.78, M: 13.98, L: 14.17, XL: 14.37, XXL: 16.37 } },
        { key: "bicep_width", label: "Bicep / Upper Sleeve Width", values: { XS: 6.66, S: 8.66, M: 9.06, L: 9.45, XL: 9.84, XXL: 11.84 } },
        { key: "cuff_opening_half", label: "Sleeve Opening / Cuff (Half)", values: { XS: 1.74, S: 3.74, M: 3.94, L: 4.13, XL: 4.33, XXL: 6.33 } },
    ],
},
        dropshoulderfit: {
            label: "Drop Shoulder Regular",
            image: "/images/dropshoulder-measurement-techpeck.png",
            rows: [
                {
                    key: "body_length",
                    label: "Body Length",
                    values: {
                        XS: 26.77,
                        S: 27.56,
                        M: 28.35,
                        L: 29.13,
                        XL: 29.92,
                        XXL: 30.71,
                    },
                },
                {
                    key: "shoulder_length",
                    label: "Shoulder Length",
                    values: { XS: 8.66, S: 9.06, M: 9.45, L: 9.84, XL: 10.24, XXL: 10.63 },
                },
                {
                    key: "sleeve_length",
                    label: "Sleeve Length",
                    values: { XS: 8.27, S: 8.66, M: 9.06, L: 9.45, XL: 9.84, XXL: 10.24 },
                },
                {
                    key: "sleeve_opening",
                    label: "Sleeve Opening",
                    values: { XS: 7.48, S: 7.87, M: 8.27, L: 8.66, XL: 9.06, XXL: 9.45 },
                },
                {
                    key: "chest_width",
                    label: "Chest Width",
                    values: {
                        XS: 22.05,
                        S: 22.83,
                        M: 23.62,
                        L: 24.41,
                        XL: 25.2,
                        XXL: 26.0,
                    },
                },
                {
                    key: "neck_width",
                    label: "Neck Width",
                    values: { XS: 7.09, S: 7.28, M: 7.48, L: 7.68, XL: 7.87, XXL: 8.07 },
                },
                {
                    key: "front_neck_drop",
                    label: "Front Neck Drop",
                    values: { XS: 3.15, S: 3.35, M: 3.54, L: 3.74, XL: 3.94 },
                },
            ],
        },
        sweatpantsfit: {
            label: "Sweatpants",
            image: "/images/sweatpants-measurements.png",
            // Source spec sheet supplied values in cm — converted to
            // inches (rounded to 2 decimals) to match canonical storage.
            rows: [
                {
                    key: "total_length",
                    label: "Total Length (incl. Waistband)",
                    values: {
                        XS: 37.01,
                        S: 38.19,
                        M: 39.37,
                        L: 40.55,
                        XL: 41.73,
                        XXL: 42.91,
                    },
                },
                {
                    key: "waistband_relaxed",
                    label: "Waistband Relaxed",
                    values: {
                        XS: 11.42,
                        S: 12.6,
                        M: 13.78,
                        L: 14.96,
                        XL: 16.14,
                        XXL: 17.32,
                    },
                },
                {
                    key: "waistband_stretched",
                    label: "Waistband Stretched",
                    values: {
                        XS: 15.75,
                        S: 16.93,
                        M: 18.11,
                        L: 19.29,
                        XL: 20.47,
                        XXL: 21.65,
                    },
                },
                {
                    key: "thigh_width",
                    label: "Thigh Width",
                    values: {
                        XS: 10.24,
                        S: 11.02,
                        M: 11.81,
                        L: 12.6,
                        XL: 13.39,
                        XXL: 14.17,
                    },
                },
                {
                    key: "leg_opening",
                    label: "Leg Opening",
                    values: {
                        XS: 7.87,
                        S: 8.66,
                        M: 9.45,
                        L: 10.24,
                        XL: 11.02,
                        XXL: 11.81,
                    },
                },
                {
                    key: "waistband_height",
                    label: "Waistband Height",
                    values: {
                        XS: 1.97,
                        S: 1.97,
                        M: 1.97,
                        L: 1.97,
                        XL: 1.97,
                        XXL: 1.97,
                    },
                },
            ],
        },
        joggersfit: {
            label: "Joggers",
            image: "/images/joggers-measurements.jpeg",
            // Source spec sheet supplied values in cm — converted to
            // inches (rounded to 2 decimals) to match canonical storage.
            rows: [
                {
                    key: "total_length",
                    label: "Total Length (incl. Waistband)",
                    values: {
                        XS: 37.01,
                        S: 38.19,
                        M: 39.37,
                        L: 40.55,
                        XL: 41.73,
                        XXL: 42.91,
                    },
                },
                {
                    key: "waistband_relaxed",
                    label: "Waistband Relaxed",
                    values: {
                        XS: 11.42,
                        S: 12.6,
                        M: 13.78,
                        L: 14.96,
                        XL: 16.14,
                        XXL: 17.32,
                    },
                },
                {
                    key: "waistband_stretched",
                    label: "Waistband Stretched",
                    values: {
                        XS: 15.75,
                        S: 16.93,
                        M: 18.11,
                        L: 19.29,
                        XL: 20.47,
                        XXL: 21.65,
                    },
                },
                {
                    key: "thigh_width",
                    label: "Thigh Width",
                    values: {
                        XS: 10.24,
                        S: 11.02,
                        M: 11.81,
                        L: 12.6,
                        XL: 13.39,
                        XXL: 14.17,
                    },
                },
                {
                    key: "leg_opening",
                    label: "Leg Opening",
                    values: {
                        XS: 7.87,
                        S: 8.66,
                        M: 9.45,
                        L: 10.24,
                        XL: 11.02,
                        XXL: 11.81,
                    },
                },
                {
                    key: "waistband_height",
                    label: "Waistband Height",
                    values: {
                        XS: 1.97,
                        S: 1.97,
                        M: 1.97,
                        L: 1.97,
                        XL: 1.97,
                        XXL: 1.97,
                    },
                },
            ],
        },
        shortsfit: {
            label: "Sweat Shorts",
            image: "/images/shorts-measurements.jpeg",
            // Source spec sheet supplied values in cm — converted to
            // inches (rounded to 2 decimals) to match canonical storage.
            rows: [
                {
                    key: "waist_width",
                    label: "1/2 Waist",
                    values: {
                        XS: 16.54,
                        S: 17.32,
                        M: 18.11,
                        L: 18.9,
                        XL: 19.69,
                        XXL: 20.47,
                    },
                },
                {
                    key: "side_length",
                    label: "Outseam / Side Length",
                    values: {
                        XS: 11.42,
                        S: 12.6,
                        M: 13.78,
                        L: 14.96,
                        XL: 16.14,
                        XXL: 17.32,
                    },
                },
                {
                    key: "front_size",
                    label: "Front Size",
                    values: {
                        XS: 15.75,
                        S: 16.93,
                        M: 18.11,
                        L: 19.29,
                        XL: 20.47,
                        XXL: 21.65,
                    },
                },
                {
                    key: "leg_opeing",
                    label: "Leg Opening",
                    values: {
                        XS: 10.24,
                        S: 11.02,
                        M: 11.81,
                        L: 12.6,
                        XL: 13.39,
                        XXL: 14.17,
                    },
                },

            ],
        },
        // NEW — converted from the "Men's Tank Top" spec sheet
        // (S–XXL supplied).
        tanktopfit: {
    label: "Tank Top",
    image: "/images/tank-top-measurements.jpeg",
    rows: [
        { key: "collar_width", label: "Collar Width", values: { XS: 5.48, S: 7.48, M: 7.68, L: 7.87, XL: 8.07, XXL: 10.07 } },
        { key: "shoulder_width", label: "Shoulder Width", values: { XS: 20.44, S: 22.44, M: 23.23, L: 24.02, XL: 24.80, XXL: 26.80 } },
        { key: "half_chest", label: "Half Chest", values: { XS: 21.62, S: 23.62, M: 24.41, L: 25.20, XL: 25.98, XXL: 27.98 } },
        { key: "collar_depth", label: "Collar Depth", values: { XS: 0.95, S: 2.95, M: 3.03, L: 3.11, XL: 3.19, XXL: 5.19 } },
        { key: "neck_opening", label: "Neck Opening", values: { XS: 5.48, S: 7.48, M: 7.68, L: 7.87, XL: 8.07, XXL: 10.07 } },
        { key: "armhole", label: "Armhole", values: { XS: 8.83, S: 10.83, M: 11.02, L: 11.61, XL: 12.01, XXL: 14.01 } },
        { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 26.35, S: 28.35, M: 29.13, L: 29.92, XL: 30.71, XXL: 32.71 } },
        { key: "sleeve_length", label: "Sleeve Length", values: { XS: 7.45, S: 9.45, M: 9.84, L: 10.24, XL: 10.63, XXL: 12.63 } },
        { key: "sleeve_opening", label: "Sleeve Opening", values: { XS: 5.87, S: 7.87, M: 8.07, L: 8.27, XL: 8.46, XXL: 10.46 } },
        { key: "placket_length", label: "Placket Length", values: { XS: 3.51, S: 5.51, M: 5.71, L: 5.91, XL: 6.10, XXL: 8.10 } },
        { key: "collar_point_edge", label: "Collar Point Edge", values: { XS: 0.95, S: 2.95, M: 3.03, L: 3.11, XL: 3.19, XXL: 5.10 } },
    ],
},
    };

    /* ═══════════════════════════════════════════════════════
       V-NECK VARIANTS — distinct charts for Regular / Oversized / Raglan
       ═══════════════════════════════════════════════════════ */

    // V-Neck Regular — standard measurements
    MEASUREMENT_SETS.vneck_regular = {
        label: "V-Neck Regular",
        image: "/images/vneck-measurement-techpeck.png",
        rows: [
            { key: "shoulder_width",       label: "  Shoulder Width",       values: { XS: 16.54, S: 17.32, M: 18.11, L: 18.90, XL: 19.69, XXL: 20.47 } },
            { key: "shoulder_length",      label: "  Shoulder Length",      values: { XS: 4.13,  S: 4.33,  M: 4.53,  L: 4.72,  XL: 4.92,  XXL: 5.12  } },
            { key: "chest_width",          label: "  Chest Width",          values: { XS: 18.90, S: 19.69, M: 20.47, L: 21.26, XL: 22.05, XXL: 22.83 } },
            { key: "front_neck_depth",     label: " Front Neck Depth",     values: { XS: 3.35,  S: 3.54,  M: 3.74,  L: 3.94,  XL: 4.13,  XXL: 4.33  } },
            { key: "neck_opening_width",   label: " Neck Opening Width",   values: { XS: 6.30,  S: 6.50,  M: 6.69,  L: 6.89,  XL: 7.09,  XXL: 7.28  } },
            { key: "armhole_depth",        label: "  Armhole Depth",        values: { XS: 7.87,  S: 8.27,  M: 8.66,  L: 9.06,  XL: 9.45,  XXL: 9.84  } },
            { key: "total_length",         label: "  Total Length",         values: { XS: 26.77, S: 27.56, M: 28.35, L: 29.13, XL: 29.92, XXL: 30.71 } },
            { key: "sleeve_length",        label: " Sleeve Length",        values: { XS: 7.48,  S: 7.87,  M: 8.27,  L: 8.66,  XL: 9.06,  XXL: 9.45  } },
            { key: "sleeve_opening",       label: " Sleeve Opening",       values: { XS: 6.30,  S: 6.69,  M: 6.89,  L: 7.09,  XL: 7.28,  XXL: 7.48  } },
            { key: "neck_rib_width",       label: " Neck Rib Width",       values: { XS: 0.75,  S: 0.75,  M: 0.75,  L: 0.75,  XL: 0.75,  XXL: 0.75  } },
            { key: "bottom_width",         label: " Bottom Width",         values: { XS: 18.90, S: 19.69, M: 20.47, L: 21.26, XL: 22.05, XXL: 22.83 } },
        ],
    };

    // V-Neck Oversized — same labels / image, larger sizes (+~2 in on widths, +~1.5 in on lengths)
    MEASUREMENT_SETS.vneck_oversized = {
        label: "V-Neck Oversized",
        image: "/images/vneck-measurement-techpeckO.png",
        rows: [
            { key: "shoulder_width",       label: "  Shoulder Width",       values: { XS: 18.50, S: 19.29, M: 20.08, L: 20.87, XL: 21.65, XXL: 22.44 } },
            { key: "shoulder_length",      label: "  Shoulder Length",      values: { XS: 4.72,  S: 5.12,  M: 5.31,  L: 5.51,  XL: 5.71,  XXL: 5.91  } },
            { key: "chest_width",          label: "  Chest Width",          values: { XS: 21.26, S: 22.05, M: 22.83, L: 23.62, XL: 24.41, XXL: 25.20 } },
            { key: "front_neck_depth",     label: " Front Neck Depth",     values: { XS: 3.74,  S: 3.94,  M: 4.13,  L: 4.33,  XL: 4.53,  XXL: 4.72  } },
            { key: "neck_opening_width",   label: " Neck Opening Width",   values: { XS: 6.89,  S: 7.09,  M: 7.28,  L: 7.48,  XL: 7.68,  XXL: 7.87  } },
            { key: "armhole_depth",        label: "  Armhole Depth",        values: { XS: 9.06,  S: 9.45,  M: 9.84,  L: 10.24, XL: 10.63, XXL: 11.02 } },
            { key: "total_length",         label: "  Total Length",         values: { XS: 28.35, S: 29.13, M: 29.92, L: 30.71, XL: 31.50, XXL: 32.28 } },
            { key: "sleeve_length",        label: " Sleeve Length",        values: { XS: 8.66,  S: 9.06,  M: 9.45,  L: 9.84,  XL: 10.24, XXL: 10.63 } },
            { key: "sleeve_opening",       label: " Sleeve Opening",       values: { XS: 7.28,  S: 7.48,  M: 7.68,  L: 7.87,  XL: 8.07,  XXL: 8.27  } },
            { key: "neck_rib_width",       label: " Neck Rib Width",       values: { XS: 0.75,  S: 0.75,  M: 0.75,  L: 0.75,  XL: 0.75,  XXL: 0.75  } },
            { key: "bottom_width",         label: " Bottom Width",         values: { XS: 21.26, S: 22.05, M: 22.83, L: 23.62, XL: 24.41, XXL: 25.20 } },
        ],
    };

    // V-Neck Raglan — converted from cm spec sheet (S–XXL supplied, XS set to 0.00)
        // V-Neck Raglan — converted from cm spec sheet (S–XXL supplied, XS set to 0.00)
    MEASUREMENT_SETS.vneck_raglan = {
        label: "V-Neck Raglan",
        image: "/images/raglan-vneck-measurement.jpeg",
        rows: [
            { key: "shoulder_width",     label: "  Shoulder Width",     values: { XS: 10.99, S: 12.99, M: 13.58, L: 14.17, XL: 14.76, XXL: 16.76 } }, // ← mapped from "Raglan Seam Length"
            { key: "shoulder_length",    label: "  Shoulder Length",    values: { XS: 0.00, S: 0.00,  M: 0.00,  L: 0.00,  XL: 0.00,  XXL: 0.00  } }, // ← no data — fill manually
            { key: "chest_width",        label: "  Chest Width",        values: { XS: 20.05, S: 22.05, M: 22.83, L: 23.62, XL: 24.41, XXL: 25.20 } }, // ← mapped from "Half Chest"
            { key: "front_neck_depth",   label: "  Front Neck Depth",   values: { XS: 0.00, S: 0.00,  M: 0.00,  L: 0.00,  XL: 0.00,  XXL: 0.00  } }, // ← no data — fill manually
            { key: "neck_opening_width", label: " Neck Opening Width", values: { XS: 4.50, S: 6.50,  M: 6.69,  L: 6.89,  XL: 7.09,  XXL: 7.28  } }, // ← mapped from "Neck Opening"
            { key: "armhole_depth",      label: " Armhole Depth",      values: { XS: 0.00, S: 0.00,  M: 0.00,  L: 0.00,  XL: 0.00,  XXL: 0.00  } }, // ← no data — fill manually
            { key: "total_length",       label: " Total Length",       values: { XS: 25.56, S: 27.56, M: 28.35, L: 29.13, XL: 29.92, XXL: 30.71 } }, // ← mapped from "Body Length"
            { key: "sleeve_length",      label: " Sleeve Length",      values: { XS: 7.45, S: 9.45,  M: 9.84,  L: 10.24, XL: 10.63, XXL: 11.02 } }, // ← mapped from "Sleeve Length"
            { key: "sleeve_opening",     label: " Sleeve Opening",     values: { XS: 5.09, S: 7.09,  M: 7.28,  L: 7.48,  XL: 7.68,  XXL: 8.87  } }, // ← mapped from "Sleeve Opening"
            { key: "v_neck_depth",       label: " V-Neck Depth",       values: { XS: 0.00, S: 0.00,  M: 0.00,  L: 0.00,  XL: 0.00,  XXL: 0.00  } }, // ← no data — fill manually
            { key: "neck_rib_width",     label: " Neck Rib Width",     values: { XS: 0.00, S: 0.00,  M: 0.00,  L: 0.00,  XL: 0.00,  XXL: 0.00  } }, // ← no data — fill manually
        ],
    };

    /* ═══════════════════════════════════════════════════════
       DROP SHOULDER VARIANTS
       ═══════════════════════════════════════════════════════ */

    // Drop Shoulder Oversized — keep using boxyfit as base (no new spec provided)
    MEASUREMENT_SETS.dropshoulder_oversized = {
        label: "Drop Shoulder Oversized",
        image: "/images/dropshoulder-measurement-techpeck.jpg",
        rows: MEASUREMENT_SETS.boxyfit.rows,
    };

    // Drop Shoulder Raglan — use the same raglan spec data as V-Neck Raglan
    MEASUREMENT_SETS.dropshoulder_raglan = {
        label: "Drop Shoulder Raglan",
        image: "/images/dropshoulder-raglan-measurement-techpeck.jpeg",
        rows: [
            { key: "raglan_seam_length", label: "Raglan Seam Length",       values: { XS: 10.99, S: 12.99, M: 13.58, L: 14.17, XL: 14.76, XXL: 15.35 } },
            { key: "sleeve_length",      label: "Sleeve Length",            values: { XS: 7.45, S: 9.45,  M: 9.84,  L: 10.24, XL: 10.63, XXL: 11.02 } },
            { key: "half_chest",         label: "Half Chest",               values: { XS: 20.05, S: 22.05, M: 22.83, L: 23.62, XL: 24.41, XXL: 25.20 } },
            { key: "body_length",        label: "Body Length (HPS to Bottom)", values: { XS: 25.56, S: 27.56, M: 28.35, L: 29.13, XL: 29.92, XXL: 30.71 } },
            { key: "neck_opening",       label: "Neck Opening",             values: { XS: 4.50, S: 6.50,  M: 6.69,  L: 6.89,  XL: 7.09,  XXL: 7.28  } },
            { key: "sleeve_opening",     label: "Sleeve Opening",           values: { XS: 5.09, S: 7.09,  M: 7.28,  L: 7.48,  XL: 7.68,  XXL: 7.87  } },
        ],
    };

    /* ═══════════════════════════════════════════════════════
       LONG SLEEVE VARIANTS
       ═══════════════════════════════════════════════════════ */

    MEASUREMENT_SETS.longsleeve_oversized = {
        label: "Long Sleeve Oversized",
        image: "/images/longsleeve-oversized-measurement.png",
rows: [
{ key: "shoulder_width", label: "Shoulder Width", values: { XS: 10.99, S: 21.26, M: 22.05, L: 22.83, XL: 23.62, XXL: 24.41 } },
{ key: "sleeve_length", label: "Sleeve Length", values: { XS: 7.45, S: 22.44, M: 22.83, L: 23.23, XL: 23.62, XXL: 24.02 } },
{ key: "chest_width", label: "Chest Width", values: { XS: 20.05, S: 22.05, M: 23.23, L: 24.41, XL: 25.59, XXL: 26.77 } },
{ key: "body_length", label: "Body Length", values: { XS: 25.56, S: 27.95, M: 28.74, L: 29.53, XL: 30.31, XXL: 31.10 } },
{ key: "neck_opening", label: "Neck Opening", values: { XS: 4.50, S: 6.89, M: 7.09, L: 7.28, XL: 7.48, XXL: 7.68 } },
{ key: "sleeve_opening", label: "Sleeve Opening", values: { XS: 5.09, S: 3.94, M: 4.13, L: 4.33, XL: 4.53, XXL: 4.72 } },
],
    };
    MEASUREMENT_SETS.longsleeve_raglan = {
        label: "Long Sleeve Raglan",
        image: "/images/longsleeve-raglan-measurement.jpg",
        rows: [
{ key: "collar_width", label: "Collar Width", values: { XS: 5.48, S: 7.48, M: 7.68, L: 7.87, XL: 8.07 } },
{ key: "raglan_seam_length", label: "Raglan Seam Length", values: { XS: 10.20, S: 12.20, M: 12.60, L: 12.99, XL: 13.39 } },
{ key: "half_chest", label: "Half Chest", values: { XS: 22.41, S: 24.41, M: 25.39, L: 26.38, XL: 27.36 } },
{ key: "collar_depth", label: "Collar Depth", values: { XS: 1.35, S: 3.35, M: 3.54, L: 3.74, XL: 3.94 } },
{ key: "neck_opening", label: "Neck Opening", values: { XS: 5.28, S: 7.28, M: 7.48, L: 7.68, XL: 7.87 } },
{ key: "armhole", label: "Armhole", values: { XS: 9.63, S: 10.63, M: 11.02, L: 11.42, XL: 11.81 } },
{ key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 26.74, S: 28.74, M: 29.53, L: 30.31, XL: 31.10 } },
{ key: "raglan_sleeve_length", label: "Raglan Sleeve Length", values: { XS: 29.50, S: 31.50, M: 32.28, L: 33.07, XL: 33.86 } },
{ key: "sleeve_opening", label: "Sleeve Opening", values: { XS: 2.13, S: 4.13, M: 4.33, L: 4.53, XL: 4.72 } },
{ key: "placket_length", label: "Placket Length (V Point to Top)", values: { XS: 4.30, S: 6.30, M: 6.50, L: 6.69, XL: 6.89 } },
{ key: "collar_point_edge", label: "Collar Point/Edge", values: { XS: 0.95, S: 2.95, M: 2.95, L: 3.15, XL: 3.15 } },
],
    };

    /* ═══════════════════════════════════════════════════════
       SWEATSHIRT VARIANTS — distinct charts for Regular / Oversized / Raglan
       ═══════════════════════════════════════════════════════ */

    // Sweatshirt Regular — standard measurements
    MEASUREMENT_SETS.sweatshirt_regular = {
        label: "Sweatshirt Regular",
        image: "/images/Sweatshirt-regular-measurements.jpg",
        rows: [
            { key: "chest_width",   label: "  Chest Width",   values: { XS: 18.90, S: 19.69, M: 20.47, L: 21.26, XL: 22.05, XXL: 22.83 } },
            { key: "total_length",  label: "  Total Length",  values: { XS: 25.98, S: 26.77, M: 27.56, L: 28.35, XL: 29.13, XXL: 29.92 } },
            { key: "shoulder_width",label: "  Shoulder Width",values: { XS: 16.54, S: 17.32, M: 18.11, L: 18.90, XL: 19.69, XXL: 20.47 } },
            { key: "sleeve_length", label: "  Sleeve Length", values: { XS: 23.62, S: 24.41, M: 24.80, L: 25.20, XL: 25.59, XXL: 25.98 } },
            { key: "bottom_width",  label: " Bottom Width",  values: { XS: 18.11, S: 18.90, M: 19.69, L: 20.47, XL: 21.26, XXL: 22.05 } },
        ],
    };

    // Sweatshirt Oversized — converted from cm spec sheet (S–XXL supplied, XS set to 0.00)
    MEASUREMENT_SETS.sweatshirt_oversized = {
        label: "Sweatshirt Oversized",
        image: "/images/Sweatshirt-oversized-measurements.jpg",
        rows: [
            { key: "chest_width",   label: "Chest (1\" below armhole)", values: { XS: 22.41, S: 24.41, M: 25.20, L: 25.98, XL: 26.77, XXL: 27.56 } },
            { key: "total_length",  label: "Body Length (HPS)",          values: { XS: 26.74, S: 28.35, M: 29.13, L: 29.92, XL: 30.71, XXL: 31.50 } },
            { key: "shoulder_width",label: "Shoulder Width (Raglan)",    values: { XS: 0.00, S: 0.00,  M: 0.00,  L: 0.00,  XL: 0.00,  XXL: 0.00  } },
            { key: "sleeve_length", label: "Sleeve Length (From neck)",  values: { XS: 29.50, S: 31.89, M: 32.68, L: 33.46, XL: 34.25, XXL: 35.04 } },
            { key: "bottom_width",  label: "Hem Width (Relaxed)",        values: { XS: 18.47, S: 20.47, M: 21.26, L: 22.05, XL: 22.83, XXL: 23.62 } },
        ],
    };

    // Sweatshirt Raglan — converted from cm spec sheet (S–XXL supplied, XS set to 0.00)
    MEASUREMENT_SETS.sweatshirt_raglan = {
        label: "Sweatshirt Raglan",
        image: "/images/raglonfit-shirt-measurement-sweat.jpeg",
        rows: [
            { key: "chest_width",   label: "Chest (1\" below armhole)", values: { XS: 5.28, S: 21.26, M: 22.05, L: 22.83, XL: 23.62, XXL: 24.41 } },
            { key: "total_length",  label: "Body Length (HPS)",          values: { XS: 26.74, S: 26.77, M: 27.56, L: 28.35, XL: 29.13, XXL: 29.92 } },
            { key: "shoulder_width",label: "Shoulder Width (Raglan)",    values: { XS: 0.00, S: 0.00,  M: 0.00,  L: 0.00,  XL: 0.00,  XXL: 0.00  } },
            { key: "sleeve_length", label: "Sleeve Length (From neck)",  values: { XS: 29.50, S: 30.31, M: 31.10, L: 31.89, XL: 32.68, XXL: 33.46 } },
            { key: "bottom_width",  label: "Hem Width (Relaxed)",        values: { XS: 18.47, S: 16.54, M: 17.32, L: 18.11, XL: 18.90, XXL: 19.69 } },
        ],
    };

    const DEFAULT_VARIANT_KEY = "regularfit";
    const IN_TO_CM = 2.54;

    /* ═══════════════════════════════════════════════════════
       STATE
       ═══════════════════════════════════════════════════════ */

    const state = {
        variantKey: null,
        unit: "in", // 'in' | 'cm' — inches is the default per spec
        allSizes: SIZES.slice(), // base sizes + any custom sizes the user has added
        selectedSizes: new Set(SIZES),
        rows: [], // working copy of the active variant's rows (canonical inches)
        quantities: {}, // size -> integer piece count for the order
        // Order quantity entered on the intake/form step. The per-size
        // distribution must add up to exactly this and may never exceed
        // it. Pushed in by techpeck.js via setOrderQuantity().
        orderQuantity: 0,
        eventsBound: false,
    };

    let els = {};

    /* ═══════════════════════════════════════════════════════
       DOM REFERENCES
       ═══════════════════════════════════════════════════════ */

    function cacheElements() {
        els.panel = document.querySelector(
            '.tp-panel[data-panel="measurements"]',
        );
        if (!els.panel) return false;

        els.image = document.getElementById("tp-ms-image");
        els.imagePlaceholder = document.getElementById(
            "tp-ms-image-placeholder",
        );

        els.unitToggle = document.getElementById("tp-ms-unit-toggle");
        els.unitButtons = els.unitToggle
            ? els.unitToggle.querySelectorAll(".tp-ms-toggle-btn")
            : [];
        els.slider = document.getElementById("tp-ms-toggle-slider");
        els.unitLabel = document.getElementById("tp-ms-unit-label");

        els.sizesWrap = document.getElementById("tp-ms-sizes");

        els.tableHead = document.getElementById("tp-ms-table-head");
        els.tableBody = document.getElementById("tp-ms-table-body");

        els.qtyGrid = document.getElementById("tp-ms-qty-grid");
        els.qtyTotalValue = document.getElementById("tp-ms-qty-total-value");
        els.qtyTotalWrap = document.getElementById("tp-ms-qty-total");
        els.qtyOrderTotal = document.getElementById("tp-ms-qty-order-total");
        els.qtyOrderLimit = document.getElementById("tp-ms-qty-order-limit");
        els.qtyRemaining = document.getElementById("tp-ms-qty-remaining");

        return true;
    }

    /* ═══════════════════════════════════════════════════════
       UTILITIES
       ═══════════════════════════════════════════════════════ */

    function roundTo(num, decimals) {
        const factor = Math.pow(10, decimals);
        return Math.round((num + Number.EPSILON) * factor) / factor;
    }

    function inToCm(v) {
        return roundTo(v * IN_TO_CM, 2);
    }

    function cmToIn(v) {
        return roundTo(v / IN_TO_CM, 2);
    }

    function cloneRows(rows) {
        return rows.map((r) => ({
            key: r.key,
            label: r.label,
            values: { ...r.values },
        }));
    }

    /**
     * Converts a 0-based row index into a spreadsheet-style letter
     * label: 0→A, 1→B, ... 25→Z, 26→AA, 27→AB, etc. Rows only go up
     * to 10 today, but this stays correct if more are added later.
     */
    function letterForIndex(index) {
        let n = index + 1;
        let out = "";
        while (n > 0) {
            const rem = (n - 1) % 26;
            out = String.fromCharCode(65 + rem) + out;
            n = Math.floor((n - 1) / 26);
        }
        return out;
    }

    /**
     * Reads the variant off the builder header populated by
     * techpeck.js (populateBuilderHeader).
     *
     * Primary path: techpeck.js now stamps the exact PRODUCT_VARIANTS
     * key onto #tp-product-variant as a data attribute the moment a
     * product is selected. That key is guaranteed to match a
     * MEASUREMENT_SETS entry 1:1, so trust it whenever it's present —
     * no guessing required, and it works even though many products
     * now share the same visible style names ("Regular", "Oversized",
     * "Raglan").
     *
     * Fallback: for any older/unstamped data, fall back to the
     * previous fuzzy text/image-filename matching.
     */
    function detectVariantKey() {
        const variantEl = document.getElementById("tp-product-variant");

        const stampedKey = variantEl ? variantEl.dataset.variantKey : "";
        if (stampedKey && MEASUREMENT_SETS[stampedKey]) {
            return stampedKey;
        }

        const text = variantEl
            ? variantEl.textContent.trim().toLowerCase()
            : "";
        if (text.includes("boxy") || text.includes("oversized")) return "boxyfit";
        if (text.includes("raglan") || text.includes("raglon"))
            return "raglonfit";
        if (text.includes("polo")) return "polofit";
        if (text.includes("longseleeve") || text.includes("long sleeve"))
            return "longseleevefit";
        if (text.includes("hoodie")) return "hoodiefit";
        if (text.includes("dropshoulder") || text.includes("drop shoulder"))
            return "dropshoulderfit";
        if (text.includes("sweatpant")) return "sweatpantsfit";
        if (text.includes("jogger")) return "joggersfit";
        if (text.includes("tank")) return "tanktopfit";
        if (text.includes("short")) return "shortsfit";
        if (text.includes("regular")) return "regularfit";

        const imgEl = document.getElementById("tp-product-img-front");
        const src = imgEl
            ? (imgEl.getAttribute("src") || "").toLowerCase()
            : "";
        if (src.includes("boxy")) return "boxyfit";
        if (src.includes("raglan") || src.includes("raglon"))
            return "raglonfit";
        if (src.includes("polo")) return "polofit";
        if (src.includes("longseleeve")) return "longseleevefit";
        if (src.includes("hoodie")) return "hoodiefit";
        if (src.includes("dropshoulder")) return "dropshoulderfit";
        if (src.includes("sweatpant")) return "sweatpantsfit";
        if (src.includes("jogger")) return "joggersfit";
        if (src.includes("tanktop")) return "tanktopfit";
        if (src.includes("short")) return "shortsfit";
        if (src.includes("regular")) return "regularfit";

        return DEFAULT_VARIANT_KEY;
    }

    /* ═══════════════════════════════════════════════════════
       IMAGE
       ═══════════════════════════════════════════════════════ */

    function updateImage(src, label) {
        if (!els.image) return;

        if (!src) {
            els.image.style.display = "none";
            if (els.imagePlaceholder)
                els.imagePlaceholder.style.display = "flex";
            return;
        }

        els.image.onerror = function () {
            this.style.display = "none";
            if (els.imagePlaceholder)
                els.imagePlaceholder.style.display = "flex";
        };
        els.image.src = src;
        els.image.alt = label
            ? label + " measurement diagram"
            : "Measurement diagram";
        els.image.style.display = "";
        if (els.imagePlaceholder) els.imagePlaceholder.style.display = "none";
    }

    /* ═══════════════════════════════════════════════════════
       SIZE PICKER
       ═══════════════════════════════════════════════════════ */

    function renderSizeCheckboxes() {
        if (!els.sizesWrap) return;

        const chipsHtml = state.allSizes
            .map((size) => {
                const id =
                    "tp-ms-size-" +
                    size.toLowerCase().replace(/[^a-z0-9]/g, "");
                const checked = state.selectedSizes.has(size);
                const isCustom = !SIZES.includes(size);
                const removeBtn = isCustom
                    ? `<button type="button" class="tp-ms-size-remove" data-size="${size}" title="Remove ${size}">&times;</button>`
                    : "";
                return `
                <label class="tp-ms-size-chip${checked ? " checked" : ""}" for="${id}">
                    <input type="checkbox" id="${id}" value="${size}" ${checked ? "checked" : ""}>
                    <span>${size}</span>
                    ${removeBtn}
                </label>
            `;
            })
            .join("");

        const addHtml = `
            <div class="tp-ms-add-size">
                <input type="text" id="tp-ms-add-size-input" class="tp-ms-add-size-input" placeholder="e.g. XXXL" maxlength="10">
                <button type="button" id="tp-ms-add-size-btn" class="tp-ms-add-size-btn">+ Add Size</button>
            </div>
        `;

        els.sizesWrap.innerHTML = chipsHtml + addHtml;

        els.sizesWrap
            .querySelectorAll('input[type="checkbox"]')
            .forEach((cb) => {
                cb.addEventListener("change", function () {
                    const size = this.value;
                    if (this.checked) {
                        state.selectedSizes.add(size);
                    } else {
                        state.selectedSizes.delete(size);
                    }
                    this.closest(".tp-ms-size-chip").classList.toggle(
                        "checked",
                        this.checked,
                    );
                    renderTable();
                });
            });

        els.sizesWrap.querySelectorAll(".tp-ms-size-remove").forEach((btn) => {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                e.stopPropagation();
                handleRemoveSize(this.dataset.size);
            });
        });

        const addInput = document.getElementById("tp-ms-add-size-input");
        const addBtn = document.getElementById("tp-ms-add-size-btn");
        if (addInput && addBtn) {
            addBtn.addEventListener("click", () => handleAddSize(addInput));
            addInput.addEventListener("keydown", function (e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    handleAddSize(addInput);
                }
            });
        }
    }

    /**
     * Adds a user-defined size (e.g. "3XL"). It's appended to
     * allSizes, auto-selected so it shows up as a table column
     * (and a quantity box) immediately, and every existing row
     * gets a 0.00 placeholder value for it so the user can fill
     * it in.
     */
    function handleAddSize(inputEl) {
        const raw = inputEl.value.trim();
        if (!raw) return;

        const size = raw.toUpperCase();

        if (state.allSizes.includes(size)) {
            // Already exists — just make sure it's checked/visible.
            state.selectedSizes.add(size);
            if (!(size in state.quantities)) state.quantities[size] = 0;
            inputEl.value = "";
            renderSizeCheckboxes();
            renderTable();
            return;
        }

        state.allSizes.push(size);
        state.selectedSizes.add(size);
        state.quantities[size] = 0;

        state.rows.forEach((row) => {
            row.values[size] = 0;
        });

        inputEl.value = "";
        renderSizeCheckboxes();
        renderTable();
    }

    /**
     * Removes a custom size the user added (base sizes XS–XXL
     * can't be removed this way — no remove button is rendered
     * for them).
     */
    function handleRemoveSize(size) {
        state.allSizes = state.allSizes.filter((s) => s !== size);
        state.selectedSizes.delete(size);
        state.rows.forEach((row) => {
            delete row.values[size];
        });
        delete state.quantities[size];
        renderSizeCheckboxes();
        renderTable();
    }

    function visibleSizes() {
        return state.allSizes.filter((s) => state.selectedSizes.has(s));
    }

    /* ═══════════════════════════════════════════════════════
       TABLE
       ═══════════════════════════════════════════════════════ */

    function renderTable() {
        if (!els.tableHead || !els.tableBody) return;

        const sizes = visibleSizes();

        els.tableHead.innerHTML =
            "<th>Measurement</th>" + sizes.map((s) => `<th>${s}</th>`).join("");

        if (sizes.length === 0) {
            els.tableBody.innerHTML = `<tr><td style="text-align:center;color:var(--text-light);padding:24px;">Select at least one size above to edit measurements.</td></tr>`;
            renderQuantities();
            return;
        }

        els.tableBody.innerHTML = state.rows
            .map((row, index) => {
                const cells = sizes
                    .map((size) => {
                        const inchVal = row.values[size] ?? 0;
                        const displayVal =
                            state.unit === "cm"
                                ? inToCm(inchVal)
                                : roundTo(inchVal, 2);
                        return `<td><input type="number" step="0.01" class="tp-ms-cell-input" data-row="${row.key}" data-size="${size}" value="${displayVal.toFixed(2)}"></td>`;
                    })
                    .join("");
                return `<tr><td class="tp-ms-row-label"><span class="tp-ms-row-badge">${letterForIndex(index)}</span>${row.label}</td>${cells}</tr>`;
            })
            .join("");

        els.tableBody.querySelectorAll(".tp-ms-cell-input").forEach((input) => {
            input.addEventListener("change", handleCellChange);
        });

        // Keep the quantity grid's columns in sync with whatever
        // sizes are currently selected/visible.
        renderQuantities();
    }

    function handleCellChange(e) {
        const input = e.target;
        const rowKey = input.dataset.row;
        const size = input.dataset.size;

        let val = parseFloat(input.value);
        if (isNaN(val)) val = 0;
        val = roundTo(val, 2);

        // Whatever unit is currently shown, convert back to the
        // canonical inches value before storing.
        const inchVal = state.unit === "cm" ? cmToIn(val) : val;

        const row = state.rows.find((r) => r.key === rowKey);
        if (row) row.values[size] = inchVal;

        // Re-format so the field always shows a clean 2-decimal value.
        input.value = val.toFixed(2);
    }

    /* ═══════════════════════════════════════════════════════
       ORDER QUANTITY (pieces per size)
       ═══════════════════════════════════════════════════════ */

    /**
     * Renders one quantity input per currently visible/selected
     * size, e.g. "how many Small, how many Medium...". Values are
     * kept in state.quantities and are never affected by the
     * inches/cm toggle.
     */
    function renderQuantities() {
        if (!els.qtyGrid) return;

        const sizes = visibleSizes();

        if (sizes.length === 0) {
            els.qtyGrid.innerHTML = `<div class="tp-ms-qty-empty">Select at least one size above to enter quantities.</div>`;
            if (els.qtyTotalValue) els.qtyTotalValue.textContent = "0";
            return;
        }

        els.qtyGrid.innerHTML = sizes
            .map((size) => {
                const qty = state.quantities[size] ?? 0;
                const id =
                    "tp-ms-qty-" +
                    size.toLowerCase().replace(/[^a-z0-9]/g, "");
                const maxAttr = state.orderQuantity > 0
                    ? ` max="${state.orderQuantity}"`
                    : "";
                return `
                    <div class="tp-ms-qty-item">
                        <label for="${id}">${size}</label>
                        <input type="number" min="0" step="1" inputmode="numeric"${maxAttr}
                               class="tp-ms-qty-input" id="${id}"
                               data-size="${size}" value="${qty}">
                    </div>
                `;
            })
            .join("");

        els.qtyGrid.querySelectorAll(".tp-ms-qty-input").forEach((input) => {
            input.addEventListener("input", updateQtyTotal);
            input.addEventListener("change", handleQtyChange);
        });

        updateQtyTotal();
    }

    function handleQtyChange(e) {
        const input = e.target;
        let val = parseInt(input.value, 10);
        if (isNaN(val) || val < 0) val = 0;

        // Hard cap: this size can never take more than what is left of
        // the order quantity entered on the form step.
        const allowance = allowanceFor(input.dataset.size);
        if (allowance !== null && val > allowance) val = allowance;

        input.value = val;
        state.quantities[input.dataset.size] = val;
        updateQtyTotal();
    }

    /**
     * How many pieces `size` may still take: the order quantity minus
     * everything already allocated to the other visible sizes. Returns
     * null when no order quantity is known (nothing to cap against).
     */
    function allowanceFor(size) {
        if (!state.orderQuantity || state.orderQuantity <= 0) return null;
        let others = 0;
        if (els.qtyGrid) {
            els.qtyGrid.querySelectorAll(".tp-ms-qty-input").forEach((input) => {
                if (input.dataset.size === size) return;
                others += parseInt(input.value, 10) || 0;
            });
        }
        return Math.max(0, state.orderQuantity - others);
    }

    function updateQtyTotal() {
        if (!els.qtyTotalValue || !els.qtyGrid) return;
        let total = 0;
        const limit = state.orderQuantity || 0;

        els.qtyGrid.querySelectorAll(".tp-ms-qty-input").forEach((input) => {
            const val = parseInt(input.value, 10) || 0;
            total += val;
            state.quantities[input.dataset.size] = val;
        });

        els.qtyTotalValue.textContent = total;
        if (els.qtyOrderTotal) els.qtyOrderTotal.textContent = limit;
        if (els.qtyOrderLimit) els.qtyOrderLimit.textContent = limit;

        const over = limit > 0 && total > limit;
        const exact = limit > 0 && total === limit;

        if (els.qtyRemaining) {
            if (limit <= 0) els.qtyRemaining.textContent = "";
            else if (over) els.qtyRemaining.textContent = `${total - limit} over your order quantity`;
            else if (exact) els.qtyRemaining.textContent = "All pieces allocated";
            else els.qtyRemaining.textContent = `${limit - total} left to allocate`;
        }
        if (els.qtyTotalWrap) {
            els.qtyTotalWrap.classList.toggle("is-over", over);
            els.qtyTotalWrap.classList.toggle("is-exact", exact);
        }
        els.qtyGrid.querySelectorAll(".tp-ms-qty-input").forEach((input) => {
            input.classList.toggle("is-over", over);
        });
    }

    /**
     * Called by techpeck.js whenever the intake/form step's quantity is
     * known (new build and Edit alike). The size distribution is capped
     * to — and must total exactly — this number.
     */
    function setOrderQuantity(quantity) {
        const qty = parseInt(quantity, 10);
        state.orderQuantity = isNaN(qty) || qty < 0 ? 0 : qty;
        cacheElements();
        if (els.qtyOrderTotal) els.qtyOrderTotal.textContent = state.orderQuantity;
        if (els.qtyOrderLimit) els.qtyOrderLimit.textContent = state.orderQuantity;
        if (els.qtyGrid && els.qtyGrid.querySelector(".tp-ms-qty-input")) {
            renderQuantities();
        }
    }

    /* ═══════════════════════════════════════════════════════
       UNIT TOGGLE
       ═══════════════════════════════════════════════════════ */

    function setUnit(unit) {
        if (unit !== "in" && unit !== "cm") return;
        state.unit = unit;

        els.unitButtons.forEach((btn) => {
            btn.classList.toggle("active", btn.dataset.unit === unit);
        });
        if (els.slider) {
            els.slider.classList.toggle("tp-ms-slider-right", unit === "cm");
        }
        if (els.unitLabel) {
            els.unitLabel.textContent =
                unit === "cm" ? "centimeters" : "inches";
        }

        // Re-render so every cell converts to the newly selected unit.
        // (Quantities are unit-independent and stay untouched.)
        renderTable();
    }

    /* ═══════════════════════════════════════════════════════
       VARIANT LOADING
       ═══════════════════════════════════════════════════════ */

    function buildForVariant(variantKey) {
        const set =
            MEASUREMENT_SETS[variantKey] ||
            MEASUREMENT_SETS[DEFAULT_VARIANT_KEY];
        state.variantKey = MEASUREMENT_SETS[variantKey]
            ? variantKey
            : DEFAULT_VARIANT_KEY;
        state.rows = cloneRows(set.rows);
        state.allSizes = SIZES.slice();
        state.selectedSizes = new Set(SIZES);

        state.quantities = {};
        SIZES.forEach((s) => {
            state.quantities[s] = 0;
        });

        updateImage(set.image, set.label);
        renderSizeCheckboxes();
        setUnit("in"); // inches is always the default when a variant (re)loads
    }

    /* ═══════════════════════════════════════════════════════
       EVENTS
       ═══════════════════════════════════════════════════════ */

    function bindEvents() {
        if (state.eventsBound) return;

        if (els.unitButtons && els.unitButtons.length) {
            els.unitButtons.forEach((btn) => {
                btn.addEventListener("click", () => setUnit(btn.dataset.unit));
            });
        }

        state.eventsBound = true;
    }

    /* ═══════════════════════════════════════════════════════
       PUBLIC API — called by techpeck.js
       ═══════════════════════════════════════════════════════ */

    function init() {
        const ready = cacheElements();
        if (!ready) return; // panel not in the DOM (shouldn't happen, but stay safe)

        bindEvents();

        const detected = detectVariantKey();

        if (detected !== state.variantKey) {
            // Variant changed (or first load) — rebuild from defaults.
            buildForVariant(detected);
        } else if (!els.tableBody.children.length) {
            // Safety net: table hasn't been rendered yet for some reason.
            buildForVariant(detected);
        } else {
            // Same variant, same data — just make sure the diagram is in sync.
            const set = MEASUREMENT_SETS[state.variantKey];
            if (set) updateImage(set.image, set.label);
            // Also make sure the qty grid reflects current selection
            // (covers cases where init() is re-called without a
            // full rebuild, e.g. switching tabs back and forth).
            renderQuantities();
        }
    }

    function getData() {
        const sizes = Array.from(state.selectedSizes);

        const quantities = sizes.reduce((acc, size) => {
            acc[size] = state.quantities[size] ?? 0;
            return acc;
        }, {});

        const totalQuantity = sizes.reduce(
            (sum, size) => sum + (state.quantities[size] ?? 0),
            0,
        );

        return {
            variant: state.variantKey,
            unit: state.unit,
            selectedSizes: sizes,
            measurements: state.rows.map((r) => ({
                key: r.key,
                label: r.label,
                values_in: { ...r.values },
            })),
            quantities: quantities,
            totalQuantity: totalQuantity,
            // Cap taken from the intake/form step — the backend
            // re-checks totalQuantity against products.quantity.
            orderQuantity: state.orderQuantity || 0,
        };
    }

    /**
     * loadData(payload) — mirror image of getData(), used by
     * techpack-persistence.js when the user re-opens an unfinished
     * product (Edit / Continue).
     *
     * Takes back exactly what getData() produced:
     *   { variant, unit, selectedSizes: [...],
     *     measurements: [{ key, label, values_in }],
     *     quantities: { SIZE: n }, totalQuantity }
     * refills `state` from it, then repaints through the very same
     * renderers buildForVariant() uses — updateImage(),
     * renderSizeCheckboxes() and setUnit() (which re-runs
     * renderTable() → renderQuantities()) — so no markup, styling or
     * existing behaviour changes; the user simply sees their saved
     * chart, size selection and quantities again.
     *
     * Deliberately forgiving: copes with null / undefined / {} / a raw
     * JSON string / partial or missing fields, with an unknown variant,
     * with custom sizes the user added, and with being called before
     * init() has cached the panel (state is still restored; the render
     * pass is skipped and init() paints it moments later).
     * Idempotent — state is rebuilt from scratch on every call.
     */
    function loadData(payload) {
        try {
            let data = payload;

            // The backend hands step data back as a JSON string in some
            // code paths — accept either form.
            if (typeof data === "string") {
                const text = data.trim();
                if (!text) return;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    return;
                }
            }
            if (!data || typeof data !== "object" || Array.isArray(data)) return;

            /* ── tiny local coercers (nothing global is touched) ── */
            const isPlainObject = (v) =>
                !!v && typeof v === "object" && !Array.isArray(v);

            const toInches = (v) => {
                const n = typeof v === "number" ? v : parseFloat(v);
                return isFinite(n) ? roundTo(n, 2) : null;
            };

            const toQty = (v) => {
                const n = typeof v === "number" ? Math.floor(v) : parseInt(v, 10);
                return isFinite(n) && n > 0 ? n : 0;
            };

            const toSizeName = (v) =>
                typeof v === "string" || typeof v === "number"
                    ? String(v).trim()
                    : "";

            /* ── variant: trust the saved key when we know it ── */
            let variantKey =
                typeof data.variant === "string" && MEASUREMENT_SETS[data.variant]
                    ? data.variant
                    : null;
            if (!variantKey) {
                variantKey = MEASUREMENT_SETS[state.variantKey]
                    ? state.variantKey
                    : detectVariantKey();
            }
            const set =
                MEASUREMENT_SETS[variantKey] ||
                MEASUREMENT_SETS[DEFAULT_VARIANT_KEY];

            /* ── rows: default chart as the base, saved values on top,
                  so a partial payload can never lose a row ── */
            const defaultRows = cloneRows(set.rows);
            const defaultByKey = {};
            defaultRows.forEach((r) => {
                defaultByKey[r.key] = r;
            });

            const savedRows = Array.isArray(data.measurements)
                ? data.measurements
                : [];
            const rows = [];
            const usedKeys = {};

            savedRows.forEach((item) => {
                if (!isPlainObject(item)) return;
                const key = typeof item.key === "string" ? item.key.trim() : "";
                if (!key || usedKeys[key]) return; // skip junk / duplicates
                usedKeys[key] = true;

                const base = defaultByKey[key];
                const values = base ? { ...base.values } : {};
                const savedValues = isPlainObject(item.values_in)
                    ? item.values_in
                    : {};

                Object.keys(savedValues).forEach((rawSize) => {
                    const size = toSizeName(rawSize);
                    if (!size) return;
                    const inches = toInches(savedValues[rawSize]);
                    if (inches !== null) values[size] = inches;
                });

                rows.push({
                    key: key,
                    label:
                        typeof item.label === "string" && item.label !== ""
                            ? item.label
                            : base
                              ? base.label
                              : key,
                    values: values,
                });
            });

            // Rows the payload didn't carry (older save, chart extended
            // since) keep their defaults instead of vanishing.
            defaultRows.forEach((r) => {
                if (!usedKeys[r.key]) rows.push(r);
            });

            /* ── sizes: base sizes + any custom size the payload mentions ── */
            const savedSelected = Array.isArray(data.selectedSizes)
                ? data.selectedSizes.map(toSizeName).filter((s) => s !== "")
                : null;
            const savedQuantities = isPlainObject(data.quantities)
                ? data.quantities
                : {};

            const allSizes = SIZES.slice();
            const addSize = (size) => {
                if (size && allSizes.indexOf(size) === -1) allSizes.push(size);
            };
            if (savedSelected) savedSelected.forEach(addSize);
            Object.keys(savedQuantities).forEach((k) => addSize(toSizeName(k)));
            rows.forEach((r) => {
                Object.keys(r.values).forEach((k) => addSize(toSizeName(k)));
            });

            const quantities = {};
            allSizes.forEach((size) => {
                quantities[size] = toQty(savedQuantities[size]);
            });

            /* ── unit: display-only; inches stays the canonical store ── */
            const rawUnit =
                typeof data.unit === "string" ? data.unit.trim().toLowerCase() : "";
            let unit = state.unit === "cm" ? "cm" : "in";
            if (rawUnit.indexOf("cm") === 0 || rawUnit.indexOf("centi") === 0) {
                unit = "cm";
            } else if (rawUnit.indexOf("in") === 0) {
                unit = "in";
            }

            /* ── commit to state ── */
            state.variantKey = variantKey;
            state.rows = rows;
            state.allSizes = allSizes;
            state.selectedSizes = new Set(
                savedSelected === null ? SIZES.slice() : savedSelected,
            );
            state.quantities = quantities;
            state.unit = unit;

            // Restore the cap this step was saved against. techpeck.js
            // overwrites it with the live intake quantity right after the
            // form step, so an edited quantity always wins.
            const savedOrderQty = toQty(data.orderQuantity);
            if (savedOrderQty > 0) state.orderQuantity = savedOrderQty;

            /* ── repaint (skipped if the panel isn't mounted yet) ── */
            if (!cacheElements()) return;
            bindEvents();
            updateImage(set.image, set.label);
            renderSizeCheckboxes();
            setUnit(unit); // → renderTable() → renderQuantities()
        } catch (err) {
            console.warn("[TPStep2] loadData skipped:", err);
        }
    }

    window.TPStep2 = { init, getData, loadData, setOrderQuantity };
})();