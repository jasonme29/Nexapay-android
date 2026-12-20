<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $page = DB::table('notifications')
            ->where('notifiable_type', $user::class)
            ->where('notifiable_id', $user->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(30);

        $page->getCollection()->transform(function (object $notification): array {
            $notification->data = is_array($notification->data)
                ? $notification->data
                : (json_decode((string) $notification->data, true) ?: []);
            return (array) $notification;
        });

        return response()->json([
            'notifications' => $page,
            'unread_count' => DB::table('notifications')
                ->where('notifiable_type', $user::class)
                ->where('notifiable_id', $user->id)
                ->whereNull('read_at')
                ->count(),
        ]);
    }

    public function markRead(Request $request, string $notificationId): JsonResponse
    {
        $updated = DB::table('notifications')
            ->where('id', $notificationId)
            ->where('notifiable_type', $request->user()::class)
            ->where('notifiable_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now(), 'updated_at' => now()]);

        abort_unless($updated === 1, 404, 'Unread notification not found.');

        return response()->json(['message' => 'Notification marked as read.']);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $updated = DB::table('notifications')
            ->where('notifiable_type', $request->user()::class)
            ->where('notifiable_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now(), 'updated_at' => now()]);

        return response()->json(['message' => 'Notifications marked as read.', 'updated' => $updated]);
    }
}
