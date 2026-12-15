@if ($paginator->hasPages())
    <nav aria-label="Pagination" style="display: flex; gap: var(--space-3xs); align-items: center; margin-top: var(--space-md); flex-wrap: wrap;">
        @if ($paginator->onFirstPage())
            <span class="btn btn-sm btn-secondary is-disabled">← Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-sm btn-secondary" rel="prev">← Previous</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="text-sm" style="color: var(--color-ink-3);">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="btn btn-sm btn-accent is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="btn btn-sm btn-secondary">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-sm btn-secondary" rel="next">Next →</a>
        @else
            <span class="btn btn-sm btn-secondary is-disabled">Next →</span>
        @endif
    </nav>
@endif
