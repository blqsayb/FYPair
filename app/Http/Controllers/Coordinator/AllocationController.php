<?php

namespace App\Http\Controllers\Coordinator;

use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Coordinator\AssignRequest;
use App\Models\Project;
use App\Models\SupervisorProfile;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AllocationController extends Controller
{
    public function index(): View
    {
        $students = User::where('role', 'student')
            ->with(['studentProject.supervisor', 'supervisorRequestsSent.supervisor'])
            ->orderBy('name')
            ->get();

        $supervisors = SupervisorProfile::with('user')->get()->map(fn ($p) => [
            'user' => $p->user,
            'profile' => $p,
            'slots' => $p->availableSlots(),
        ])->sortBy('slots');

        return view('coordinator.allocation', compact('students', 'supervisors'));
    }

    /**
     * Manually assign (or reassign) a student to a supervisor. Creates the
     * project when none exists; closes any pending request first.
     */
    public function assign(AssignRequest $request, User $student): RedirectResponse
    {
        $supervisor = User::where('role', 'supervisor')->findOrFail($request->validated('supervisor_id'));
        $profile = $supervisor->supervisorProfile;

        if ($profile->isFull()) {
            return back()->withErrors(['supervisor_id' => 'This supervisor has no remaining capacity.']);
        }

        $student->supervisorRequestsSent()
            ->where('status', 'pending')
            ->update(['status' => 'rejected', 'remarks' => 'Closed by coordinator during manual allocation.', 'responded_at' => now()]);

        $existing = $student->studentProject;

        if ($existing) {
            if ($existing->supervisor_id === $supervisor->id) {
                return back()->with('status', 'Student is already assigned to this supervisor.');
            }
            $oldSupervisor = $existing->supervisor;
            $existing->supervisor_id = $supervisor->id;
            $existing->save();
            if ($oldSupervisor?->supervisorProfile) {
                $oldSupervisor->supervisorProfile->decrement('current_load');
            }
            $profile->increment('current_load');

            return back()->with('status', "{$student->name} reassigned to {$supervisor->name}.");
        }

        Project::create([
            'student_id' => $student->id,
            'supervisor_id' => $supervisor->id,
            'title' => $request->validated('title') ?? 'Title to be confirmed',
            'abstract' => null,
            'keywords' => null,
            'course_code' => $student->course_stage?->value ?? 'CSP600',
            'overall_progress' => 0,
            'status' => ProjectStatus::Active,
        ]);
        $profile->increment('current_load');

        return back()->with('status', "{$student->name} assigned to {$supervisor->name}.");
    }

    public function unassign(User $student): RedirectResponse
    {
        $project = $student->studentProject;
        if (! $project) {
            return back()->withErrors(['unassign' => 'This student has no assigned supervisor.']);
        }

        if ($project->supervisor?->supervisorProfile) {
            $project->supervisor->supervisorProfile->decrement('current_load');
        }
        $project->delete();

        return back()->with('status', "Supervisor removed for {$student->name}. The student may now request a supervisor.");
    }
}
