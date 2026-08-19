{{-- resources/views/techpeck-partials/step-7.blade.php --}}
{{-- Tech Pack Builder — STEP 7 (module) / visually shown as Step 4: Construction --}}
{{-- Rendered/controlled entirely by resources/js/step-7.js (window.TPStep7) --}}
{{--
    NOTE ON NUMBERING: this file is named step-7.blade.php to match its
    JS module (window.TPStep7) and keep every existing step-1..step-6
    file/module untouched. Where it actually APPEARS in the builder
    (currently 4th) is controlled purely by include order in
    techpeck.blade.php + state.stepModules in techpeck.js — not by
    this filename. See the comments in those two files for details.
--}}

<div class="tp-panel" data-panel="garment-construction">

    <div class="tp-panel-head">
        <h3>Construction</h3>
        <p>Specify how this garment is built — seam types, stitching, and any construction notes.</p>
    </div>

    {{-- Placeholder starter fields — tell me the real field list you
         want here (e.g. specific seam types per placement, stitch
         SPI, closures, reinforcement points, etc.) and I'll rebuild
         this the same way Step 1's fabric rows work. --}}
    <div style="display:flex;flex-direction:column;gap:16px;max-width:640px;">

        <div>
            <label class="form-label">Seam Type</label>
            <select class="form-input" id="tp-con-seam-type" onchange="TPStep7.updateField('seamType', this.value)">
                <option value="">Select seam type…</option>
                <option value="Overlock">Overlock</option>
                <option value="Flatlock">Flatlock</option>
                <option value="Coverstitch">Coverstitch</option>
                <option value="Double Needle">Double Needle</option>
                <option value="French Seam">French Seam</option>
                <option value="Bound Seam">Bound Seam</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div>
            <label class="form-label">Stitch Type</label>
            <select class="form-input" id="tp-con-stitch-type" onchange="TPStep7.updateField('stitchType', this.value)">
                <option value="">Select stitch type…</option>
                <option value="Single Needle">Single Needle</option>
                <option value="Double Needle">Double Needle</option>
                <option value="Chain Stitch">Chain Stitch</option>
                <option value="Zigzag">Zigzag</option>
                <option value="Blind Hem">Blind Hem</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div>
            <label class="form-label">Construction Notes <span style="font-size:11px;color:var(--text-light);">(optional)</span></label>
            <textarea class="form-input" id="tp-con-notes" rows="4" placeholder="Reinforcement points, topstitching, closures, etc."
                oninput="TPStep7.updateField('notes', this.value)"></textarea>
        </div>

    </div>

    <div class="tp-dev-note">
        This is a starter layout — let your developer know the exact construction fields you need and this panel will be built out fully, the same way the Fabric step works.
    </div>

</div>