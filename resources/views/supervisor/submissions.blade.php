<x-app-layout title="Submissions">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Milestone submissions</h1>
            <p class="lede">Review your supervisees' deliverables and send structured feedback.</p>
        </div>
    </header>

    @if ($submissions->isEmpty())
        <section class="panel">
            <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">No submissions yet.</p>
        </section>
    @else
        @foreach ($submissions as $submission)
            @php($student = $submission->project->student)
            <section class="panel">
                <div style="display: flex; justify-content: space-between; gap: var(--space-sm); flex-wrap: wrap; align-items: baseline;">
                    <div>
                        <h2 class="text-xl" style="margin-bottom: 0;">{{ $submission->milestone->title }}</h2>
                        <p class="text-sm" style="color: var(--color-ink-3); margin: 0;">
                            {{ $student->name }} · {{ $submission->project->course_code->value }}
                        </p>
                    </div>
                    <div style="display: flex; gap: var(--space-2xs); align-items: baseline;">
                        @if ($submission->status->value === 'pending')
                            <span class="badge badge-warn">Pending review</span>
                        @elseif ($submission->status->value === 'approved')
                            <span class="badge badge-ok">Approved</span>
                        @elseif ($submission->status->value === 'needs_revision')
                            <span class="badge badge-danger">Needs revision</span>
                        @else
                            <span class="badge badge-accent">Reviewed</span>
                        @endif
                        <span class="text-sm num" style="color: var(--color-ink-3);">
                            submitted {{ $submission->submitted_at?->format('d M Y H:i') }}
                        </span>
                    </div>
                </div>

                <div class="text-sm stack" style="border-top: var(--rule-hairline); padding-top: var(--space-sm); margin-top: var(--space-sm);">
                    @if ($submission->notes)
                        <p style="color: var(--color-ink-2);">{{ $submission->notes }}</p>
                    @endif
                    @if ($submission->file_path)
                        <p><a href="{{ route('supervisor.submissions.download', $submission) }}">Download attachment →</a></p>
                    @endif
                    @if ($submission->supervisor_feedback)
                        <p style="margin: 0;"><strong>Previous feedback:</strong> {{ $submission->supervisor_feedback }}</p>
                    @endif
                </div>

                <form method="POST" action="{{ route('supervisor.submissions.review', $submission) }}" class="stack" style="border-top: var(--rule-hairline); padding-top: var(--space-sm); margin-top: var(--space-sm);">
                    @csrf
                    <div class="field">
                        <label for="feedback-{{ $submission->id }}">Feedback</label>
                        <textarea id="feedback-{{ $submission->id }}" class="textarea" name="feedback" maxlength="4000" placeholder="What is good, what must change.">{{ old('feedback') }}</textarea>
                    </div>
                    <div style="display: flex; gap: var(--space-sm);">
                        <button type="submit" name="status" value="approved" class="btn btn-sm btn-accent">Approve</button>
                        <button type="submit" name="status" value="needs_revision" class="btn btn-sm btn-danger">Needs revision</button>
                        <button type="submit" name="status" value="reviewed" class="btn btn-sm btn-secondary">Reviewed (no decision)</button>
                    </div>
                </form>
            </section>
        @endforeach

        {{ $submissions->links() }}
    @endif
</x-app-layout>
