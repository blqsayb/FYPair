<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coordinator\PastFypRequest;
use App\Models\PastFypProject;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PastFypController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('q');

        $projects = PastFypProject::query()
            ->when($search, fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'ilike', "%{$search}%")
                ->orWhere('supervisor_name', 'ilike', "%{$search}%")))
            ->orderByDesc('year')
            ->orderBy('title')
            ->paginate(25);

        return view('coordinator.past-fyps', compact('projects', 'search'));
    }

    public function store(PastFypRequest $request): RedirectResponse
    {
        PastFypProject::create($request->validated());

        return back()->with('status', 'Past FYP project archived. Run "php artisan fypair:generate-embeddings" to embed it.');
    }

    public function edit(PastFypProject $pastFypProject): View
    {
        return view('coordinator.past-fyp-edit', ['project' => $pastFypProject]);
    }

    public function update(PastFypRequest $request, PastFypProject $pastFypProject): RedirectResponse
    {
        $oldText = implode(' ', [$pastFypProject->title, $pastFypProject->abstract ?? '', $pastFypProject->keywords ?? '']);
        $pastFypProject->update($request->validated());
        $newText = implode(' ', [$pastFypProject->title, $pastFypProject->abstract ?? '', $pastFypProject->keywords ?? '']);

        if (trim($oldText) !== trim($newText)) {
            $pastFypProject->embedding_vector = null;
            $pastFypProject->save();
        }

        return redirect()->route('coordinator.past-fyps.index')->with('status', 'Archived project updated.');
    }

    public function destroy(PastFypProject $pastFypProject): RedirectResponse
    {
        $pastFypProject->delete();

        return back()->with('status', 'Archived project removed.');
    }

    /**
     * CSV import — columns: title, abstract, keywords, year, supervisor_name.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $file = $request->file('csv')->openFile();
        $header = null;
        $count = 0;

        while (($row = $file->fgetcsv()) !== false) {
            if ($header === null) {
                $header = array_map(fn ($h) => strtolower(trim((string) $h)), $row);
                if (! in_array('title', $header)) {
                    return back()->withErrors(['csv' => 'The CSV must contain a "title" column.']);
                }
                continue;
            }

            $data = array_combine($header, array_pad($row, count($header), null));

            if (blank($data['title'] ?? null)) {
                continue;
            }

            PastFypProject::create([
                'title' => trim((string) $data['title']),
                'abstract' => $this->nullable($data['abstract'] ?? null),
                'keywords' => $this->nullable($data['keywords'] ?? null),
                'year' => (int) ($data['year'] ?? now()->year),
                'supervisor_name' => $this->nullable($data['supervisor_name'] ?? null),
            ]);
            $count++;
        }

        return back()->with('status', "Imported {$count} archived projects. Run \"php artisan fypair:generate-embeddings\" to embed them.");
    }

    private function nullable(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
