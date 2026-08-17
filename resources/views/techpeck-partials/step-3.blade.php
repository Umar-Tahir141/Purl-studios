{{-- resources/views/techpeck-partials/step-3.blade.php --}}
{{-- Tech Pack Builder — STEP 3: Trims --}}
{{-- Rendered/controlled entirely by resources/js/step-3.js (window.TPStep3) --}}

<div class="tp-panel" data-panel="washes">

    <div class="tp-panel-head">
        <h3>Trims</h3>
        <p>Define wash type, finish treatment, and hand-feel specs for this product.</p>
    </div>

    <div id="tp-step3-content"></div>

</div>

<style>
.tp-trims {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.tp-trim-cat {
    border: 1px solid var(--border-color, #e5e5e5);
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
}

.tp-trim-cat.is-open {
    border-color: var(--purple-main, #7c3aed);
}

.tp-trim-cat-head {
    font-family: 'poppins';
    width: 100%;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    background: transparent;
    border: none;
    cursor: pointer;
    text-align: left;
    font-size: 18px;
    font-weight: 600;
    color: #1a1a1a;
}

.tp-trim-cat-head:hover {
    background: #fafafa;
}

.tp-trim-cat-label {
    flex: 1;
}

.tp-trim-count {
    background: var(--purple-main, #7c3aed);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    border-radius: 999px;
    padding: 2px 9px;
    line-height: 19px;
}

.tp-trim-chevron {
    transition: transform .15s ease;
    color: #999;
    flex-shrink: 0;
}

.tp-trim-cat.is-open .tp-trim-chevron {
    transform: rotate(180deg);
    color: var(--purple-main, #7c3aed);
}

.tp-trim-cat-body {
    padding: 6px 16px 18px;
    display: flex;
    align-items: flex-start;
    gap: 18px;
    border-top: 1px solid #f0f0f0;
}

.tp-trim-cat-body[hidden] {
    display: none !important;
}

.tp-trim-options-left {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 14px;
}

.tp-trim-upload-right {
    flex-shrink: 0;
    padding-left: 18px;
    border-left: 1px solid #f0f0f0;
}

.tp-trim-option {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 14px 10px;
    border: 1.5px solid #ececec;
    border-radius: 10px;
    cursor: pointer;
    text-align: center;
    transition: border-color .15s ease, background .15s ease;
}

.tp-trim-option:hover {
    border-color: #d6c9fb;
}

.tp-trim-option.is-checked {
    border-color: var(--purple-main, #7c3aed);
    background: #f8f5ff;
}

.tp-trim-option input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.tp-trim-option-label {
    font-size: 15px;
    font-weight: 600;
    color: #333;
}

.tp-trim-img {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f4f4f5;
    overflow: hidden;
    flex-shrink: 0;
}

.tp-trim-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.tp-trim-img-sm {
    width: 40px;
    height: 40px;
}

.tp-trim-img-lg {
    width: 140px;
    height: 140px;
}

.tp-trim-upload-tile {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    text-align: center;
    width: 140px;
}

.tp-trim-upload-dashed {
    border: 1.5px dashed #c9b8f5;
    color: #7c3aed;
    cursor: pointer;
    background: #faf7ff;
    transition: border-color .15s ease, background .15s ease;
}

.tp-trim-upload-dashed:hover {
    border-color: var(--purple-main, #7c3aed);
    background: #f3edff;
}

.tp-trim-upload-cta {
    cursor: pointer;
    color: #7c3aed;
}

.tp-trim-upload-tile.has-file .tp-trim-upload-preview-img {
    cursor: pointer;
    border: 1.5px solid var(--purple-main, #7c3aed);
}

.tp-trim-upload-filename {
    font-size: 12px;
    font-weight: 500;
    color: #666;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 140px;
}

.tp-trim-upload-remove {
    position: absolute;
    top: -8px;
    right: -8px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #fff;
    border: 1.5px solid #e5d9fb;
    color: #b3261e;
    font-size: 15px;
    line-height: 1;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}

.tp-trim-upload-remove:hover {
    border-color: #b3261e;
    background: #fdecea;
}

@media (max-width: 640px) {
    .tp-trim-cat-body {
        flex-direction: column;
    }

    .tp-trim-upload-right {
        border-left: none;
        border-top: 1px solid #f0f0f0;
        padding-left: 0;
        padding-top: 14px;
        width: 100%;
        display: flex;
        justify-content: flex-start;
    }
}
</style>