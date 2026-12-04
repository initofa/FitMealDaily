@if(session('success') || session('error') || session('warning') || session('status') || $errors->any())
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.FitMealSwal || !window.Swal) return;

    @if(session('error'))
        window.FitMealSwal.alert({
            title: 'Terjadi Kendala',
            text: @json(session('error')),
            icon: 'error'
        });
    @elseif($errors->any())
        var errs = @json($errors->all());
        var listHtml = '<ul class="fm-swal-list">' + errs.map(function (m) {
            return '<li>' + window.FitMealSwal.esc(m) + '</li>';
        }).join('') + '</ul>';
        window.FitMealSwal.alert({
            title: 'Periksa Kembali Isian Anda',
            html: listHtml,
            icon: 'error'
        });
    @elseif(session('success'))
        window.FitMealSwal.toast(@json(session('success')), 'success');
    @elseif(session('warning'))
        window.FitMealSwal.toast(@json(session('warning')), 'warning');
    @elseif(session('status'))
        window.FitMealSwal.toast(@json(session('status')), 'info');
    @endif
});
</script>
@endpush
@endif