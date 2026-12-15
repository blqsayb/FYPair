<x-app-layout title="Past FYP archive">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Past FYP repository</h1>
            <p class="lede">
                The archive behind the topic-similarity screening. After adding projects,
                run <code>php artisan fypair:generate-embeddings</code> so they can be matched.
            </p>
        </div>
    </header>

    <section class="grid-2">
        <div class="panel">
            <h2 class="text-xl">Add one project</h2>
            <form method="POST" action="{{ route('coordinator.past-fyps.store') }}" class="stack">
                @csrf
                <div class="field">
                    <label for="pf-title">Title</label>
                    <input id="pf-title" class="input" type="text" name="title" required maxlength="300">
                </div>
                <div class="field">
                    <label for="pf-abstract">Abstract</label>
                    <textarea id="pf-abstract" class="textarea" name="abstract" maxlength="4000" style="min-height: 4.5rem;"></textarea>
                </div>
                <div class="field">
                    <label for="pf-keywords">Keywords</label>
                    <input id="pf-keywords" class="input" type="text" name="keywords" maxlength="300">
                </div>
                <div style="display: flex; gap: var(--space-sm);">
                    <div class="field" style="margin-bottom: 0; max-width: 8rem;">
                        <label for="pf-year">Year</label>
                        <input id="pf-year" class="input num" type="number" name="year" value="{{ now()->year }}" min="2000" max="2100" required>
                    </div>
                    <div class="field" style="margin-bottom: 0; flex: 1;">
                        <label for="pf-supervisor">Supervisor name</label>
                        <input id="pf-supervisor" class="input" type="text" name="supervisor_name" maxlength="120">
                    </div>
                </div>
                <button type="submit" class="btn btn-accent">Add to archive</button>
            </form>
        </div>

        <div class="panel">
            <h2 class="text-xl">Bulk CSV import</h2>
            <p class="text-sm" style="color: var(--color-ink-2);">
                Upload a CSV with the header
                <code>title,abstract,keywords,year,supervisor_name</code>.
                Each row becomes one archived project.
            </p>
            <form method="POST" action="{{ route('coordinator.past-fyps.import') }}" enctype="multipart/form-data" class="stack" style="margin-top: var(--space-sm);">
                @csrf
                <div class="field">
                    <label for="pf-csv">CSV file</label>
                    <input id="pf-csv" class="input" type="file" name="csv" accept=".csv,text/csv" required>
                </div>
                <button type="submit" class="btn btn-accent">Import CSV</button>
            </form>
        </div>
    </section>

    <section class="panel">
        <h2 class="text-xl">Archived projects ({{ $projects->total() }})</h2>

        <form method="GET" action="{{ route('coordinator.past-fyps.index') }}" style="display: flex; gap: var(--space-2xs); margin-bottom: var(--space-sm);">
            <input class="input" type="search" name="q" value="{{ $search }}" placeholder="Search titles or supervisors…" style="max-width: 20rem; margin-bottom: 0;">
            <button type="submit" class="btn btn-sm btn-secondary">Search</button>
        </form>

        <div class="tbl-wrap">
            <table class="tbl">
                <thead>
                    <tr><th>Title</th><th class="num">Year</th><th>Supervisor</th><th>Embedded</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td style="max-width: 40ch;"><strong>{{ $project->title }}</strong></td>
                            <td class="num">{{ $project->year }}</td>
                            <td>{{ $project->supervisor_name ?? '—' }}</td>
                            <td>
                                @if ($project->embedding_vector)
                                    <span class="badge badge-ok">yes</span>
                                @else
                                    <span class="badge badge-warn">no</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: var(--space-2xs); flex-wrap: wrap;">
                                    <a href="{{ route('coordinator.past-fyps.edit', $project) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('coordinator.past-fyps.destroy', $project) }}" onsubmit="return confirm('Delete this archived project?');">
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
        {{ $projects->links() }}
    </section>
</x-app-layout>
