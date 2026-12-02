{{-- Pilihan jamak berupa kotak centang. options = [id => label]; selected = array id terpilih. --}}
@props(['name', 'label', 'options' => [], 'selected' => []])
@php $dipilih = (array) old($name, $selected); @endphp
<div class="fm-field">
    <label class="fm-label">{{ $label }}</label>
    <div class="fm-check-grid">
        @foreach($options as $k => $teks)
            <label class="fm-check-item">
                <input type="checkbox" name="{{ $name }}[]" value="{{ $k }}" @checked(in_array($k, $dipilih))>
                <span class="fm-check-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                </span>
                <span class="fm-check-label">{{ $teks }}</span>
            </label>
        @endforeach
    </div>
    @error($name)<p class="fp-err">{{ $message }}</p>@enderror
</div>
