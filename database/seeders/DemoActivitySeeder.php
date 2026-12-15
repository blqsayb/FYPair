<?php

namespace Database\Seeders;

use App\Enums\ConsultationMode;
use App\Enums\ConsultationStatus;
use App\Enums\ProjectStatus;
use App\Enums\RequestStatus;
use App\Enums\SubmissionStatus;
use App\Models\AppNotification;
use App\Models\Consultation;
use App\Models\ConsultationSlot;
use App\Models\Message;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\ProgressSubmission;
use App\Models\SupervisorRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoActivitySeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'student')->get();
        $supervisors = User::where('role', 'supervisor')->get();
        $faizal = $supervisors->firstWhere('email', 'faizal@uitm.edu.my');
        $huda = $supervisors->firstWhere('email', 'nurulhuda@uitm.edu.my');
        $aisyah = $supervisors->firstWhere('email', 'aisyah@uitm.edu.my');

        // Approved: Husna binti Ahmad (CSP650) supervises under Dr. Faizal.
        $meiling = $students->firstWhere('staff_or_student_id', '2022998412');
        SupervisorRequest::create([
            'student_id' => $meiling->id,
            'supervisor_id' => $faizal->id,
            'proposed_title' => 'Coffee Leaf Rust Severity Classification Using Mobile Deep Learning',
            'proposed_abstract' => 'Classifies coffee leaf rust severity grades from smartphone photos with an on-device lightweight CNN for smallholder farmers.',
            'keywords' => 'deep learning, cnn, agriculture, mobile',
            'similarity_score' => 62.40,
            'status' => RequestStatus::Approved,
            'remarks' => 'Good scope. Bring your dataset proposal to our first meeting.',
            'responded_at' => now()->subDays(20),
            'created_at' => now()->subDays(25),
        ]);
        $meilingProject = Project::create([
            'student_id' => $meiling->id,
            'supervisor_id' => $faizal->id,
            'title' => 'Coffee Leaf Rust Severity Classification Using Mobile Deep Learning',
            'abstract' => 'Classifies coffee leaf rust severity grades from smartphone photos with an on-device lightweight CNN for smallholder farmers.',
            'keywords' => 'deep learning, cnn, agriculture, mobile',
            'course_code' => 'CSP650',
            'overall_progress' => 0,
            'status' => ProjectStatus::Active,
        ]);
        $faizal->supervisorProfile->increment('current_load');

        // Approved: Priya (CSP650) under Ts. Nurul Huda.
        $priya = $students->firstWhere('staff_or_student_id', '2022456719');
        SupervisorRequest::create([
            'student_id' => $priya->id,
            'supervisor_id' => $huda->id,
            'proposed_title' => 'Web-Based Alumni Tracer Study System for FSKM',
            'proposed_abstract' => 'A tracer study system that collects graduate employment data and produces analytics reports for faculty quality audit.',
            'keywords' => 'web application, tracer study, alumni, analytics',
            'similarity_score' => 51.20,
            'status' => RequestStatus::Approved,
            'remarks' => 'Approved. Refer to the FSKM audit report template for the output section.',
            'responded_at' => now()->subDays(35),
            'created_at' => now()->subDays(40),
        ]);
        $priyaProject = Project::create([
            'student_id' => $priya->id,
            'supervisor_id' => $huda->id,
            'title' => 'Web-Based Alumni Tracer Study System for FSKM',
            'abstract' => 'A tracer study system that collects graduate employment data and produces analytics reports for faculty quality audit.',
            'keywords' => 'web application, tracer study, alumni, analytics',
            'course_code' => 'CSP650',
            'overall_progress' => 0,
            'status' => ProjectStatus::Active,
        ]);
        $huda->supervisorProfile->increment('current_load');

        // Pending: Aiman (Data Science, CSP600) requests Dr. Lim.
        $aiman = $students->firstWhere('staff_or_student_id', '2023105238');
        SupervisorRequest::create([
            'student_id' => $aiman->id,
            'supervisor_id' => $supervisors->firstWhere('email', 'weichong@uitm.edu.my')->id,
            'proposed_title' => 'Bus Ridership Demand Forecasting for Melaka Public Transport',
            'proposed_abstract' => 'Forecasts daily bus ridership per route using weather and holiday features to support scheduling decisions.',
            'keywords' => 'forecasting, time series, public transport, analytics',
            'status' => RequestStatus::Pending,
            'created_at' => now()->subDays(2),
        ]);

        // Pending: Wan Ahmad Faiz requests Dr. Aisyah.
        $faiz = $students->firstWhere('staff_or_student_id', '2023771245');
        SupervisorRequest::create([
            'student_id' => $faiz->id,
            'supervisor_id' => $aisyah->id,
            'proposed_title' => 'Security Assessment of FYPair: An RBAC Web Application Case Study',
            'proposed_abstract' => 'Conducts a structured penetration test on a role-based web application and documents remediation.',
            'keywords' => 'penetration testing, web security, rbac',
            'status' => RequestStatus::Pending,
            'created_at' => now()->subDays(1),
        ]);

        // Submissions for Mei Ling (CSP650 iteration 1 & 2)
        $csp650Milestones = Milestone::where('course_code', 'CSP650')->orderBy('due_date')->get();
        $this->makeSubmission($meilingProject, $csp650Milestones[0], SubmissionStatus::Approved, 'Baseline model training script and dataset collected (1,200 images).', 'Good dataset size. Pre-process with augmentation before next iteration.', now()->subDays(15));
        $this->makeSubmission($meilingProject, $csp650Milestones[1], SubmissionStatus::NeedsRevision, 'Core classification module with 74% accuracy.', 'Accuracy is low — revisit your training split and class imbalance handling.', now()->subDays(4));

        // Submissions for Priya
        $this->makeSubmission($priyaProject, $csp650Milestones[0], SubmissionStatus::Approved, 'User management and survey module skeleton done.', 'Clean schema. Add seed data for the demo.', now()->subDays(18));
        $this->makeSubmission($priyaProject, $csp650Milestones[1], SubmissionStatus::Pending, 'Analytics module with exportable charts.', null, now()->subDays(1));

        $meilingProject->recomputeProgress();
        $priyaProject->recomputeProgress();

        // Consultation slots (next 3 weeks, some booked)
        $slotDefs = [
            [$huda, 4, '09:00', '10:00', ConsultationMode::Online, true, $priya, 'Analytics module walkthrough'],
            [$huda, 6, '11:00', '12:00', ConsultationMode::FaceToFace, false, null, null],
            [$aisyah, 2, '15:00', '16:00', ConsultationMode::Online, false, null, null],
            [$supervisors->firstWhere('email', 'weichong@uitm.edu.my'), 4, '10:00', '11:00', ConsultationMode::FaceToFace, false, null, null],
        ];

        foreach ($slotDefs as [$sup, $inDays, $start, $end, $mode, $booked, $student, $agenda]) {
            $slot = ConsultationSlot::create([
                'supervisor_id' => $sup->id,
                'slot_date' => now()->addDays($inDays)->toDateString(),
                'start_time' => $start,
                'end_time' => $end,
                'mode' => $mode,
                'is_booked' => $booked,
            ]);

            if ($booked && $student) {
                Consultation::create([
                    'slot_id' => $slot->id,
                    'project_id' => $student->studentProject?->id,
                    'student_id' => $student->id,
                    'supervisor_id' => $sup->id,
                    'agenda' => $agenda,
                    'status' => ConsultationStatus::Scheduled,
                ]);
            }
        }

        // Dr. Faizal's weekly timetable: recurring templates (day_of_week: 1=Mon, 3=Wed)
        ConsultationSlot::create([
            'supervisor_id' => $faizal->id,
            'slot_date' => now()->next('Monday')->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'mode' => ConsultationMode::FaceToFace,
            'is_booked' => false,
            'recurrence' => 'weekly',
            'day_of_week' => 1,
        ]);
        ConsultationSlot::create([
            'supervisor_id' => $faizal->id,
            'slot_date' => now()->next('Wednesday')->toDateString(),
            'start_time' => '14:00',
            'end_time' => '15:00',
            'mode' => ConsultationMode::Online,
            'is_booked' => false,
            'recurrence' => 'weekly',
            'day_of_week' => 3,
        ]);

        // Materialise the next 3 weeks of concrete slots from those templates,
        // then book the first Monday slot for Mei Ling (iteration 2 revision).
        $svc = new \App\Services\SlotOccurrenceService();
        $svc->generateUpcoming($faizal);

        $firstMonday = ConsultationSlot::where('supervisor_id', $faizal->id)
            ->where('day_of_week', 1)
            ->where('slot_date', '>=', now()->toDateString())
            ->orderBy('slot_date')
            ->first();
        if ($firstMonday) {
            $firstMonday->update(['is_booked' => true]);
            Consultation::create([
                'slot_id' => $firstMonday->id,
                'project_id' => $meilingProject->id,
                'student_id' => $meiling->id,
                'supervisor_id' => $faizal->id,
                'agenda' => 'Iteration 2 revision plan',
                'mode' => ConsultationMode::FaceToFace,
                'status' => ConsultationStatus::Pending,
            ]);
        }

        // One ad-hoc slot for Faizal (one-off meeting on Friday this week)
        ConsultationSlot::create([
            'supervisor_id' => $faizal->id,
            'slot_date' => now()->next('Friday')->toDateString(),
            'start_time' => '16:00',
            'end_time' => '17:00',
            'mode' => ConsultationMode::Online,
            'is_booked' => false,
        ]);

        // A completed consultation with notes for Mei Ling
        $pastSlot = ConsultationSlot::create([
            'supervisor_id' => $faizal->id,
            'slot_date' => now()->subDays(12)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'mode' => ConsultationMode::FaceToFace,
            'is_booked' => true,
        ]);
        Consultation::create([
            'slot_id' => $pastSlot->id,
            'project_id' => $meilingProject->id,
            'student_id' => $meiling->id,
            'supervisor_id' => $faizal->id,
            'agenda' => 'Dataset collection review',
            'meeting_notes' => 'Reviewed 1,200-image dataset. Class distribution is imbalanced toward healthy leaves. Discussed augmentation strategy.',
            'action_items' => 'Student: apply augmentation pipeline. Supervisor: share reference paper on class weighting.',
            'status' => ConsultationStatus::Completed,
        ]);

        // Messages
        Message::create(['sender_id' => $meiling->id, 'receiver_id' => $faizal->id, 'body' => 'Assalamualaikum Dr., I have retrained with augmentation. Accuracy is now 81%. Shall I update the submission?', 'is_read' => true, 'created_at' => now()->subDays(1)]);
        Message::create(['sender_id' => $faizal->id, 'receiver_id' => $meiling->id, 'body' => 'Well done. Yes — resubmit milestone 2 with the new training curve.', 'is_read' => false, 'created_at' => now()->subHours(20)]);
        Message::create(['sender_id' => $aiman->id, 'receiver_id' => $supervisors->firstWhere('email', 'weichong@uitm.edu.my')->id, 'body' => 'Dr., may I know if you still have supervision slots for CSP600 this semester?', 'is_read' => false, 'created_at' => now()->subDays(2)]);

        // In-app notifications
        AppNotification::create(['user_id' => $meiling->id, 'type' => AppNotification::TYPE_SUBMISSION_FEEDBACK, 'title' => 'Feedback on your submission', 'message' => 'Dr. Ahmad Faizal reviewed Iteration 2: Needs revision — accuracy is low, revisit your training split.', 'is_read' => false]);
        AppNotification::create(['user_id' => $aiman->id, 'type' => AppNotification::TYPE_REQUEST_SUBMITTED, 'title' => 'Supervision request sent', 'message' => 'Your request to Dr. Lim Wei Chong is pending review.', 'is_read' => false]);
        AppNotification::create(['user_id' => $supervisors->firstWhere('email', 'weichong@uitm.edu.my')->id, 'type' => AppNotification::TYPE_REQUEST_SUBMITTED, 'title' => 'New supervision request', 'message' => 'Aiman Zulkarnain requested supervision: Bus Ridership Demand Forecasting for Melaka Public Transport.', 'is_read' => false]);
        AppNotification::create(['user_id' => $faizal->id, 'type' => AppNotification::TYPE_SUBMISSION_SUBMITTED, 'title' => 'New milestone submission', 'message' => 'Husna binti Ahmad submitted Core Development Iteration 2.', 'is_read' => false]);
    }

    private function makeSubmission(Project $project, Milestone $milestone, SubmissionStatus $status, ?string $notes, ?string $feedback, $submittedAt): void
    {
        ProgressSubmission::create([
            'project_id' => $project->id,
            'milestone_id' => $milestone->id,
            'student_id' => $project->student_id,
            'notes' => $notes,
            'status' => $status,
            'supervisor_feedback' => $feedback,
            'submitted_at' => $submittedAt,
            'reviewed_at' => $status === SubmissionStatus::Pending ? null : $submittedAt->copy()->addDays(2),
            'created_at' => $submittedAt,
        ]);
    }
}
