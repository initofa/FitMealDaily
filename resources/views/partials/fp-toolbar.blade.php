{{--
  Toolbar live search (1 huruf langsung tersaring, tanpa tombol cari) + chip filter + pemilih jumlah per halaman.
  Letakkan di dalam <div data-fp-scope data-per-page="8">.
  @include('partials.fp-toolbar', ['placeholder' => 'Cari ...', 'chips' => [['label' => 'Semua', 'value' => '', 'n' => 12], ...], 'perPage' => true])
--}}
<div class="fp-toolbar">
    <div class="fp-search" role="search">
        <span class="fp-search-ico"><x-fp-i name="search" :size="18" /></span>
        <input type="search" data-fp-q class="fp-search-in" placeholder="{{ $placeholder ?? 'Cari...' }}" aria-label="{{ $placeholder ?? 'Cari' }}" autocomplete="off" spellcheck="false">
        <button type="button" data-fp-reset class="fp-search-x" title="Hapus pencarian" aria-label="Hapus pencarian" hidden><x-fp-i name="x" :size="16" /></button>
    </div>
    @if(! empty($chips))
        <div class="fp-chips" role="group" aria-label="Filter">
            @foreach($chips as $c)
                <button type="button" class="fp-chip" data-fp-chip="{{ $c['value'] }}" aria-pressed="false">{{ $c['label'] }}@if(isset($c['n']) && $c['n'] > 0)<i>{{ $c['n'] }}</i>@endif</button>
            @endforeach
        </div>
    @endif
    @if(! empty($perPage))
        <label class="fp-per"><span class="xs muted">Tampil</span>
            <select data-fp-per class="fp-in" aria-label="Jumlah data per halaman">
                @foreach([5, 10, 25] as $n)<option value="{{ $n }}" @selected($n == ($default ?? 10))>{{ $n }}</option>@endforeach
            </select>
        </label>
    @endif
</div>
