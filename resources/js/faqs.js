/*
 |--------------------------------------------------------------------------
 | FAQ's — accordion
 |--------------------------------------------------------------------------
 | Same single-open-at-a-time behaviour as the Terms & Conditions clauses
 | (resources/js/terms.js): opening one question closes whichever one was
 | open before it. The panel height is animated in CSS with
 | grid-template-rows, so all this file does is flip a class and keep
 | aria-expanded honest.
 */

function closeFaqItem(item) {
    item.classList.remove('is-open');
    const head = item.querySelector('.faq-item-head');
    if (head) head.setAttribute('aria-expanded', 'false');
}

function openFaqItem(item) {
    item.classList.add('is-open');
    const head = item.querySelector('.faq-item-head');
    if (head) head.setAttribute('aria-expanded', 'true');
}

function onFaqHeadClick(event) {
    const head = event.target.closest('.faq-item-head');
    if (!head) return;

    const group = head.closest('[data-faq-acc]');
    const item = head.closest('.faq-item');
    if (!group || !item) return;

    const wasOpen = item.classList.contains('is-open');

    group.querySelectorAll('.faq-item.is-open').forEach(closeFaqItem);

    if (!wasOpen) openFaqItem(item);
}

function initFaqAccordion() {
    const groups = document.querySelectorAll('[data-faq-acc]');
    if (!groups.length) return;

    groups.forEach((group) => {
        if (group.dataset.faqAccBound === '1') return;
        group.dataset.faqAccBound = '1';
        group.addEventListener('click', onFaqHeadClick);
    });
}

document.addEventListener('DOMContentLoaded', initFaqAccordion);
/* Turbo keeps the document alive between visits, so re-bind on each render. */
document.addEventListener('turbo:load', initFaqAccordion);
