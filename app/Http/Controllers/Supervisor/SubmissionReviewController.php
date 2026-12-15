<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supervisor\SubmissionReviewRequest;
use App\Models\AppNotification;
use App\Models\Project;
use App\Models\ProgressSubmission;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class SubmissionReviewController extends Controller
{
    public function index(): View
    {
        $submissions = ProgressSubmission::whereHas('project', fn ($q) => $q->where('supervisor_id', auth()->id()))
            ->with(['project.student', 'milestone'])
            ->orderBy('submitted_at', 'desc')
            ->paginate(20);

        return view('supervisor.submissions', compact('submissions'));
    }

    public function review(SubmissionReviewRequest $request, ProgressSubmission $submission, NotificationService $notifications): RedirectResponse
    {
        $this->authorizeSubmission($submission);

        $status = \App\Enums\SubmissionStatus::from($request->validated('status'));

        $submission->status = $status;
        $submission->supervisor_feedback = $request->validated('feedback');
        $submission->reviewed_at = now();
        $submission->save();

        $submission->project->recomputeProgress();

        $notifications->notify(
            $submission->student,
            AppNotification::TYPE_SUBMISSION_FEEDBACK,
            'Feedback on your submission',
            "Your submission for \"{$submission->milestone->title}\" was reviewed: {$status->label()}." . ($request->validated('feedback') ? " Feedback: \"{$request->validated('feedback')}\"" : ''),
        );

        return back()->with('status', 'Submission reviewed.');
    }

    public function download(ProgressSubmission $submission)
    {
        $this->authorizeSubmission($submission);

        abort_unless($submission->file_path && Storage::disk('public')->exists($submission->file_path), 404);

        return Storage::disk('public')->download(
            $submission->file_path,
            $submission->milestone->title . ' — ' . $submission->student->name . '.' . pathinfo($submission->file_path, PATHINFO_EXTENSION),
        );
    }

    private function authorizeSubmission(ProgressSubmission $submission): void
    {
        abort_unless($submission->project->supervisor_id === auth()->id(), 403);
    }
}
