{{-- Skrip form CRUD: format rupiah, validasi rentang tanggal, tombol Simpan aktif saat ada perubahan, pratinjau gambar. --}}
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
