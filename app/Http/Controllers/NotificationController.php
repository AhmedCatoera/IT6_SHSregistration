<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function poll(Request $request): JsonResponse
    {
        $account = $request->user();

        $unread = Notification::query()
            ->where('account_id', $account->account_id)
            ->where('is_read', false)
            ->count();

        $items = Notification::query()
            ->where('account_id', $account->account_id)
            ->orderByDesc('notification_id')
            ->limit(15)
            ->get(['notification_id', 'message', 'type', 'is_read', 'created_at']);

        return response()->json([
            'unread_count' => $unread,
            'items' => $items,
        ]);
    }
}
