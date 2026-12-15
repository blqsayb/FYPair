<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $profile = $user->supervisorProfile;

        $projects = $user->supervisedProjects()
            ->with(['student', 'submissions' => fn ($q) => $q->where('status', 'pending')])
            ->withCount(['submissions as overdue_submissions' => fn ($q) => $q->where('status', 'needs_revision')])
            ->get()
            ->map(function ($project) {
                $milestones = \App\Models\Milestone::where('course_code', $project->course_code)
                    ->where('due_date', '<', now())
                    ->pluck('id');
                $submitted = $project->submissions()->whereIn('milestone_id', $milestones)->pluck('milestone_id');
                $project->overdue_milestones = $milestones->diff($submitted)->count();
                return $project;
            });

        $pendingRequests = $user->supervisorRequestsReceived()
            ->where('status', 'pending')
            ->with('student')
            ->count();

        return view('supervisor.dashboard', compact('user', 'profile', 'projects', 'pendingRequests'));
    }
}
