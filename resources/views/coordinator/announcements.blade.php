<x-app-layout title="Announcements">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Announcements</h1>
            <p class="lede">Publish to all roles or one — every recipient gets an in-app notification and (if enabled) an email.</p>
        </div>
    </header>

    <section class="panel">
        <h2 class="text-xl">New announcement</h2>
        <form method="POST" action="{{ route('coordinator.announcements.store') }}" class="stack" style="max-width: 44rem;">
            @csrf
            <div class="field">
                <label for="ann-title">Title</label>
                <input id="ann-title" class="input" type="text" name="title" value="{{ old('title') }}" required maxlength="200">
            </div>
            <div class="field">
                <label for="ann-target">Audience</label>
                <select id="ann-target" class="select" name="target_role" required>
                    <option value="all" {{ old('target_role') === 'all' ? 'selected' : '' }}>Everyone (students and supervisors)</option>
                    <option value="student" {{ old('target_role') === 'student' ? 'selected' : '' }}>Students only</option>
                    <option value="supervisor" {{ old('target_role') === 'supervisor' ? 'selected' : '' }}>Supervisors only</option>
                </select>
            </div>
            <div class="field">
                <label for="ann-content">Message</label>
                <textarea id="ann-content" class="textarea" name="content" required maxlength="5000">{{ old('content') }}</textarea>
            </div>
            <button type="submit" class="btn btn-accent">Publish announcement</button>
        </form>
    </section>

    <section class="panel">
        <h2 class="text-xl">Published</h2>
        @if ($announcements->isEmpty())
            <p class="text-sm" style="color: var(--color-ink-3); margin: 0;">No announcements yet.</p>
        @else
            <div class="stack">
                @foreach ($announcements as $announcement)
                    <article style="border-bottom: var(--rule-hairline); padding-bottom: var(--space-sm);">
                        <div style="display: flex; justify-content: space-between; gap: var(--space-sm); flex-wrap: wrap;">
                            <strong>{{ $announcement->title }}</strong>
                            <span class="text-sm" style="color: var(--color-ink-3);">
                                <span class="badge badge-neutral">{{ $announcement->target_role === 'all' ? 'Everyone' : ucfirst($announcement->target_role) }}</span>
                                {{ $announcement->created_at->format('d M Y H:i') }}
                            </span>
                        </div>
                        <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">{{ $announcement->content }}</p>
                        <div style="display: flex; gap: var(--space-2xs); margin-top: var(--space-3xs); flex-wrap: wrap;">
                            <a href="{{ route('coordinator.announcements.edit', $announcement) }}" class="btn btn-sm btn-secondary">Edit</a>
                            <form method="POST" action="{{ route('coordinator.announcements.destroy', $announcement) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $announcements->links() }}
        @endif
    </section>
</x-app-layout>
