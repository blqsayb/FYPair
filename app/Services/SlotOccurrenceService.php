<?php

namespace App\Services;

use App\Models\ConsultationSlot;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class SlotOccurrenceService
{
    /** How many weeks of concrete slots to materialise ahead of today. */
    public const WEEKS_AHEAD = 3;

    /**
     * Materialise concrete slots for the supervisor's weekly recurring
     * templates for this week and the next N weeks. Idempotent: a template
     * (recurrence='weekly', day, time) for a given week_start is created once.
     */
    public function generateUpcoming(User $supervisor): void
    {
        $templates = $supervisor->consultationSlots()
            ->where('recurrence', 'weekly')
            ->whereNull('week_start')
            ->get();

        if ($templates->isEmpty()) {
            return;
        }

        $today = CarbonImmutable::today();
        $weekStart = $today->startOfWeek(CarbonImmutable::SUNDAY)->min($today->startOfWeek(CarbonImmutable::MONDAY));

        foreach ($templates as $template) {
            // Anchor day: the template's slot_date stores the first concrete
            // date; derive the weekday from day_of_week (0=Sun..6=Sat).
            for ($w = 0; $w <= self::WEEKS_AHEAD; $w++) {
                $weekStartOffset = $today->startOfWeek()->addWeeks($w);
                $occurrenceDate = $this->dateForDayInWeekOf($weekStartOffset, (int) $template->day_of_week);

                if ($occurrenceDate->lt($today)) {
                    continue;
                }

                ConsultationSlot::firstOrCreate([
                    'supervisor_id' => $supervisor->id,
                    'slot_date' => $occurrenceDate->toDateString(),
                    'start_time' => $template->start_time,
                    'end_time' => $template->end_time,
                ], [
                    'mode' => $template->mode,
                    'is_booked' => false,
                    'recurrence' => 'weekly',
                    'day_of_week' => $template->day_of_week,
                    'week_start' => $occurrenceDate->startOfWeek()->toDateString(),
                ]);
            }
        }
    }

    /**
     * Build a Mon–Fri weekly grid (rows = hour blocks, cells = slots) for the
     * supervisor across [week start, week start + 4 weeks].
     *
     * @return array<int, array<string, Collection>> weeks indexed by week-start date,
     *         each week mapping "YYYY-MM-DD" to a Collection of slots that day.
     */
    public function weeklyGrid(User $supervisor, int $weeks = 4): array
    {
        $this->generateUpcoming($supervisor);

        $from = CarbonImmutable::today()->startOfWeek();
        $to = $from->addWeeks($weeks)->endOfWeek();

        $slots = $supervisor->consultationSlots()
            ->whereBetween('slot_date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->with('consultation.student')
            ->get()
            ->keyBy('id');

        $grid = [];
        for ($w = 0; $w < $weeks; $w++) {
            $weekLabel = $from->addWeeks($w)->format('d M Y');
            $days = [];
            foreach ($slots as $slot) {
                $date = CarbonImmutable::parse($slot->slot_date->toDateString());
                if ($date->between($from->addWeeks($w)->startOfDay(), $from->addWeeks($w)->endOfWeek()->endOfDay())) {
                    $days[$slot->slot_date->toDateString()][] = $slot;
                }
            }
            $grid[$weekLabel] = collect($days)->sortKeys();
        }

        return $grid;
    }

    private function dateForDayInWeekOf(CarbonImmutable $weekStart, int $dayOfWeek): CarbonImmutable
    {
        // weekStart is Monday; PHP: Monday=1..Sunday=7. Our day_of_week: 0=Sun..6=Sat.
        $map = [6, 0, 1, 2, 3, 4, 5]; // day_of_week -> ISO offset adjustment
        $targetIsoDow = $dayOfWeek === 0 ? 7 : $dayOfWeek;
        $mondayIso = 1;
        $delta = ($targetIsoDow - $mondayIso + 7) % 7;

        return $weekStart->addDays($delta);
    }
}
