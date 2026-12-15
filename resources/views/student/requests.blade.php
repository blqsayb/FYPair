<x-app-layout title="Requests">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Supervision requests</h1>
            <p class="lede">Your request history — one request at a time, from first send to final decision.</p>
        </div>
        @if (! $hasProject && (! $activeRequest || $activeRequest->status->value === 'rejected'))
            <a href="{{ route('student.recommendations.index') }}" class="btn btn-secondary">Find a supervisor</a>
        @endif
    </header>

    @if ($requests->isEmpty())
        <section class="panel">
            <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">
                You haven't sent any requests yet. Start with
                <a href="{{ route('student.screening.index') }}">topic screening</a> and
                <a href="{{ route('student.recommendations.index') }}">supervisor match</a>.
            </p>
        </section>
    @else
        <div class="tbl-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Proposed title</th>
                        <th>Supervisor</th>
                        <th class="num">Match</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Sent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $request)
                        <tr>
                            <td><strong>{{ $request->proposed_title }}</strong></td>
                            <td>{{ $request->supervisor->name }}</td>
                            <td class="num">
                                @if ($request->similarity_score !== null)
                                    {{ number_format($request->similarity_score, 1) }}%
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($request->status->value === 'pending')
                                    <span class="badge badge-warn">Pending</span>
                                @elseif ($request->status->value === 'approved')
                                    <span class="badge badge-ok">Approved</span>
                                @else
                                    <span class="badge badge-danger">Rejected</span>
                                @endif
                            </td>
                            <td style="max-width: 22ch;">{{ $request->remarks ?? '—' }}</td>
                            <td class="num">{{ $request->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($activeRequest && $activeRequest->status->value === 'pending')
            <p class="text-sm" style="color: var(--color-ink-3); margin-top: var(--space-md);">
                While your request to {{ $activeRequest->supervisor->name }} is pending, you cannot send
                another. If it is declined, you'll be free to request a different supervisor.
            </p>
        @endif
    @endif
</x-app-layout>
