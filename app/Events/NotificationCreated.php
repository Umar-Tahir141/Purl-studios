<?php
// app/Events/NotificationCreated.php

namespace App\Events;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Notification $notification;
    public int $userId;
    public int $unreadCount;
    public array $badgeCounts;

    public function __construct(Notification $notification, ?int $userId = null)
    {
        $this->notification = $notification;
        // Fallback to notification's user_id if not passed explicitly
        $this->userId = $userId ?? $notification->user_id;
        $this->unreadCount = Notification::where('user_id', $this->userId)->unread()->count();
        $this->badgeCounts = NotificationService::getUnreadBadgeCounts($this->userId);
    }

    public function broadcastOn()
    {
        return new PrivateChannel('notifications.' . $this->userId);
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
                'product_status'   => $this->notification->product?->status,
                'read'             => false,
                'created_at_human' => $this->notification->created_at->diffForHumans(),
            ],
            'unread_count' => $this->unreadCount,
            'badge_counts' => $this->badgeCounts,
        ];
    }
}