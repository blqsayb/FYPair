<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\SupervisorRequestStoreRequest;
use App\Models\User;
use App\Services\RequestService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SupervisorRequestController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        return view('student.requests', [
            'requests' => $user->supervisorRequestsSent()->with('supervisor')->latest()->get(),
            'activeRequest' => $user->supervisorRequestsSent()
                ->whereIn('status', ['pending', 'approved'])
                ->with('supervisor')
                ->latest()
                ->first(),
            'hasProject' => $user->studentProject()->exists(),
        ]);
    }

    public function create(User $supervisor): View
    {
        return view('student.request-form', [
            'supervisor' => $supervisor->load('supervisorProfile'),
            'prefill' => session('prefill', []),
            'activeRequest' => auth()->user()->supervisorRequestsSent()
                ->whereIn('status', ['pending', 'approved'])
                ->latest()
                ->first(),
        ]);
    }

    public function store(SupervisorRequestStoreRequest $request, RequestService $service): RedirectResponse
    {
        $student = $request->user();
        $supervisor = User::where('role', 'supervisor')->findOrFail($request->validated('supervisor_id'));

        $service->submit($student, $supervisor, $request->validated());

        return redirect()
            ->route('student.requests.index')
            ->with('status', 'Supervision request sent to ' . $supervisor->name . '.');
    }
}
