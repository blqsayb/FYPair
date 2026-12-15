<x-app-layout title="Users">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">User accounts</h1>
            <p class="lede">Create and manage student, supervisor and coordinator accounts.</p>
        </div>
        <nav style="display: flex; gap: var(--space-2xs);" aria-label="Filter by role">
            @foreach (['student', 'supervisor', 'coordinator'] as $r)
                <a href="{{ route('coordinator.users.index', ['role' => $r]) }}" class="btn btn-sm {{ $role === $r ? 'btn-accent' : 'btn-secondary' }}">{{ ucfirst($r) }}s</a>
            @endforeach
        </nav>
    </header>

    <details class="panel" style="margin-bottom: var(--space-md);">
        <summary style="cursor: pointer; font-weight: 600;">Create a new {{ $role }} account</summary>
        <form method="POST" action="{{ route('coordinator.users.store') }}" class="grid-2" style="margin-top: var(--space-sm);">
            @csrf
            <div>
                <div class="field">
                    <label for="new-name">Full name</label>
                    <input id="new-name" class="input" type="text" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="field">
                    <label for="new-email">Email</label>
                    <input id="new-email" class="input" type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="field">
                    <label for="new-password">Temporary password</label>
                    <input id="new-password" class="input" type="text" name="password" value="{{ old('password', 'password') }}" required>
                </div>
                <div class="field">
                    <label for="new-role">Role</label>
                    <select id="new-role" class="select" name="role" required>
                        @foreach (['student' => 'Student', 'supervisor' => 'Supervisor', 'coordinator' => 'Coordinator'] as $value => $label)
                            <option value="{{ $value }}" {{ old('role') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <div class="field">
                    <label for="new-id">{{ $role === 'student' ? 'Student ID' : 'Staff ID' }}</label>
                    <input id="new-id" class="input" type="text" name="staff_or_student_id" value="{{ old('staff_or_student_id') }}" required>
                </div>
                <div class="field">
                    <label for="new-program">Programme (students)</label>
                    <select id="new-program" class="select" name="program">
                        <option value="">—</option>
                        @foreach (\App\Models\User::PROGRAMS as $program)
                            <option value="{{ $program }}" {{ old('program') === $program ? 'selected' : '' }}>{{ $program }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="new-stage">Course stage (students)</label>
                    <select id="new-stage" class="select" name="course_stage">
                        <option value="CSP600" {{ old('course_stage') === 'CSP600' ? 'selected' : '' }}>CSP600 — Project Proposal</option>
                        <option value="CSP650" {{ old('course_stage') === 'CSP650' ? 'selected' : '' }}>CSP650 — Final Project</option>
                    </select>
                </div>
                <div class="field">
                    <label for="new-expertise">Expertise areas (supervisors)</label>
                    <input id="new-expertise" class="input" type="text" name="expertise_areas" value="{{ old('expertise_areas') }}" placeholder="comma, separated, areas">
                </div>
                <div class="field">
                    <label for="new-capacity">Max capacity (supervisors)</label>
                    <input id="new-capacity" class="input num" type="number" name="max_capacity" value="{{ old('max_capacity', 5) }}" min="1" max="20">
                </div>
                <button type="submit" class="btn btn-accent">Create account</button>
            </div>
        </form>
    </details>

    <section class="panel">
        <div class="tbl-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th class="num">ID</th>
                        @if ($role === 'student')
                            <th>Programme</th><th>Stage</th>
                        @elseif ($role === 'supervisor')
                            <th class="num">Load</th>
                        @endif
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td class="num">{{ $user->staff_or_student_id }}</td>
                            @if ($role === 'student')
                                <td>{{ $user->program ?? '—' }}</td>
                                <td>{{ $user->course_stage?->value ?? '—' }}</td>
                            @elseif ($role === 'supervisor' && $user->supervisorProfile)
                                <td class="num">{{ $user->supervisorProfile->current_load }}/{{ $user->supervisorProfile->max_capacity }}</td>
                            @endif
                            <td>
                                <div style="display: flex; gap: var(--space-2xs); flex-wrap: wrap; align-items: flex-start;">
                                    <details>
                                        <summary class="btn btn-sm btn-secondary" style="list-style: none; cursor: pointer;">Edit</summary>
                                        <form method="POST" action="{{ route('coordinator.users.update', $user) }}" class="stack" style="margin-top: var(--space-sm); min-width: 16rem; max-width: 20rem; text-align: left;">
                                            @csrf
                                            @method('PUT')
                                            <div class="field">
                                                <label for="edit-name-{{ $user->id }}">Name</label>
                                                <input id="edit-name-{{ $user->id }}" class="input" type="text" name="name" value="{{ $user->name }}" required>
                                            </div>
                                            <div class="field">
                                                <label for="edit-email-{{ $user->id }}">Email</label>
                                                <input id="edit-email-{{ $user->id }}" class="input" type="email" name="email" value="{{ $user->email }}" required>
                                            </div>
                                            <div class="field">
                                                <label for="edit-pass-{{ $user->id }}">New password (optional)</label>
                                                <input id="edit-pass-{{ $user->id }}" class="input" type="text" name="password" placeholder="Leave blank to keep current">
                                            </div>
                                            @if ($role === 'student')
                                                <div class="field">
                                                    <label for="edit-stage-{{ $user->id }}">Course stage</label>
                                                    <select id="edit-stage-{{ $user->id }}" class="select" name="course_stage">
                                                        <option value="">—</option>
                                                        <option value="CSP600" {{ $user->course_stage?->value === 'CSP600' ? 'selected' : '' }}>CSP600</option>
                                                        <option value="CSP650" {{ $user->course_stage?->value === 'CSP650' ? 'selected' : '' }}>CSP650</option>
                                                    </select>
                                                </div>
                                            @endif
                                            @if ($role === 'supervisor' && $user->supervisorProfile)
                                                <div class="field">
                                                    <label for="edit-cap-{{ $user->id }}">Max capacity</label>
                                                    <input id="edit-cap-{{ $user->id }}" class="input num" type="number" name="max_capacity" value="{{ $user->supervisorProfile->max_capacity }}" min="1" max="20">
                                                </div>
                                            @endif
                                            <button type="submit" class="btn btn-sm btn-accent">Save</button>
                                        </form>
                                    </details>
                                    <form method="POST" action="{{ route('coordinator.users.destroy', $user) }}" onsubmit="return confirm('Delete {{ $user->name }}? This removes their data.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </section>
</x-app-layout>
