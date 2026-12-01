{{-- Bar pagination FitMeal Daily: info rentang data + Prev / nomor halaman / Next. Gaya ada di public/css/fitmeal-ui.css --}}
@if ($paginator->total() > 0)
<nav class="fm-pager" aria-label="Navigasi halaman">
    <span class="fm-pager-info num">
        Menampilkan <b>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</b> dari <b>{{ $paginator->total() }}</b> data
    </span>

    <div class="fm-pager-btns">
        @if ($paginator->onFirstPage())
            <span class="fm-page-btn fm-page-nav is-disabled" aria-disabled="true"><x-icon name="chev-l" :size="15" /><span>Prev</span></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="fm-page-btn fm-page-nav" rel="prev" aria-label="Halaman sebelumnya"><x-icon name="chev-l" :size="15" /><span>Prev</span></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="fm-page-btn is-gap" aria-hidden="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="fm-page-btn is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="fm-page-btn fm-page-num" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="fm-page-btn fm-page-nav" rel="next" aria-label="Halaman berikutnya"><span>Next</span><x-icon name="chev-r" :size="15" /></a>
        @else
            <span class="fm-page-btn fm-page-nav is-disabled" aria-disabled="true"><span>Next</span><x-icon name="chev-r" :size="15" /></span>
        @endif
    </div>
</nav>
@endif
