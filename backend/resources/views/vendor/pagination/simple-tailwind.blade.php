@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-2">
        @if ($paginator->onFirstPage())
            <span class="inline-flex cursor-not-allowed items-center rounded-lg border border-line bg-slate-50 px-3.5 py-2 text-xs font-medium text-slate-400">
                {!! __('pagination.previous') !!}
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
               class="inline-flex items-center rounded-lg border border-line bg-white px-3.5 py-2 text-xs font-medium text-ink shadow-2xs transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-600">
                {!! __('pagination.previous') !!}
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
               class="inline-flex items-center rounded-lg border border-line bg-white px-3.5 py-2 text-xs font-medium text-ink shadow-2xs transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-600">
                {!! __('pagination.next') !!}
            </a>
        @else
            <span class="inline-flex cursor-not-allowed items-center rounded-lg border border-line bg-slate-50 px-3.5 py-2 text-xs font-medium text-slate-400">
                {!! __('pagination.next') !!}
            </span>
        @endif
    </nav>
@endif
