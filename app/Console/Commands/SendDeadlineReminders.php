<?php

namespace App\Console\Commands;

use App\Enums\CourseCode;
use App\Models\AppNotification;
use App\Models\Milestone;
use App\Models\Project;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendDeadlineReminders extends Command
{
    /** Reminders go out this many days before each milestone due date. */
    public const REMINDER_DAYS = [7, 3, 1];

    protected $signature = 'fypair:send-deadline-reminders';

    protected $description = 'Notify students and supervisors about milestones due in 7, 3, and 1 days';

    public function handle(NotificationService $notifications): int
    {
        $sent = 0;

        foreach (self::REMINDER_DAYS as $days) {
            $dueDate = now()->addDays($days)->toDateString();

            $milestones = Milestone::whereDate('due_date', $dueDate)->get();

            foreach ($milestones as $milestone) {
                $projects = Project::where('course_code', $milestone->course_code->value)
                    ->where('status', 'active')
                    ->with(['student', 'supervisor'])
                    ->get();

                foreach ($projects as $project) {
                    // Skip students who already submitted this milestone and got feedback-free approval flow going.
                    $submitted = $project->submissions()
                        ->where('milestone_id', $milestone->id)
                        ->whereIn('status', ['pending', 'approved', 'needs_revision'])
                        ->exists();

                    if ($submitted) {
                        continue;
                    }

                    $when = $milestone->due_date->format('d M Y');

                    $notifications->notify(
                        $project->student,
                        AppNotification::TYPE_DEADLINE_REMINDER,
                        "Milestone due in {$days} day(s)",
                        "\"{$milestone->title}\" is due on {$when}. Submit your deliverable before the deadline.",
                    );
                    $sent++;

                    $notifications->notify(
                        $project->supervisor,
                        AppNotification::TYPE_DEADLINE_REMINDER,
                        "Supervisee milestone due in {$days} day(s)",
                        "\"{$milestone->title}\" for {$project->student->name} is due on {$when}.",
                    );
                    $sent++;
                }
            }
        }

        $this->info("Sent {$sent} deadline reminders.");

        return self::SUCCESS;
    }
}
