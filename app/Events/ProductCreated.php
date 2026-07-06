<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Product $product) {}

    /**
     * Same channel your faculty dashboard already listens on for status updates.
     */
    public function broadcastOn()
    {
        return new PrivateChannel('faculty-products');
    }

    public function broadcastAs()
    {
        return 'product.created';
    }

    /**
     * Render the exact same partial faculty already uses for grid/list cards,
     * so the JS just has to insert HTML — no duplicated markup logic.
     */
    public function broadcastWith()
    {
        return [
            'id'   => $this->product->id,
            'html' => view('facultydash-partials.product-card', [
                'product' => $this->product->load('user'), // whatever relation gives owner_name/email
            ])->render(),
        ];
    }
}