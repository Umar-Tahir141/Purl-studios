/**
 * status-animations.js
 * Watches .product-card status attributes and pulses the action button
 * whenever their value actually changes (not on initial render).
 */
function setupStatusChangeObserver(panelId, statusAttr) {
    const panel = document.getElementById(panelId);
    if (!panel) return;

    const observer = new MutationObserver(mutations => {
        mutations.forEach(m => {
            if (m.type !== 'attributes' || m.attributeName !== statusAttr) return;

            // oldValue === null means the attribute is being set for the
            // first time on a freshly-created card — that's not a "change",
            // skip it so new cards don't pulse on insert.
            if (m.oldValue === null) return;

            const newValue = m.target.getAttribute(statusAttr);
            if (m.oldValue === newValue) return;

            pulseStatusButton(m.target);
        });
    });

    observer.observe(panel, {
        attributes: true,
        attributeFilter: [statusAttr],
        attributeOldValue: true,
        subtree: true,
    });
}

function pulseStatusButton(card) {
    const btn = card.querySelector('.rq-btn');
    if (!btn) return;
    btn.classList.remove('status-pulse');
    void btn.offsetWidth; // restart animation
    btn.classList.add('status-pulse');
    setTimeout(() => btn.classList.remove('status-pulse'), 1600);
}

document.addEventListener('DOMContentLoaded', () => {
    setupStatusChangeObserver('panel-products', 'data-status');
    setupStatusChangeObserver('panel-procurement', 'data-procurement-status');
});