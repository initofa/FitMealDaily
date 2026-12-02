@props(['name', 'label', 'value' => null])
<div class="fm-field">
    <label class="fm-label" for="f-{{ $name }}">{{ $label }}</label>
    <textarea id="f-{{ $name }}" name="{{ $name }}" class="fm-input @error($name) err @enderror">{{ old($name, $value) }}</textarea>
    @error($name)<p class="fp-err">{{ $message }}</p>@enderror
</div>
