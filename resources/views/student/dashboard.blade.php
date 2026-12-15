<x-app-layout title="Dashboard">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Good {{ now()->format('H') < 12 ? 'morning' : (now()->format('H') < 18 ? 'afternoon' : 'evening') }}, {{ strtok($user->name, ' ') }}.</h1>
            <p class="lede">
                {{ $user->course_stage?->label() ?? 'FYP' }} · {{ $user->program }} ·
                <span class="num">{{ $user->staff_or_student_id }}</span>
            </p>
        </div>
    </header>

    @if (! $project && ! $activeRequest)
        <section class="panel panel-lavender">
            <span class="panel-kicker">Getting started</span>
            <h2 class="text-xl">Start here — three steps to a supervisor</h2>
            <div class="stack">
                <p class="text-sm" style="color: var(--color-ink-2);">
                    You don't have a supervisor yet. The recommended path:
                </p>
                <ol class="stack text-sm" style="list-style: decimal; padding-left: 1.25rem;">
                    <li><a href="{{ route('student.screening.index') }}">Screen your topic</a> against past FYPs to avoid near-duplicates.</li>
                    <li><a href="{{ route('student.recommendations.index') }}">Get supervisor recommendations</a> based on your topic's semantic match.</li>
                    <li><a href="{{ route('student.requests.index') }}">Send one request</a> to your chosen supervisor.</li>
                </ol>
            </div>
        </section>
    @elseif (! $project && $activeRequest)
        <section class="panel panel-peach">
            <h2 class="text-xl">Your request is {{ $activeRequest->status->value }}</h2>
            <div class="stack">
                <p class="text-sm">
                    <strong>{{ $activeRequest->proposed_title }}</strong><br>
                    Sent to {{ $activeRequest->supervisor->name }}
                    @if ($activeRequest->responded_at)
                        · responded {{ $activeRequest->responded_at->format('d M Y') }}
                    @endif
                </p>
                @if ($activeRequest->status->value === 'rejected')
                    <div class="notice notice-warn" style="margin-bottom: 0;">
                        Declined{{ $activeRequest->remarks ? ': ' . $activeRequest->remarks : '' }}.
                        You may now <a href="{{ route('student.requests.index') }}">send a new request</a>.
                    </div>
                @else
                    <p class="text-sm" style="color: var(--color-ink-3);">
                        While your request is {{ $activeRequest->status->value }}, you cannot send another. Milestones and consultations unlock once a supervisor approves.
                    </p>
                @endif
            </div>
        </section>
    @endif

    @if ($project)
        <section class="grid-2">
            <div class="panel panel-sky">
                <span class="panel-kicker">{{ $project->course_code->value }}</span>
                <h2 class="text-xl">Your project</h2>
                <div class="stack text-sm">
                    <div>
                        <strong>{{ $project->title }}</strong><br>
                        {{ $project->course_code->label() }} · supervised by
                        <a href="{{ route('messages.index', ['with' => $project->supervisor_id]) }}">{{ $project->supervisor->name }}</a>
                    </div>
                    <div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-3xs);">
                            <span style="color: var(--color-ink-3);">Overall progress</span>
                            <span class="num" style="font-weight: 600;">{{ $project->overall_progress }}%</span>
                        </div>
                        <div class="meter"><span style="width: {{ $project->overall_progress }}%;"></span></div>
                    </div>
                    <p><a href="{{ route('student.milestones.index') }}">Milestones &amp; submissions →</a></p>
                </div>
            </div>

            <div class="panel panel-peach">
                <span class="panel-kicker">Schedule</span>
                <h2 class="text-xl">Next consultation</h2>
                @if ($nextConsultation)
                    <div class="stack text-sm">
                        <p>
                            <strong>{{ $nextConsultation->slot->slot_date->format('D, d M Y') }}</strong><br>
                            {{ $nextConsultation->slot->start_time->format('H:i') }}–{{ $nextConsultation->slot->end_time->format('H:i') }}
                            · {{ $nextConsultation->slot->mode->label() }}
                        </p>
                        @if ($nextConsultation->agenda)
                            <p style="color: var(--color-ink-2);">Agenda: {{ $nextConsultation->agenda }}</p>
                        @endif
                    </div>
                @else
                    <p class="text-sm" style="color: var(--color-ink-2);">
                        No consultation booked. <a href="{{ route('student.consultations.index') }}">Browse your supervisor's slots →</a>
                    </p>
                @endif
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2 class="text-xl">Upcoming milestones</h2>
                @if ($upcomingMilestones->isNotEmpty())
                    <a href="{{ route('student.milestones.index') }}" class="text-sm">All milestones →</a>
                @endif
            </div>
            @if ($upcomingMilestones->isEmpty())
                <p class="text-sm" style="color: var(--color-ink-3); margin: 0;">No upcoming milestones.</p>
            @else
                <div class="milestone-list">
                    @foreach ($upcomingMilestones as $milestone)
                        @php($daysLeft = (int) now()->startOfDay()->diffInDays($milestone->due_date->copy()->startOfDay(), false))
                        <div class="milestone-item">
                            <div class="milestone-title-group">
                                <span class="milestone-dot {{ $daysLeft < 0 ? 'is-overdue' : ($daysLeft <= 7 ? 'is-soon' : '') }}" aria-hidden="true"></span>
                                <span>{{ $milestone->title }}</span>
                            </div>
                            <div class="due-group">
                                @if ($daysLeft < 0)
                                    <span class="badge badge-danger">Overdue</span>
                                @elseif ($daysLeft === 0)
                                    <span class="badge badge-warn">Due today</span>
                                @elseif ($daysLeft === 1)
                                    <span class="badge badge-warn">Tomorrow</span>
                                @elseif ($daysLeft <= 7)
                                    <span class="badge badge-warn num">In {{ $daysLeft }} days</span>
                                @else
                                    <span class="badge badge-accent num">In {{ $daysLeft }} days</span>
                                @endif
                                <span class="due-date num">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                                    {{ $milestone->due_date->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</x-app-layout>
