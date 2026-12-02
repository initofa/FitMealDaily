{{-- Field rupiah: tampil berformat 1.000.000, yang dikirim ke server angka murni. --}}
@props(['name', 'label', 'value' => null])
@php
    $val = old($name, $value);
    $raw = is_numeric($val) ? (string) (int) round((float) $val) : '0';
    $tampil = number_format((int) $raw, 0, ',', '.');
@endphp
<div class="fm-field">
    <label class="fm-label" for="f-{{ $name }}">{{ $label }}</label>
    <div class="fm-affix">
        <span class="fm-affix-tag left">Rp</span>
        <input type="hidden" name="{{ $name }}" id="raw-{{ $name }}" value="{{ $raw }}">
        <input id="f-{{ $name }}" type="text" inputmode="numeric" data-rupiah-target="raw-{{ $name }}" value="{{ $tampil }}"
               class="fm-input has-left num @error($name) err @enderror" autocomplete="off">
    </div>
    @error($name)<p class="fp-err">{{ $message }}</p>@enderror
</div>
