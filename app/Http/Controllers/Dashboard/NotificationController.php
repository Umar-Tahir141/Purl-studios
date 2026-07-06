<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn ($n) => [
                'id'               => $n->id,
                'type'             => $n->type,
                'title'            => $n->title,
                'body'             => $n->body,
                'product_id'       => $n->product_id,
                'read'             => !is_null($n->read_at),
                'created_at_human' => $n->created_at->diffForHumans(),
            ]);

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => Notification::where('user_id', Auth::id())->unread()->count(),
        ]);
    }

    public function markAllRead()
    {
        Notification::where('user_id', Auth::id())->unread()->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function markRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) abort(403);
        $notification->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function destroy(Notification $notification)
{
    if ($notification->user_id !== Auth::id()) abort(403);

    $notification->delete();

    return response()->json([
        'success'      => true,
        'unread_count' => Notification::where('user_id', Auth::id())->unread()->count(),
    ]);
}

}