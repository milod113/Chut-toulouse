@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="is-disabled">{{ __('Précédent') }}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('Précédent') }}</a>
        @endif
        <span class="pagination__info">{{ __('Page') }} {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('Suivant') }}</a>
        @else
            <span class="is-disabled">{{ __('Suivant') }}</span>
        @endif
    </nav>
@endif
