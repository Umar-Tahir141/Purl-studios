<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\PredevelopedFit;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Support\Uploads;

class TechPackController extends Controller
{
    // ─── PREDEVELOPED FITS ──────────────────────────────────────────────

    /** List of fits for the selection modal (id/name/category/type only — cheap). */
    public function listFits()
    {
        $fits = PredevelopedFit::query()
            ->select(['id', 'name', 'category', 'product_type', 'variant_key'])
            ->orderBy('name')
            ->get();

        return response()->json(['success' => true, 'fits' => $fits]);
    }

    /** Full fit data (all 7 steps) for prefilling the builder. */
    public function showFit(PredevelopedFit $fit)
    {
        return response()->json([
            'success' => true,
            'fit' => [
                'id' => $fit->id,
                'name' => $fit->name,
                'category' => $fit->category,
                'product_type' => $fit->product_type,
                'variant_key' => $fit->variant_key,
                'steps' => $fit->toStepsArray(),
            ],
        ]);
    }

    // ─── TECH PACK PRODUCT: LOAD FOR EDIT/CONTINUE ─────────────────────

    public function progress(Product $product)
    {
        $this->authorizeOwner($product);
        $this->assertIsTechPackProduct($product);

        return response()->json([
            'success' => true,
            'product_id' => $product->id,
            'techpack_status' => $product->techpack_status,

            // Editing is only allowed while the product is still a draft.
            // Once a quote is requested (or the product moves on to
            // quoted / sampling / production) the tech pack is frozen.
            'editable' => $product->status === 'pending',

            'completed_steps' => $product->completedTechPackSteps(),
            'highest_unlocked_step' => $product->highestUnlockedTechPackStep(),
            'steps' => [
                1 => $product->techpack_step_1_data,
                2 => $product->techpack_step_2_data,
                3 => $product->techpack_step_3_data,
                4 => $product->techpack_step_4_data,
                5 => $product->techpack_step_5_data,
                6 => $product->techpack_step_6_data,
                7 => $product->techpack_step_7_data,
            ],
            'name' => $product->name,
            'product_type' => $product->product_type,
            'quantity' => $product->quantity,
            'gender' => $product->gender,
            'description' => $product->description,

            // Intake-form snapshot (category + selected fit/variant with
            // its front/back images). The builder needs this to rebuild
            // its header images and to tell the Embellishment /
            // Construction steps which garment to draw on. Falls back to
            // the column-backed basics if an older product predates the
            // techpack_intake column.
            'intake' => $product->techpack_intake ?: [
                'name' => $product->name,
                'product_type' => $product->product_type,
                'quantity' => $product->quantity,
                'gender' => $product->gender,
                'description' => $product->description,
            ],
        ]);
    }

    // ─── SAVE A STEP ────────────────────────────────────────────────────

    /**
     * Single endpoint for all 7 steps.
     *
     * Body:
     *   step            (required int 1-7)
     *   product_id      (required for steps 2-7; omit for a brand-new
     *                    tech pack's Step 1 — the product is created here)
     *   product_type    (required when creating on step 1)
     *   name, gender, quantity, description, predeveloped_fit_id  (step 1 only)
     *   data            (required — the JSON payload from that step's
     *                    getData()/getPayload() JS function)
     *   uploads.*       (optional files; only used by steps 3/5/6)
     */
    public function saveStep(Request $request)
    {
        $step = (int) $request->input('step');
        if ($step < 1 || $step > Product::TECHPACK_TOTAL_STEPS) {
            return response()->json(['success' => false, 'message' => 'Invalid step.'], 422);
        }

        $productId = $request->input('product_id');
        $product = null;

        if ($productId) {
            $product = Product::findOrFail($productId);
            $this->authorizeOwner($product);
            $this->assertIsTechPackProduct($product);

            // ── SERVER-SIDE EDIT LOCK ──
            // Mirrors the disabled Edit button in the UI so the flow
            // cannot be bypassed by hitting this endpoint directly once a
            // quote has been requested.
            if ($product->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'This tech pack can no longer be edited — a quote has already been requested for it.',
                    'editable' => false,
                ], 403);
            }

