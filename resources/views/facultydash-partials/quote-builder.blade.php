<div style="max-width:1170px;margin:0 auto;padding:20px 0;">

    <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;">
        <button type="button" onclick="closeQuoteBuilder()" style="display:flex;align-items:center;gap:6px;background:var(--card);border:1px solid var(--border);border-radius:50%;width:46px;height:46px;cursor:pointer;justify-content:center;color:var(--text-secondary);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <div>
            <h2 style="font-size:22px;font-weight:700;">Build Quote — {{ $product->name }}</h2>
            <p style="font-size:13px;color:var(--text-secondary);">
                For {{ trim(($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')) ?: 'Unknown' }}
                ({{ $product->user->email ?? '—' }}) · Qty {{ $product->quantity }}
            </p>
        </div>
    </div>

   <form id="quote-form" data-product-id="{{ $product->id }}" onsubmit="submitQuoteForm(event)">
    @csrf

    <div id="quote-items-container"></div>

    <button type="button" class="add-quote-item-btn" onclick="addQuoteItemRow()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Quote Item
    </button>

    <div class="quote-estcost-row">
    <label for="quote-est-cost">Estimated Production Cost / Piece <span style="font-weight:400;color:var(--text-secondary);">(optional)</span></label>
    <div class="quote-estcost-input-wrap">
        <span>$</span>
        <input type="number" id="quote-est-cost" min="0" step="0.01" placeholder="0.00">
    </div>
</div>

    <div class="quote-items-total">
        Total: <strong id="quote-total-display">$0.00</strong>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end;">
        <button type="button" class="btn-outline" onclick="closeQuoteBuilder()">Cancel</button>
        <button type="submit" class="btn-primary" id="quote-submit-btn">Send Quote</button>
    </div>
</form>
</div>

<style>
#quote-items-container {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-bottom: 20px;
}

.quote-item-row {
    position: relative;
    display: grid;
    grid-template-columns: 32px 1.4fr 1.4fr 1fr 40px;
    align-items: center;
    gap: 16px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 1px 3px rgba(16, 24, 40, 0.04);
    transition: border-color .15s, box-shadow .15s;
}
.quote-item-row:hover {
    border-color: var(--purple-light, #c4b5fd);
    box-shadow: 0 4px 14px rgba(92, 47, 212, 0.08);
}

.quote-item-index {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--purple-pale, #f3e8ff);
    color: var(--purple-main, #7c3aed);
    font-size: 12px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.quote-item-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}
.quote-item-field label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: var(--text-secondary, #6b7280);
}
.quote-item-field input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid var(--border);
    border-radius: 9px;
    font-size: 13px;
    font-family: inherit;
    color: var(--text-primary, #111827);
    background: var(--bg, #f9fafb);
    outline: none;
    transition: border-color .15s, background .15s;
}
.quote-item-field input:focus {
    border-color: var(--purple-main, #7c3aed);
    background: #fff;
}
.quote-item-field.price-field {
    position: relative;
}
.quote-item-field.price-field input {
    padding-left: 24px;
}
.quote-item-field.price-field::after {
    content: '$';
    position: absolute;
    left: 12px;
    bottom: 10px;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-light, #9ca3af);
    pointer-events: none;
}

.quote-item-remove {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    border: 1px solid var(--border);
    background: #fff;
    color: #ef4444;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .15s, border-color .15s, transform .1s;
    flex-shrink: 0;
}
.quote-item-remove:hover {
    background: #fef2f2;
    border-color: #fecaca;
    transform: scale(1.05);
}

.quote-items-total {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
    padding: 14px 20px;
    background: var(--purple-pale, #f3e8ff);
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 13px;
    color: var(--text-secondary, #6b7280);
}
.quote-items-total strong {
    font-size: 17px;
    color: var(--purple-main, #7c3aed);
    font-weight: 700;
}

.add-quote-item-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    border-radius: 10px;
    border: 1.5px dashed var(--purple-light, #c4b5fd);
    background: var(--purple-pale, #f3e8ff);
    color: var(--purple-main, #7c3aed);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    margin-bottom: 24px;
    transition: background .15s, border-color .15s;
}
.add-quote-item-btn:hover {
    background: #ede4ff;
    border-color: var(--purple-main, #7c3aed);
}

@media (max-width: 720px) {
    .quote-item-row {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .quote-item-index { display: none; }
    .quote-item-remove { justify-self: end; }
}

/* ESTIMATED COST CSS */
.quote-estcost-row {
    display: flex;
    flex-direction: column;
    gap: 6px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 16px 20px;
    margin-bottom: 20px;
}
.quote-estcost-row label {
    font-size: 12px;
    font-weight: 700;
    color: var(--text-primary, #111827);
}
.quote-estcost-input-wrap {
    position: relative;
    max-width: 200px;
}
.quote-estcost-input-wrap span {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 13px;
    font-weight: 600;
    color: var(--text-light, #9ca3af);
}
.quote-estcost-input-wrap input {
    width: 100%;
    padding: 10px 12px 10px 24px;
    border: 1px solid var(--border);
    border-radius: 9px;
    font-size: 13px;
    font-family: inherit;
    background: var(--bg, #f9fafb);
    outline: none;
}
.quote-estcost-input-wrap input:focus {
    border-color: var(--purple-main, #7c3aed);
    background: #fff;
}

</style>