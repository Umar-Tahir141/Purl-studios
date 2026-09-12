<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks any faculty user whose chat access the Super Admin has disabled.
 * Applied to the faculty chat route group. Customers are never affected —
 * only faculty-side chat interaction is gated by this.
 */
class EnsureChatEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->isFaculty() && $user->chat_disabled) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your chat access has been disabled by an administrator.',
                ], 403);
            }

            abort(403, 'Your chat access has been disabled by an administrator.');
        }

        return $next($request);
    }
}