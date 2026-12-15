<x-app-layout title="Edit archived project">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Edit archived project</h1>
            <p class="lede">
                Update the archive entry. Changing the title, abstract or keywords
                invalidates its embedding — re-run <code>php artisan fypair:generate-embeddings</code>.
            </p>
        </div>
        <a href="{{ route('coordinator.past-fyps.index') }}" class="btn btn-secondary">Back to archive</a>
    </header>

    <form method="POST" action="{{ route('coordinator.past-fyps.update', $project) }}" class="panel" style="max-width: 46rem;">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="title">Title</label>
            <input id="title" class="input" type="text" name="title" value="{{ old('title', $project->title) }}" required maxlength="300">
        </div>
        <div class="field">
            <label for="abstract">Abstract</label>
            <textarea id="abstract" class="textarea" name="abstract" maxlength="4000">{{ old('abstract', $project->abstract) }}</textarea>
        </div>
        <div class="field">
            <label for="keywords">Keywords</label>
            <input id="keywords" class="input" type="text" name="keywords" value="{{ old('keywords', $project->keywords) }}" maxlength="300">
        </div>
        <div class="field" style="max-width: 8rem;">
            <label for="year">Year</label>
            <input id="year" class="input num" type="number" name="year" value="{{ old('year', $project->year) }}" min="2000" max="2100" required>
        </div>
        <div class="field">
            <label for="supervisor_name">Supervisor name</label>
            <input id="supervisor_name" class="input" type="text" name="supervisor_name" value="{{ old('supervisor_name', $project->supervisor_name) }}" maxlength="120">
        </div>

        <button type="submit" class="btn btn-accent">Save changes</button>
    </form>
</x-app-layout>
