@extends('layouts.fitmeal')
@section('title', ($item->exists ? 'Ubah ' : 'Tambah ') . $title)

@push('head')
<style>
  .fm-form-wrap {
    max-width: 740px;
    margin: 0 auto;
  }
  .fm-crumb {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 12px;
    font-size: 13px;
    font-weight: 700;
    color: #526856;
    text-decoration: none;
    transition: color .18s ease;
  }
  .fm-crumb:hover {
    color: #136222;
  }
  .fm-card {
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, .14);
    border-radius: 22px;
    box-shadow: 0 14px 36px -18px rgba(7, 38, 13, .18);
    overflow: hidden;
  }
  .fm-head {
    background: linear-gradient(135deg, #166F27 0%, #136222 100%);
    padding: 22px 26px;
    color: #FFFFFF;
    text-align: center;
  }
  .fm-head h1 {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.01em;
    color: #FFFFFF;
    text-align: center;
  }
  .fm-body {
    padding: 24px 26px 26px;
    display: grid;
    gap: 16px;
  }
  @media (max-width: 600px) {
    .fm-head { padding: 18px 20px; }
    .fm-body { padding: 20px 18px 22px; }
  }
  .fm-two {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
  }
  @media (max-width: 600px) {
    .fm-two { grid-template-columns: 1fr; }
  }
  .fm-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .fm-label {
    font-size: 13px;
    font-weight: 700;
    color: #1E3322;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
  }
  .fm-input {
    width: 100%;
    min-height: 44px;
    padding: 10px 14px;
    border-radius: 13px;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: #FCFDFC;
    color: #1E3322;
    font-size: 14px;
    font-weight: 600;
    font-family: inherit;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    box-sizing: border-box;
  }
  textarea.fm-input {
    min-height: 96px;
    resize: vertical;
    line-height: 1.5;
  }
  .fm-input:focus {
    outline: none;
    background: #FFFFFF;
    border-color: #136222;
    box-shadow: 0 0 0 3.5px rgba(19, 98, 34, .12);
  }
  .fm-input.err {
    border-color: #DC2626;
    background: #FEF2F2;
  }
  .fm-date-err {
    margin: 2px 0 0;
    font-size: 12px;
    font-weight: 700;
    color: #DC2626;
  }
  .fm-affix {
    position: relative;
    display: flex;
    align-items: center;
  }
  .fm-affix-tag {
    position: absolute;
    font-size: 12.5px;
    font-weight: 800;
    color: #526856;
    pointer-events: none;
  }
  .fm-affix-tag.left { left: 14px; }
  .fm-affix-tag.right { right: 14px; }
  .fm-affix .fm-input.has-left { padding-left: 44px; }
  .fm-affix .fm-input.has-right { padding-right: 54px; }

  .fm-switch-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 13px 16px;
    border-radius: 14px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FBF4E4;
    cursor: pointer;
    user-select: none;
    transition: all .18s ease;
  }
  .fm-switch-card:hover {
    border-color: rgba(19, 98, 34, .38);
  }
  .fm-switch-card:has(input:checked) {
    background: #EDF6EE;
    border-color: #136222;
  }
  .fm-switch-text {
    font-size: 13.5px;
    font-weight: 700;
    color: #1E3322;
    line-height: 1.35;
  }
  .fm-switch-ui {
    position: relative;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
  }
  .fm-switch-ui input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
  }
  .fm-switch-track {
    position: absolute;
    inset: 0;
    border-radius: 999px;
    background: #CBD5CE;
    transition: background .2s ease;
  }
  .fm-switch-track::after {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #FFFFFF;
    box-shadow: 0 2px 5px rgba(0, 0, 0, .18);
    transition: transform .2s ease;
  }
  .fm-switch-ui input:checked + .fm-switch-track {
    background: #136222;
  }
  .fm-switch-ui input:checked + .fm-switch-track::after {
    transform: translateX(20px);
  }

  .fm-check-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
  }
  @media (max-width: 600px) {
    .fm-check-grid { grid-template-columns: 1fr; }
  }
  .fm-check-item {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 13px;
    border-radius: 13px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FCFDFC;
    cursor: pointer;
    user-select: none;
    transition: all .16s ease;
  }
  .fm-check-item:hover {
    border-color: rgba(19, 98, 34, .38);
    background: #F6FBF7;
  }
  .fm-check-item:has(input:checked) {
    background: #EDF6EE;
    border-color: #136222;
    box-shadow: 0 4px 12px -6px rgba(19, 98, 34, .35);
  }
  .fm-check-item input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
  }
  .fm-check-box {
    width: 20px;
    height: 20px;
    border-radius: 6px;
    border: 1.8px solid rgba(19, 98, 34, .35);
    background: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all .16s ease;
  }
  .fm-check-box svg {
    width: 13px;
    height: 13px;
    stroke: #FFFFFF;
    stroke-width: 3;
    fill: none;
    opacity: 0;
    transform: scale(.7);
    transition: all .16s ease;
  }
  .fm-check-item:has(input:checked) .fm-check-box {
    background: #136222;
    border-color: #136222;
  }
  .fm-check-item:has(input:checked) .fm-check-box svg {
    opacity: 1;
    transform: scale(1);
  }
  .fm-check-label {
    font-size: 13px;
    font-weight: 700;
    color: #1E3322;
    line-height: 1.35;
  }

  .fm-upload-row {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
  }
  .fm-preview {
    width: 72px;
    height: 72px;
    border-radius: 14px;
    object-fit: cover;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: #FBF4E4;
  }

  .fm-foot {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 8px;
    padding-top: 18px;
    border-top: 1px solid rgba(19, 98, 34, .12);
  }
  .fm-btn-half {
    width: 100%;
    height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    font-size: 14px;
    font-weight: 800;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
    transition: all .18s ease;
    box-sizing: border-box;
  }
  .fm-btn-cancel {
    background: #FFFFFF;
    color: #1E3322;
    border: 1.5px solid rgba(19, 98, 34, .24);
  }
  .fm-btn-cancel:hover {
    background: #FBF4E4;
    border-color: #136222;
  }
  .fm-btn-save {
    background: #136222;
    color: #FFFFFF;
    border: 1.5px solid #136222;
    box-shadow: 0 8px 18px -8px rgba(19, 98, 34, .55);
  }
  .fm-btn-save:hover:not(:disabled) {
    background: #0D4618;
    border-color: #0D4618;
  }
  .fm-btn-save:disabled {
    background: #B8C7BC;
    border-color: #B8C7BC;
    color: #F4F7F5;
    box-shadow: none;
    cursor: not-allowed;
    pointer-events: none;
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
    $pairedGroups = [
        ['estimasi_waktu_masak', 'kalori'],
        ['mulai_pada', 'berakhir_pada'],
        ['tanggal_mulai', 'tanggal_selesai'],
    ];
    $renderedFields = [];

    $cleanFieldLabel = static function (string $label): string {
        $patterns = [
            '/\s*-\s*referensi,\s*bukan saran medis/i',
            '/\s*\(satu langkah per baris,\s*berurutan\)/i',
            '/\s*\(satu bahan per baris,\s*mis\.\s*"[^"]*"\)/i',
            '/\s*\(mis\.\s*Quinoa\)/i',
            '/\s*\(mis\.\s*Diskon Hari Ini 15%\)/i',
            '/\s*\(untuk persen,\s*opsional\)/i',
            '/\s*\(sama dengan mulai\s*=\s*promo 1 hari\)/i',
        ];
        $cleaned = preg_replace($patterns, '', $label);
        return trim(preg_replace('/\s{2,}/', ' ', (string) $cleaned));
    };
@endphp

<div class="fp">
    <div class="fm-form-wrap">
        <a href="{{ route($route . '.index') }}" class="fm-crumb">
            <x-fp-i name="back" :size="16" /> Kembali ke {{ strtolower($title) }}
        </a>

        <form id="fmCrudForm" class="fm-card fp-rise" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route($route . '.update', $item->id) : route($route . '.store') }}" aria-labelledby="formHeading">
            @csrf
            @if($item->exists) @method('PUT') @endif

            <div class="fm-head">
                <h1 id="formHeading">{{ $item->exists ? 'Ubah' : 'Tambah' }} {{ $title }}</h1>
            </div>

            <div class="fm-body">
                @if($errors->any())
                    <div class="fp-note red">Periksa kembali isian yang ditandai merah.</div>
                @endif

                @foreach($fields as $name => $f)
                    @if(in_array($name, $renderedFields, true))
                        @continue
                    @endif

                    @php
                        $matchedPair = null;
                        foreach ($pairedGroups as $grp) {
                            if (in_array($name, $grp, true) && isset($fields[$grp[0]], $fields[$grp[1]])) {
                                $matchedPair = $grp;
                                break;
                            }
                        }
                    @endphp

                    @if($matchedPair)
                        <div class="fm-two">
                            @foreach($matchedPair as $pName)
                                @php
                                    $renderedFields[] = $pName;
                                    $pf = $fields[$pName];
                                    $pLabel = $cleanFieldLabel((string) $pf['label']);
                                    $pval = $values[$pName] ?? '';
                                    $isUnitPair = in_array($pName, ['kalori', 'estimasi_waktu_masak'], true);
                                @endphp
                                <div class="fm-field">
                                    <label class="fm-label" for="f-{{ $pName }}">{{ $pLabel }}</label>
                                    @if($isUnitPair)
                                        <div class="fm-affix">
                                            <input id="f-{{ $pName }}" name="{{ $pName }}" type="number" value="{{ $pval }}" min="0" class="fm-input has-right num @error($pName) err @enderror">
                                            <span class="fm-affix-tag right">{{ $pName === 'kalori' ? 'kkal' : 'menit' }}</span>
                                        </div>
                                    @else
                                        <input id="f-{{ $pName }}" name="{{ $pName }}" type="{{ $pf['type'] }}" value="{{ $pval }}" class="fm-input @error($pName) err @enderror">
                                        @if(in_array($pName, ['tanggal_selesai', 'berakhir_pada'], true))
                                            <p id="dateRangeErr-{{ $pName }}" class="fm-date-err" hidden>Tanggal selesai tidak boleh sebelum tanggal mulai.</p>
                                        @endif
                                    @endif
                                    @error($pName)<p class="fp-err">{{ $message }}</p>@enderror
                                </div>
                            @endforeach
                        </div>
                        @continue
                    @endif

                    @php
                        $renderedFields[] = $name;
                        $val = $values[$name] ?? '';
                        $fieldLabel = $cleanFieldLabel((string) $f['label']);
                    @endphp

                    <div class="fm-field">
                        @if($f['type'] === 'checkbox')
                            <label class="fm-switch-card" for="f-{{ $name }}">
                                <span class="fm-switch-text">{{ $fieldLabel }}</span>
                                <span class="fm-switch-ui">
                                    <input id="f-{{ $name }}" type="checkbox" name="{{ $name }}" value="1" @checked($val)>
                                    <span class="fm-switch-track"></span>
                                </span>
                            </label>

                        @elseif($f['type'] === 'textarea')
                            <label class="fm-label" for="f-{{ $name }}">{{ $fieldLabel }}</label>
                            <textarea id="f-{{ $name }}" name="{{ $name }}" class="fm-input @error($name) err @enderror">{{ $val }}</textarea>

                        @elseif($f['type'] === 'select')
                            <label class="fm-label" for="f-{{ $name }}">{{ $fieldLabel }}</label>
                            <select id="f-{{ $name }}" name="{{ $name }}" class="fm-input @error($name) err @enderror">
                                <option value="">Pilih {{ $fieldLabel }}</option>
                                @foreach($f['options'] as $k => $label)
                                    <option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $label }}</option>
                                @endforeach
                            </select>

                        @elseif($f['type'] === 'multiselect')
                            <label class="fm-label">{{ $fieldLabel }}</label>
                            <div class="fm-check-grid">
                                @foreach($f['options'] as $k => $label)
                                    <label class="fm-check-item">
                                        <input type="checkbox" name="{{ $name }}[]" value="{{ $k }}" @checked(in_array($k, (array) $val))>
                                        <span class="fm-check-box" aria-hidden="true">
                                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                        </span>
                                        <span class="fm-check-label">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>

                        @elseif(in_array($f['type'], ['image', 'file'], true))
                            @php $existingUrl = ($item->exists && $item->{$name}) ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->{$name}) : null; @endphp
                            <label class="fm-label" for="f-{{ $name }}">{{ $fieldLabel }}</label>
                            <div class="fm-upload-row">
                                <img id="previewImage-{{ $name }}" class="fm-preview" src="{{ $existingUrl ?? '' }}" alt="Pratinjau foto" style="{{ $existingUrl ? '' : 'display:none' }}">
                                <div style="flex:1;min-width:200px">
                                    <input id="f-{{ $name }}" name="{{ $name }}" type="file" @if($f['type'] === 'image') accept="image/*" @endif class="fm-input" onchange="previewUpload(this, '{{ $name }}')">
                                </div>
                            </div>

                        @else
                            @php
                                $lowerName = strtolower($name);
                                $uang = str_contains($lowerName, 'harga')
                                    || str_contains($lowerName, 'nominal')
                                    || str_contains($lowerName, 'min_subtotal')
                                    || str_contains($lowerName, 'minimal')
                                    || str_contains($lowerName, 'maksimal');
                                $rawNum = is_numeric($val) ? (string) (int) round((float) $val) : '0';
                                if ($val === '' || $val === null) {
                                    $rawNum = '0';
                                }
                                $formattedNum = number_format((int) $rawNum, 0, ',', '.');
                            @endphp
                            <label class="fm-label" for="f-{{ $name }}">{{ $fieldLabel }}</label>
                            @if($uang)
                                <div class="fm-affix">
                                    <span class="fm-affix-tag left">Rp</span>
                                    <input type="hidden" name="{{ $name }}" id="raw-{{ $name }}" value="{{ $rawNum }}">
                                    <input
                                        id="f-{{ $name }}"
                                        type="text"
                                        inputmode="numeric"
                                        data-rupiah-target="raw-{{ $name }}"
                                        value="{{ $formattedNum }}"
                                        class="fm-input has-left num @error($name) err @enderror"
                                        autocomplete="off"
                                    >
                                </div>
                            @else
                                <input id="f-{{ $name }}" type="{{ $f['type'] }}" name="{{ $name }}" value="{{ $f['type'] === 'password' ? '' : $val }}" class="fm-input @error($name) err @enderror" @if($f['type'] === 'number') step="any" inputmode="decimal" @endif @if($f['type'] === 'password') autocomplete="new-password" @endif>
                                @if(in_array($name, ['tanggal_selesai', 'berakhir_pada'], true))
                                    <p id="dateRangeErr-{{ $name }}" class="fm-date-err" hidden>Tanggal selesai tidak boleh sebelum tanggal mulai.</p>
                                @endif
                            @endif
                        @endif
                        @error($name)<p class="fp-err">{{ $message }}</p>@enderror
                    </div>
                @endforeach

                <div class="fm-foot">
                    <a href="{{ route($route . '.index') }}" class="fm-btn-half fm-btn-cancel">Batal</a>
                    <button type="submit" id="fmSubmitBtn" class="fm-btn-half fm-btn-save" disabled>Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function formatRibuanTitik(digits) {
    var clean = (digits || '').toString().replace(/\D+/g, '');
    if (!clean) return '0';
    clean = clean.replace(/^0+(?=\d)/, '');
    return clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function previewUpload(input, name) {
    var f = input.files && input.files[0];
    if (!f) return;
    var img = document.getElementById('previewImage-' + name);
    if (img && f.type.indexOf('image/') === 0) {
        var r = new FileReader();
        r.onload = function (e) {
            img.src = e.target.result;
            img.style.display = 'block';
        };
        r.readAsDataURL(f);
    }
}

(function () {
    var form = document.getElementById('fmCrudForm');
    var submitBtn = document.getElementById('fmSubmitBtn');
    if (!form || !submitBtn) return;

    var datePairs = [
        ['tanggal_mulai', 'tanggal_selesai'],
        ['mulai_pada', 'berakhir_pada']
    ];

    function validateDateRanges() {
        var isValid = true;
        datePairs.forEach(function (pair) {
            var startEl = document.getElementById('f-' + pair[0]);
            var endEl = document.getElementById('f-' + pair[1]);
            var errEl = document.getElementById('dateRangeErr-' + pair[1]);
            if (!startEl || !endEl) return;

            var startVal = (startEl.value || '').trim();
            var endVal = (endEl.value || '').trim();

            if (startVal) {
                endEl.setAttribute('min', startVal);
            } else {
                endEl.removeAttribute('min');
            }

            var invalid = !!(startVal && endVal && endVal < startVal);
            if (invalid) {
                isValid = false;
                endEl.classList.add('err');
                if (errEl) errEl.hidden = false;
            } else {
                endEl.classList.remove('err');
                if (errEl) errEl.hidden = true;
            }
        });
        return isValid;
    }

    document.querySelectorAll('[data-rupiah-target]').forEach(function (displayInput) {
        var targetId = displayInput.getAttribute('data-rupiah-target');
        var rawInput = document.getElementById(targetId);
        if (!rawInput) return;

        function syncRupiah() {
            var digits = (displayInput.value || '').replace(/\D+/g, '');
            var normalized = digits ? digits.replace(/^0+(?=\d)/, '') : '0';
            rawInput.value = normalized;
            displayInput.value = formatRibuanTitik(normalized);
        }

        syncRupiah();
        displayInput.addEventListener('input', function () {
            syncRupiah();
            updateFormState();
        });
    });

    function getSnapshot() {
        var data = [];
        var els = form.querySelectorAll('input, select, textarea');
        els.forEach(function (el) {
            if (!el.name || el.name === '_token' || el.name === '_method') return;
            if (el.hasAttribute('data-rupiah-target')) return;
            if (el.type === 'file') {
                data.push(el.name + ':' + (el.files && el.files.length ? el.files[0].name + ':' + el.files[0].size : ''));
            } else if (el.type === 'checkbox') {
                data.push(el.name + '[' + (el.value || '') + ']:' + (el.checked ? '1' : '0'));
            } else {
                data.push(el.name + ':' + el.value);
            }
        });
        return data.join('|');
    }

    var initialSnapshot = getSnapshot();

    function updateFormState() {
        var datesOk = validateDateRanges();
        var changed = getSnapshot() !== initialSnapshot;
        submitBtn.disabled = !(changed && datesOk);
    }

    form.addEventListener('input', updateFormState);
    form.addEventListener('change', updateFormState);
    form.addEventListener('submit', function (e) {
        if (submitBtn.disabled || !validateDateRanges()) {
            e.preventDefault();
        }
    });

    updateFormState();
})();
</script>
@endpush
