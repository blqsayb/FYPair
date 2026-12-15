<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = auth()->user()->appNotifications()->latest()->paginate(25);

        return view('notifications.index', compact('notifications'));
    }

    public function read(AppNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->is_read = true;
        $notification->save();

        return back();
    }

    public function readAll(): RedirectResponse
    {
        auth()->user()->appNotifications()->where('is_read', false)->update(['is_read' => true]);

        return back()->with('status', 'All notifications marked as read.');
    }
}
