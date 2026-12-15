<x-app-layout title="Supervisor match">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">AI supervisor recommendations</h1>
            <p class="lede">
                Your topic is matched against each lecturer's research interests, expertise
                and supervision capacity. Match scores are semantic — a higher score means
                a closer research fit, not a guarantee of acceptance.
            </p>
        </div>
    </header>

    @if ($hasProject ?? false)
        <div class="notice notice-warn" role="note">
            You already have a supervisor and an active project — these matches are for
            reference only. You cannot send a new supervision request.
        </div>
    @endif

    <form method="POST" action="{{ route('student.recommendations.check') }}" class="panel" style="max-width: 46rem;">
        @csrf

        <div class="field">
            <label for="title">Proposed project title</label>
            <input id="title" class="input" type="text" name="title" value="{{ old('title', $query['title'] ?? '') }}" required maxlength="300">
        </div>

        <div class="field">
            <label for="abstract">Short description / abstract</label>
            <textarea id="abstract" class="textarea" name="abstract" maxlength="4000">{{ old('abstract', $query['abstract'] ?? '') }}</textarea>
        </div>

        <div class="field">
            <label for="keywords">Keywords</label>
            <input id="keywords" class="input" type="text" name="keywords" value="{{ old('keywords', $query['keywords'] ?? '') }}" maxlength="300">
        </div>

        <button type="submit" class="btn btn-accent">Recommend supervisors</button>
    </form>

    @if (! is_null($recommendations))
        @if ($offline ?? false)
            <div class="notice notice-warn" role="alert">
                The AI matching service is offline. Start it with
                <code>cd python-service && venv\Scripts\activate && uvicorn main:app --port 8001</code>,
                then try again.
            </div>
        @else
            <section style="max-width: 52rem;">
                <h2 class="text-2xl" style="margin-top: var(--space-lg);">Recommended supervisors</h2>

                @if ($recommendations->isEmpty())
                    <p class="text-sm" style="color: var(--color-ink-3);">No supervisors available to match.</p>
                @else
                    @foreach ($recommendations as $i => $rec)
                        <article class="panel {{ $i === 0 ? 'panel-lavender' : '' }}" style="margin-top: var(--space-sm);">
                            <div style="display: flex; justify-content: space-between; gap: var(--space-sm); flex-wrap: wrap; align-items: baseline;">
                                <div style="display: flex; gap: var(--space-sm); align-items: center; min-width: 0;">
                                    <x-avatar :user="$rec['supervisor']" :size="56" />
                                    <div>
                                        <h3 class="text-xl" style="margin-bottom: 0;">
                                            {{ $rec['supervisor']->name }}
                                            @if ($i === 0)
                                                <span class="badge badge-accent" style="margin-left: var(--space-2xs);">Best match</span>
                                            @endif
                                        </h3>
                                        @foreach ($rec['profile']->expertiseTags() as $tag)
                                            <span class="tag">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                <div style="text-align: right; min-width: 7rem;">
                                    <span class="score" style="font-size: var(--text-xl); {{ $rec['available_slots'] > 0 ? '' : 'color: var(--color-ink-3);' }}">
                                        {{ number_format($rec['score'], 1) }}%
                                    </span>
                                    <span class="score-bar"><span style="width: {{ (int) $rec['score'] }}%;"></span></span>
                                    <span class="badge {{ $rec['available_slots'] > 0 ? 'badge-ok' : 'badge-danger' }}">
                                        {{ $rec['available_slots'] > 0 ? $rec['available_slots'] . ' slot' . ($rec['available_slots'] > 1 ? 's' : '') . ' left' : 'Full' }}
                                    </span>
                                </div>
                            </div>

                            @if ($rec['profile']->bio)
                                <p class="text-sm" style="color: var(--color-ink-2); margin-top: var(--space-xs); margin-bottom: 0;">
                                    {{ $rec['profile']->bio }}
                                </p>
                            @endif

                            <div style="margin-top: var(--space-sm);">
                                @if (($hasProject ?? false))
                                    <span class="badge badge-neutral">Supervision locked — you already have a supervisor</span>
                                @elseif ($rec['available_slots'] > 0)
                                    <a href="{{ route('student.requests.create', $rec['supervisor']) }}" class="btn btn-sm {{ $i === 0 ? 'btn-accent' : 'btn-secondary' }}">Request supervision</a>
                                @else
                                    <span class="text-sm" style="color: var(--color-ink-3);">Supervision quota full.</span>
                                @endif
                                <span class="text-sm" style="color: var(--color-ink-3); margin-left: var(--space-sm);">
                                    Load {{ $rec['profile']->current_load }}/{{ $rec['profile']->max_capacity }}
                                </span>
                            </div>
                        </article>
                    @endforeach
                @endif
            </section>
        @endif
    @endif
</x-app-layout>
