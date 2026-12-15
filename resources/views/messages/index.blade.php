<x-app-layout title="Messages">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Messages</h1>
            <p class="lede">Direct messages with your {{ auth()->user()->isStudent() ? 'supervisor and the coordinator' : (auth()->user()->isSupervisor() ? 'supervisees and the coordinator' : 'students and supervisors') }}.</p>
        </div>
    </header>

    <div style="display: grid; grid-template-columns: minmax(0, 18rem) minmax(0, 1fr); gap: var(--space-md);" class="messages-grid">
        <nav class="panel" style="margin: 0;" aria-label="Conversations">
            @if (auth()->user()->isCoordinator())
                <form method="GET" action="{{ route('messages.index') }}" style="display: flex; flex-direction: column; gap: var(--space-2xs); margin-bottom: var(--space-sm);">
                    @if ($partner)
                        <input type="hidden" name="with" value="{{ $partner->id }}">
                    @endif
                    <input class="input" type="search" name="q" value="{{ $q }}" placeholder="Search name…" style="margin-bottom: 0;">
                    <select class="select" name="role" style="margin-bottom: 0;">
                        <option value="all" {{ $role === 'all' ? 'selected' : '' }}>All roles</option>
                        <option value="student" {{ $role === 'student' ? 'selected' : '' }}>Students</option>
                        <option value="supervisor" {{ $role === 'supervisor' ? 'selected' : '' }}>Supervisors</option>
                        <option value="coordinator" {{ $role === 'coordinator' ? 'selected' : '' }}>Coordinators</option>
                    </select>
                    <div style="display: flex; gap: var(--space-2xs);">
                        <button type="submit" class="btn btn-sm btn-secondary">Apply</button>
                        <a href="{{ route('messages.index', $partner ? ['with' => $partner->id] : []) }}" class="btn btn-sm btn-secondary">Reset</a>
                    </div>
                </form>
            @endif

            @if ($conversations->isEmpty())
                <p class="text-sm" style="color: var(--color-ink-3); margin: 0;">No one to message yet.</p>
            @else
                <div class="stack" style="--space-sm: 0.25rem; margin: -0.5rem;">
                    @foreach ($conversations as $person)
                        <a href="{{ route('messages.index', array_filter(['with' => $person->id, 'role' => $role !== 'all' ? $role : null, 'q' => $q !== '' ? $q : null])) }}" class="rail-link {{ $partner && $partner->id === $person->id ? 'is-active' : '' }}">
                            <span style="display: inline-flex; gap: 0.4rem; align-items: center; overflow: hidden;"><x-avatar :user="$person" :size="22" /> <span style="overflow: hidden; text-overflow: ellipsis;">{{ $person->name }}</span></span>
                            @if ($person->unread_count > 0)
                                <span class="rail-badge num">{{ $person->unread_count }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </nav>

        <section class="panel" style="margin: 0; display: flex; flex-direction: column;">
            @if ($partner)
                <div style="display: flex; justify-content: space-between; align-items: baseline; gap: var(--space-sm); flex-wrap: wrap;">
                    <h2 class="text-xl" style="margin: 0;">{{ $partner->name }}</h2>
                    <span class="text-sm" style="color: var(--color-ink-3);">{{ $partner->role->label() }}</span>
                </div>
                <hr class="divider">

                <div class="chat-thread">
                    @forelse ($messages as $message)
                        <div class="chat-msg {{ $message->sender_id === auth()->id() ? 'is-mine' : '' }}">
                            {{ $message->body }}
                            <time>{{ $message->created_at->format('d M H:i') }}</time>
                        </div>
                    @empty
                        <p class="text-sm" style="color: var(--color-ink-3);">No messages yet — say hello.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('messages.store') }}" style="display: flex; gap: var(--space-2xs); flex-wrap: wrap; border-top: var(--rule-hairline); padding-top: var(--space-sm);">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $partner->id }}">
                    <input class="input" type="text" name="body" required maxlength="4000" placeholder="Write a message…" style="flex: 1 1 14rem; margin-bottom: 0;" autofocus>
                    <button type="submit" class="btn btn-accent">Send</button>
                </form>
            @else
                <p class="text-sm" style="color: var(--color-ink-3);">Select a conversation to start.</p>
            @endif
        </section>
    </div>
</x-app-layout>
