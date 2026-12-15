<x-app-layout title="Expertise profile">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Expertise &amp; capacity</h1>
            <p class="lede">
                Your profile text drives the AI supervisor recommendations — the richer and
                more specific it is, the better your matches. After edits, run
                <code>php artisan fypair:generate-embeddings</code>.
            </p>
        </div>
    </header>

    <form method="POST" action="{{ route('supervisor.profile.update') }}" class="panel" style="max-width: 46rem;">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="expertise_areas">Expertise areas</label>
            <input id="expertise_areas" class="input" type="text" name="expertise_areas" value="{{ old('expertise_areas', $profile->expertise_areas) }}" required maxlength="1000">
            <span class="hint">Comma-separated, e.g. "machine learning, computer vision, medical imaging".</span>
        </div>

        <div class="field">
            <label for="research_interests">Research interests</label>
            <textarea id="research_interests" class="textarea" name="research_interests" maxlength="2000">{{ old('research_interests', $profile->research_interests) }}</textarea>
        </div>

        <div class="field">
            <label for="bio">Short bio</label>
            <textarea id="bio" class="textarea" name="bio" maxlength="2000" style="min-height: 5rem;">{{ old('bio', $profile->bio) }}</textarea>
        </div>

        <div class="field" style="max-width: 12rem;">
            <label for="max_capacity">Maximum supervision capacity</label>
            <input id="max_capacity" class="input num" type="number" name="max_capacity" value="{{ old('max_capacity', $profile->max_capacity) }}" min="1" max="20" required>
            <span class="hint">Current load: {{ $profile->current_load }} supervisee(s).</span>
        </div>

        <div style="display: flex; gap: var(--space-sm); align-items: center; flex-wrap: wrap;">
            <button type="submit" class="btn btn-accent">Save profile</button>
            @if ($profile->embedding_generated_at)
                <span class="text-sm" style="color: var(--color-ink-3);">
                    Embedding refreshed {{ $profile->embedding_generated_at->format('d M Y H:i') }}.
                </span>
            @else
                <span class="text-sm" style="color: var(--color-warn);">
                    No embedding yet — run the embeddings command.
                </span>
            @endif
        </div>
    </form>
</x-app-layout>
