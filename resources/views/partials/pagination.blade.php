{{-- Custom pagination: $products->links('partials.pagination') --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-sm font-semibold text-muted">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>

        <div class="flex flex-wrap items-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="rounded-full border-2 border-ink/20 px-4 py-2 text-sm font-bold text-muted/50">← Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-pop rounded-full border-2 border-ink bg-surface px-4 py-2 text-sm font-bold shadow-pop-sm">← Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-1 font-bold text-muted">…</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="grid h-10 w-10 place-items-center rounded-full border-2 border-ink bg-p1 font-display font-bold text-onp1 shadow-pop-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="grid h-10 w-10 place-items-center rounded-full border-2 border-transparent font-display font-bold hover:border-ink hover:bg-p3/60">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-pop rounded-full border-2 border-ink bg-surface px-4 py-2 text-sm font-bold shadow-pop-sm">Next →</a>
            @else
                <span class="rounded-full border-2 border-ink/20 px-4 py-2 text-sm font-bold text-muted/50">Next →</span>
            @endif
        </div>
    </nav>
@endif
