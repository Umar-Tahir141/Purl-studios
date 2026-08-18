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
            image: "/images/boxyfit-shirt-measurements.PNG",
            rows: [
                {
                    key: "total_length",
                    label: "Total Length",
                    values: {
                        XS: 25.5,
                        S: 26.5,
                        M: 27.25,
                        L: 28.0,
                        XL: 28.75,
                        XXL: 29.5,
                    },
                },
                {
                    key: "chest_width",
                    label: "Chest Width",
                    values: {
                        XS: 23.25,
                        S: 23.5,
                        M: 24.0,
                        L: 24.5,
                        XL: 24.75,
                        XXL: 25.25,
                    },
                },
                {
                    key: "bottom_width",
                    label: "Bottom Width",
                    values: {
                        XS: 23.25,
                        S: 23.5,
                        M: 24.0,
                        L: 24.5,
                        XL: 24.75,
                        XXL: 25.25,
                    },
                },
                {
                    key: "sleeve_length",
                    label: "Sleeve Length",
                    values: {
                        XS: 8.25,
                        S: 8.75,
                        M: 9.0,
                        L: 9.5,
                        XL: 9.75,
                        XXL: 10.25,
                    },
                },
                {
                    key: "armhole",
                    label: "Armhole",
                    values: {
                        XS: 9.5,
                        S: 9.75,
                        M: 9.75,
                        L: 10.0,
                        XL: 10.25,
                        XXL: 10.5,
                    },
                },
                {
                    key: "sleeve_opening",
                    label: "Sleeve Opening",
                    values: {
                        XS: 8.25,
                        S: 8.5,
                        M: 8.75,
                        L: 8.75,
                        XL: 9.0,
                        XXL: 9.25,
                    },
                },
                {
                    key: "neck_rib_length",
                    label: "Neck Rib Length",
                    values: {
                        XS: 0.75,
                        S: 0.75,
                        M: 0.75,
                        L: 0.75,
                        XL: 0.75,
                        XXL: 0.75,
                    },
                },
                {
                    key: "neck_opening",
                    label: "Neck Opening",
                    values: {
                        XS: 7.0,
                        S: 7.0,
                        M: 7.0,
                        L: 7.0,
                        XL: 7.0,
                        XXL: 7.0,
                    },
                },
                {
                    key: "shoulder_to_shoulder",
                    label: "Shoulder-to-Shoulder",
                    values: {
                        XS: 22.75,
                        S: 23.25,
                        M: 23.5,
                        L: 24.0,
                        XL: 24.5,
                        XXL: 24.75,
                    },
                },
            ],
        },
        regularfit: {
            label: "Regular Fit",
            image: "/images/regularfit-shirt-measurements.png",
            rows: [
                {
                    key: "total_length",
                    label: "Total Length",
                    values: {
                        XS: 25.5,
                        S: 26.5,
                        M: 27.25,
                        L: 28.0,
                        XL: 28.75,
                        XXL: 29.5,
                    },
                },
                {
                    key: "chest_width",
                    label: "Chest Width",
                    values: {
                        XS: 17.75,
                        S: 19.0,
                        M: 20.0,
                        L: 21.25,
                        XL: 22.5,
                        XXL: 23.5,
                    },
                },
                {
                    key: "bottom_width",
                    label: "Bottom Width",
                    values: {
                        XS: 17.75,
                        S: 19.0,
                        M: 20.0,
                        L: 21.25,
                        XL: 22.5,
                        XXL: 23.5,
                    },
                },
                {
                    key: "sleeve_length",
                    label: "Sleeve Length",
                    values: {
                        XS: 7.0,
                        S: 7.5,
                        M: 7.75,
                        L: 8.25,
                        XL: 8.75,
                        XXL: 9.0,
                    },
                },
                {
                    key: "armhole",
                    label: "Armhole",
                    values: {
                        XS: 8.75,
                        S: 9.0,
                        M: 9.5,
                        L: 9.75,
                        XL: 10.25,
                        XXL: 10.75,
                    },
                },
                {
                    key: "sleeve_opening",
                    label: "Sleeve Opening",
                    values: {
                        XS: 6.25,
                        S: 6.5,
                        M: 6.75,
                        L: 7.0,
                        XL: 7.0,
                        XXL: 7.25,
                    },
                },
                {
                    key: "neck_rib_length",
                    label: "Neck Rib Length",
                    values: {
                        XS: 0.75,
                        S: 0.75,
                        M: 0.75,
                        L: 0.75,
                        XL: 0.75,
                        XXL: 0.75,
                    },
                },
                {
                    key: "neck_opening",
                    label: "Neck Opening",
                    values: {
                        XS: 7.0,
                        S: 7.0,
                        M: 7.0,
                        L: 7.0,
                        XL: 7.0,
                        XXL: 7.0,
                    },
                },
                {
                    key: "shoulder_to_shoulder",
                    label: "Shoulder-to-Shoulder",
                    values: {
                        XS: 14.5,
                        S: 15.75,
                        M: 17.0,
                        L: 18.0,
                        XL: 19.25,
                        XXL: 20.5,
                    },
                },
            ],
        },
        raglonfit: {
            label: "Raglan Fit",
            image: "/images/raglonfit-shirt-measurement.png",
            rows: [
                {
                    key: "total_length",
                    label: "Total Length",
                    values: {
                        XS: 25.59,
                        S: 26.38,
                        M: 27.17,
                        L: 27.95,
                        XL: 28.74,
                        XXL: 29.53,
                    },
                },
                {
                    key: "chest_width",
                    label: "Chest Width",
                    values: {
                        XS: 17.72,
                        S: 18.9,
                        M: 20.08,
                        L: 21.26,
                        XL: 22.44,
                        XXL: 23.62,
                    },
                },
                {
                    key: "bottom_width",
                    label: "Bottom Width",
                    values: {
                        XS: 17.72,
                        S: 18.9,
                        M: 20.08,
                        L: 21.26,
                        XL: 22.44,
                        XXL: 23.62,
                    },
                },
                {
                    key: "sleeve_length",
                    label: "Sleeve Length",
                    values: {
                        XS: 11.81,
                        S: 12.6,
                        M: 13.39,
                        L: 14.17,
                        XL: 14.96,
                        XXL: 15.75,
                    },
                },
                {
                    key: "armhole",
                    label: "Armhole",
                    values: {
                        XS: 11.81,
                        S: 12.4,
                        M: 12.99,
                        L: 13.58,
                        XL: 14.17,
                        XXL: 14.76,
                    },
                },
                {
                    key: "sleeve_opening",
                    label: "Sleeve Opening",
                    values: {
                        XS: 7.09,
                        S: 7.28,
                        M: 7.48,
                        L: 7.68,
                        XL: 7.87,
                        XXL: 8.07,
                    },
                },
                {
                    key: "neck_rib_length",
                    label: "Neck Rib Length",
                    values: {
                        XS: 0.79,
                        S: 0.79,
                        M: 0.79,
                        L: 0.79,
                        XL: 0.79,
                        XXL: 0.79,
                    },
                },
                {
                    key: "neck_opening",
                    label: "Neck Opening",
                    values: {
                        XS: 7.09,
                        S: 7.09,
                        M: 7.09,
                        L: 7.09,
                        XL: 7.09,
                        XXL: 7.09,
                    },
                },
                {
                    key: "front_panel_width_top",
                    label: "Front Panel Width Top",
                    values: {
                        XS: 5.51,
                        S: 5.71,
                        M: 5.91,
                        L: 6.1,
                        XL: 6.3,
                        XXL: 6.5,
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
                    values: { XS: 0.00, S: 6.69, M: 6.89, L: 7.09, XL: 7.28, XXL: 0.00 },
                },
                {
                    key: "shoulder_width",
                    label: "Shoulder Width",
                    values: { XS: 0.00, S: 16.93, M: 17.32, L: 17.72, XL: 18.11, XXL: 0.00 },
                },
                {
                    key: "half_chest",
                    label: "Half Chest (Pit to Pit)",
                    values: { XS: 17.72, S: 20.08, M: 20.87, L: 21.65, XL: 22.44, XXL: 23.62 },
                },
                {
                    key: "collar_depth",
                    label: "Collar Depth",
                    values: { XS: 0.00, S: 2.76, M: 2.83, L: 2.91, XL: 2.99, XXL: 0.00 },
                },
                {
                    key: "neck_opening",
                    label: "Neck Opening",
                    values: { XS: 7.09, S: 6.69, M: 6.89, L: 7.09, XL: 7.28, XXL: 7.09 },
                },
                {
                    key: "armhole",
                    label: "Armhole",
                    values: { XS: 11.81, S: 9.45, M: 9.84, L: 10.24, XL: 10.63, XXL: 14.76 },
                },
                {
                    key: "body_length",
                    label: "Body Length (HPS to Bottom)",
                    values: { XS: 20.59, S: 27.17, M: 27.95, L: 28.74, XL: 29.53, XXL: 29.53 },
                },
                {
                    key: "sleeve_length",
                    label: "Sleeve Length",
                    values: { XS: 11.81, S: 8.66, M: 9.06, L: 9.45, XL: 9.84, XXL: 15.75 },
                },
                {
                    key: "sleeve_opening",
                    label: "Sleeve Opening",
                    values: { XS: 7.09, S: 6.69, M: 7.09, L: 7.48, XL: 7.87, XXL: 8.07 },
                },
                {
                    key: "placket_length",
                    label: "Placket Length",
                    values: { XS: 5.51, S: 5.91, M: 6.10, L: 6.30, XL: 6.50, XXL: 6.50 },
                },
                {
                    key: "collar_point_edge",
                    label: "Collar Point / Edge",
                    values: { XS: 0.00, S: 2.76, M: 2.83, L: 2.91, XL: 2.99, XXL: 0.00 },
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
        { key: "collar_width", label: "Collar Width", values: { XS: 0.00, S: 7.48, M: 7.68, L: 7.87, XL: 8.07, XXL: 0.00 } },
        { key: "shoulder_width", label: "Shoulder Width", values: { XS: 0.00, S: 22.44, M: 23.23, L: 24.02, XL: 24.80, XXL: 0.00 } },
        { key: "half_chest", label: "Half Chest", values: { XS: 0.00, S: 23.62, M: 24.41, L: 25.20, XL: 25.98, XXL: 0.00 } },
        { key: "collar_depth", label: "Collar Depth", values: { XS: 0.00, S: 2.95, M: 3.03, L: 3.11, XL: 3.19, XXL: 0.00 } },
        { key: "neck_opening", label: "Neck Opening", values: { XS: 0.00, S: 7.48, M: 7.68, L: 7.87, XL: 8.07, XXL: 0.00 } },
        { key: "armhole", label: "Armhole", values: { XS: 0.00, S: 10.83, M: 11.61, L: 11.61, XL: 12.01, XXL: 0.00 } },
        { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 0.00, S: 28.35, M: 29.13, L: 29.92, XL: 30.71, XXL: 0.00 } },
        { key: "sleeve_length", label: "Sleeve Length", values: { XS: 0.00, S: 9.45, M: 9.84, L: 10.24, XL: 10.63, XXL: 0.00 } },
        { key: "sleeve_opening", label: "Sleeve Opening", values: { XS: 0.00, S: 7.87, M: 8.07, L: 8.27, XL: 8.46, XXL: 0.00 } },
        { key: "placket_length", label: "Placket Length", values: { XS: 0.00, S: 5.51, M: 5.71, L: 5.91, XL: 6.10, XXL: 0.00 } },
        { key: "collar_point_edge", label: "Collar Point / Edge", values: { XS: 0.00, S: 2.95, M: 3.03, L: 3.11, XL: 3.19, XXL: 0.00 } },
    ],
},
        // NEW — converted from the "Men's Raglan Polo Shirt" spec
        // sheet. Only S–XL were supplied, so XS/XXL are left at 0.00.
        polo_raglan: {
            label: "Polo Raglan",
            image: "/images/raglan-polo-measurement.jpeg",
            rows: [
                { key: "collar_width", label: "Collar Width", values: { XS: 0.00, S: 6.89, M: 7.09, L: 7.28, XL: 7.48, XXL: 0.00 } },
                { key: "raglan_seam_length", label: "Raglan Seam Length", values: { XS: 0.00, S: 9.84, M: 10.24, L: 10.63, XL: 11.02, XXL: 0.00 } },
                { key: "half_chest", label: "Half Chest (Pit to Pit)", values: { XS: 0.00, S: 20.47, M: 21.26, L: 22.05, XL: 22.83, XXL: 0.00 } },
                { key: "collar_depth", label: "Collar Depth", values: { XS: 0.00, S: 2.76, M: 2.83, L: 2.91, XL: 2.99, XXL: 0.00 } },
                { key: "neck_opening", label: "Neck Opening", values: { XS: 0.00, S: 6.89, M: 7.09, L: 7.28, XL: 7.48, XXL: 0.00 } },
                { key: "armhole", label: "Armhole", values: { XS: 0.00, S: 9.65, M: 10.04, L: 10.43, XL: 10.83, XXL: 0.00 } },
                { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 0.00, S: 26.77, M: 27.56, L: 28.35, XL: 29.13, XXL: 0.00 } },
                { key: "raglan_sleeve_length", label: "Raglan Sleeve Length", values: { XS: 0.00, S: 14.17, M: 14.57, L: 14.96, XL: 15.35, XXL: 0.00 } },
                { key: "sleeve_opening", label: "Sleeve Opening", values: { XS: 0.00, S: 6.69, M: 7.09, L: 7.28, XL: 7.48, XXL: 0.00 } },
                { key: "placket_length", label: "Placket Length", values: { XS: 0.00, S: 5.12, M: 5.31, L: 5.51, XL: 5.71, XXL: 0.00 } },
                { key: "collar_point_edge", label: "Collar Point / Edge", values: { XS: 0.00, S: 2.76, M: 2.83, L: 2.91, XL: 2.99, XXL: 0.00 } },
            ],
        },
        longseleevefit: {
            label: "Long Sleeve Regular",
            image: "/images/longsleeve-measurement-techpeck.jpeg",
            rows: [
                {
                    key: "total_length",
                    label: "Total Length",
                    values: {
                        XS: 20.59,
                        S: 26.38,
                        M: 27.17,
                        L: 27.95,
                        XL: 28.74,
                        XXL: 29.53,
                    },
                },
                {
                    key: "chest_width",
                    label: "Chest Width",
                    values: {
                        XS: 17.72,
                        S: 18.9,
                        M: 20.08,
                        L: 21.26,
                        XL: 22.44,
                        XXL: 23.62,
                    },
                },
                {
                    key: "bottom_width",
                    label: "Bottom Width",
                    values: {
                        XS: 17.72,
                        S: 18.9,
                        M: 20.08,
                        L: 21.26,
                        XL: 22.44,
                        XXL: 23.62,
                    },
                },
                {
                    key: "sleeve_length",
                    label: "Sleeve Length",
                    values: {
                        XS: 11.81,
                        S: 12.6,
                        M: 13.39,
                        L: 14.17,
                        XL: 14.96,
                        XXL: 15.75,
                    },
                },
                {
                    key: "armhole",
                    label: "Armhole",
                    values: {
                        XS: 11.81,
                        S: 12.4,
                        M: 12.99,
                        L: 13.58,
                        XL: 14.17,
                        XXL: 14.76,
                    },
                },
                {
                    key: "sleeve_opening",
                    label: "Sleeve Opening",
                    values: {
                        XS: 7.09,
                        S: 7.28,
                        M: 7.48,
                        L: 7.68,
                        XL: 7.87,
                        XXL: 8.07,
                    },
                },
                {
                    key: "neck_rib_length",
                    label: "Neck Rib Length",
                    values: {
                        XS: 0.79,
                        S: 0.79,
                        M: 0.79,
                        L: 0.79,
                        XL: 0.79,
                        XXL: 0.79,
                    },
                },
                {
                    key: "neck_opening",
                    label: "Neck Opening",
                    values: {
                        XS: 7.09,
                        S: 7.09,
                        M: 7.09,
                        L: 7.09,
                        XL: 7.09,
                        XXL: 7.09,
                    },
                },
                {
                    key: "front_panel_width_top",
                    label: "Front Panel Width Top",
                    values: {
                        XS: 5.51,
                        S: 5.71,
                        M: 5.91,
                        L: 6.1,
                        XL: 6.3,
                        XXL: 6.5,
                    },
                },
            ],
        },

        // UPDATED — converted from the latest "Men's Hoodie" spec
        // sheet. Only S–XL were supplied, so XS/XXL are left at 0.00.
        // Row set replaced entirely (old rows are gone).
        
        hoodiefit: {
    label: "Hoodie",
    image: "/images/hoodie-measurement.jpeg",
    rows: [
        { key: "shoulder_width", label: "Shoulder Width", values: { XS: 0.00, S: 18.11, M: 18.90, L: 19.69, XL: 20.47, XXL: 0.00 } },
        { key: "half_chest", label: "Half Chest", values: { XS: 0.00, S: 21.26, M: 22.05, L: 22.83, XL: 23.62, XXL: 0.00 } },
        { key: "half_bottom", label: "Half Bottom / Hem", values: { XS: 0.00, S: 16.93, M: 17.72, L: 18.50, XL: 19.29, XXL: 0.00 } },
        { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 0.00, S: 26.38, M: 27.17, L: 27.95, XL: 28.74, XXL: 0.00 } },
        { key: "sleeve_length", label: "Sleeve Length", values: { XS: 0.00, S: 24.41, M: 24.80, L: 25.20, XL: 25.59, XXL: 0.00 } },
        { key: "hood_width", label: "Hood Width", values: { XS: 0.00, S: 10.24, M: 10.43, L: 10.63, XL: 10.83, XXL: 0.00 } },
        { key: "hood_height", label: "Hood Height", values: { XS: 0.00, S: 13.78, M: 13.98, L: 14.17, XL: 14.37, XXL: 0.00 } },
        { key: "bicep_width", label: "Bicep Width", values: { XS: 0.00, S: 8.66, M: 9.06, L: 9.45, XL: 9.84, XXL: 0.00 } },
        { key: "cuff_opening_half", label: "Cuff Opening (Half)", values: { XS: 0.00, S: 3.74, M: 3.94, L: 4.13, XL: 4.33, XXL: 0.00 } },
    ],
},
        zipHoodie: {
    label: "Zip hoodie",
    image: "/images/zipper-hoodie-measurement.jpeg",
    rows: [
        { key: "shoulder_width", label: "Shoulder Width", values: { XS: 0.00, S: 18.11, M: 18.90, L: 19.69, XL: 20.47, XXL: 0.00 } },
        { key: "half_chest", label: "Half Chest", values: { XS: 0.00, S: 21.26, M: 22.05, L: 22.83, XL: 23.62, XXL: 0.00 } },
        { key: "half_bottom", label: "Half Bottom / Hem", values: { XS: 0.00, S: 16.93, M: 17.72, L: 18.50, XL: 19.29, XXL: 0.00 } },
        { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 0.00, S: 26.38, M: 27.17, L: 27.95, XL: 28.74, XXL: 0.00 } },
        { key: "sleeve_length", label: "Sleeve Length", values: { XS: 0.00, S: 24.41, M: 24.80, L: 25.20, XL: 25.59, XXL: 0.00 } },
        { key: "hood_width", label: "Hood Width", values: { XS: 0.00, S: 10.24, M: 10.43, L: 10.63, XL: 10.83, XXL: 0.00 } },
        { key: "hood_height", label: "Hood Height", values: { XS: 0.00, S: 13.78, M: 13.98, L: 14.17, XL: 14.37, XXL: 0.00 } },
        { key: "bicep_width", label: "Bicep / Upper Sleeve Width", values: { XS: 0.00, S: 8.66, M: 9.06, L: 9.45, XL: 9.84, XXL: 0.00 } },
        { key: "cuff_opening_half", label: "Sleeve Opening / Cuff (Half)", values: { XS: 0.00, S: 3.74, M: 3.94, L: 4.13, XL: 4.33, XXL: 0.00 } },
    ],
},
        dropshoulderfit: {
            label: "Drop Shoulder Regular",
            image: "/images/dropshoulder-measurement-techpeck.jpeg",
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
                    },
                },
                {
                    key: "shoulder_length",
                    label: "Shoulder Length",
                    values: { XS: 8.66, S: 9.06, M: 9.45, L: 9.84, XL: 10.24 },
                },
                {
                    key: "sleeve_length",
                    label: "Sleeve Length",
                    values: { XS: 8.27, S: 8.66, M: 9.06, L: 9.45, XL: 9.84 },
                },
                {
                    key: "sleeve_opening",
                    label: "Sleeve Opening",
                    values: { XS: 7.48, S: 7.87, M: 8.27, L: 8.66, XL: 9.06 },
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
                    },
                },
                {
                    key: "neck_width",
                    label: "Neck Width",
                    values: { XS: 7.09, S: 7.28, M: 7.48, L: 7.68, XL: 7.87 },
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
        { key: "collar_width", label: "Collar Width", values: { XS: 0.00, S: 7.48, M: 7.68, L: 7.87, XL: 8.07, XXL: 0.00 } },
        { key: "shoulder_width", label: "Shoulder Width", values: { XS: 0.00, S: 22.44, M: 23.23, L: 24.02, XL: 24.80, XXL: 0.00 } },
        { key: "half_chest", label: "Half Chest", values: { XS: 0.00, S: 23.62, M: 24.41, L: 25.20, XL: 25.98, XXL: 0.00 } },
        { key: "collar_depth", label: "Collar Depth", values: { XS: 0.00, S: 2.95, M: 3.03, L: 3.11, XL: 3.19, XXL: 0.00 } },
        { key: "neck_opening", label: "Neck Opening", values: { XS: 0.00, S: 7.48, M: 7.68, L: 7.87, XL: 8.07, XXL: 0.00 } },
        { key: "armhole", label: "Armhole", values: { XS: 0.00, S: 10.83, M: 11.02, L: 11.61, XL: 12.01, XXL: 0.00 } },
        { key: "body_length", label: "Body Length (HPS to Bottom)", values: { XS: 0.00, S: 28.35, M: 29.13, L: 29.92, XL: 30.71, XXL: 0.00 } },
        { key: "sleeve_length", label: "Sleeve Length", values: { XS: 0.00, S: 9.45, M: 9.84, L: 10.24, XL: 10.63, XXL: 0.00 } },
        { key: "sleeve_opening", label: "Sleeve Opening", values: { XS: 0.00, S: 7.87, M: 8.07, L: 8.27, XL: 8.46, XXL: 0.00 } },
        { key: "placket_length", label: "Placket Length", values: { XS: 0.00, S: 5.51, M: 5.71, L: 5.91, XL: 6.10, XXL: 0.00 } },
        { key: "collar_point_edge", label: "Collar Point Edge", values: { XS: 0.00, S: 2.95, M: 3.03, L: 3.11, XL: 3.19, XXL: 0.00 } },
    ],
},
    };

    /* ═══════════════════════════════════════════════════════
       PLACEHOLDER ALIASES
       ═══════════════════════════════════════════════════════
       V Neck, Drop Shoulder (Oversized/Raglan), Long Sleeve
       (Oversized/Raglan) and the brand-new Sweatshirt don't have
       their own measured spec sheets yet. Rather than leave them
       broken, each style reuses the matching T-shirt chart as a
       starting point:
         Regular  -> regularfit
         Oversized -> boxyfit
         Raglan    -> raglonfit
       Swap any of these out for real numbers the moment you have
       them — nothing else in the code needs to change, just replace
       the object below with real `rows`/`image` data.
       ═══════════════════════════════════════════════════════ */

    MEASUREMENT_SETS.vneck_regular = {
        label: "V-Neck Regular",
        image: "/images/vneck-shirt-measurements.png",
        rows: MEASUREMENT_SETS.regularfit.rows,
    };
    MEASUREMENT_SETS.vneck_oversized = {
        label: "V-Neck Oversized",
        image: "/images/vneck-shirt-measurements.png",
        rows: MEASUREMENT_SETS.boxyfit.rows,
    };
    MEASUREMENT_SETS.vneck_raglan = {
        label: "V-Neck Raglan",
        image: "/images/vneck-shirt-measurements.png",
        rows: MEASUREMENT_SETS.raglonfit.rows,
    };

    MEASUREMENT_SETS.dropshoulder_oversized = {
        label: "Drop Shoulder Oversized",
        image: "/images/dropshoulder-measurement-techpeck.jpeg",
        rows: MEASUREMENT_SETS.boxyfit.rows,
    };
    MEASUREMENT_SETS.dropshoulder_raglan = {
        label: "Drop Shoulder Raglan",
        image: "/images/dropshoulder-measurement-techpeck.jpeg",
        rows: MEASUREMENT_SETS.raglonfit.rows,
    };

    MEASUREMENT_SETS.longsleeve_oversized = {
        label: "Long Sleeve Oversized",
        image: "/images/longsleeve-measurement-techpeck.jpeg",
        rows: MEASUREMENT_SETS.boxyfit.rows,
    };
    MEASUREMENT_SETS.longsleeve_raglan = {
        label: "Long Sleeve Raglan",
        image: "/images/longsleeve-measurement-techpeck.jpeg",
        rows: MEASUREMENT_SETS.raglonfit.rows,
    };

    MEASUREMENT_SETS.sweatshirt_regular = {
        label: "Sweatshirt Regular",
        image: "/images/regularfit-shirt-measurements.png",
        rows: MEASUREMENT_SETS.regularfit.rows,
    };
    MEASUREMENT_SETS.sweatshirt_oversized = {
        label: "Sweatshirt Oversized",
        image: "/images/boxyfit-shirt-measurements.PNG",
        rows: MEASUREMENT_SETS.boxyfit.rows,
    };
    MEASUREMENT_SETS.sweatshirt_raglan = {
        label: "Sweatshirt Raglan",
        image: "/images/raglonfit-shirt-measurement.png",
        rows: MEASUREMENT_SETS.raglonfit.rows,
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
     * immediately, and every existing row gets a 0.00 placeholder
     * value for it so the user can fill it in.
     */
    function handleAddSize(inputEl) {
        const raw = inputEl.value.trim();
        if (!raw) return;

        const size = raw.toUpperCase();

        if (state.allSizes.includes(size)) {
            // Already exists — just make sure it's checked/visible.
            state.selectedSizes.add(size);
            inputEl.value = "";
            renderSizeCheckboxes();
            renderTable();
            return;
        }

        state.allSizes.push(size);
        state.selectedSizes.add(size);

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
        }
    }

    function getData() {
        return {
            variant: state.variantKey,
            unit: state.unit,
            selectedSizes: Array.from(state.selectedSizes),
            measurements: state.rows.map((r) => ({
                key: r.key,
                label: r.label,
                values_in: { ...r.values },
            })),
        };
    }

    window.TPStep2 = { init, getData };
})();