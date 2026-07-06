<?php

namespace App\Events;

use App\Models\Notification;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Notification $notification) {}

    public function broadcastOn()
    {
        return new PrivateChannel('notifications.' . $this->notification->user_id);
    }

    public function broadcastAs()
    {
        return 'notification.created';
    }

    public function broadcastWith()
    {
        return [
            'notification' => [
                'id'               => $this->notification->id,
                'type'             => $this->notification->type,
                'title'            => $this->notification->title,
                'body'             => $this->notification->body,
                'product_id'       => $this->notification->product_id,
                'created_at_human' => $this->notification->created_at->diffForHumans(),
            ],
            'unread_count' => Notification::where('user_id', $this->notification->user_id)
                ->unread()->count(),
        ];
    }
}