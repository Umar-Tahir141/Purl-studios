<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use App\Models\Notification;
use App\Events\NotificationCreated;
use App\Services\NotificationService;


class StripeCheckoutController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create a one-time payment Checkout Session for "Proceed for Sampling".
     * Amount is derived server-side from the actual Quotation record —
     * the client no longer sends (or is trusted for) an amount.
     */
    public function createSession(Request $request, Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        if ($product->status !== 'quoted') {
            return response()->json([
                'success' => false,
                'message' => 'This product is not ready for sampling payment.',
            ], 422);
        }

        $quotation = Quotation::where('product_id', $product->id)
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        if (!$quotation) {
            return response()->json([
                'success' => false,
                'message' => 'No quotation found for this product.',
            ], 422);
        }

        $amount = (float) $quotation->total_price;

        if ($amount < 0.5) {
            return response()->json([
                'success' => false,
                'message' => 'Quote amount is too low to process payment.',
            ], 422);
        }

        $session = Session::create([
            'payment_method_types' => ['card'],
            'mode' => 'payment', // one-time payment, not subscription
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'unit_amount' => (int) round($amount * 100), // cents
                    'product_data' => [
                        'name' => 'Sampling Fee — ' . $product->name,
                    ],
                ],
                'quantity' => 1,
            ]],
            'metadata' => [
                'product_id'    => $product->id,
                'quotation_id'  => $quotation->id,
                'product_name'  => $product->name,
                'user_id'       => Auth::id(),
            ],
            'success_url' => route('products.checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('products.checkout.cancel') . '?product_id=' . $product->id,
            'expires_at'  => now()->addMinutes(30)->timestamp, // Stripe minimum is 30 mins
        ]);

        $product->update([
            'stripe_checkout_session_id' => $session->id,
            'sampling_payment_status'    => 'unpaid',
        ]);

        return response()->json([
            'success' => true,
            'checkout_url' => $session->url,
        ]);
    }

    public function success(Request $request)
    {
        // Real confirmation happens via webhook. This is just the browser redirect.
        return redirect('/dashboard')->with('status', 'Payment received! We\'ll begin preparing your sample shortly.');
    }

    public function cancel(Request $request)
    {
        return redirect('/dashboard')->with('status', 'Checkout was cancelled — no charge was made.');
    }

    /**
     * Handles: checkout.session.completed, checkout.session.expired,
     * checkout.session.async_payment_failed (and payment_intent.payment_failed as a fallback).
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\UnexpectedValueException $e) {
            Log::warning('Stripe webhook: invalid payload');
            return response('Invalid payload', 400);
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe webhook: invalid signature');
            return response('Invalid signature', 400);
        }

        switch ($event->type) {

            case 'checkout.session.completed':
                $this->markPaid($event->data->object);
                break;

            case 'checkout.session.expired':
                $this->markExpired($event->data->object);
                break;

            case 'checkout.session.async_payment_failed':
            case 'payment_intent.payment_failed':
                $this->markFailed($event->data->object);
                break;

            default:
                // Other selected events (e.g. payment_intent.succeeded) can be
                // safely ignored here since checkout.session.completed is the
                // authoritative "paid" event for Checkout Sessions.
                break;
        }

        return response('Webhook handled', 200);
    }

    private function findProductFromMetadata($object)
    {
        $productId = $object->metadata->product_id ?? null;

        if (!$productId) {
            return null;
        }

        return Product::find($productId);
    }

    private function markPaid($session)
{
    $product = $this->findProductFromMetadata($session);
    if (!$product) return;

    $product->update([
        'sampling_payment_status' => 'paid',
        'status' => 'sampling',
        'procurement_status' => 'in_process',
    ]);

    Log::info("Product {$product->id} payment confirmed via Stripe.");

    $notification = Notification::create([
        'user_id'    => $product->user_id,
        'type'       => 'payment_success',
        'title'      => 'Payment Successful',
        'body'       => "Product #{$product->id} \"{$product->name}\" payment was successful. Your order is now in Sampling stage.",
        'product_id' => $product->id,
    ]);

    event(new NotificationCreated($notification));

    // ── Notify all faculty as well ────────────────────────────────────────
    try {
        $product->loadMissing('user.profile');

        $payerName = trim(
            ($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')
        ) ?: ($product->user->email ?? 'A user');

        NotificationService::notifyAllFaculty(
            'sample_payment_received',
            'Sample Payment Received',
            "{$payerName} has paid the payment for product #{$product->id}.",
            $product->id
        );
    } catch (\Throwable $e) {
        Log::error('Faculty payment-notification failed: ' . $e->getMessage(), [
            'product_id' => $product->id,
        ]);
    }
}

   private function markExpired($session)
{
    $product = $this->findProductFromMetadata($session);
    if (!$product) return;

    // Only downgrade if it wasn't already paid by another completed event
    if ($product->sampling_payment_status !== 'paid') {
        $product->update(['sampling_payment_status' => 'expired']);

        Log::info("Product {$product->id} checkout session expired.");

        $notification = Notification::create([
            'user_id'    => $product->user_id,
            'type'       => 'payment_expired',
            'title'      => 'Checkout Session Expired',
            'body'       => "Your checkout session for product #{$product->id} \"{$product->name}\" has expired. Please try the payment again.",
            'product_id' => $product->id,
        ]);

        event(new NotificationCreated($notification));
    }
}

private function markFailed($object)
{
    $product = $this->findProductFromMetadata($object);
    if (!$product) return;

    if ($product->sampling_payment_status !== 'paid') {
        $product->update(['sampling_payment_status' => 'failed']);

        Log::info("Product {$product->id} payment failed.");

        $notification = Notification::create([
            'user_id'    => $product->user_id,
            'type'       => 'payment_failed',
            'title'      => 'Payment Failed',
            'body'       => "Your payment for product #{$product->id} \"{$product->name}\" could not be processed. Please try again.",
            'product_id' => $product->id,
        ]);

        event(new NotificationCreated($notification));
    }
}
}