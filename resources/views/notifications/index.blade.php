<x-app-layout title="Notifications">

    <header class="page-head">
        <div>
            <h1 class="text-3xl">Notifications</h1>
            <p class="lede">In-app alerts; each was also emailed when your preferences allow it.</p>
        </div>
        <form method="POST" action="{{ route('notifications.readAll') }}">
            @csrf
            <button type="submit" class="btn btn-secondary">Mark all read</button>
        </form>
    </header>

    @if ($notifications->isEmpty())
        <section class="panel">
            <p class="text-sm" style="color: var(--color-ink-2); margin: 0;">Nothing yet — you're all caught up.</p>
        </section>
    @else
        <div class="stack" style="max-width: 52rem;">
            @foreach ($notifications as $notification)
                <article class="panel" style="margin: 0; {{ $notification->is_read ? 'opacity: 0.75;' : 'border-left: 3px solid var(--color-accent);' }}">
                    <div style="display: flex; justify-content: space-between; gap: var(--space-sm); flex-wrap: wrap; align-items: baseline;">
                        <strong>{{ $notification->title }}</strong>
                        <span class="text-sm num" style="color: var(--color-ink-3); white-space: nowrap;">
                            {{ $notification->created_at->format('d M Y H:i') }}
                            @if ($notification->sent_via_email)
                                · emailed
                            @endif
                        </span>
                    </div>
                    <p class="text-sm" style="margin: 0; color: var(--color-ink-2);">{{ $notification->message }}</p>
                    @if (! $notification->is_read)
                        <form method="POST" action="{{ route('notifications.read', $notification) }}" style="margin-top: var(--space-2xs);">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-secondary">Mark read</button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>

        {{ $notifications->links() }}
    @endif
</x-app-layout>
