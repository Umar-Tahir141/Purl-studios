<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Generated diagram images, keyed by variant
    |--------------------------------------------------------------------------
    |
    | These are the pre-labelled (A/B/C/D…) reference diagrams the builder
    | shows the customer. Keyed by the exact variant string the step modules
    | save into getData().variant — techpack_step_2_data.variant for the size
    | chart and techpack_step_4_data.variant for construction.
    |
    | Single source of truth for:
    |   - resources/js/step-2.js   → MEASUREMENT_SETS[key].image
    |   - resources/js/step-4.js   → construction chart images
    |   - resources/views/faculty/techpack-sheet.blade.php  (rendered sheet)
    |   - FacultyDashboardController::downloadFolder()      (ZIP export)
    |
    | If either JS file's image paths ever change, mirror the change here.
    | A missing/unrecognised key simply resolves to null and the diagram is
    | skipped — never an error.
    |
    */

    'measurement_images' => [
        'boxyfit'                => '/images/boxyfit-shirt-measurements.png',
        'regularfit'             => '/images/regularfit-shirt-measurements.png',
        'raglonfit'              => '/images/raglonfit-shirt-measurement.png',
        'polofit'                => '/images/polo-shirt-measurements.jpeg',
        'polo_oversized'         => '/images/polo-oversized-measurement.jpeg',
        'polo_raglan'            => '/images/polo-raglan-measurements.jpeg',
        'longseleevefit'         => '/images/longsleeve-measurement-techpeck.png',
        'longsleeve_oversized'   => '/images/longsleeve-oversized-measurement.png',
        'longsleeve_raglan'      => '/images/longsleeve-raglan-measurement.jpg',
        'hoodiefit'              => '/images/hoodie-measurement.jpeg',
        'zipHoodie'              => '/images/zipper-hoodie-measurement.jpeg',
        'dropshoulderfit'        => '/images/dropshoulder-measurement-techpeck.png',
        'dropshoulder_oversized' => '/images/dropshoulder-measurement-techpeck.jpg',
        'dropshoulder_raglan'    => '/images/dropshoulder-raglan-measurement-techpeck.jpeg',
        'sweatpantsfit'          => '/images/sweatpants-measurements.png',
        'joggersfit'             => '/images/joggers-measurements.jpeg',
        'shortsfit'              => '/images/shorts-measurements.jpeg',
        'tanktopfit'             => '/images/tank-top-measurements.jpeg',
        'vneck_regular'          => '/images/vneck-measurement-techpeck.png',
        'vneck_oversized'        => '/images/vneck-measurement-techpeckO.png',
        'vneck_raglan'           => '/images/raglan-vneck-measurement.jpeg',
        'sweatshirt_regular'     => '/images/Sweatshirt-regular-measurements.jpg',
        'sweatshirt_oversized'   => '/images/Sweatshirt-oversized-measurements.jpg',
        'sweatshirt_raglan'      => '/images/raglonfit-shirt-measurement-sweat.jpeg',
    ],

    'construction_images' => [
        'regularfit'             => '/images/T-regularfit-chart.png',
        'boxyfit'                => '/images/boxyfit-construction.jpeg',
        'raglonfit'              => '/images/T-raglanfit-chart.png',
        'polofit'                => '/images/polo-regular-con.png',
        'polo_oversized'         => '/images/polo-oversize-con.png',
        'polo_raglan'            => '/images/polo-raglan-con.png',
        'longseleevefit'         => '/images/long-sleeve-con.png',
        'longsleeve_oversized'   => '/images/longsleeve-oversized-construction.jpeg',
        'longsleeve_raglan'      => '/images/longsleeve-vneck-construction.jpeg',
        'hoodiefit'              => '/images/hoodie-con.png',
        'zipHoodie'              => '/images/zipper-hoodie-con.png',
        'sweatshirt_regular'     => '/images/sweatshirt-regular-con.png',
        'sweatshirt_oversized'   => '/images/sweatshirt-oversize-con.png',
        'sweatshirt_raglan'      => '/images/sweatshirt-raglan-con.png',
        'vneck_regular'          => '/images/vneck-regular-con.png',
        'vneck_oversized'        => '/images/vneck-oversized-con.png',
        'vneck_raglan'           => '/images/vneck-raglan-con.png',
        'dropshoulderfit'        => '/images/dropshoulder-regular-chart.png',
        'dropshoulder_oversized' => '/images/dropshoulder-oversized-chart.png',
        'dropshoulder_raglan'    => '/images/dropshoulder-raglan-con.png',
        'tanktopfit'             => '/images/tank-con.png',
        'sweatpantsfit'          => '/images/sweatpant-con.png',
        'joggersfit'             => '/images/jogger-con.png',
        'shortsfit'              => '/images/sweatshort-con.png',
    ],

    /*
    | Nominal width (cm) of Step 4's square artwork-placement canvas.
    | Mirrors GARMENT_WIDTH_CM in resources/js/step-4.js — every saved
    | horizontalCm/verticalCm/widthCm/heightCm is relative to this square.
    */
    'placement_canvas_cm' => 55,

];
