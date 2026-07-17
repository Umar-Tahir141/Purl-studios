/**
 * resources/js/techpeck.js
 */

window._tpIntakeData = null;

const TP_STEP_MODULES = ['TPStep1', 'TPStep2', 'TPStep3', 'TPStep4', 'TPStep5', 'TPStep6'];
const TP_TAB_ORDER = ['bom', 'measurements', 'washes', 'construction', 'embellishments', 'labels'];

let tpCurrentIndex = 0;
let tpActiveProduct = null;

function handleCategoryChange() {
    const categorySelect = document.getElementById('tpf-category');
    const typeSelect = document.getElementById('tpf-type');
    if (!categorySelect || !typeSelect) return;
    typeSelect.value = '';
    const options = typeSelect.querySelectorAll('option');
    if (!categorySelect.value) {
        options.forEach(opt => {
            if (opt.hasAttribute('data-cat')) {
                opt.hidden = true;
                opt.disabled = true;
            }
        });
        typeSelect.querySelector('option[value=""]').textContent = 'Select category first…';
        typeSelect.disabled = true;
        return;
    }
    typeSelect.disabled = false;
    typeSelect.querySelector('option[value=""]').textContent = 'Select type…';
    options.forEach(opt => {
        if (!opt.hasAttribute('data-cat')) return;
        const matches = opt.getAttribute('data-cat') === categorySelect.value;
        opt.hidden = !matches;
        opt.disabled = !matches;
    });
}

