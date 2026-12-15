<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\BookingStoreRequest;
use App\Models\AppNotification;
use App\Models\Consultation;
use App\Models\ConsultationSlot;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ConsultationController extends Controller
{
    public function index(\App\Services\SlotOccurrenceService $occurrences, \Illuminate\Http\Request $request): View
    {
        $user = auth()->user();
        $project = $user->studentProject()->with('supervisor')->first();

        $weekOffset = max(0, min(2, (int) $request->query('week', 0)));
        $weekStart = \Carbon\CarbonImmutable::today()->startOfWeek()->addWeeks($weekOffset);
        $days = [];
        $openThisWeek = 0;

        if ($project) {
            $occurrences->generateUpcoming($project->supervisor);

            $weekEnd = $weekStart->addDays(4); // Mon–Fri

            $weekSlots = ConsultationSlot::where('supervisor_id', $project->supervisor_id)
                ->whereBetween('slot_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
                ->orderBy('slot_date')
                ->orderBy('start_time')
                ->with('consultation.student')
                ->get();

            foreach ($weekSlots as $slot) {
                $days[$slot->slot_date->toDateString()][] = $slot;
            }

            $openThisWeek = ConsultationSlot::where('supervisor_id', $project->supervisor_id)
                ->where('is_booked', false)
                ->whereBetween('slot_date', [
                    \Carbon\CarbonImmutable::today()->startOfWeek()->toDateString(),
                    \Carbon\CarbonImmutable::today()->startOfWeek()->addDays(4)->toDateString(),
                ])
                ->count();
        }

        $history = Consultation::where('student_id', $user->id)
            ->where(function ($q) {
                $q->whereHas('slot', fn ($s) => $s->where('slot_date', '<', now()->toDateString()))
                    ->orWhere('status', '!=', 'scheduled');
            })
            ->with(['slot', 'supervisor'])
            ->join('consultation_slots', 'consultations.slot_id', '=', 'consultation_slots.id')
            ->orderByDesc('consultation_slots.slot_date')
            ->select('consultations.*')
            ->get();

        $upcoming = Consultation::where('student_id', $user->id)
            ->whereIn('status', ['pending', 'scheduled'])
            ->with(['slot', 'supervisor'])
            ->join('consultation_slots', 'consultations.slot_id', '=', 'consultation_slots.id')
            ->where('consultation_slots.slot_date', '>=', now()->toDateString())
            ->orderBy('consultation_slots.slot_date')
            ->select('consultations.*')
            ->get();

        return view('student.consultations', compact('project', 'days', 'weekOffset', 'weekStart', 'openThisWeek', 'history', 'upcoming'));
    }

    public function book(BookingStoreRequest $request, NotificationService $notifications): RedirectResponse
    {
        $user = $request->user();
        $project = $user->studentProject()->firstOrFail();

        /** @var ConsultationSlot $slot */
        $slot = ConsultationSlot::where('is_booked', false)
            ->where('slot_date', '>=', now()->toDateString())
            ->findOrFail($request->validated('slot_id'));

        if ($slot->supervisor_id !== $project->supervisor_id) {
            return back()->withErrors(['slot_id' => 'You can only book slots with your assigned supervisor.']);
        }

        $slot->is_booked = true;
        $slot->save();

        Consultation::create([
            'slot_id' => $slot->id,
            'project_id' => $project->id,
            'student_id' => $user->id,
            'supervisor_id' => $slot->supervisor_id,
            'agenda' => $request->validated('agenda'),
            'mode' => $request->validated('mode'),
            'status' => \App\Enums\ConsultationStatus::Pending,
        ]);

        $modeLabel = $request->validated('mode') === 'online' ? 'Online' : 'Face-to-face';

        $notifications->notify(
            $slot->supervisor,
            AppNotification::TYPE_CONSULTATION_BOOKED,
            'Booking request awaiting your response',
            "{$user->name} requested your consultation slot on {$slot->slot_date->format('d M Y')} at {$slot->start_time->format('H:i')} ({$modeLabel}). Accept or decline it in your timetable.",
        );

        return back()->with('status', 'Booking request sent — waiting for ' . $slot->supervisor->name . ' to accept. The slot is held for you meanwhile.');
    }

    /**
     * Cancel the student's own pending or scheduled booking; the slot reopens.
     */
    public function cancel(Consultation $consultation, NotificationService $notifications): RedirectResponse
    {
        abort_unless($consultation->student_id === auth()->id(), 403);

        if (! in_array($consultation->status, [\App\Enums\ConsultationStatus::Pending, \App\Enums\ConsultationStatus::Scheduled], true)) {
            return back()->withErrors(['cancel' => 'Only pending or scheduled consultations can be cancelled.']);
        }

        $when = $consultation->slot->slot_date->format('d M Y') . ' at ' . $consultation->slot->start_time->format('H:i');

        $consultation->status = \App\Enums\ConsultationStatus::Cancelled;
        $consultation->save();

        $consultation->slot->is_booked = false;
        $consultation->slot->save();

        $notifications->notify(
            $consultation->supervisor,
            AppNotification::TYPE_CONSULTATION_UPDATED,
            'Consultation cancelled',
            auth()->user()->name . " cancelled the consultation on {$when}. The slot is open again.",
        );

        return back()->with('status', "Consultation on {$when} cancelled — the slot is open again.");
    }
}
