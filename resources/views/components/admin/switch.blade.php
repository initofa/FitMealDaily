{{-- Saklar aktif/nonaktif. Nilai awal true/false; dikirim sebagai 1 bila menyala. --}}
@props(['name', 'label', 'value' => false])
@php $nyala = session()->hasOldInput() ? (bool) old($name) : (bool) $value; @endphp
<div class="fm-field">
    <label class="fm-switch-card" for="f-{{ $name }}">
        <span class="fm-switch-text">{{ $label }}</span>
        <span class="fm-switch-ui">
            <input id="f-{{ $name }}" type="checkbox" name="{{ $name }}" value="1" @checked($nyala)>
            <span class="fm-switch-track"></span>
        </span>
    </label>
    @error($name)<p class="fp-err">{{ $message }}</p>@enderror
</div>
