@if ($paginator->hasPages())
    <nav aria-label="Navigasi Halaman" style="display:flex; gap:8px; align-items:center; justify-content:center; margin-top:20px; flex-wrap:wrap;">
        {{-- Tombol Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="btn garis kecil" style="opacity:.5; pointer-events:none;">&laquo; Sebelumnya</span>
        @else
            <a class="btn garis kecil" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Sebelumnya</a>
        @endif

        {{-- Nomor Halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="muted">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="btn kecil">{{ $page }}</span>
                    @else
                        <a class="btn garis kecil" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a class="btn garis kecil" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &raquo;</a>
        @else
            <span class="btn garis kecil" style="opacity:.5; pointer-events:none;">Berikutnya &raquo;</span>
        @endif
    </nav>
@endif