            // ── SERVER-SIDE STEP LOCK ──
            if (!$product->canAccessTechPackStep($step)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This step is locked. Complete the previous steps first.',
                    'highest_unlocked_step' => $product->highestUnlockedTechPackStep(),
                ], 403);
            }
        } else {
            if ($step !== 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'A product must exist before saving step ' . $step . '.',
                ], 422);
            }
        }

        $payload = $request->input('data', []);
        if (is_string($payload)) {
            $payload = json_decode($payload, true) ?? [];
        }

        $errors = $this->validateStep($step, $product, $request, $payload);
        if (!empty($errors)) {
            return response()->json([
                'success' => false,
                'message' => 'Please complete all required fields.',
                'errors' => $errors, // ["Please fill Fabric", ...]
            ], 422);
        }

        $payload = $this->handleStepUploads($step, $request, $product, $payload);

        return DB::transaction(function () use ($step, $product, $request, $payload) {
            if (!$product) {
                // Creating the product on Step 1's first successful save.
                $product = new Product();
                $product->user_id = Auth::id();
                $product->collection_id = $request->input('collection_id');
                $product->name = $request->input('name') ?: 'Untitled Tech Pack';
                $product->product_type = $request->input('product_type');
                $product->quantity = $request->input('quantity') ?: 50;
                $product->gender = $request->input('gender') ?: 'unisex';
                $product->description = $request->input('description');
                $product->source_type = Product::TECHPACK_SOURCE_TYPE;
                $product->status = 'pending';
                $product->techpack_status = 'incomplete';
                $product->techpack_front_image = $request->input('front_image') ?: null;
                $product->techpack_intake = $this->decodeIntake($request->input('intake'));
                $product->techpack_completed_steps = [];
                $product->predeveloped_fit_id = $request->input('predeveloped_fit_id') ?: null;
                $product->save();
            } else {
                // Allow step 1 re-save to update basic info too.
                if ($step === 1) {
                    $product->fill(array_filter([
                        'name' => $request->input('name'),
                        'quantity' => $request->input('quantity'),
                        'gender' => $request->input('gender'),
                        'description' => $request->input('description'),
                    ], fn ($v) => $v !== null));

                    // Only overwrite the thumbnail if a new one was sent —
                    // never null out an existing front image on re-save.
                    if ($request->filled('front_image')) {
                        $product->techpack_front_image = $request->input('front_image');
                    }

                    // Same rule for the intake snapshot: refresh it when
                    // one is sent, never blank out a stored one.
                    $intake = $this->decodeIntake($request->input('intake'));
                    if (!empty($intake)) {
                        $product->techpack_intake = $intake;
                    }
                }
            }

            $column = $product->techPackStepDataColumn($step);
            $product->{$column} = $payload;
            $product->markTechPackStepComplete($step);
            $product->save();

            return response()->json([
                'success' => true,
                'product_id' => $product->id,
                'techpack_status' => $product->techpack_status,
                'completed_steps' => $product->completedTechPackSteps(),
                'highest_unlocked_step' => $product->highestUnlockedTechPackStep(),
            ]);
        });
    }

    // ─── VALIDATION ─────────────────────────────────────────────────────

    /**
     * Returns an array of human-readable error strings (empty = valid).
     *
     * IMPORTANT ASSUMPTION: the existing frontend (step-1.js etc.) does
     * NOT collect flat named fields like "fabric"/"color" — it collects
     * an array of rows (fabric/custom/rib), each with its own name/
     * composition/gsm/placement/color. There is no single project-wide
     * "Rib Composition"/"Rib Color" field either — those live on the
     * rib rows. This validator enforces the REQUEST's intent (fabric,
     * composition, gsm, color, rib composition, rib color all required)
     * against that actual row-based shape. Please review this mapping
     * — it's the one part of this implementation that had to be
     * inferred rather than read directly off an existing named field.
     */
    private function validateStep(int $step, ?Product $product, Request $request, array $payload): array
    {
        $errors = [];

        switch ($step) {
            case 1:
                $rows = is_array($payload) ? $payload : [];
                $fabricRows = array_values(array_filter($rows, fn ($r) => ($r['kind'] ?? null) === 'fabric' || ($r['kind'] ?? null) === 'custom'));
                $ribRows = array_values(array_filter($rows, fn ($r) => ($r['kind'] ?? null) === 'rib'));

                if (empty($fabricRows)) {
                    $errors[] = 'Please add at least one fabric.';
                } else {
                    $main = $fabricRows[0];
                    if (empty($main['name'])) $errors[] = 'Please fill Fabric';
                    if (empty($main['composition'])) $errors[] = 'Please fill Composition';
                    if (empty($main['gsm'])) $errors[] = 'Please fill GSM';
                    if (empty($main['placement'])) $errors[] = 'Please fill Placement';
                    if (empty($main['color'])) $errors[] = 'Please fill Color';
                }

                // Rib is only required for garments that HAVE a rib
                // section. step-1.js hides it (and drops ribRows from the
                // payload) for Tank top — see ribApplies() there — so
                // requiring rib details for that product type was an
                // unsatisfiable block: the form has no rib fields to fill.
                // This mirrors the frontend rule exactly.
                $productType = $request->input('product_type') ?: ($product->product_type ?? null);
                $ribApplies = trim((string) $productType) !== 'Tank top';

                if ($ribApplies) {
                    if (empty($ribRows)) {
                        $errors[] = 'Please add rib details.';
                    } else {
                        $rib = $ribRows[0];
                        if (empty($rib['composition'])) $errors[] = 'Please fill Rib Composition';
                        if (empty($rib['color'])) $errors[] = 'Please fill Rib Color';
                    }
                }

                if (!$product && !$request->filled('product_type')) {
                    $errors[] = 'Please select a product type.';
                }
                break;

            case 2:
                $qty = (int) ($payload['totalQuantity'] ?? 0);
                if ($qty <= 0) {
                    $errors[] = 'Please enter an order quantity greater than 0.';
                }
                if (empty($payload['selectedSizes'])) {
                    $errors[] = 'Please select at least one size.';
                }

                // The size distribution must add up to EXACTLY the order
                // quantity entered on the intake/form step.
                $orderQty = (int) ($product->quantity ?? 0);
                if ($orderQty > 0 && $qty > 0 && $qty !== $orderQty) {
                    $errors[] = $qty > $orderQty
                        ? 'The sizes add up to ' . $qty . ' pieces, which is more than your order quantity of ' . $orderQty . '. Please remove ' . ($qty - $orderQty) . ' pieces.'
                        : 'The sizes add up to ' . $qty . ' pieces, but your order quantity is ' . $orderQty . '. Please allocate the remaining ' . ($orderQty - $qty) . ' pieces.';
                }
                break;

            case 3:
                // Accessories are optional per spec — nothing required.
                break;

            case 4:
                // Step 4 in the DATA MODEL corresponds to TPStep7 output
                // (Construction: annotations + collar + wash) per
                // techpeck.js's STEP_MODULE_ORDER. See docs/MANUAL_STEPS.md.
                $points = $payload['points'] ?? [];
                $hasWash = false;
                $missingAnnotation = false;
                foreach ($points as $p) {
                    if (!empty($p['wash'])) $hasWash = true;
                    if (empty($p['stitch']) && empty($p['special']) && empty($p['collar']) && empty($p['hood']) && empty($p['wash'])) {
                        $missingAnnotation = true;
                    }
                }
                if (!$hasWash) $errors[] = 'Please select a wash / finish.';
                if ($missingAnnotation) $errors[] = 'Please assign a construction detail to every annotation point.';
                break;

            case 5:
                // Backend step 5 == builder tab 5 "Embellishment" == the
                // TPStep4 module (step-4.js). Payload shape:
                //   { front: [...], back: [...], sleeveRight: [...],
                //     sleeveLeft: [...], referenceOnlyFiles: {...} }
                //
                // Embellishment is OPTIONAL — a blank garment is a valid
                // tech pack, and `printingType` is explicitly nullable in
                // step-4.js. So nothing is required here.
                //
                // NOTE: this case previously validated the brand/care/size
                // LABELS, which is why placing a logo on the Embellishment
                // step raised "Please configure the Brand label". Labels
                // are the TPStep5 module, which is backend step 6 — see
                // case 6 below.
                break;

            case 6:
                // Backend step 6 == builder tab 6 "Labels" == the TPStep5
                // module (step-5.js). Moved here verbatim from case 5.
                $labels = $payload['labels'] ?? [];
                foreach (['brand', 'care', 'size'] as $type) {
                    if (empty($labels[$type])) {
                        $errors[] = 'Please configure the ' . ucfirst($type) . ' label.';
                    }
                }
                break;

            case 7:
                // Backend step 7 == builder tab 7 "Pack of material" == the
                // TPStep6 module (step-6.js). Moved here verbatim from
                // case 6, plus the final completeness gate.
                $sections = $payload['sections']['individual_garment_packing'] ?? [];
                $anySelected = false;
                foreach ($sections as $item) {
                    if (!empty($item['selected'])) { $anySelected = true; break; }
                }
                if (!$anySelected) {
                    $errors[] = 'Please select at least one Individual Garments Packing option.';
                }

                // Final step — require steps 1-6 already completed.
                if ($product && count($product->completedTechPackSteps()) < 6) {
                    $errors[] = 'Please complete all previous steps before finishing.';
                }
                break;
        }

        return $errors;
    }

    /**
     * The intake snapshot arrives as a JSON string in the multipart form
     * body. Returns a plain array, or null when nothing usable was sent
     * (so callers can tell "not provided" from "provided but empty").
     */
    private function decodeIntake($raw): ?array
    {
        if (is_array($raw)) {
            return $raw ?: null;
        }
        if (!is_string($raw) || $raw === '') {
            return null;
        }
        $decoded = json_decode($raw, true);

        return is_array($decoded) && !empty($decoded) ? $decoded : null;
    }

    // ─── FILE UPLOADS ──────────────────────────────────────────────────

    private function handleStepUploads(int $step, Request $request, ?Product $product, array $payload): array
    {
        // Previously restricted to steps [3, 5, 6] under the old (wrong)
        // step numbering, which silently dropped files sent by the
        // Packing step (backend step 7). Any step may now carry files —
        // the hasFile() guard below means steps that never send any are
        // completely unaffected.
        if ($step < 1 || $step > Product::TECHPACK_TOTAL_STEPS) return $payload;
        if (!$request->hasFile('uploads')) return $payload;

        $storedPaths = [];
        foreach ((array) $request->file('uploads') as $key => $file) {
            if (!$file || !$file->isValid()) continue;
            $path = Uploads::store($file, 'techpack/' . Auth::id() . '/step' . $step);
            $storedPaths[$key] = [
                'path' => $path,
                'url' => Uploads::url($path),
                'original_name' => $file->getClientOriginalName(),
            ];
        }

        if (!empty($storedPaths)) {
            $payload['_uploaded_files'] = array_merge($payload['_uploaded_files'] ?? [], $storedPaths);
        }

        return $payload;
    }

    // ─── HELPERS ────────────────────────────────────────────────────────

    private function authorizeOwner(Product $product): void
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }
    }

    private function assertIsTechPackProduct(Product $product): void
    {
        if ($product->source_type && $product->source_type !== Product::TECHPACK_SOURCE_TYPE) {
            abort(422, 'This product was not created through the Tech Pack Builder.');
        }
    }
}