<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ShippingAddressUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Product $product)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('faculty-products'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'shipping.address.updated';
    }

    public function broadcastWith(): array
    {
        $this->product->refresh();

        return [
            'id'                      => $this->product->id,
            'shipping_address'        => $this->product->shipping_address,
            'sampling_payment_status' => $this->product->sampling_payment_status,
        ];
    }
}