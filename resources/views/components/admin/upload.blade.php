{{-- Unggah berkas. image=true membatasi ke gambar dan menampilkan pratinjau. url = berkas lama (saat ubah). --}}
@props(['name', 'label', 'url' => null, 'image' => true])
<div class="fm-field">
    <label class="fm-label" for="f-{{ $name }}">{{ $label }}</label>
    <div class="fm-upload-row">
        @if($image)
            <img id="previewImage-{{ $name }}" class="fm-preview" src="{{ $url ?? '' }}" alt="Pratinjau foto" style="{{ $url ? '' : 'display:none' }}">
        @elseif($url)
            <a href="{{ $url }}" target="_blank" rel="noopener" style="color:#047857;text-decoration:underline">Lihat berkas saat ini</a>
        @endif
        <div style="flex:1;min-width:200px">
            <input id="f-{{ $name }}" name="{{ $name }}" type="file" @if($image) accept="image/*" @endif class="fm-input" onchange="previewUpload(this, '{{ $name }}')">
        </div>
    </div>
    @error($name)<p class="fp-err">{{ $message }}</p>@enderror
</div>
