<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coordinator\MilestoneRequest;
use App\Models\Milestone;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MilestoneAdminController extends Controller
{
    public function index(\Illuminate\Http\Request $request): View
    {
        $q = trim((string) $request->input('q'));
        $stage = $request->input('stage', 'all');
        $sort = $request->input('sort', 'due_date');

        $query = Milestone::with('creator');

        if ($q !== '') {
            $query->where(fn ($w) => $w
                ->where('title', 'ilike', "%{$q}%")
                ->orWhere('description', 'ilike', "%{$q}%"));
        }

        if (in_array($stage, ['CSP600', 'CSP650'], true)) {
            $query->where('course_code', $stage);
        }

        $query->orderBy(match ($sort) {
            '-due_date' => 'due_date',
            'title' => 'title',
            '-created_at' => 'created_at',
            default => 'due_date',
        }, str_starts_with($sort, '-') ? 'desc' : 'asc');

        $milestones = $query->get();

        return view('coordinator.milestones', compact('milestones', 'q', 'stage', 'sort'));
    }

    public function store(MilestoneRequest $request): RedirectResponse
    {
        Milestone::create($request->validated() + ['created_by' => auth()->id()]);

        return back()->with('status', 'Milestone created.');
    }

    public function update(MilestoneRequest $request, Milestone $milestone): RedirectResponse
    {
        $milestone->update($request->validated());

        return back()->with('status', 'Milestone updated.');
    }

    public function destroy(Milestone $milestone): RedirectResponse
    {
        if ($milestone->submissions()->exists()) {
            return back()->withErrors(['delete' => 'This milestone already has submissions and cannot be deleted.']);
        }

        $milestone->delete();

        return back()->with('status', 'Milestone deleted.');
    }
}
