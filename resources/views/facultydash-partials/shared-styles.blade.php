{{-- resources/views/facultydash-partials/shared-styles.blade.php --}}
<style>
/* ═══════════════════════════════════════════════════════════════════
   FACULTY SHARED STYLES — All tabs: Products, Billing, Sampling, 
   Production Quoting, Production
   ═══════════════════════════════════════════════════════════════════ */

/* ═══════════════════════════════════════════════════════════════════
   RQ BUTTONS  (identical to user dashboard products panel)
   ═══════════════════════════════════════════════════════════════════ */
.give-quote-wrapper,
.js-give-quote-wrapper {
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: center;
    padding: 10px 12px;
    margin-top: auto;
}

.rq-btn {
    align-items: center;
    appearance: none;
    background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
    border: 0;
    border-radius: 6px;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(58, 65, 111, .5) 0 -3px 0 inset !important;
    box-sizing: border-box;
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    font-family: "poppins", sans-serif;
    height: 48px;
    width: 100% !important;
    justify-content: center;
    line-height: 1;
    letter-spacing: 1px;
    list-style: none;
    overflow: hidden;
    padding-left: 16px;
    padding-right: 16px;
    position: relative;
    text-align: left;
    text-decoration: none;
    transition: box-shadow .15s, transform .15s;
    user-select: none;
    -webkit-user-select: none;
    touch-action: manipulation;
    white-space: nowrap;
    will-change: box-shadow, transform;
    font-size: 15px;
    font-weight: 600;
}
.rq-btn:not(.disabled) { cursor: pointer; }
.rq-btn:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, #3c4fe0 0 -3px 0 inset;
    transform: translateY(-2px);
}
.rq-btn:not(.disabled):active {
    box-shadow: #3c4fe0 0 3px 7px inset;
    transform: translateY(2px);
}
.rq-btn::after {
    content: '›';
    margin-left: 0;
    font-weight: 900;
    display: inline-block;
    vertical-align: middle;
    max-width: 0;
    opacity: 0;
    overflow: hidden;
    transform: translateX(-2px);
    transition: max-width .18s ease, opacity .18s ease, transform .18s ease, margin-left .18s ease;
    margin-top: -3px;
}
.rq-btn:not(.disabled):hover::after {
    max-width: 12px;
    margin-left: 6px;
    opacity: 1;
    transform: translateX(0);
}
.rq-btn.disabled::after {
    content: '›';
    margin-left: 6px;
    font-weight: 900;
    opacity: 0;
    display: inline-block;
}
.rq-btn.disabled {
    filter: grayscale(.35) brightness(.9);
    opacity: .35;
    cursor: not-allowed;
    pointer-events: none;
    box-shadow: none !important;
    transform: none !important;
}

/* Status variants */
.rq-btn--pending {
    background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(92, 47, 212, .5) 0 -3px 0 inset;
}
.rq-btn--pending:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(92, 47, 212, .5) 0 -3px 0 inset;
}
.rq-btn--pending:not(.disabled):active {
    box-shadow: rgba(92, 47, 212, .5) 0 3px 7px inset;
}
.rq-btn--request_quote {
    background: #f59e0b;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(245, 158, 11, .5) 0 -3px 0 inset;
}
.rq-btn--request_quote:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(245, 158, 11, .5) 0 -3px 0 inset;
}
.rq-btn--request_quote:not(.disabled):active {
    box-shadow: rgba(245, 158, 11, .5) 0 3px 7px inset;
}
.rq-btn--quoted {
    background: #2563eb;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(37, 99, 235, .5) 0 -3px 0 inset;
}
.rq-btn--quoted:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(37, 99, 235, .5) 0 -3px 0 inset;
}
.rq-btn--quoted:not(.disabled):active {
    box-shadow: rgba(37, 99, 235, .5) 0 3px 7px inset;
}
.rq-btn--sampling {
    background: #16a34a;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(22, 163, 74, .5) 0 -3px 0 inset;
}
.rq-btn--sampling:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(22, 163, 74, .5) 0 -3px 0 inset;
}
.rq-btn--sampling:not(.disabled):active {
    box-shadow: rgba(22, 163, 74, .5) 0 3px 7px inset;
}
.rq-btn--production {
    background: #0f766e;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(15, 118, 110, .5) 0 -3px 0 inset;
}
.rq-btn--production:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(15, 118, 110, .5) 0 -3px 0 inset;
}
.rq-btn--production:not(.disabled):active {
    box-shadow: rgba(15, 118, 110, .5) 0 3px 7px inset;
}

/* All procurement stages = green (same override as user dashboard) */
.rq-btn--request_quote,
.rq-btn--quoted,
.rq-btn--sampling,
.rq-btn--production {
    background: #16a34a !important;
    background-image: none !important;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(22, 163, 74, .5) 0 -3px 0 inset !important;
}

/* ── Keep old .give-quote-btn as fallback for any un-migrated cards ── */
.give-quote-wrapper .give-quote-btn,
.js-give-quote-wrapper .give-quote-btn {
    padding: 10px 12px;
    font-size: 12px;
    font-weight: 600;
    border: none;
    background: var(--purple-main);
    color: #fff;
    cursor: pointer;
    width: 100%;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: opacity .15s;
}
.give-quote-wrapper .give-quote-btn:hover:not(:disabled),
.js-give-quote-wrapper .give-quote-btn:hover:not(:disabled) {
    opacity: 0.9;
}
.give-quote-wrapper .give-quote-btn:disabled,
.js-give-quote-wrapper .give-quote-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

</style>