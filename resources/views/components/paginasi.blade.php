@if ($paginator->hasPages())
    <nav class="mt-6 flex items-center justify-between gap-3" aria-label="Halaman">
        @if ($paginator->onFirstPage())
            <span class="tombol tombol-abu opacity-40">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="tombol tombol-abu">Sebelumnya</a>
        @endif

        <span class="text-sm text-redup">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="tombol tombol-abu">Berikutnya</a>
        @else
            <span class="tombol tombol-abu opacity-40">Berikutnya</span>
        @endif
    </nav>
@endif