function openTechPackFlow(collectionId) {
    document.getElementById('new-product-screen').style.display = 'none';
    document.getElementById('product-form-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'none';
    document.getElementById('techpack-screen').style.display = 'block';
    document.getElementById('tp-intake-screen').style.display = 'block';
    document.getElementById('tp-builder-screen').style.display = 'none';
    const form = document.getElementById('tp-intake-form');
    if (form) form.reset();
    if (collectionId) {
        const sel = document.getElementById('tpf-collection');
        if (sel) sel.value = collectionId;
    }
    handleCategoryChange();
}

function goToTechPack(product) {
    tpActiveProduct = product || null;
    document.getElementById('tp-product-name').textContent = product?.name || 'New Product';
    document.getElementById('tp-product-type').textContent = product?.product_type || '—';
    document.getElementById('tp-product-gender').textContent = product?.gender || '—';
    document.getElementById('tp-product-collection').textContent = product?.collection_name || 'No collection';
    const badge = document.getElementById('tp-status-badge');
    if (product?.status === 'complete') {
        badge.textContent = '✓ Complete';
        badge.className = 'tp-status-badge badge-complete';
    } else {
        badge.textContent = '✎ Draft';
        badge.className = 'tp-status-badge badge-draft';
    }
    const thumb = document.getElementById('tp-product-thumb');
    if (product?.is_image && product?.file_url) {
        thumb.innerHTML = `<img src="${product.file_url}" alt="">`;
    } else {
        thumb.innerHTML = `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L16.5 3.5z"/></svg>`;
    }
    document.getElementById('tp-intake-screen').style.display = 'none';
    document.getElementById('tp-builder-screen').style.display = 'block';
    resetTechPackTabs();
    document.getElementById('techpack-screen').style.display = 'block';
}

function getCollectionName(collectionId) {
    const opt = document.querySelector(`#pf-collection option[value="${collectionId}"]`);
    return opt ? opt.textContent : 'No collection';
}

function resetTechPackTabs() {
    tpCurrentIndex = 0;
    document.querySelectorAll('.tp-tab').forEach((btn, i) => {
        btn.classList.toggle('active', i === 0);
        btn.classList.remove('completed');
    });
    document.querySelectorAll('.tp-panel').forEach((panel, i) => {
        panel.classList.toggle('active', i === 0);
    });
    updateProgress();
    updateFooterButtons();
}

function cancelTechPackIntake() {
    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('new-product-screen').style.display = 'block';
    history.pushState({ tab: 'products', screen: 'choice' }, '', '/dashboard/products/new');
}

function cancelTechPack() {
    tpActiveProduct = null;
    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'block';
    history.pushState({ tab: 'products' }, '', '/dashboard/products');
}

function closeTechPack() {
    cancelTechPack();
}

function submitTechPackIntake(event) {
    event.preventDefault();
    const name = document.getElementById('tpf-name').value.trim();
    const category = document.getElementById('tpf-category').value;
    const type = document.getElementById('tpf-type').value;
    const quantity = document.getElementById('tpf-quantity').value;
    const gender = document.getElementById('tpf-gender').value;
    const collectionId = document.getElementById('tpf-collection').value;
    const collectionText = collectionId ? document.getElementById('tpf-collection').selectedOptions[0].text : 'No collection';
    const description = document.getElementById('tpf-description').value.trim();
    window._tpIntakeData = { name, category, type, quantity, gender, collection_id: collectionId, description };
    document.getElementById('tp-product-name').textContent = name || 'New Product';
    document.getElementById('tp-product-category').textContent = category || '—';
    document.getElementById('tp-product-type').textContent = type || '—';
    document.getElementById('tp-product-gender').textContent = gender || '—';
    document.getElementById('tp-product-collection').textContent = collectionText;
    document.getElementById('tp-product-desc').textContent = description || 'Product description will appear here once details are added.';
    document.getElementById('tp-intake-screen').style.display = 'none';
    document.getElementById('tp-builder-screen').style.display = 'block';
    TP_STEP_MODULES.forEach(stepName => {
        const step = window[stepName];
        if (step && typeof step.reset === 'function') step.reset();
    });
    tpCurrentIndex = 0;
    renderActiveTab();
}

function saveTechPack() {
    const payload = { ...window._tpIntakeData };
    TP_STEP_MODULES.forEach((stepName, index) => {
        const step = window[stepName];
        if (step && typeof step.getPayload === 'function') {
            payload[TP_TAB_ORDER[index]] = step.getPayload();
        }
    });
    console.log('Saving tech pack:', payload);
    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'block';
    history.pushState({ tab: 'products' }, '', '/dashboard/products');
}

function switchTab(tabId) {
    const idx = TP_TAB_ORDER.indexOf(tabId);
    if (idx === -1) return;
    tpCurrentIndex = idx;
    renderActiveTab();
}

function stepTab(direction) {
    const next = tpCurrentIndex + direction;
    if (direction > 0 && next >= TP_TAB_ORDER.length) {
        saveTechPack();
        return;
    }
    if (next < 0 || next >= TP_TAB_ORDER.length) return;
    tpCurrentIndex = next;
    renderActiveTab();
}

function renderActiveTab() {
    const activeId = TP_TAB_ORDER[tpCurrentIndex];
    document.querySelectorAll('.tp-tab').forEach(btn => {
        const btnIdx = TP_TAB_ORDER.indexOf(btn.dataset.tab);
        btn.classList.toggle('active', btn.dataset.tab === activeId);
        btn.classList.toggle('completed', btnIdx !== -1 && btnIdx < tpCurrentIndex);
    });
    document.querySelectorAll('.tp-panel').forEach(panel => {
        panel.classList.toggle('active', panel.dataset.panel === activeId);
    });
    updateProgress();
    updateFooterButtons();
    document.querySelector('.tp-panels')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function updateProgress() {
    const pct = Math.round((tpCurrentIndex / (TP_TAB_ORDER.length - 1)) * 100);
    const fill = document.getElementById('tp-progress-fill');
    const label = document.getElementById('tp-progress-pct');
    if (fill) fill.style.width = `${pct}%`;
    if (label) label.textContent = `${pct}%`;
}

function updateFooterButtons() {
    const prevBtn = document.getElementById('tp-prev-btn');
    const nextBtn = document.getElementById('tp-next-btn');
    if (prevBtn) prevBtn.disabled = tpCurrentIndex === 0;
    if (nextBtn) nextBtn.textContent = tpCurrentIndex === TP_TAB_ORDER.length - 1 ? 'Finish' : 'Next →';
}

document.addEventListener('DOMContentLoaded', () => {
    handleCategoryChange();
    updateProgress();
    updateFooterButtons();
});

// ── EXPOSE ALL FUNCTION NAMES ON WINDOW ─────────────────────
// Vite loads this as a module, so function declarations are NOT global.
// Inline onclick handlers and products-panel.js need these on window.
window.handleCategoryChange = handleCategoryChange;
window.openTechPackFlow = openTechPackFlow;
window.goToTechPack = goToTechPack;
window.getCollectionName = getCollectionName;
window.resetTechPackTabs = resetTechPackTabs;
window.cancelTechPackIntake = cancelTechPackIntake;
window.cancelTechPack = cancelTechPack;
window.closeTechPack = closeTechPack;
window.submitTechPackIntake = submitTechPackIntake;
window.saveTechPack = saveTechPack;
window.switchTab = switchTab;
window.stepTab = stepTab;
window.renderActiveTab = renderActiveTab;
window.updateProgress = updateProgress;
window.updateFooterButtons = updateFooterButtons;