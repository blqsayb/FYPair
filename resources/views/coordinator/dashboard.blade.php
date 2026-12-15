<x-app-layout title="Cohort dashboard">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Cohort overview</h1>
            <p class="lede">CSP600 &amp; CSP650 progress, allocation health and at-risk students across the faculty.</p>
        </div>
        <div style="display: flex; gap: var(--space-sm); flex-wrap: wrap;">
            <a href="{{ route('coordinator.reports.progress.csv') }}" class="btn btn-secondary">Export CSV</a>
            <a href="{{ route('coordinator.reports.progress.pdf') }}" class="btn btn-secondary">Export PDF</a>
        </div>
    </header>

    <section class="grid-2">
        <div class="panel panel-sky">
            <span class="panel-kicker">Cohort</span>
            <h2 class="text-xl">Matching status</h2>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead><tr><th></th><th class="num">Students</th></tr></thead>
                    <tbody>
                        <tr><td>Matched with a supervisor</td><td class="num"><strong>{{ $stats['matched'] }}</strong></td></tr>
                        <tr><td>Request pending</td><td class="num">{{ $stats['pending'] }}</td></tr>
                        <tr><td>Not yet requested</td><td class="num">{{ $stats['unmatched'] }}</td></tr>
                        <tr><td>Total students</td><td class="num">{{ $stats['total_students'] }}</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="text-sm" style="margin-bottom: 0;">
                <a href="{{ route('coordinator.allocation.index') }}">Manage allocation →</a>
            </p>
        </div>

        <div class="panel panel-lavender">
            <span class="panel-kicker">Stages</span>
            <h2 class="text-xl">By course stage</h2>
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead><tr><th>Stage</th><th class="num">Students</th><th class="num">Matched</th><th class="num">Avg progress</th></tr></thead>
                    <tbody>
                        @foreach ($stats['stages'] as $code => $row)
                            <tr>
                                <td>{{ $code }}</td>
                                <td class="num">{{ $row['students'] }}</td>
                                <td class="num">{{ $row['matched'] }}</td>
                                <td class="num">{{ $row['avg_progress'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2 class="text-xl">Supervisor workload</h2>
        <div class="tbl-wrap">
            <table class="tbl">
                <thead><tr><th>Supervisor</th><th class="num">Load</th><th class="num">Capacity</th><th>Utilisation</th></tr></thead>
                <tbody>
                    @foreach ($supervisorLoad as $row)
                        <tr>
                            <td>{{ $row['name'] }}</td>
                            <td class="num">{{ $row['load'] }}</td>
                            <td class="num">{{ $row['capacity'] }}</td>
                            <td style="min-width: 10rem;">
                                <span class="num text-sm" style="font-weight: 600;">{{ $row['utilisation'] }}%</span>
                                <span class="meter"><span style="width: {{ $row['utilisation'] }}%; {{ $row['utilisation'] >= 100 ? 'background: var(--color-danger);' : '' }}"></span></span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel {{ $atRisk->isEmpty() ? 'panel-mint' : 'panel-rose' }}">
        <h2 class="text-xl">At-risk students</h2>
        @if ($atRisk->isEmpty())
            <p class="text-sm" style="color: var(--color-ok); margin: 0;">
                No students with overdue milestones right now.
            </p>
        @else
            <div class="tbl-wrap">
                <table class="tbl">
                    <thead><tr><th>Student</th><th>Stage</th><th>Supervisor</th><th class="num">Overdue milestones</th></tr></thead>
                    <tbody>
                        @foreach ($atRisk as $row)
                            <tr>
                                <td><strong>{{ $row['student']->name }}</strong><br><span class="num" style="color: var(--color-ink-3);">{{ $row['student']->staff_or_student_id }}</span></td>
                                <td>{{ $row['student']->course_stage?->value }}</td>
                                <td>{{ $row['student']->studentProject->supervisor->name }}</td>
                                <td class="num"><span class="badge badge-danger">{{ $row['overdue'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="panel">
        <h2 class="text-xl">Upcoming deadlines</h2>
        <div class="tbl-wrap">
            <table class="tbl">
                <thead><tr><th>Milestone</th><th>Stage</th><th class="col-end">Due</th></tr></thead>
                <tbody>
                    @foreach ($upcomingMilestones as $milestone)
                        <tr>
                            <td><strong>{{ $milestone->title }}</strong></td>
                            <td><span class="badge badge-neutral">{{ $milestone->course_code->value }}</span></td>
                            <td class="col-end num">
                                <span class="due-date num">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                                    {{ $milestone->due_date->format('d M Y') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-sm" style="margin-bottom: 0;">
            <a href="{{ route('coordinator.milestones.index') }}">Manage milestones →</a>
            · {{ $overdueMilestoneCount }} milestone deadline(s) already passed.
        </p>
    </section>
</x-app-layout>
