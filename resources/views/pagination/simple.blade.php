@if ($paginator->hasPages())
    <nav class="halaman">
        @if ($paginator->onFirstPage())
            <span class="mati">&laquo; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">&laquo; Sebelumnya</a>
        @endif

        <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Berikutnya &raquo;</a>
        @else
            <span class="mati">Berikutnya &raquo;</span>
        @endif
    </nav>
@endif
