<?php

namespace Database\Seeders;

use App\Enums\CourseCode;
use App\Models\Milestone;
use App\Models\User;
use Illuminate\Database\Seeder;

class MilestoneSeeder extends Seeder
{
    public function run(): void
    {
        $coordinator = User::where('role', 'coordinator')->first();
        $createdBy = $coordinator?->id;

        $sixWeeks = now()->addWeeks(6);

        $csp600 = [
            ['Topic Selection & Supervisor Matching', 'Finalise the proposed title, run similarity screening, and secure a supervisor.', 1],
            ['Proposal Chapter 1: Introduction', 'Draft problem statement, objectives, scope and significance.', 3],
            ['Proposal Chapter 2: Literature Review', 'Review at least 15 relevant sources and identify the research gap.', 6],
            ['Proposal Chapter 3: Methodology', 'Document the proposed method, tools, and project plan.', 8],
            ['Oral Proposal Defence', 'Present the proposal to the evaluation panel.', 10],
            ['Complete Proposal Submission', 'Submit the full compiled proposal document for CSP600.', 12],
        ];

        $csp650 = [
            ['Project Development: Iteration 1', 'Complete the first development iteration with a baseline working system.', 2],
            ['System Development: Iteration 2', 'Implement core modules and integration tests.', 5],
            ['Mid-Project Progress Review', 'Demonstrate progress to the supervisor for mid-semester evaluation.', 7],
            ['Complete System Implementation', 'Finalise all features and freeze scope.', 10],
            ['Thesis Writing: Full Draft', 'Submit the complete thesis draft for supervisor review.', 12],
            ['Final Oral Defence & Demo', 'Present the final system and defend the thesis before the panel.', 14],
            ['Final Thesis & Source Code Submission', 'Submit the hardbound thesis, source code and user manual.', 15],
        ];

        foreach ($csp600 as [$title, $desc, $week]) {
            Milestone::create([
                'title' => $title,
                'description' => $desc,
                'course_code' => CourseCode::CSP600,
                'due_date' => now()->addWeeks($week),
                'created_by' => $createdBy,
            ]);
        }

        foreach ($csp650 as [$title, $desc, $week]) {
            Milestone::create([
                'title' => $title,
                'description' => $desc,
                'course_code' => CourseCode::CSP650,
                'due_date' => now()->addWeeks($week),
                'created_by' => $createdBy,
            ]);
        }
    }
}
