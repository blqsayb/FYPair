<?php

namespace App\Services;

use App\Enums\ProjectStatus;
use App\Enums\RequestStatus;
use App\Models\AppNotification;
use App\Models\Project;
use App\Models\SupervisorRequest;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class RequestService
{
    public function __construct(private readonly NotificationService $notifications)
    {
    }

    /**
     * One-at-a-time rule: a student may not submit a new request while
     * another request is pending or approved.
     */
    public function assertCanSubmit(User $student): void
    {
        $blocking = $student->supervisorRequestsSent()
            ->whereIn('status', [RequestStatus::Pending, RequestStatus::Approved])
            ->exists();

        if ($blocking) {
            throw ValidationException::withMessages([
                'supervisor_id' => 'You already have a pending or approved supervision request. You may only send one request at a time.',
            ]);
        }
    }

    /**
     * Submit a new supervision request. The supervisor receives an in-app
     * notification and (if enabled) an email.
     */
    public function submit(User $student, User $supervisor, array $data): SupervisorRequest
    {
        $this->assertCanSubmit($student);

        return tap(SupervisorRequest::create([
            'student_id' => $student->id,
            'supervisor_id' => $supervisor->id,
            'proposed_title' => $data['proposed_title'],
            'proposed_abstract' => $data['proposed_abstract'] ?? null,
            'keywords' => $data['keywords'] ?? null,
            'similarity_score' => $data['similarity_score'] ?? null,
            'status' => RequestStatus::Pending,
        ]), function (SupervisorRequest $request) {
            $this->notifications->notify(
                $request->supervisor,
                AppNotification::TYPE_REQUEST_SUBMITTED,
                'New supervision request',
                "{$request->student->name} requested your supervision: \"{$request->proposed_title}\".",
            );
        });
    }

    /**
     * Approve a request: creates the student's project, increments the
     * supervisor's load, and blocks approval once capacity is full.
     */
    public function approve(SupervisorRequest $request, ?string $remarks = null): Project
    {
        if ($request->status !== RequestStatus::Pending) {
            throw ValidationException::withMessages([
                'status' => 'This request has already been responded to.',
            ]);
        }

        $profile = $request->supervisor->supervisorProfile;

        if ($profile->isFull()) {
            throw ValidationException::withMessages([
                'status' => 'Your supervision capacity is full — you cannot approve more requests.',
            ]);
        }

        $request->status = RequestStatus::Approved;
        $request->remarks = $remarks;
        $request->responded_at = now();
        $request->save();

        $project = Project::create([
            'student_id' => $request->student_id,
            'supervisor_id' => $request->supervisor_id,
            'title' => $request->proposed_title,
            'abstract' => $request->proposed_abstract,
            'keywords' => $request->keywords,
            'course_code' => $request->student->course_stage?->value ?? 'CSP600',
            'overall_progress' => 0,
            'status' => ProjectStatus::Active,
        ]);

        $profile->current_load = $profile->current_load + 1;
        $profile->save();

        $this->notifications->notify(
            $request->student,
            AppNotification::TYPE_REQUEST_APPROVED,
            'Supervision request approved',
            "{$request->supervisor->name} approved your supervision request" . ($remarks ? ": \"{$remarks}\"" : '.') . ' Your FYP project has been created.',
        );

        return $project;
    }

    /**
     * Reject a request with optional remarks. The student is notified and
     * becomes free to send a new request to another supervisor.
     */
    public function reject(SupervisorRequest $request, ?string $remarks = null): void
    {
        if ($request->status !== RequestStatus::Pending) {
            throw ValidationException::withMessages([
                'status' => 'This request has already been responded to.',
            ]);
        }

        $request->status = RequestStatus::Rejected;
        $request->remarks = $remarks;
        $request->responded_at = now();
        $request->save();

        $this->notifications->notify(
            $request->student,
            AppNotification::TYPE_REQUEST_REJECTED,
            'Supervision request declined',
            "{$request->supervisor->name} declined your supervision request" . ($remarks ? ": \"{$remarks}\"" : '.') . ' You may now request another supervisor.',
        );
    }
}
