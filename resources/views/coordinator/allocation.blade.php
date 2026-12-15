<x-app-layout title="Allocation">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Supervisor allocation</h1>
            <p class="lede">Pairing status for every student, supervisor workloads, and manual assignment.</p>
        </div>
    </header>

    <section class="panel">
        <h2 class="text-xl">Supervisor capacity</h2>
        <div class="tbl-wrap">
            <table class="tbl">
                <thead><tr><th>Supervisor</th><th class="num">Available slots</th><th class="num">Load</th></tr></thead>
                <tbody>
                    @foreach ($supervisors as $row)
                        <tr>
                            <td>{{ $row['user']->name }}</td>
                            <td class="num">
                                @if ($row['slots'] > 0)
                                    <span class="badge badge-ok">{{ $row['slots'] }}</span>
                                @else
                                    <span class="badge badge-danger">Full</span>
                                @endif
                            </td>
                            <td class="num">{{ $row['profile']->current_load }}/{{ $row['profile']->max_capacity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h2 class="text-xl">Students</h2>
        <div class="tbl-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Stage</th>
                        <th>Status</th>
                        <th>Assign / reassign</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        @php($project = $student->studentProject)
                        <tr>
                            <td>
                                <strong>{{ $student->name }}</strong><br>
                                <span class="num" style="color: var(--color-ink-3);">{{ $student->staff_or_student_id }}</span>
                            </td>
                            <td>{{ $student->course_stage?->value ?? '—' }}</td>
                            <td>
                                @if ($project)
                                    <span class="badge badge-ok">Matched</span><br>
                                    <span class="text-sm">{{ $project->supervisor->name }}</span>
                                    <form method="POST" action="{{ route('coordinator.allocation.unassign', $student) }}" onsubmit="return confirm('Remove {{ $student->name }} from {{ $project->supervisor->name }}?');" style="margin-top: var(--space-3xs);">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">Unassign</button>
                                    </form>
                                @else
                                    @php($pending = $student->supervisorRequestsSent->firstWhere('status.value', 'pending'))
                                    @if ($pending)
                                        <span class="badge badge-warn">Pending with {{ $pending->supervisor->name }}</span>
                                    @else
                                        <span class="badge badge-neutral">Unmatched</span>
                                    @endif
                                @endif
                            </td>
                            <td style="min-width: 16rem;">
                                <form method="POST" action="{{ route('coordinator.allocation.assign', $student) }}" style="display: flex; gap: var(--space-2xs); flex-wrap: wrap;">
                                    @csrf
                                    <select class="select" name="supervisor_id" required style="width: 11rem; margin-bottom: 0;">
                                        <option value="" disabled selected>Supervisor…</option>
                                        @foreach ($supervisors as $row)
                                            <option value="{{ $row['user']->id }}" @if ($row['slots'] === 0) disabled @endif>
                                                {{ $row['user']->name }} ({{ $row['slots'] }} free)
                                            </option>
                                        @endforeach
                                    </select>
                                    <input class="input" type="text" name="title" placeholder="Project title (optional)" style="width: 12rem; margin-bottom: 0;">
                                    <button type="submit" class="btn btn-sm btn-accent">Assign</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
