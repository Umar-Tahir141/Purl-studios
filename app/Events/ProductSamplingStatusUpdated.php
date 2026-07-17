<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductSamplingStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Product $product) {}

    public function broadcastOn()
    {
        return [
            new PrivateChannel('product.' . $this->product->user_id),
            new PrivateChannel('faculty-products'),
        ];
    }

    public function broadcastAs()
    {
        return 'sampling.status.updated';
    }

   public function broadcastWith()
{
    return [
        'id'                      => $this->product->id,
        'sampling_status'          => $this->product->sampling_status,
        'label'                    => $this->product->sampling_status_label,
        'class'                    => $this->product->sampling_status_class,
        'procurement_status'       => $this->product->procurement_status,
        'production_quote_status'  => $this->product->production_quote_status, // ADD THIS
    ];
}
}