<x-app-layout title="Request supervision">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Request {{ $supervisor->name }}</h1>
            <p class="lede">
                Send one supervision request. While it is pending or approved, you cannot
                send another — choose carefully.
            </p>
        </div>
    </header>

    @if ($activeRequest)
        <div class="notice notice-warn" role="alert">
            You already have a <strong>{{ $activeRequest->status->value }}</strong> request
            @if ($activeRequest->status->value === 'approved')
                — you are matched with {{ $activeRequest->supervisor->name }}.
            @else
                to {{ $activeRequest->supervisor->name }}.
            @endif
            <a href="{{ route('student.requests.index') }}">View its status →</a>
        </div>
    @endif

    <section class="panel" style="max-width: 46rem;">
        @if ($supervisor->supervisorProfile)
            <div style="margin-bottom: var(--space-md);">
                @foreach ($supervisor->supervisorProfile->expertiseTags() as $tag)
                    <span class="tag">{{ $tag }}</span>
                @endforeach
                <p class="text-sm" style="color: var(--color-ink-2); margin: var(--space-2xs) 0 0;">
                    {{ $supervisor->supervisorProfile->research_interests }}
                </p>
                <p class="text-sm" style="color: var(--color-ink-3);">
                    Load {{ $supervisor->supervisorProfile->current_load }}/{{ $supervisor->supervisorProfile->max_capacity }}
                </p>
            </div>
        @endif

        <form method="POST" action="{{ route('student.requests.store') }}">
            @csrf
            <input type="hidden" name="supervisor_id" value="{{ $supervisor->id }}">

            <div class="field">
                <label for="proposed_title">Proposed project title</label>
                <input id="proposed_title" class="input" type="text" name="proposed_title" value="{{ old('proposed_title', $prefill['title'] ?? '') }}" required maxlength="300">
            </div>

            <div class="field">
                <label for="proposed_abstract">Abstract</label>
                <textarea id="proposed_abstract" class="textarea" name="proposed_abstract" maxlength="4000">{{ old('proposed_abstract', $prefill['abstract'] ?? '') }}</textarea>
            </div>

            <div class="field">
                <label for="keywords">Keywords</label>
                <input id="keywords" class="input" type="text" name="keywords" value="{{ old('keywords', $prefill['keywords'] ?? '') }}" maxlength="300">
            </div>

            <div style="display: flex; gap: var(--space-sm); align-items: center; flex-wrap: wrap;">
                <button type="submit" class="btn btn-accent" @if ($activeRequest) disabled @endif>Send request</button>
                <a href="{{ route('student.screening.index') }}" class="text-sm" style="font-size: var(--text-sm);">Screen this topic first →</a>
            </div>
        </form>
    </section>
</x-app-layout>
