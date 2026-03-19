<div class="pagination-container">
    <div class="pagination-info">
        Showing {{ $employees->firstItem() ?? 0 }} to {{ $employees->lastItem() ?? 0 }} of {{ $employees->total() }} results
    </div>
    <div class="pagination-links">
        {{-- Previous Page --}}
        @if ($employees->onFirstPage())
            <span class="page disabled">&laquo; Prev</span>
        @else
            <a href="{{ $employees->previousPageUrl() }}" class="page">&laquo; Prev</a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($employees->getUrlRange(1, $employees->lastPage()) as $page => $url)
            @if ($page == $employees->currentPage())
                <span class="page active">{{ $page }}</span>
            @elseif($page <= 2 || $page > $employees->lastPage() - 2 || ($page >= $employees->currentPage() -1 && $page <= $employees->currentPage() +1))
                <a href="{{ $url }}" class="page">{{ $page }}</a>
            @elseif ($page == 3 && $employees->currentPage() > 4)
                <span class="dots">...</span>
            @elseif ($page == $employees->lastPage() - 2 && $employees->currentPage() < $employees->lastPage() - 3)
                <span class="dots">...</span>
            @endif
        @endforeach

        {{-- Next Page --}}
        @if ($employees->hasMorePages())
            <a href="{{ $employees->nextPageUrl() }}" class="page">Next &raquo;</a>
        @else
            <span class="page disabled">Next &raquo;</span>
        @endif
    </div>
</div>

<style>
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 20px;
    font-family: 'Poppins', sans-serif;
}

.pagination-info {
    font-size: 14px;
    color: #cbd5e1;
    margin-bottom: 8px;
}

.pagination-links {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.pagination-links .page,
.pagination-links .dots {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 14px;
    text-decoration: none;
    transition: 0.2s;
}

.pagination-links .page {
    background: #1e293b;
    color: #93c5fd;
    border: 1px solid #334155;
}

.pagination-links .page:hover {
    background: #3b82f6;
    color: #fff;
    border-color: #3b82f6;
}

.pagination-links .active {
    background: #3b82f6;
    color: #fff;
    border-color: #3b82f6;
    pointer-events: none;
}

.pagination-links .disabled {
    opacity: 0.5;
    pointer-events: none;
}

.pagination-links .dots {
    padding: 6px 10px;
    background: transparent;
    color: #94a3b8;
    cursor: default;
}

@media (max-width: 640px) {
    .pagination-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>
