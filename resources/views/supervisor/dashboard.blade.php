<x-app-layout title="Dashboard">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Supervision dashboard</h1>
            <p class="lede">
                @if ($profile)
                    Load <span class="num" style="font-weight: 600;">{{ $profile->current_load }}/{{ $profile->max_capacity }}</span>
                    · {{ $profile->availableSlots() }} slot(s) remaining
                @endif
            </p>
        </div>
        <a href="{{ route('supervisor.requests.index') }}" class="btn btn-accent">
            Review requests
            @if ($pendingRequests > 0)
                ({{ $pendingRequests }} pending)
            @endif
        </a>
    </header>

    @if ($projects->isEmpty())
        <section class="panel panel-lavender">
            <h2 class="text-xl">No supervisees yet</h2>
            <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">
                Approve a supervision request and the student will appear here with their
                milestone progress.
            </p>
        </section>
    @else
        <section class="panel">
            <h2 class="text-xl">Your supervisees</h2>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Project</th>
                            <th class="num">Progress</th>
                            <th class="num">Overdue</th>
                            <th class="num">Pending review</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td>
                                    <strong>{{ $project->student->name }}</strong><br>
                                    <span class="num" style="color: var(--color-ink-3);">{{ $project->student->staff_or_student_id }}</span>
                                </td>
                                <td style="max-width: 30ch;">{{ $project->title }}<br><span class="badge badge-neutral">{{ $project->course_code->value }}</span></td>
                                <td class="num" style="min-width: 7rem;">
                                    <span style="font-weight: 600;">{{ $project->overall_progress }}%</span>
                                    <span class="meter"><span style="width: {{ $project->overall_progress }}%;"></span></span>
                                </td>
                                <td class="num">
                                    @if ($project->overdue_milestones > 0)
                                        <span class="badge badge-danger">{{ $project->overdue_milestones }}</span>
                                    @else
                                        <span style="color: var(--color-ink-3);">—</span>
                                    @endif
                                </td>
                                <td class="num">
                                    @php($pending = $project->submissions->where('status.value', 'pending')->count())
                                    @if ($pending > 0)
                                        <a href="{{ route('supervisor.submissions.index') }}"><span class="badge badge-warn">{{ $pending }}</span></a>
                                    @else
                                        <span style="color: var(--color-ink-3);">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</x-app-layout>
