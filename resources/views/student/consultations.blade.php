<x-app-layout title="Consultations">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Consultations</h1>
            <p class="lede">
                @if ($project)
                    {{ $project->supervisor->name }}'s timetable. Book any dashed open slot —
                    your ID ({{ auth()->user()->staff_or_student_id }}) is attached automatically. Cancel from your own booking anytime.
                @else
                    Consultation booking unlocks once you have an assigned supervisor.
                @endif
            </p>
        </div>
    </header>

    @if (! $project)
        <section class="panel">
            <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">
                No supervisor assigned yet — the timetable appears after your
                <a href="{{ route('student.requests.index') }}">request is approved</a>.
            </p>
        </section>
    @else
        @if ($upcoming->isNotEmpty())
            <section class="panel">
                <h2 class="text-xl">Your upcoming bookings</h2>
                <div class="tbl-wrap">
                    <table class="tbl">
                        <thead><tr><th>When</th><th>Mode</th><th>Status</th><th>Agenda</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($upcoming as $consultation)
                                <tr>
                                    <td class="num"><strong>{{ $consultation->slot->slot_date->format('D, d M Y') }}</strong><br>{{ $consultation->slot->start_time->format('H:i') }}–{{ $consultation->slot->end_time->format('H:i') }}</td>
                                    <td>{{ $consultation->mode->label() }}</td>
                                    <td>
                                        @if ($consultation->status->value === 'pending')
                                            <span class="badge badge-warn">Pending</span>
                                        @else
                                            <span class="badge badge-ok">Accepted</span>
                                        @endif
                                    </td>
                                    <td>{{ $consultation->agenda ?? '—' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('student.consultations.cancel', $consultation) }}" onsubmit="return confirm('Cancel this booking? The slot reopens for other students.');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <section class="panel">
            <h2 class="text-xl">{{ $project->supervisor->name }} — timetable</h2>

            <div class="tt-nav">
                <div class="tt-legend" style="margin-bottom: 0;">
                    <span class="chip"><span class="swatch tt-open"></span> Open</span>
                    <span class="chip"><span class="swatch tt-adhoc"></span> Ad-hoc</span>
                    <span class="chip"><span class="swatch tt-mine"></span> Yours</span>
                    <span class="chip"><span class="swatch tt-other"></span> Booked by another student</span>
                </div>
                <div style="display: flex; gap: var(--space-2xs); align-items: center;">
                    @if ($weekOffset > 0)
                        <a href="{{ route('student.consultations.index', ['week' => $weekOffset - 1]) }}" class="btn btn-sm btn-secondary">← Earlier</a>
                    @endif
                    <span class="text-sm num" style="color: var(--color-ink-3);">
                        {{ $weekOffset === 0 ? 'This week' : ($weekOffset === 1 ? 'Next week' : 'Week +2') }}
                    </span>
                    @if ($weekOffset < 2)
                        <a href="{{ route('student.consultations.index', ['week' => $weekOffset + 1]) }}" class="btn btn-sm btn-secondary">Later →</a>
                    @endif
                </div>
            </div>

            @php($weekStartLabel = \Carbon\CarbonImmutable::today()->startOfWeek()->addWeeks($weekOffset))
            <p class="text-sm num" style="color: var(--color-ink-3); margin-top: 0;">
                {{ $weekStartLabel->format('d M') }} – {{ $weekStartLabel->addDays(4)->format('d M Y') }}
                @if ($weekOffset === 0)
                    · {{ $openThisWeek }} open slot{{ $openThisWeek === 1 ? '' : 's' }} this week
                @endif
            </p>

            <div class="tt-scroll" style="margin-top: var(--space-sm);">
                <div class="tt-grid">
                    <div class="tt-head"></div>
                    @php($weekDays = collect(range(0, 4))->map(fn ($i) => $weekStartLabel->addDays($i)))
                    @foreach ($weekDays as $day)
                        <div class="tt-head">{{ $day->format('D') }}<br><span class="num">{{ $day->format('d') }}</span></div>
                    @endforeach

                    @for ($hour = 8; $hour <= 17; $hour++)
                        <div class="tt-time">{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00</div>
                        @foreach ($weekDays as $day)
                            @php($dateKey = $day->toDateString())
                            @php($daySlots = $days[$dateKey] ?? [])
                            <div class="tt-cell">
                                @foreach ($daySlots as $slot)
                                    @php($startHour = (int) $slot->start_time->format('G'))
                                    @continue($startHour !== $hour)
                                    @php($isMine = $slot->consultation && $slot->consultation->student_id === auth()->id())
                                    @php($isPending = $slot->consultation && $slot->consultation->status->value === 'pending')
                                    @php($statusClass = $isMine ? 'tt-mine' : ($slot->is_booked ? 'tt-other' : ($slot->recurrence === 'weekly' ? 'tt-open' : 'tt-adhoc')))
                                    <div class="tt-slot {{ $statusClass }}">
                                        @if ($slot->is_booked)
                                            <strong>{{ $isMine ? ($isPending ? 'Your request' : 'Your booking') : 'Booked' }}</strong>
                                            @unless ($isMine)
                                                <time>ID {{ $slot->consultation?->student?->staff_or_student_id ?? '—' }}</time>
                                            @endunless
                                            <time>{{ $slot->start_time->format('H:i') }}–{{ $slot->end_time->format('H:i') }} · {{ $isMine && $slot->consultation->mode ? $slot->consultation->mode->label() : $slot->mode->label() }}</time>
                                            @if ($isMine && $isPending)
                                                <time style="opacity: 1;">Waiting for supervisor to accept…</time>
                                            @endif
                                            @if ($isMine)
                                                <form method="POST" action="{{ route('student.consultations.cancel', $slot->consultation) }}" onsubmit="return confirm('Cancel this booking? The slot reopens.');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger" style="margin-top: 4px;">Cancel</button>
                                                </form>
                                            @endif
                                        @else
                                            <strong>Open</strong>
                                            <time>{{ $slot->start_time->format('H:i') }}–{{ $slot->end_time->format('H:i') }} · {{ $slot->mode->label() }}</time>
                                            <details>
                                                <summary class="btn btn-sm btn-accent" style="display: inline-flex; margin-top: 4px; cursor: pointer;">Book</summary>
                                                <form method="POST" action="{{ route('student.consultations.book') }}" style="margin-top: var(--space-3xs);">
                                                    @csrf
                                                    <input type="hidden" name="slot_id" value="{{ $slot->id }}">
                                                    <div style="display: flex; gap: var(--space-2xs); margin-bottom: 4px;">
                                                        <label style="display: inline-flex; gap: 0.3rem; align-items: center; font-size: var(--text-xs); cursor: pointer;">
                                                            <input type="radio" name="mode" value="f2f" checked> Face-to-face
                                                        </label>
                                                        <label style="display: inline-flex; gap: 0.3rem; align-items: center; font-size: var(--text-xs); cursor: pointer;">
                                                            <input type="radio" name="mode" value="online"> Online
                                                        </label>
                                                    </div>
                                                    <input class="input" type="text" name="agenda" placeholder="Agenda (optional)" maxlength="500" style="margin-bottom: 4px;">
                                                    <button type="submit" class="btn btn-sm btn-accent">Confirm booking</button>
                                                </form>
                                            </details>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </section>

        <section class="panel">
            <h2 class="text-xl">Past consultations</h2>
            @if ($history->isEmpty())
                <p class="text-sm" style="color: var(--color-ink-3); margin: 0;">No past consultations.</p>
            @else
                <div class="stack">
                    @foreach ($history as $consultation)
                        <article style="border-bottom: var(--rule-hairline); padding-bottom: var(--space-sm);">
                            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: var(--space-2xs);">
                                <strong class="num">{{ $consultation->slot->slot_date->format('D, d M Y') }} · {{ $consultation->slot->start_time->format('H:i') }}</strong>
                                @if ($consultation->status->value === 'completed')
                                    <span class="badge badge-ok">Completed</span>
                                @elseif ($consultation->status->value === 'cancelled')
                                    <span class="badge badge-danger">Cancelled</span>
                                @else
                                    <span class="badge badge-warn">Scheduled</span>
                                @endif
                            </div>
                            @if ($consultation->agenda)
                                <p class="text-sm" style="margin: var(--space-3xs) 0 0;">Agenda: {{ $consultation->agenda }}</p>
                            @endif
                            @if ($consultation->meeting_notes)
                                <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">{{ $consultation->meeting_notes }}</p>
                            @endif
                            @if ($consultation->action_items)
                                <p class="text-sm" style="margin: 0;"><strong>Agreed actions:</strong> {{ $consultation->action_items }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</x-app-layout>
