/*
 |--------------------------------------------------------------------------
 | Terms & Conditions — accordion
 |--------------------------------------------------------------------------
 | Every group marked [data-tnc-acc] behaves on its own: opening one clause
 | closes the other clauses in the SAME group, so the two groups on the page
 | (the twelve clauses and the three trade terms) never fight each other.
 |
 | The panel height is animated in CSS with grid-template-rows, so all this
 | file does is flip a class and keep aria-expanded honest.
 */

function closeItem(item) {
    item.classList.remove('is-open');
    const head = item.querySelector('.tnc-item-head');
    if (head) head.setAttribute('aria-expanded', 'false');
}

function openItem(item) {
    item.classList.add('is-open');
    const head = item.querySelector('.tnc-item-head');
    if (head) head.setAttribute('aria-expanded', 'true');
}

function onHeadClick(event) {
    const head = event.target.closest('.tnc-item-head');
    if (!head) return;

    const group = head.closest('[data-tnc-acc]');
    const item = head.closest('.tnc-item');
    if (!group || !item) return;

    const wasOpen = item.classList.contains('is-open');

    group.querySelectorAll('.tnc-item.is-open').forEach(closeItem);

    if (!wasOpen) openItem(item);
}

function initTermsAccordion() {
    const groups = document.querySelectorAll('[data-tnc-acc]');
    if (!groups.length) return;

    groups.forEach((group) => {
        if (group.dataset.tncAccBound === '1') return;
        group.dataset.tncAccBound = '1';
        group.addEventListener('click', onHeadClick);
    });
}

document.addEventListener('DOMContentLoaded', initTermsAccordion);
/* Turbo keeps the document alive between visits, so re-bind on each render. */
document.addEventListener('turbo:load', initTermsAccordion);
