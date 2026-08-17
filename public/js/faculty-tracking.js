/**
 * faculty-tracking.js
 * public/js/faculty-tracking.js
 */

const FAC_TRACKING_STEPS = [
    { key: 'material_procurement_yarn', label: 'Material Procurement / Yarn' },
    { key: 'knitting_fabric_processing', label: 'Knitting / Fabric Processing' },
    { key: 'dyeing',                   label: 'Dyeing' },
    { key: 'cutting',                  label: 'Cutting' },
    { key: 'stitching',                label: 'Stitching' },
    { key: 'finishing_inspection',     label: 'Finishing & QC' },
    { key: 'dispatched',               label: 'Dispatched' },
];

let _fsCurrentProductId = null;
let _fsCurrentType = null; // 'sampling' | 'production'

function openFacultyStatusModal(productId, type, currentStatus) {
    currentStatus = currentStatus || 'material_procurement_yarn';
    _fsCurrentProductId = productId;
    _fsCurrentType = type;

    document.getElementById('fs-modal-title').textContent =
        type === 'sampling' ? 'Update Sampling Status' : 'Update Production Status';

    const optionsWrap = document.getElementById('fs-status-options');
    optionsWrap.innerHTML = FAC_TRACKING_STEPS.map(step => `
        <label style="display:flex;align-items:center;gap:10px;padding:10px 12px;border:1px solid var(--border);border-radius:10px;cursor:pointer;">
            <input type="radio" name="fs-status" value="${step.key}" ${step.key === currentStatus ? 'checked' : ''}>
            <span style="font-size:13px;">${step.label}</span>
        </label>
    `).join('');

    openModal('modal-faculty-status');
}

function closeFacultyStatusModal() {
    closeModal('modal-faculty-status');
    _fsCurrentProductId = null;
    _fsCurrentType = null;
}

document.addEventListener('submit', async (e) => {
    if (e.target.id !== 'fs-status-form') return;
    e.preventDefault();

    const selected = document.querySelector('input[name="fs-status"]:checked');
    if (!selected || !_fsCurrentProductId) return;

    const endpoint = _fsCurrentType === 'sampling'
        ? `/faculty/dashboard/products/${_fsCurrentProductId}/sampling-status`
        : `/faculty/dashboard/products/${_fsCurrentProductId}/production-status`;

    const bodyKey = _fsCurrentType === 'sampling' ? 'sampling_status' : 'production_status';

    try {
        const res = await fetch(endpoint, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ [bodyKey]: selected.value }),
        });
        const data = await res.json();

        if (data.success) {
            showFacultyToast('Status updated');
            closeFacultyStatusModal();

            const card = document.querySelector(`.product-card[data-product-id="${_fsCurrentProductId}"]`);
            if (card) {
                const badge = card.querySelector('.js-tracking-badge');
                if (badge) {
                    badge.textContent = data.label;
                    badge.className = `product-card-badge js-tracking-badge ${data.class ?? ''}`.trim();
                }
            }
        } else {
            alert(data.message || 'Could not update status.');
        }
    } catch (err) {
        alert('Network error — please try again.');
    }
});