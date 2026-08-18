/**
 * resources/js/step-3.js
 * Tech Pack Builder — Step 3: Trims
 * Exposes window.TPStep3 with init(), reset(), getPayload().
 */

window.TPStep3 = (function () {

    const TRIM_CATEGORIES = [
        { key: 'zippers', label: 'Zippers', image: 'zippers', children: [
            { key: 'nylon', label: 'Nylon', image: 'zippers-nylon' },
            { key: 'pullers', label: 'Pullers', image: 'zippers-nylon' },
            { key: 'metal', label: 'Metal', image: 'zippers-metal' }
        ]},
        { key: 'buttons', label: 'Buttons', image: 'buttons', children: [
            { key: 'metal', label: 'Metal', image: 'buttons-metal' },
            { key: 'plastic', label: 'Plastic', image: 'buttons-plastic' },
            { key: 'snap', label: 'Snap-Buttons', image: 'buttons-snap' }
        ]},
        { key: 'hooks', label: 'Hooks', image: 'hooks', children: [
            { key: 'metal', label: 'Metal', image: 'hooks-metal' },
            { key: 'plastic', label: 'Plastic', image: 'hooks-plastic' }
        ]},
        { key: 'shoulder_pad', label: 'Shoulder Pad', image: 'shoulder-pad', children: [] },
        { key: 'elastics', label: 'Elastics', image: 'elastics', children: [] },
        { key: 'rubber_badge', label: 'Rubber Badge', image: 'rubber-badge', children: [] },
        { key: 'fabric_badge', label: 'Fabric Badge', image: 'fabric-badge', children: [] },
        { key: 'eyelets', label: 'Eyelets', image: 'eyelets', children: [] },
        { key: 'tipping', label: 'Tipping', image: 'tipping', children: [
            { key: 'rubber', label: 'Rubber', image: 'tipping-rubber' },
            { key: 'metal', label: 'Metal', image: 'tipping-metal' }
        ]}
    ];

    const TRIM_IMAGES = {
        'zippers': 'zipper-metal',
        'zippers-nylon': 'zipper-nylon',
        'zippers-metal': 'zipper-metal',
        'buttons': 'span-btn',
        'buttons-metal': 'metal-btn',
        'buttons-plastic': 'plastic-btn',
        'buttons-snap': 'snap-btn2',
        'hooks': 'metal-hooks',
        'hooks-metal': 'metal-hooks',
        'hooks-plastic': 'plastic-hooks',
        'shoulder-pad': 'shoulder-pad',
        'elastics': 'elastics',
        'rubber-badge': 'rubber-badge',
        'fabric-badge': 'fabric-badge',
        'eyelets': 'eyelets',
        'tipping': 'metal-tipping',
        'tipping-rubber': 'plastic-tipping',
        'tipping-metal': 'metal-tipping'
    };

    var IMAGE_BASE = '/images/';
    var IMAGE_EXT = '.jpeg';
    var DUMMY_IMAGE = '/images/dummy-image.png';

    function imageSrc(imageKey) {
        var filename = TRIM_IMAGES[imageKey];
        return filename ? (IMAGE_BASE + filename + IMAGE_EXT) : DUMMY_IMAGE;
    }

    var expanded = new Set();
    var selections = {};
    var uploads = {};

    function init() {
        expanded = new Set();
        selections = {};
        uploads = {};
        render();
    }

    function reset() {
        init();
    }

    function getPayload() {
        var selectedTrims = Object.keys(selections).map(function (k) {
            var row = selections[k];
            return {
                category: row.category,
                categoryLabel: row.categoryLabel,
                option: row.option,
                optionLabel: row.optionLabel
            };
        });

        var referenceUploads = Object.keys(uploads).map(function (catKey) {
            var u = uploads[catKey];
            return {
                category: catKey,
                uploadedImage: u.image,
                uploadedFileName: u.fileName
            };
        });

        return {
            selectedTrims: selectedTrims,
            referenceUploads: referenceUploads
        };
    }

    function render() {
        var container = document.getElementById('tp-step3-content');
        if (!container) return;

        var html = '<div class="tp-trims">';
        for (var i = 0; i < TRIM_CATEGORIES.length; i++) {
            html += renderCategory(TRIM_CATEGORIES[i]);
        }
        html += '</div>';

        container.innerHTML = html;
        bindEvents(container);
    }

    function renderCategory(cat) {
        var isOpen = expanded.has(cat.key);
        var hasChildren = cat.children.length > 0;
        var selectedCount = countSelectedInCategory(cat.key);

        var optionsHtml = '';
        if (hasChildren) {
            for (var i = 0; i < cat.children.length; i++) {
                optionsHtml += renderOption(cat, cat.children[i]);
            }
        } else {
            optionsHtml += renderOption(cat, null);
        }

        var countHtml = selectedCount > 0
            ? '<span class="tp-trim-count">' + selectedCount + '</span>'
            : '';

        return (
            '<div class="tp-trim-cat ' + (isOpen ? 'is-open' : '') + '" data-cat="' + cat.key + '">' +
                '<button type="button" class="tp-trim-cat-head" data-toggle-cat="' + cat.key + '">' +
                    imageTileHTML(cat.image, 'sm', cat.label) +
                    '<span class="tp-trim-cat-label">' + cat.label + '</span>' +
                    countHtml +
                    '<svg class="tp-trim-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
                        '<path d="M6 9l6 6 6-6"></path>' +
                    '</svg>' +
                '</button>' +
                '<div class="tp-trim-cat-body" ' + (isOpen ? '' : 'hidden') + '>' +
                    '<div class="tp-trim-options-left">' + optionsHtml + '</div>' +
                    '<div class="tp-trim-upload-right">' + renderUploadTile(cat) + '</div>' +
                '</div>' +
            '</div>'
        );
    }

    function renderOption(cat, child) {
        var optionKey = child ? (cat.key + '.' + child.key) : cat.key;
        var label = child ? child.label : cat.label;
        var image = child ? child.image : cat.image;
        var isChecked = !!selections[optionKey];
        var childKey = child ? child.key : '';
        var childLabel = child ? child.label : '';

        return (
            '<label class="tp-trim-option ' + (isChecked ? 'is-checked' : '') + '" data-option="' + optionKey + '">' +
                '<input type="checkbox" data-select-option="' + optionKey + '" ' +
                    'data-cat-key="' + cat.key + '" data-cat-label="' + cat.label + '" ' +
                    'data-child-key="' + childKey + '" data-child-label="' + childLabel + '" ' +
                    (isChecked ? 'checked' : '') + ' />' +
                imageTileHTML(image, 'lg', label) +
                '<span class="tp-trim-option-label">' + label + '</span>' +
            '</label>'
        );
    }

    function imageTileHTML(imageKey, size, label) {
        return (
            '<span class="tp-trim-img tp-trim-img-' + size + '" data-image-key="' + imageKey + '">' +
                '<img src="' + imageSrc(imageKey) + '" alt="' + label + '" loading="lazy" ' +
                    'onerror="this.onerror=null;this.src=\'' + DUMMY_IMAGE + '\';" />' +
            '</span>'
        );
    }

    function renderUploadTile(cat) {
        var inputId = 'tp-upload-' + cat.key;
        var upload = uploads[cat.key];

        var inputHtml = '<input type="file" accept="image/*" id="' + inputId + '" class="tp-trim-upload-input" data-upload-option="' + cat.key + '" hidden />';

        if (upload) {
            return (
                '<div class="tp-trim-upload-tile has-file" data-upload-tile="' + cat.key + '">' +
                    inputHtml +
                    '<button type="button" class="tp-trim-upload-remove" data-remove-upload="' + cat.key + '" title="Remove">&times;</button>' +
                    '<label for="' + inputId + '" class="tp-trim-img tp-trim-img-lg tp-trim-upload-preview-img">' +
                        '<img src="' + upload.image + '" alt="' + upload.fileName + '" />' +
                    '</label>' +
                    '<span class="tp-trim-option-label tp-trim-upload-filename" title="' + upload.fileName + '">' +
                        upload.fileName +
                    '</span>' +
                '</div>'
            );
        }

        return (
            '<div class="tp-trim-upload-tile" data-upload-tile="' + cat.key + '">' +
                inputHtml +
                '<label for="' + inputId + '" class="tp-trim-img tp-trim-img-lg tp-trim-upload-dashed">' +
                    '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
                        '<path d="M12 16V4M12 4l-4 4M12 4l4 4"></path>' +
                        '<path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>' +
                    '</svg>' +
                '</label>' +
                '<label for="' + inputId + '" class="tp-trim-option-label tp-trim-upload-cta">Upload your own</label>' +
            '</div>'
        );
    }

    function bindEvents(container) {
        var toggleButtons = container.querySelectorAll('[data-toggle-cat]');
        toggleButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var key = btn.getAttribute('data-toggle-cat');
                if (expanded.has(key)) {
                    expanded.delete(key);
                } else {
                    expanded.add(key);
                }
                render();
            });
        });

        var selectInputs = container.querySelectorAll('[data-select-option]');
        selectInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                var optionKey = input.getAttribute('data-select-option');
                var catKey = input.getAttribute('data-cat-key');

                if (input.checked) {
                    Object.keys(selections).forEach(function (key) {
                        if (key === catKey || key.indexOf(catKey + '.') === 0) {
                            delete selections[key];
                        }
                    });

                    selections[optionKey] = {
                        category: catKey,
                        categoryLabel: input.getAttribute('data-cat-label'),
                        option: input.getAttribute('data-child-key') || null,
                        optionLabel: input.getAttribute('data-child-label') || null
                    };
                } else {
                    delete selections[optionKey];
                }
                render();
            });
        });

        var uploadInputs = container.querySelectorAll('[data-upload-option]');
        uploadInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                var catKey = input.getAttribute('data-upload-option');
                var file = input.files && input.files[0];
                if (!file) return;

                var reader = new FileReader();
                reader.onload = function (e) {
                    uploads[catKey] = {
                        image: e.target.result,
                        fileName: file.name
                    };
                    render();
                };
                reader.readAsDataURL(file);
            });
        });

        var removeButtons = container.querySelectorAll('[data-remove-upload]');
        removeButtons.forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var catKey = btn.getAttribute('data-remove-upload');
                delete uploads[catKey];
                render();
            });
        });
    }

    function countSelectedInCategory(catKey) {
        return Object.keys(selections).filter(function (k) {
            return k === catKey || k.indexOf(catKey + '.') === 0;
        }).length;
    }

    document.addEventListener('DOMContentLoaded', init);

    return {
        init: init,
        reset: reset,
        getPayload: getPayload
    };
})();