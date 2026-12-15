<x-app-layout title="Milestones">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Milestones &amp; submissions</h1>
            <p class="lede">
                @if ($project)
                    {{ $project->course_code->label() }} · progress
                    <span class="num" style="font-weight: 600;">{{ $project->overall_progress }}%</span>
                    · supervised by {{ $project->supervisor->name }}
                @else
                    Your milestones appear once a supervisor approves your request.
                @endif
            </p>
        </div>
    </header>

    @if (! $project)
        <section class="panel">
            <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">
                No FYP project yet — milestones unlock after
                <a href="{{ route('student.requests.index') }}">your supervision request is approved</a>.
            </p>
        </section>
    @else
        <form method="GET" action="{{ route('student.milestones.index') }}" style="display: flex; gap: var(--space-2xs); align-items: flex-end; margin-bottom: var(--space-md); flex-wrap: wrap;">
            <div class="field" style="margin-bottom: 0;">
                <label for="ms-sort">Sort timeline</label>
                <select id="ms-sort" class="select" name="sort">
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest → newest (due date)</option>
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest → oldest (due date)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-secondary">Apply</button>
        </form>

        <div class="ms-timeline">
            @foreach ($milestones as $milestone)
                @php($submission = $submissions->get($milestone->id))
                @php($overdue = $milestone->due_date->isPast() && (! $submission || $submission->status->value !== 'approved'))
                @php($nodeClass = match (true) {
                    $overdue => 'is-overdue',
                    $submission && $submission->status->value === 'approved' => 'is-approved',
                    $submission && $submission->status->value === 'needs_revision' => 'is-revision',
                    $submission => 'is-pending',
                    default => 'is-open',
                })
                <div class="ms-item">
                    <span class="ms-node {{ $nodeClass }}" title="{{ $milestone->due_date->format('d M Y') }}"></span>

                    <section class="panel" style="{{ $overdue ? 'border-color: oklch(48% 0.13 25 / 45%);' : '' }}">
                        <div style="display: flex; justify-content: space-between; gap: var(--space-sm); flex-wrap: wrap; align-items: baseline;">
                            <div>
                                <span class="ms-date num">Due {{ $milestone->due_date->format('D, d M Y') }}</span>
                                <h2 class="text-xl" style="margin: 0;">{{ $milestone->title }}</h2>
                            </div>
                            <div style="display: flex; gap: var(--space-2xs); align-items: baseline;">
                                @if ($submission)
                                    @if ($submission->status->value === 'approved')
                                        <span class="badge badge-ok">Approved</span>
                                    @elseif ($submission->status->value === 'needs_revision')
                                        <span class="badge badge-danger">Needs revision</span>
                                    @elseif ($submission->status->value === 'reviewed')
                                        <span class="badge badge-accent">Reviewed</span>
                                    @else
                                        <span class="badge badge-warn">Pending review</span>
                                    @endif
                                @elseif ($overdue)
                                    <span class="badge badge-danger">Overdue</span>
                                @else
                                    <span class="badge badge-neutral">Not submitted</span>
                                @endif
                            </div>
                        </div>

                        @if ($milestone->description)
                            <p class="text-sm" style="color: var(--color-ink-2);">{{ $milestone->description }}</p>
                        @endif

                        @if ($submission)
                            <div class="text-sm stack" style="border-top: var(--rule-hairline); padding-top: var(--space-sm); margin-top: var(--space-sm);">
                                <p>
                                    Submitted {{ $submission->submitted_at?->format('d M Y H:i') }}
                                    @if ($submission->file_path)
                                        · attachment (visible to your supervisor)
                                    @endif
                                </p>
                                @if ($submission->notes)
                                    <p style="color: var(--color-ink-2);">{{ $submission->notes }}</p>
                                @endif
                                @if ($submission->supervisor_feedback)
                                    <div class="notice notice-accent" style="margin: 0; background: var(--color-accent-soft); border-color: oklch(43% 0.09 155 / 30%); color: var(--color-accent-text);">
                                        <strong>Supervisor feedback:</strong> {{ $submission->supervisor_feedback }}
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if (! $submission || in_array($submission->status->value, ['needs_revision']))
                            <form method="POST" action="{{ route('student.milestones.submit', $milestone) }}" enctype="multipart/form-data" class="stack" style="border-top: var(--rule-hairline); padding-top: var(--space-sm); margin-top: var(--space-sm);">
                                @csrf
                                <div class="field">
                                    <label for="notes-{{ $milestone->id }}">Submission notes</label>
                                    <textarea id="notes-{{ $milestone->id }}" class="textarea" name="notes" maxlength="4000" placeholder="What did you complete? What's attached?">{{ old('notes') }}</textarea>
                                </div>
                                <div class="field">
                                    <label for="file-{{ $milestone->id }}">Attach draft / deliverable</label>
                                    <input id="file-{{ $milestone->id }}" class="input" type="file" name="file" accept=".pdf,.doc,.docx,.zip,.ppt,.pptx">
                                    <span class="hint">PDF, DOC, DOCX, ZIP or PPT up to 10 MB.</span>
                                </div>
                                <button type="submit" class="btn btn-sm btn-accent">{{ $submission ? 'Resubmit' : 'Submit' }} milestone</button>
                            </form>
                        @endif
                    </section>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
