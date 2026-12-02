{{-- Pilihan tunggal. options = [nilai => label]. --}}
@props(['name', 'label', 'options' => [], 'value' => null])
@php $val = old($name, $value); @endphp
<div class="fm-field">
    <label class="fm-label" for="f-{{ $name }}">{{ $label }}</label>
    <select id="f-{{ $name }}" name="{{ $name }}" class="fm-input @error($name) err @enderror">
        <option value="">Pilih {{ $label }}</option>
        @foreach($options as $k => $teks)
            <option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $teks }}</option>
        @endforeach
    </select>
    @error($name)<p class="fp-err">{{ $message }}</p>@enderror
</div>
