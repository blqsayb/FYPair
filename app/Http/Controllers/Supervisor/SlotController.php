<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supervisor\SlotStoreRequest;
use App\Http\Requests\Supervisor\ConsultationLogRequest;
use App\Models\AppNotification;
use App\Models\Consultation;
use App\Models\ConsultationSlot;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SlotController extends Controller
{
    public function index(\App\Services\SlotOccurrenceService $occurrences): View
    {
        $user = auth()->user();

        $grid = $occurrences->weeklyGrid($user);

        $templates = $user->consultationSlots()
            ->where('recurrence', 'weekly')
            ->whereNull('week_start')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('supervisor.slots', compact('grid', 'templates'));
    }

    public function store(SlotStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($data['recurrence'] === 'weekly') {
            // Recurring template: one row per weekday+time (no concrete date yet).
            auth()->user()->consultationSlots()->create([
                'slot_date' => now()->next($this->dayName((int) $data['day_of_week']))->toDateString(),
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'mode' => $data['mode'],
                'is_booked' => false,
                'recurrence' => 'weekly',
                'day_of_week' => $data['day_of_week'],
            ]);

            (new \App\Services\SlotOccurrenceService())->generateUpcoming(auth()->user());

            return back()->with('status', 'Weekly slot added to your timetable.');
        }

        // Ad-hoc: specific date, for one-off meetings or other commitments.
        $conflict = auth()->user()->consultationSlots()
            ->where('slot_date', $data['slot_date'])
            ->where(function ($q) use ($data) {
                $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                    ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                    ->orWhere(function ($w) use ($data) {
                        $w->where('start_time', '<', $data['start_time'])
                            ->where('end_time', '>', $data['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['slot_date' => 'This slot overlaps one of your existing slots.']);
        }

        auth()->user()->consultationSlots()->create([
            'slot_date' => $data['slot_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'mode' => $data['mode'],
            'is_booked' => false,
        ]);

        return back()->with('status', 'Ad-hoc slot created.');
    }

    private function dayName(int $dayOfWeek): string
    {
        return ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$dayOfWeek];
    }

    public function destroy(ConsultationSlot $slot): RedirectResponse
    {
        abort_unless($slot->supervisor_id === auth()->id(), 403);
        abort_if($slot->is_booked, 400, 'Booked slots cannot be deleted — cancel the consultation first.');

        if ($slot->recurrence === 'weekly' && $slot->week_start === null) {
            // Removing a weekly template also clears its future unbooked occurrences.
            ConsultationSlot::where('supervisor_id', $slot->supervisor_id)
                ->where('recurrence', 'weekly')
                ->where('day_of_week', $slot->day_of_week)
                ->where('start_time', $slot->start_time)
                ->whereNull('week_start')
                ->delete();

            ConsultationSlot::where('supervisor_id', $slot->supervisor_id)
                ->where('recurrence', 'weekly')
                ->where('day_of_week', $slot->day_of_week)
                ->where('start_time', $slot->start_time)
                ->where('is_booked', false)
                ->where('slot_date', '>=', now()->toDateString())
                ->delete();

            return back()->with('status', 'Weekly slot removed from your timetable.');
        }

        $slot->delete();

        return back()->with('status', 'Slot removed.');
    }

    /**
     * Accept a pending booking request: it becomes scheduled.
     */
    public function accept(\Illuminate\Http\Request $request, Consultation $consultation, NotificationService $notifications): RedirectResponse
    {
        abort_unless($consultation->supervisor_id === auth()->id(), 403);

        if ($consultation->status !== \App\Enums\ConsultationStatus::Pending) {
            return back()->withErrors(['accept' => 'Only pending bookings can be accepted.']);
        }

        $consultation->status = \App\Enums\ConsultationStatus::Scheduled;
        $consultation->save();

        $when = $consultation->slot->slot_date->format('d M Y') . ' at ' . $consultation->slot->start_time->format('H:i');

        $notifications->notify(
            $consultation->student,
            AppNotification::TYPE_CONSULTATION_UPDATED,
            'Consultation accepted',
            "{$consultation->supervisor->name} accepted your consultation on {$when} ({$consultation->mode->label()}).",
        );

        return back()->with('status', "Booking accepted — {$consultation->student->name} has been notified.");
    }

    /**
     * Decline a pending booking: it is cancelled and the slot reopens.
     */
    public function decline(\Illuminate\Http\Request $request, Consultation $consultation, NotificationService $notifications): RedirectResponse
    {
        abort_unless($consultation->supervisor_id === auth()->id(), 403);

        if ($consultation->status !== \App\Enums\ConsultationStatus::Pending) {
            return back()->withErrors(['decline' => 'Only pending bookings can be declined.']);
        }

        $request->validate(['reason' => ['nullable', 'string', 'max:500']]);

        $when = $consultation->slot->slot_date->format('d M Y') . ' at ' . $consultation->slot->start_time->format('H:i');

        $consultation->status = \App\Enums\ConsultationStatus::Cancelled;
        $consultation->save();

        $consultation->slot->is_booked = false;
        $consultation->slot->save();

        $reason = $request->input('reason');

        $notifications->notify(
            $consultation->student,
            AppNotification::TYPE_CONSULTATION_UPDATED,
            'Booking declined',
            "{$consultation->supervisor->name} declined your booking on {$when}" . ($reason ? ": \"{$reason}\"" : '.') . ' The slot is open again.',
        );

        return back()->with('status', 'Booking declined — the slot is open again.');
    }

    public function log(ConsultationLogRequest $request, Consultation $consultation, NotificationService $notifications): RedirectResponse
    {
        abort_unless($consultation->supervisor_id === auth()->id(), 403);

        $wasScheduled = $consultation->status === \App\Enums\ConsultationStatus::Scheduled;

        $consultation->update($request->validated());

        if ($wasScheduled && $request->validated('status') === 'completed') {
            $notifications->notify(
                $consultation->student,
                AppNotification::TYPE_CONSULTATION_UPDATED,
                'Consultation notes available',
                "Notes and action items from your consultation on {$consultation->slot->slot_date->format('d M Y')} have been recorded.",
            );
        }

        if ($wasScheduled && $request->validated('status') === 'cancelled') {
            $consultation->slot->update(['is_booked' => false]);
            $notifications->notify(
                $consultation->student,
                AppNotification::TYPE_CONSULTATION_UPDATED,
                'Consultation cancelled',
                "Your consultation on {$consultation->slot->slot_date->format('d M Y')} at {$consultation->slot->start_time->format('H:i')} was cancelled.",
            );
        }

        return back()->with('status', 'Consultation updated.');
    }
}
