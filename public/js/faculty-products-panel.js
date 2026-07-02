/**
 * faculty-products-panel.js
 * Place at: public/js/faculty-products-panel.js
 * Included by resources/views/facultydash.blade.php
 *
 * Filtering and pagination are handled server-side by Turbo (the filter
 * <form> and pagination <a> tags live inside the #products-panel turbo-frame,
 * so Turbo reloads just that frame automatically). This file only handles
 * the client-side grid/list view toggle, mirroring products-panel.js.
 */

function setFacultyProductView(mode) {
    document.querySelectorAll('#panel-products .product-grid').forEach(grid => {
        grid.classList.toggle('list-view', mode === 'list');
    });
    document.querySelectorAll('#panel-products .view-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.view === mode);
    });
    localStorage.setItem('facultyProductsViewMode', mode);
}

// Re-apply the saved view mode every time Turbo swaps in a fresh copy of
// the products frame (filter submit / pagination / first load).
document.addEventListener('turbo:frame-load', function (event) {
    if (event.target.id !== 'products-panel') return;
    const saved = localStorage.getItem('facultyProductsViewMode') || 'grid';
    setFacultyProductView(saved);
});



