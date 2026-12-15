<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supervisor\RequestDecisionRequest;
use App\Models\SupervisorRequest;
use App\Services\RequestService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RequestManagementController extends Controller
{
    public function index(): View
    {
        $requests = auth()->user()->supervisorRequestsReceived()
            ->with(['student' => fn ($q) => $q->withCount('supervisorRequestsSent')])
            ->latest()
            ->paginate(20);

        return view('supervisor.requests', ['requests' => $requests]);
    }

    public function decide(RequestDecisionRequest $request, SupervisorRequest $supervisorRequest, RequestService $service): RedirectResponse
    {
        $this->authorizeRequest($supervisorRequest);

        $decision = $request->validated('decision');
        $remarks = $request->validated('remarks');

        try {
            if ($decision === 'approve') {
                $service->approve($supervisorRequest, $remarks);
                $message = 'Request approved — the student has been notified.';
            } else {
                $service->reject($supervisorRequest, $remarks);
                $message = 'Request declined — the student has been notified.';
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('supervisor.requests.index')->with('status', $message);
    }

    private function authorizeRequest(SupervisorRequest $supervisorRequest): void
    {
        abort_unless($supervisorRequest->supervisor_id === auth()->id(), 403);
    }
}
