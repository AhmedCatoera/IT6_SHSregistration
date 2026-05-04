<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminNotificationController extends Controller
{
    public function index(): View
    {
        $notifications = Notification::query()
            ->where('account_id', auth()->id())
            ->orderByDesc('notification_id')
            ->paginate(20);

        return view('admin.notifications', compact('notifications'));
    }

    public function markRead(Notification $notification): RedirectResponse
    {
        abort_if((int) $notification->account_id !== (int) auth()->id(), 403);
        $notification->update(['is_read' => true]);

        return back();
    }

    public function markAllRead(): RedirectResponse
    {
        Notification::query()
            ->where('account_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back();
    }
}
