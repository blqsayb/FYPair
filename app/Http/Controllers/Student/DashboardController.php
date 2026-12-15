<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $project = $user->studentProject()->with('supervisor')->first();
        $activeRequest = $user->supervisorRequestsSent()
            ->whereIn('status', ['pending', 'approved'])
            ->with('supervisor')
            ->latest()
            ->first();

        $upcomingMilestones = $project
            ? \App\Models\Milestone::where('course_code', $project->course_code)
                ->where('due_date', '>=', now())
                ->orderBy('due_date')
                ->take(3)
                ->get()
            : collect();

        $nextConsultation = $project
            ? \App\Models\Consultation::where('student_id', $user->id)
                ->where('status', 'scheduled')
                ->with('slot')
                ->join('consultation_slots', 'consultations.slot_id', '=', 'consultation_slots.id')
                ->orderBy('consultation_slots.slot_date')
                ->select('consultations.*')
                ->first()
            : null;

        $unreadNotifications = $user->unreadNotificationsCount();

        return view('student.dashboard', compact('user', 'project', 'activeRequest', 'upcomingMilestones', 'nextConsultation', 'unreadNotifications'));
    }
}
