<?php

namespace Tests\Feature;

use App\Enums\ProjectStatus;
use App\Enums\RequestStatus;
use App\Models\SupervisorProfile;
use App\Models\SupervisorRequest;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SupervisorRequestWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    private User $supervisor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);

        $this->student = User::where('role', 'student')->first();
        $this->supervisor = User::where('role', 'supervisor')->first();
    }

    public function test_student_cannot_submit_second_request_while_pending(): void
    {
        $service = app(\App\Services\RequestService::class);

        $service->submit($this->student, $this->supervisor, [
            'proposed_title' => 'First proposed title',
            'proposed_abstract' => 'Abstract.',
            'keywords' => 'kw',
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $otherSupervisor = User::where('role', 'supervisor')->skip(1)->first();
        $service->submit($this->student, $otherSupervisor, [
            'proposed_title' => 'Second title',
        ]);
    }

    public function test_student_cannot_submit_second_request_while_approved(): void
    {
        $service = app(\App\Services\RequestService::class);
        $request = $service->submit($this->student, $this->supervisor, ['proposed_title' => 'T']);
        $service->approve($request);

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $otherSupervisor = User::where('role', 'supervisor')->skip(1)->first();
        $service->submit($this->student, $otherSupervisor, ['proposed_title' => 'T2']);
    }

    public function test_rejected_student_can_request_again(): void
    {
        $service = app(\App\Services\RequestService::class);
        $request = $service->submit($this->student, $this->supervisor, ['proposed_title' => 'T']);
        $service->reject($request, 'Not my area.');

        $otherSupervisor = User::where('role', 'supervisor')->skip(1)->first();
        $second = $service->submit($this->student, $otherSupervisor, ['proposed_title' => 'T2']);

        $this->assertSame(RequestStatus::Pending, $second->status);
    }

    public function test_approval_creates_project_and_increments_load(): void
    {
        $service = app(\App\Services\RequestService::class);
        $request = $service->submit($this->student, $this->supervisor, [
            'proposed_title' => 'Title to supervise',
            'proposed_abstract' => 'Abstract.',
            'keywords' => 'kw',
        ]);

        $project = $service->approve($request, 'Welcome aboard.');

        $this->assertSame(RequestStatus::Approved, $request->refresh()->status);
        $this->assertSame('Title to supervise', $project->title);
        $this->assertSame($this->student->id, $project->student_id);
        $this->assertSame(ProjectStatus::Active, $project->status);
        $this->assertSame(1, $this->supervisor->supervisorProfile->current_load);
    }

    public function test_approval_blocked_when_capacity_full(): void
    {
        $profile = SupervisorProfile::where('user_id', $this->supervisor->id)->first();
        $profile->max_capacity = 1;
        $profile->current_load = 1;
        $profile->save();

        $service = app(\App\Services\RequestService::class);
        $request = $service->submit($this->student, $this->supervisor, ['proposed_title' => 'T']);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $service->approve($request);
    }

    public function test_double_decision_is_rejected(): void
    {
        $service = app(\App\Services\RequestService::class);
        $request = $service->submit($this->student, $this->supervisor, ['proposed_title' => 'T']);
        $service->approve($request);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $service->reject($request);
    }

    public function test_request_submission_notifies_supervisor_by_email(): void
    {
        Mail::fake();

        $service = app(\App\Services\RequestService::class);
        $service->submit($this->student, $this->supervisor, ['proposed_title' => 'Notify me']);

        Mail::assertSent(\App\Mail\AppNotificationMail::class, 1);
        $this->assertTrue(
            $this->supervisor->appNotifications()
                ->where('type', \App\Models\AppNotification::TYPE_REQUEST_SUBMITTED)
                ->exists()
        );
    }
}
