<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductionQuoteCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Product $product)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('faculty-products'),
            new PrivateChannel('user.' . $this->product->user_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'production.quote.created';
    }

    public function broadcastWith(): array
    {
        return [
            'id'                   => $this->product->id,
            'name'                 => $this->product->name,
            'procurement_status'   => $this->product->procurement_status,
            'production_quote_status' => $this->product->production_quote_status,
            'user_id'              => $this->product->user_id,
        ];
    }
}