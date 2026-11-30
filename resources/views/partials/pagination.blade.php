@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="is-disabled">Précédent</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Précédent</a>
        @endif
        <span class="pagination__info">Page {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Suivant</a>
        @else
            <span class="is-disabled">Suivant</span>
        @endif
    </nav>
@endif
