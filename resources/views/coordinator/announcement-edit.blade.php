<x-app-layout title="Edit announcement">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Edit announcement</h1>
            <p class="lede">
                Changes apply to the announcement text only — no email is re-sent and
                existing in-app notifications stay as delivered.
            </p>
        </div>
        <a href="{{ route('coordinator.announcements.index') }}" class="btn btn-secondary">Back to announcements</a>
    </header>

    <form method="POST" action="{{ route('coordinator.announcements.update', $announcement) }}" class="panel" style="max-width: 44rem;">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="ann-title">Title</label>
            <input id="ann-title" class="input" type="text" name="title" value="{{ old('title', $announcement->title) }}" required maxlength="200">
        </div>
            <div class="field">
                <label for="ann-target">Audience</label>
                <select id="ann-target" class="select" name="target_role" required>
                    <option value="all" {{ old('target_role', $announcement->target_role) === 'all' ? 'selected' : '' }}>Everyone (students and supervisors)</option>
                    <option value="student" {{ old('target_role', $announcement->target_role) === 'student' ? 'selected' : '' }}>Students only</option>
                    <option value="supervisor" {{ old('target_role', $announcement->target_role) === 'supervisor' ? 'selected' : '' }}>Supervisors only</option>
                </select>
            </div>
        <div class="field">
            <label for="ann-content">Message</label>
            <textarea id="ann-content" class="textarea" name="content" required maxlength="5000">{{ old('content', $announcement->content) }}</textarea>
        </div>

        <button type="submit" class="btn btn-accent">Save changes</button>
    </form>
</x-app-layout>
