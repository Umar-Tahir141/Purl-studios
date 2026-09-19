/*
 |--------------------------------------------------------------------------
 | Contact Us
 |--------------------------------------------------------------------------
 | Two small, purely-additive touches on top of a plain server-rendered form
 | (submitted with data-turbo="false", so validation errors and the success
 | banner come back from a normal POST-redirect-GET - see contact.blade.php):
 |   1. "Get in Touch" scrolls to the form panel and focuses the first field
 |      (mainly useful once the two-column layout stacks on mobile).
 |   2. The submit button shows a "Sending…" state so a slow network doesn't
 |      invite a double submit.
 */

function initContactLink() {
    const link = document.getElementById('ctGetInTouch');
    const firstField = document.getElementById('full_name');
    if (!link || !firstField) return;

    link.addEventListener('click', () => {
        window.setTimeout(() => firstField.focus({ preventScroll: true }), 350);
    });
}

function initContactSubmit() {
    const form = document.getElementById('contactForm');
    const submit = document.getElementById('ctSubmit');
    if (!form || !submit) return;

    form.addEventListener('submit', () => {
        if (submit.disabled) return;
        submit.disabled = true;
        const label = submit.querySelector('.button__label');
        if (label) label.textContent = 'Sending…';
    });
}

function initContact() {
    initContactLink();
    initContactSubmit();
}

document.addEventListener('DOMContentLoaded', initContact);
document.addEventListener('turbo:load', initContact);
