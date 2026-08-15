<?php
// app/Events/ConversationStarted.php
// Notifies the faculty queue (all faculty) that a new unassigned conversation exists.
namespace App\Events;

use App\Models\Conversation;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConversationStarted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

     public $queue = 'chat-meta';   // ← redis que

    public function __construct(public Conversation $conversation) {}

    public function broadcastOn()
    {
        return new PrivateChannel('faculty-chat');
    }

    public function broadcastAs()
    {
        return 'conversation.started';
    }

    public function broadcastWith()
    {
        $this->conversation->loadMissing('customer.profile', 'product');
        $name = trim(
            ($this->conversation->customer->profile->first_name ?? '') . ' ' . ($this->conversation->customer->profile->last_name ?? '')
        ) ?: $this->conversation->customer->email;

        return [
            'id'            => $this->conversation->id,
            'customer_name' => $name,
            'product'       => $this->conversation->product?->name,
            'created_at'    => $this->conversation->created_at->diffForHumans(),
        ];
    }
}