<?php

namespace App\Http\Controllers\Coordinator;

use App\Enums\CourseCode;
use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\SupervisorProfile;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index(): View
    {
        $students = User::where('role', 'student')->with(['studentProject.supervisor', 'supervisorRequestsSent'])->get();

        $byStage = $students->groupBy(fn ($s) => $s->course_stage?->value ?? 'unassigned');

        $stats = [
            'total_students' => $students->count(),
            'matched' => $students->filter(fn ($s) => $s->studentProject !== null)->count(),
            'pending' => $students->filter(fn ($s) => $s->supervisorRequestsSent->contains('status', 'pending'))->count(),
            'unmatched' => $students->filter(fn ($s) => $s->studentProject === null
                && ! $s->supervisorRequestsSent->whereIn('status', ['pending', 'approved'])->isNotEmpty())->count(),
        ];

        foreach ([CourseCode::CSP600, CourseCode::CSP650] as $stage) {
            $stageStudents = $byStage->get($stage->value, collect());
            $stats['stages'][$stage->value] = [
                'students' => $stageStudents->count(),
                'matched' => $stageStudents->filter(fn ($s) => $s->studentProject !== null)->count(),
                'avg_progress' => (int) round($stageStudents->filter(fn ($s) => $s->studentProject)->avg(fn ($s) => $s->studentProject->overall_progress) ?? 0),
            ];
        }

        $supervisorLoad = SupervisorProfile::with('user')
            ->get()
            ->map(fn ($p) => [
                'name' => $p->user->name,
                'load' => $p->current_load,
                'capacity' => $p->max_capacity,
                'utilisation' => $p->max_capacity > 0 ? (int) round($p->current_load / $p->max_capacity * 100) : 0,
            ])
            ->sortByDesc('load')
            ->values();

        $atRisk = $this->atRiskStudents($students);

        $overdueMilestoneCount = Milestone::where('due_date', '<', now())->count();
        $upcomingMilestones = Milestone::where('due_date', '>=', now())->orderBy('due_date')->take(5)->get();

        return view('coordinator.dashboard', compact('stats', 'supervisorLoad', 'atRisk', 'overdueMilestoneCount', 'upcomingMilestones'));
    }

    public function exportCsv()
    {
        $students = User::where('role', 'student')
            ->with(['studentProject.supervisor', 'supervisorRequestsSent'])
            ->orderBy('name')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="fypair-progress-summary.csv"',
        ];

        $callback = function () use ($students) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Student ID', 'Name', 'Stage', 'Program', 'Supervisor', 'Progress %', 'Status']);
            foreach ($students as $s) {
                $project = $s->studentProject;
                fputcsv($out, [
                    $s->staff_or_student_id,
                    $s->name,
                    $s->course_stage?->value ?? '',
                    $s->program ?? '',
                    $project?->supervisor?->name ?? '—',
                    $project?->overall_progress ?? 0,
                    $project ? 'Matched' : ($s->supervisorRequestsSent->contains('status', 'pending') ? 'Request pending' : 'Unmatched'),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $students = User::where('role', 'student')
            ->with(['studentProject.supervisor'])
            ->orderBy('name')
            ->get();

        $matched = $students->filter(fn ($s) => $s->studentProject !== null)->count();

        return \PDF::loadView('coordinator.reports.progress-pdf', [
            'students' => $students,
            'generatedAt' => now(),
            'matched' => $matched,
            'total' => $students->count(),
        ])->download('fypair-progress-summary.pdf');
    }

    /**
     * At-risk: matched students with ≥1 overdue milestone (past due date,
     * no submission) or an overall progress of 0 with an overdue milestone.
     */
    private function atRiskStudents(Collection $students): Collection
    {
        return $students
            ->filter(fn ($s) => $s->studentProject !== null)
            ->map(function ($s) {
                $project = $s->studentProject;
                $overdueIds = Milestone::where('course_code', $project->course_code)
                    ->where('due_date', '<', now())
                    ->pluck('id');
                $submitted = $project->submissions()->pluck('milestone_id');
                $overdue = $overdueIds->diff($submitted)->count();
                if ($overdue > 0) {
                    return ['student' => $s, 'overdue' => $overdue];
                }
                return null;
            })
            ->filter()
            ->values();
    }
}
