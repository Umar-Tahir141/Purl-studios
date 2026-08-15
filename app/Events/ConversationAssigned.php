<?php
// app/Events/ConversationAssigned.php
namespace App\Events;

use App\Models\Conversation;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConversationAssigned implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

     public $queue = 'chat-meta';   // ← redis que

    public function __construct(public Conversation $conversation) {}

    public function broadcastOn()
    {
        return new PrivateChannel('conversation.' . $this->conversation->id);
    }

    public function broadcastAs()
    {
        return 'conversation.assigned';
    }

    public function broadcastWith()
    {
        return ['id' => $this->conversation->id, 'status' => $this->conversation->status];
    }
}