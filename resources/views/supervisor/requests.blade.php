<x-app-layout title="Requests">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Supervision requests</h1>
            <p class="lede">Each request carries the AI match score between the student's topic and your profile.</p>
        </div>
    </header>

    @if ($requests->isEmpty())
        <section class="panel">
            <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">No requests yet.</p>
        </section>
    @else
        @foreach ($requests as $request)
            <section class="panel">
                <div style="display: flex; justify-content: space-between; gap: var(--space-sm); flex-wrap: wrap; align-items: baseline;">
                    <div style="display: flex; gap: var(--space-sm); align-items: center;">
                        <x-avatar :user="$request->student" :size="44" />
                        <div>
                            <h2 class="text-xl" style="margin-bottom: 0;">{{ $request->student->name }}</h2>
                            <p class="text-sm num" style="color: var(--color-ink-3); margin: 0;">
                                {{ $request->student->staff_or_student_id }} ·
                                {{ $request->student->course_stage?->value }} ·
                                {{ $request->student->program }}
                            </p>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        @if ($request->status->value === 'pending')
                            <span class="badge badge-warn">Pending</span>
                        @elseif ($request->status->value === 'approved')
                            <span class="badge badge-ok">Approved {{ $request->responded_at?->format('d M Y') }}</span>
                        @else
                            <span class="badge badge-danger">Rejected {{ $request->responded_at?->format('d M Y') }}</span>
                        @endif
                        <div class="num" style="margin-top: var(--space-3xs);">
                            @if ($request->similarity_score !== null)
                                <span class="score">Match {{ number_format($request->similarity_score, 1) }}%</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="text-sm stack" style="border-top: var(--rule-hairline); padding-top: var(--space-sm); margin-top: var(--space-sm);">
                    <p><strong>{{ $request->proposed_title }}</strong></p>
                    @if ($request->proposed_abstract)
                        <p style="color: var(--color-ink-2);">{{ $request->proposed_abstract }}</p>
                    @endif
                    @if ($request->keywords)
                        <p>
                            @foreach (array_filter(array_map('trim', explode(',', $request->keywords))) as $keyword)
                                <span class="tag">{{ $keyword }}</span>
                            @endforeach
                        </p>
                    @endif
                    @if ($request->remarks)
                        <p style="color: var(--color-ink-3);">Your remarks: {{ $request->remarks }}</p>
                    @endif
                </div>

                @if ($request->status->value === 'pending')
                    <form method="POST" action="{{ route('supervisor.requests.decide', $request) }}" class="stack" style="border-top: var(--rule-hairline); padding-top: var(--space-sm); margin-top: var(--space-sm);">
                        @csrf
                        <div class="field">
                            <label for="remarks-{{ $request->id }}">Remarks (sent to the student)</label>
                            <textarea id="remarks-{{ $request->id }}" class="textarea" name="remarks" maxlength="2000" placeholder="Optional — context for approval, or a reason for declining."></textarea>
                        </div>
                        <div style="display: flex; gap: var(--space-sm);">
                            <button type="submit" name="decision" value="approve" class="btn btn-sm btn-accent">Approve</button>
                            <button type="submit" name="decision" value="reject" class="btn btn-sm btn-danger">Decline</button>
                        </div>
                    </form>
                @endif
            </section>
        @endforeach

        {{ $requests->links() }}
    @endif
</x-app-layout>
