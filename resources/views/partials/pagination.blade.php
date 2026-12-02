@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        <span class="pagination-summary">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </span>
        <div class="pagination-controls">
            @if ($paginator->onFirstPage())
                <span class="pagination-disabled" aria-disabled="true">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
            @endif
            <span class="pagination-current" aria-current="page">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
            @else
                <span class="pagination-disabled" aria-disabled="true">Next</span>
            @endif
        </div>
    </nav>
@endif
