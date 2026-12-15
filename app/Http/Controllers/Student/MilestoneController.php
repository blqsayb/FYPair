<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\SubmissionStoreRequest;
use App\Models\AppNotification;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class MilestoneController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $project = $user->studentProject()->with('supervisor')->first();

        if (! $project) {
            return view('student.milestones', ['project' => null, 'milestones' => collect(), 'submissions' => collect()]);
        }

        $sort = request()->input('sort', 'oldest');

        $milestones = \App\Models\Milestone::where('course_code', $project->course_code)
            ->orderBy('due_date', $sort === 'newest' ? 'desc' : 'asc')
            ->get();

        $submissions = $project->submissions()->with('milestone')->get()->keyBy('milestone_id');

        return view('student.milestones', compact('project', 'milestones', 'submissions', 'sort'));
    }

    public function store(SubmissionStoreRequest $request, NotificationService $notifications): RedirectResponse
    {
        $user = $request->user();
        $project = $user->studentProject()->firstOrFail();

        $milestone = \App\Models\Milestone::where('course_code', $project->course_code)
            ->findOrFail($request->validated('milestone_id'));

        $existing = $project->submissions()->where('milestone_id', $milestone->id)->first();

        if ($existing && $existing->status === \App\Enums\SubmissionStatus::Pending) {
            return back()->withErrors(['milestone_id' => 'This milestone already has a submission awaiting review.']);
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions/' . $project->id, 'public');
        }

        $project->submissions()->updateOrCreate(
            ['milestone_id' => $milestone->id],
            [
                'student_id' => $user->id,
                'notes' => $request->validated('notes'),
                'file_path' => $filePath,
                'status' => \App\Enums\SubmissionStatus::Pending,
                'supervisor_feedback' => null,
                'submitted_at' => now(),
                'reviewed_at' => null,
            ],
        );

        $notifications->notify(
            $project->supervisor,
            AppNotification::TYPE_SUBMISSION_SUBMITTED,
            'New milestone submission',
            "{$user->name} submitted \"{$milestone->title}\".",
        );

        return back()->with('status', 'Submission recorded for "' . $milestone->title . '".');
    }
}
