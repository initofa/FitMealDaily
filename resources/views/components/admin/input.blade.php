{{--
  Field teks/angka/tanggal/password. Nilai awal: old() lebih diutamakan daripada $value.
    suffix       : satuan di kanan (mis. "kkal")
    dateEndError : true untuk field "tanggal selesai" (menampilkan pesan rentang tanggal dari JS)
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'suffix' => null, 'dateEndError' => false])
@php
    $val = $type === 'password' ? '' : old($name, $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value);
    $angka = $type === 'number' ? 'step=any inputmode=decimal' : '';
@endphp
<div class="fm-field">
    <label class="fm-label" for="f-{{ $name }}">{{ $label }}</label>
    @if($suffix)
        <div class="fm-affix">
            <input id="f-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $val }}" min="0" {{ $angka }} class="fm-input has-right num @error($name) err @enderror">
            <span class="fm-affix-tag right">{{ $suffix }}</span>
        </div>
    @else
        <input id="f-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $val }}" {{ $angka }}
               @if($type === 'password') autocomplete="new-password" @endif
               class="fm-input @error($name) err @enderror">
    @endif
    @if($dateEndError)
        <p id="dateRangeErr-{{ $name }}" class="fm-date-err" hidden>Tanggal selesai tidak boleh sebelum tanggal mulai.</p>
    @endif
    @error($name)<p class="fp-err">{{ $message }}</p>@enderror
</div>
