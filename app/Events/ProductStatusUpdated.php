<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Product $product) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('product.' . $this->product->user_id),
            new PrivateChannel('faculty-products'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'status.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'id'                      => $this->product->id,
            'name'                    => $this->product->name,
            'status'                  => $this->product->status,
            'label'                   => $this->product->status_label,
            'class'                   => $this->product->status_class,
            'procurement_status'      => $this->product->procurement_status,
            'production_quote_status' => $this->product->production_quote_status,
        ];
    }
}