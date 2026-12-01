{{-- Memuat gaya + skrip halaman dalam. Di-include sekali di tiap halaman. --}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/fitmeal-pages.css') }}?v=3">
@endpush
@push('scripts')
    <script src="{{ asset('js/fitmeal-ui.js') }}?v=3" defer></script>
@endpush
