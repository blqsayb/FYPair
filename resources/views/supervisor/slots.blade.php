<x-app-layout title="Consultations">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Consultation timetable</h1>
            <p class="lede">
                Your weekly schedule, visible to every supervisee (CSP600 and CSP650).
                Students book your open slots; booked slots show the student's ID.
            </p>
        </div>
    </header>

    <section class="panel">
        <h2 class="text-xl">Add to timetable</h2>
        <form method="POST" action="{{ route('supervisor.slots.store') }}" style="display: flex; gap: var(--space-sm); flex-wrap: wrap; align-items: flex-end;">
            @csrf
            <div class="field" style="margin-bottom: 0;">
                <label for="recurrence">Type</label>
                <select id="recurrence" class="select" name="recurrence">
                    <option value="weekly" {{ old('recurrence', 'weekly') === 'weekly' ? 'selected' : '' }}>Weekly recurring</option>
                    <option value="adhoc" {{ old('recurrence') === 'adhoc' ? 'selected' : '' }}>Ad-hoc (one-off)</option>
                </select>
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="day_of_week">Day (weekly)</label>
                <select id="day_of_week" class="select" name="day_of_week">
                    <option value="">—</option>
                    @foreach ([1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday'] as $d => $label)
                        <option value="{{ $d }}" {{ old('day_of_week') == $d ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="slot_date">Date (ad-hoc)</label>
                <input id="slot_date" class="input" type="date" name="slot_date" value="{{ old('slot_date') }}">
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="start_time">Start</label>
                <input id="start_time" class="input" type="time" name="start_time" value="{{ old('start_time', '10:00') }}" required>
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="end_time">End</label>
                <input id="end_time" class="input" type="time" name="end_time" value="{{ old('end_time', '11:00') }}" required>
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="mode">Mode</label>
                <select id="mode" class="select" name="mode">
                    <option value="f2f" {{ old('mode') === 'f2f' ? 'selected' : '' }}>Face-to-face</option>
                    <option value="online" {{ old('mode') === 'online' ? 'selected' : '' }}>Online</option>
                </select>
            </div>
            <button type="submit" class="btn btn-accent">Add</button>
        </form>
        <p class="text-sm" style="color: var(--color-ink-3); margin: var(--space-2xs) 0 0;">
            Weekly slots repeat every week on the chosen day. Ad-hoc slots are for one-off
            meetings or commitments — pick a specific date.
        </p>
    </section>

    <section class="panel">
        <h2 class="text-xl">Next 4 weeks</h2>
        @foreach ($grid as $weekLabel => $days)
            <h3 class="text-lg" style="margin-top: var(--space-md);">Week of {{ $weekLabel }}</h3>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead>
                        <tr><th>Day</th><th>Time</th><th>Mode</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @php($daysInOrder = collect($days)->sortBy(fn ($slots, $date) => \Carbon\Carbon::parse($date)->format('N')))
                        @forelse ($daysInOrder as $date => $daySlots)
                            @foreach ($daySlots as $slot)
                                <tr>
                                    <td class="num"><strong>{{ \Carbon\Carbon::parse($date)->format('D, d M') }}</strong></td>
                                    <td class="num">{{ $slot->start_time->format('H:i') }}–{{ $slot->end_time->format('H:i') }}</td>
                                    <td>{{ $slot->mode->label() }}</td>
                                    <td>
                                        @if ($slot->is_booked && $slot->consultation)
                                            @if ($slot->consultation->status->value === 'pending')
                                                <span class="badge badge-warn">Pending</span>
                                            @else
                                                <span class="badge badge-accent">Booked</span>
                                            @endif
                                            @if ($slot->consultation->student)
                                                <span class="num text-sm" style="margin-left: var(--space-2xs);">
                                                    {{ $slot->consultation->student->staff_or_student_id }}
                                                </span>
                                            @endif
                                        @elseif ($slot->recurrence === 'weekly')
                                            <span class="badge badge-ok">Open · weekly</span>
                                        @else
                                            <span class="badge badge-ok">Open · ad-hoc</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($slot->is_booked && $slot->consultation && $slot->consultation->status->value === 'pending')
                                            <details>
                                                <summary class="text-sm" style="cursor: pointer;">Respond</summary>
                                                <div class="stack" style="margin-top: var(--space-sm); max-width: 26rem;">
                                                    <p class="text-sm" style="margin: 0;">
                                                        <strong>{{ $slot->consultation->student->name }}</strong>
                                                        · {{ $slot->consultation->mode->label() }}
                                                        @if ($slot->consultation->agenda)
                                                            <br>Agenda: {{ $slot->consultation->agenda }}
                                                        @endif
                                                    </p>
                                                    <form method="POST" action="{{ route('supervisor.consultations.accept', $slot->consultation) }}" style="display: inline;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-accent">Accept</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('supervisor.consultations.decline', $slot->consultation) }}" onsubmit="var r = prompt('Reason (optional):'); if (r !== null) { this.querySelector('[name=reason]').value = r; return true; } return false;">
                                                        @csrf
                                                        <input type="hidden" name="reason" value="">
                                                        <button type="submit" class="btn btn-sm btn-danger">Decline</button>
                                                    </form>
                                                </div>
                                            </details>
                                        @elseif ($slot->is_booked && $slot->consultation)
                                            <details>
                                                <summary class="text-sm" style="cursor: pointer;">Log session</summary>
                                                <form method="POST" action="{{ route('supervisor.consultations.log', $slot->consultation) }}" class="stack" style="margin-top: var(--space-sm); max-width: 30rem;">
                                                    @csrf
                                                    <div class="field" style="margin-bottom: 0;">
                                                        <label for="notes-{{ $slot->id }}">Meeting notes</label>
                                                        <textarea id="notes-{{ $slot->id }}" class="textarea" name="meeting_notes" maxlength="4000">{{ old('meeting_notes', $slot->consultation->meeting_notes) }}</textarea>
                                                    </div>
                                                    <div class="field" style="margin-bottom: 0;">
                                                        <label for="actions-{{ $slot->id }}">Action items</label>
                                                        <textarea id="actions-{{ $slot->id }}" class="textarea" name="action_items" maxlength="2000" style="min-height: 4rem;">{{ old('action_items', $slot->consultation->action_items) }}</textarea>
                                                    </div>
                                                    <input type="hidden" name="agenda" value="{{ $slot->consultation->agenda }}">
                                                    <div style="display: flex; gap: var(--space-sm);">
                                                        <button type="submit" name="status" value="completed" class="btn btn-sm btn-accent">Complete</button>
                                                        <button type="submit" name="status" value="cancelled" class="btn btn-sm btn-danger">Cancel booking</button>
                                                        <button type="submit" name="status" value="scheduled" class="btn btn-sm btn-secondary">Save only</button>
                                                    </div>
                                                </form>
                                            </details>
                                        @else
                                            <form method="POST" action="{{ route('supervisor.slots.destroy', $slot) }}" onsubmit="return confirm('Remove this open slot?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr><td colspan="5" style="color: var(--color-ink-3);">No slots this week.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endforeach
    </section>

    <section class="panel">
        <h2 class="text-xl">Weekly recurring templates</h2>
        @if ($templates->isEmpty())
            <p class="text-sm" style="color: var(--color-ink-3); margin: 0;">No weekly templates yet — add one above.</p>
        @else
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead><tr><th>Day</th><th class="num">Time</th><th>Mode</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($templates as $template)
                            <tr>
                                <td>{{ ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$template->day_of_week] }}</td>
                                <td class="num">{{ $template->start_time->format('H:i') }}–{{ $template->end_time->format('H:i') }}</td>
                                <td>{{ $template->mode->label() }}</td>
                                <td>
                                    <form method="POST" action="{{ route('supervisor.slots.destroy', $template) }}" onsubmit="return confirm('Remove this weekly slot from your timetable?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-app-layout>
