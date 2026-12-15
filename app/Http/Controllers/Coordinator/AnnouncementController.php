<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coordinator\AnnouncementRequest;
use App\Models\Announcement;
use App\Models\AppNotification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with('coordinator')->latest()->paginate(15);

        return view('coordinator.announcements', compact('announcements'));
    }

    public function store(AnnouncementRequest $request, NotificationService $notifications): RedirectResponse
    {
        $data = $request->validated();

        $announcement = Announcement::create($data + ['coordinator_id' => auth()->id()]);

        $targets = $data['target_role'] === 'all'
            ? User::whereIn('role', ['student', 'supervisor'])->get()
            : User::where('role', $data['target_role'])->get();

        foreach ($targets as $target) {
            $notifications->notify(
                $target,
                AppNotification::TYPE_ANNOUNCEMENT,
                'Announcement: ' . $announcement->title,
                $announcement->content,
            );
        }

        return back()->with('status', "Announcement published and delivered to {$targets->count()} recipients.");
    }

    public function edit(Announcement $announcement): View
    {
        return view('coordinator.announcement-edit', ['announcement' => $announcement]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($request->validated());

        return redirect()->route('coordinator.announcements.index')->with('status', 'Announcement updated (no email re-sent).');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('status', 'Announcement removed.');
    }
}
