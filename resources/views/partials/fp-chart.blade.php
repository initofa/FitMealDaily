{{--
  Grafik batang Chart.js (pemasukan hijau, pengeluaran emas).
  @include('partials.fp-chart', ['id' => 'grafik', 'labels' => [...], 'a' => [...], 'b' => [...], 'namaA' => 'Pemasukan', 'namaB' => 'Pengeluaran'])
--}}
@once
    @push('scripts')<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>@endpush
@endonce
<div style="position:relative;height:{{ $tinggi ?? 280 }}px"><canvas id="{{ $id }}" role="img" aria-label="Grafik {{ $namaA }} dan {{ $namaB }}"></canvas></div>
@push('scripts')
<script>
(function () {
    function gambar() {
        if (!window.Chart) return;
        Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
        Chart.defaults.color = '#526856';
        var rp = function (v) { return 'Rp' + Number(v).toLocaleString('id-ID'); };
        new Chart(document.getElementById(@json($id)), {
            type: 'bar',
            data: { labels: @json($labels), datasets: [
                { label: @json($namaA), data: @json($a), backgroundColor: '#136222', borderRadius: 6 },
                { label: @json($namaB), data: @json($b), backgroundColor: '#F7BD53', borderRadius: 6 }
            ]},
            options: {
                responsive: true, maintainAspectRatio: false,
                animation: { duration: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 700 },
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: 'rgba(19,98,34,.08)' }, ticks: { callback: rp } } },
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, boxHeight: 12, font: { weight: 600 } } },
                           tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': ' + rp(c.parsed.y); } } } }
            }
        });
    }
    if (document.readyState === 'complete') gambar(); else window.addEventListener('load', gambar);
})();
</script>
@endpush
