<x-app-layout title="Topic screening">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Past-topic similarity screening</h1>
            <p class="lede">
                Check your proposed title against archived FSKM final-year projects.
                Similarity is computed semantically (SBERT + cosine similarity) — a high
                match means your topic may be too close to work already done.
            </p>
        </div>
    </header>

    @if ($hasProject ?? false)
        <div class="notice notice-warn" role="note">
            You already have a supervisor and an active project — this screening is for
            reference only (e.g. checking a refined title against past work).
        </div>
    @endif

    <form method="POST" action="{{ route('student.screening.check') }}" class="panel" style="max-width: 46rem;">
        @csrf

        <div class="field">
            <label for="title">Proposed project title</label>
            <input id="title" class="input" type="text" name="title" value="{{ old('title', $query['title'] ?? '') }}" required maxlength="300">
        </div>

        <div class="field">
            <label for="abstract">Short description / abstract</label>
            <textarea id="abstract" class="textarea" name="abstract" maxlength="4000" placeholder="One or two paragraphs describing the problem and approach.">{{ old('abstract', $query['abstract'] ?? '') }}</textarea>
        </div>

        <div class="field">
            <label for="keywords">Keywords</label>
            <input id="keywords" class="input" type="text" name="keywords" value="{{ old('keywords', $query['keywords'] ?? '') }}" maxlength="300" placeholder="comma, separated, keywords">
            <span class="hint">Comma-separated. These strengthen the semantic match.</span>
        </div>

        <button type="submit" class="btn btn-accent" data-submitting="Checking…">Screen my topic</button>
    </form>

    @if (! is_null($results))
        @if ($offline ?? false)
            <div class="notice notice-warn" role="alert">
                The AI matching service is offline. Start it with
                <code>cd python-service && venv\Scripts\activate && uvicorn main:app --port 8001</code>,
                then try again.
            </div>
        @else
            <section style="max-width: 46rem;">
                <h2 class="text-2xl" style="margin-top: var(--space-lg);">Results</h2>

                @if ($results->isEmpty())
                    <p class="text-sm" style="color: var(--color-ink-3);">
                        No archived projects to compare against yet.
                    </p>
                @else
                    @php($top = $results->first())
                    @if ($top['score'] >= $threshold)
                        <div class="notice notice-danger" role="alert">
                            <strong>Caution: your topic closely resembles past work.</strong>
                            The closest archived project matches at {{ number_format($top['score'], 1) }}%.
                            Consider narrowing your scope, changing the application domain, or reworking the problem statement.
                        </div>
                    @else
                        <div class="notice notice-ok">
                            No near-duplicates found. Your closest match is
                            {{ number_format($top['score'], 1) }}% — below the {{ $threshold }}% caution threshold.
                        </div>
                    @endif

                    <div class="tbl-wrap">
                        <table class="tbl">
                            <thead>
                                <tr><th>Archived project</th><th class="num">Similarity</th><th>Year</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($results as $match)
                                    <tr>
                                        <td>
                                            <strong>{{ $match['project']->title }}</strong>
                                            @if ($match['project']->supervisor_name)
                                                <br><span style="color: var(--color-ink-3);">{{ $match['project']->supervisor_name }}</span>
                                            @endif
                                        </td>
                                        <td class="num">
                                            <span class="score {{ $match['score'] >= $threshold ? '' : '' }}" style="color: {{ $match['score'] >= $threshold ? 'var(--color-danger)' : 'var(--color-ink)' }};">
                                                {{ number_format($match['score'], 1) }}%
                                            </span>
                                            <span class="score-bar {{ $match['score'] >= $threshold ? 'is-alert' : '' }}"><span style="width: {{ (int) $match['score'] }}%;"></span></span>
                                        </td>
                                        <td class="num">{{ $match['project']->year }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <p class="text-sm" style="color: var(--color-ink-3); margin-top: var(--space-sm);">
                        Similarity is a title-and-abstract-level semantic check — it is not a plagiarism
                        report. A moderate score is normal: your contribution is in the method and scope.
                    </p>
                @endif
            </section>
        @endif
    @endif
</x-app-layout>
