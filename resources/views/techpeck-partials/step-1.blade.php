{{-- resources/views/techpeck-partials/step-1.blade.php --}}
{{-- Tech Pack Builder — STEP 1: Fabric --}}
{{-- Rendered/controlled entirely by resources/js/step-1.js (window.TPStep1) --}}

<div class="tp-panel active" data-panel="bom">

    <div class="tp-panel-head">
        <h3>Fabric</h3>
        <p>Add every fabric used in this product — its composition, weight, placement, and color.</p>
    </div>

    {{-- Validation banner: shown by TPStep1.showStepError() when the user
         tries to move past this step (Next, or clicking a later tab)
         without a Body/Main fabric row filled in. Cleared automatically
         on any edit / re-render, and re-checked by TPStep1.validateStep()
         (called from techpeck.js) every time navigation is attempted. --}}
    <p class="tp-form-error" id="tp-step1-error" style="display:none; margin-bottom:16px;"></p>

    {{-- Toolbar --}}
    <div class="tp-fabric-toolbar">
        <button type="button" class="btn-outline" onclick="TPStep1.addFabricRow()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Another Fabric
        </button>
    </div>

    {{-- Fabric + merged Custom Material rows render here --}}
    <div class="tp-fabric-rows" id="tp-fabric-rows"></div>

    {{-- Rib — separate from the Fabric rows above. Uses the same
         Fabric / Composition / GSM option sets as the product, but its
         own Placement list (Cuffs / Collar only). A single row is shown
         by default, just like the Fabric section — no "Add" click needed.

         Wrapped in #tp-rib-section so step-1.js can hide the whole
         section (heading + rows) for products that don't use rib —
         e.g. Tank top. See the `showRib` check in render(). --}}
    <div class="tp-rib-section" id="tp-rib-section" style="margin-top:28px;">
        <div class="tp-panel-head">
            <h3>Rib</h3>
            <p>Add the rib fabric used for this product's cuffs or collar.</p>
        </div>

        <div class="tp-fabric-rows" id="tp-rib-rows"></div>
    </div>

    {{-- Trigger for the Custom Material draft --}}
    <div class="tp-custom-material-toggle">
        <button type="button" class="btn-custom-request" id="tp-custom-material-btn"
                onclick="TPStep1.toggleCustomMaterialDraft()" disabled aria-disabled="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Custom Material
        </button>
        <p class="tp-custom-material-note" id="tp-custom-material-note">
            Custom material is available on orders of 500+ pieces.
        </p>
    </div>

    {{-- Custom Material draft form renders here (hidden until toggled) --}}
    <div class="tp-custom-material-draft" id="tp-custom-material-draft" style="display:none;"></div>

</div>