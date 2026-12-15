<x-app-layout title="Milestones">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Milestones &amp; deadlines</h1>
            <p class="lede">Templates per course stage. Reminder emails go out 7, 3 and 1 days before each due date.</p>
        </div>
    </header>

    <section class="panel">
        <h2 class="text-xl">Add a milestone</h2>
        <form method="POST" action="{{ route('coordinator.milestones.store') }}" style="display: flex; gap: var(--space-sm); flex-wrap: wrap; align-items: flex-end;">
            @csrf
            <div class="field" style="margin-bottom: 0; flex: 1 1 14rem;">
                <label for="new-title">Title</label>
                <input id="new-title" class="input" type="text" name="title" value="{{ old('title') }}" required maxlength="200">
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="new-stage">Stage</label>
                <select id="new-stage" class="select" name="course_code">
                    <option value="CSP600" {{ old('course_code') === 'CSP600' ? 'selected' : '' }}>CSP600</option>
                    <option value="CSP650" {{ old('course_code') === 'CSP650' ? 'selected' : '' }}>CSP650</option>
                </select>
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="new-due">Due date</label>
                <input id="new-due" class="input" type="date" name="due_date" required>
            </div>
            <div class="field" style="margin-bottom: 0; flex: 2 1 18rem;">
                <label for="new-desc">Description</label>
                <input id="new-desc" class="input" type="text" name="description" value="{{ old('description') }}" maxlength="2000">
            </div>
            <button type="submit" class="btn btn-accent">Add</button>
        </form>
    </section>

    <section class="panel">
        <h2 class="text-xl">All milestones <span class="text-sm num" style="color: var(--color-ink-3); font-weight: 400;">({{ $milestones->count() }})</span></h2>

        <form method="GET" action="{{ route('coordinator.milestones.index') }}" style="display: flex; gap: var(--space-2xs); flex-wrap: wrap; align-items: flex-end; margin-bottom: var(--space-md);">
            <div class="field" style="margin-bottom: 0; flex: 1 1 14rem;">
                <label for="f-q">Search</label>
                <input id="f-q" class="input" type="search" name="q" value="{{ $q }}" placeholder="Title or description…">
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="f-stage">Stage</label>
                <select id="f-stage" class="select" name="stage">
                    <option value="all" {{ $stage === 'all' ? 'selected' : '' }}>All stages</option>
                    <option value="CSP600" {{ $stage === 'CSP600' ? 'selected' : '' }}>CSP600</option>
                    <option value="CSP650" {{ $stage === 'CSP650' ? 'selected' : '' }}>CSP650</option>
                </select>
            </div>
            <div class="field" style="margin-bottom: 0;">
                <label for="f-sort">Sort by</label>
                <select id="f-sort" class="select" name="sort">
                    <option value="due_date" {{ $sort === 'due_date' ? 'selected' : '' }}>Due date (earliest)</option>
                    <option value="-due_date" {{ $sort === '-due_date' ? 'selected' : '' }}>Due date (latest)</option>
                    <option value="title" {{ $sort === 'title' ? 'selected' : '' }}>Title A–Z</option>
                    <option value="-created_at" {{ $sort === '-created_at' ? 'selected' : '' }}>Newest added</option>
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">Apply</button>
            <a href="{{ route('coordinator.milestones.index') }}" class="btn btn-sm btn-secondary">Reset</a>
        </form>

        <div class="tbl-wrap">
            <table class="tbl">
                <thead>
                    <tr><th>Stage</th><th>Milestone</th><th>Description</th><th class="num">Due</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($milestones as $milestone)
                        <tr>
                            <td><span class="badge {{ $milestone->course_code->value === 'CSP600' ? 'badge-accent' : 'badge-neutral' }}">{{ $milestone->course_code->value }}</span></td>
                            <td><strong>{{ $milestone->title }}</strong></td>
                            <td style="max-width: 30ch; color: var(--color-ink-2);">{{ $milestone->description ?? '—' }}</td>
                            <td class="num">
                                {{ $milestone->due_date->format('d M Y') }}
                                @if ($milestone->due_date->isPast())
                                    <span class="badge badge-danger">past</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('coordinator.milestones.destroy', $milestone) }}" onsubmit="return confirm('Delete &quot;{{ $milestone->title }}&quot;?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
