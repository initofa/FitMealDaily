@extends('layouts.fitmeal')
@section('title', 'Dashboard')
@use('App\Support\Fmt')

@push('head')
<style>
  .ad-wrap, .ad-wrap *, .ad-wrap *::before, .ad-wrap *::after {
    box-sizing: border-box;
  }

  .fp.ad-wrap {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --sage: #5EA361;
    --gold: #F7BD53;
    --bg-page: #ECF6EE;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .14);
    display: block !important;
    width: 100% !important;
    max-width: 1120px !important;
    min-width: 0 !important;
    margin: 0 auto !important;
    padding: 20px 20px 64px !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
    background: var(--bg-page);
  }

  @keyframes adRise {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .ad-rise {
    animation: adRise .32s cubic-bezier(.22, .61, .36, 1) both;
    animation-delay: calc(var(--i, 0) * 40ms);
  }

  @media (prefers-reduced-motion: reduce) {
    .ad-rise, .ad-card, .ad-stat, .ad-btn {
      animation: none !important;
      transition: none !important;
    }
  }

  /* Sembunyikan ikon detail mata otomatis jika disuntikkan partials.fp */
  .ad-wrap [data-fp-detail],
  .ad-wrap .fp-iconbtn.is-detail,
  .ad-wrap .fp-detail-btn {
    display: none !important;
  }

  /* Judul Halaman */
  .ad-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    width: 100%;
    margin-bottom: 16px;
  }

  .ad-title {
    margin: 0;
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 800;
    color: var(--g);
    letter-spacing: -.02em;
    line-height: 1.2;
  }

  .ad-head-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .ad-date-label {
    font-size: 13px;
    font-weight: 700;
    color: var(--muted);
  }

  .ad-stack {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 16px;
    width: 100%;
  }

  /* Tombol */
  .ad-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 36px;
    padding: 0 14px;
    border-radius: 11px;
    font-size: 12.5px;
    font-weight: 800;
    border: 0;
    cursor: pointer;
    text-decoration: none;
    font-family: inherit;
    transition: all .16s ease;
    white-space: nowrap;
  }

  .ad-btn.g {
    background: var(--g);
    color: #FFFFFF;
  }

  .ad-btn.g:hover {
    background: var(--g-deep);
  }

  .ad-btn.line {
    background: #FFFFFF;
    color: var(--g);
    border: 1.5px solid rgba(19, 98, 34, .22);
  }

  .ad-btn.line:hover {
    background: #F4FAF5;
    border-color: var(--g);
  }

  .ad-btn.wa {
    background: #16A34A;
    color: #FFFFFF;
  }

  .ad-btn.wa:hover {
    background: #15803D;
  }

  .ad-btn.sm {
    min-height: 34px;
    padding: 0 12px;
    font-size: 12px;
  }

  /* Banner Siap Diantar Hijau Tua */
  .ad-alert-ready {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    width: 100%;
    padding: 18px 20px;
    border-radius: 20px;
    background: linear-gradient(135deg, #136222 0%, #0A4316 100%);
    color: #FFFFFF;
    box-shadow: 0 8px 20px rgba(19, 98, 34, .12);
  }

  .ad-alert-ready-ic {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    background: rgba(255, 255, 255, .12);
    color: var(--gold);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .ad-alert-ready-title {
    display: block;
    font-size: 15.5px;
    font-weight: 800;
    color: #FFFFFF;
    margin-bottom: 10px;
  }

  .ad-ready-list {
    display: grid;
    gap: 8px;
  }

  .ad-ready-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding: 10px 14px;
    border-radius: 12px;
    background: rgba(255, 255, 255, .09);
    border: 1px solid rgba(255, 255, 255, .14);
    font-size: 13px;
  }

  .ad-ready-item form {
    margin: 0;
  }

  .ad-confirm-card {
    width: 100%;
    background: #FFFFFF;
    border: 1.5px solid rgba(247, 189, 83, .75);
    border-radius: 20px;
    padding: 16px 20px;
    box-shadow: 0 6px 16px rgba(19, 98, 34, .05);
  }

  .ad-confirm-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }

  .ad-confirm-title {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
    color: var(--g);
  }

  .ad-confirm-sub {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--muted);
    font-weight: 600;
  }

  .ad-confirm-acts {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  .ad-confirm-acts form {
    margin: 0;
  }

  /* Grid Statistik */
  .ad-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    width: 100%;
  }

  @media (max-width: 960px) {
    .ad-stats {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 520px) {
    .ad-stats {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  .ad-stat {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 14px 16px;
    border-radius: 18px;
    background: #FFFFFF;
    border: 1px solid var(--line);
    box-shadow: 0 4px 14px rgba(19, 98, 34, .04);
  }

  .ad-stat.gold {
    background: #FFFDF5;
    border-color: rgba(247, 189, 83, .7);
  }

  .ad-stat.red {
    background: #FEF2F2;
    border-color: #FECACA;
  }

  .ad-stat-ic {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: #E8F4EA;
    color: var(--g);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .ad-stat.gold .ad-stat-ic {
    background: rgba(247, 189, 83, .25);
    color: #8A5A07;
  }

  .ad-stat.red .ad-stat-ic {
    background: #FEE2E2;
    color: #991B1B;
  }

  .ad-stat-l {
    font-size: 12px;
    font-weight: 700;
    color: var(--muted);
  }

  .ad-stat-v {
    font-size: 19px;
    font-weight: 800;
    color: var(--g-deep);
    line-height: 1.25;
    font-variant-numeric: tabular-nums;
  }

  .ad-stat.red .ad-stat-v {
    color: #991B1B;
  }

  /* Kartu Umum */
  .ad-card {
    width: 100%;
    background: #FFFFFF;
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 18px 20px;
    box-shadow: 0 6px 16px rgba(19, 98, 34, .05);
  }

  .ad-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 14px;
  }

  .ad-card-title {
    margin: 0;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--g);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .ad-link {
    font-size: 12.5px;
    font-weight: 800;
    color: var(--g);
    text-decoration: none;
  }

  .ad-link:hover {
    text-decoration: underline;
  }

  /* Tabel Pesanan Terbaru */
  .ad-tablewrap {
    width: 100%;
    overflow-x: auto;
    border-radius: 16px;
    background: #FFFFFF;
    border: 1px solid var(--line);
  }

  .ad-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
  }

  .ad-table thead th {
    background: var(--g);
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 800;
    padding: 13px 14px;
    text-align: center;
    white-space: nowrap;
  }

  .ad-table thead th:first-child {
    border-top-left-radius: 15px;
  }

  .ad-table thead th:last-child {
    border-top-right-radius: 15px;
  }

  .ad-table tbody td {
    padding: 13px 14px;
    text-align: center;
    vertical-align: middle;
    border-bottom: 1px solid rgba(19, 98, 34, .09);
  }

  .ad-table tbody tr:last-child td {
    border-bottom: 0;
  }

  .ad-table tbody tr {
    cursor: pointer;
    transition: background-color .15s ease;
  }

  .ad-table tbody tr:hover td {
    background: #F4FAF5;
  }

  .ad-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 13.5px;
    font-weight: 800;
    color: var(--g-deep);
    text-decoration: none;
  }

  .ad-code:hover {
    text-decoration: underline;
  }

  .ad-cust {
    font-weight: 600;
    color: var(--ink);
  }

  .ad-price {
    font-weight: 800;
    color: var(--g);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }

  .ad-empty {
    text-align: center;
    padding: 28px 18px;
    border-radius: 16px;
    background: #FFFFFF;
    border: 1px dashed var(--line);
    color: var(--muted);
    font-size: 13px;
    font-weight: 600;
  }

  @media (max-width: 768px) {
    .ad-tablewrap {
      background: transparent;
      border: 0;
      border-radius: 0;
      overflow: visible;
    }
    .ad-table,
    .ad-table thead,
    .ad-table tbody,
    .ad-table th,
    .ad-table td,
    .ad-table tr {
      display: block;
      width: 100%;
    }
    .ad-table thead {
      display: none;
    }
    .ad-table tbody tr {
      background: #FFFFFF;
      border: 1px solid var(--line);
      border-radius: 16px;
      padding: 12px 14px;
      margin-bottom: 10px;
      box-shadow: 0 4px 12px rgba(19, 98, 34, .05);
    }
    .ad-table tbody td {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      text-align: left;
      padding: 6px 0;
      border-bottom: 1px dashed var(--line);
    }
    .ad-table tbody td:last-child {
      border-bottom: 0;
    }
    .ad-table tbody td::before {
      content: attr(data-label);
      font-size: 11.5px;
      font-weight: 800;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: .03em;
      flex-shrink: 0;
    }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

<div class="fp ad-wrap" id="adminDashboardApp">
    <div class="ad-head ad-rise" style="--i:0">
        <h1 class="ad-title">Dashboard</h1>
        <div class="ad-head-right">
            <span class="ad-date-label">{{ now()->translatedFormat('l, d F Y') }}</span>
            <a href="{{ route('admin.produksi') }}" class="ad-btn line sm">
                <x-fp-i name="chef" :size="16" /> Lembar kerja dapur
            </a>
        </div>
    </div>

    <div class="ad-stack">
        @if($siapDiantar->isNotEmpty())
            <section class="ad-alert-ready ad-rise" style="--i:1" role="alert">
                <span class="ad-alert-ready-ic"><x-fp-i name="truck" :size="22" /></span>
                <div style="flex:1;min-width:0">
                    <b class="ad-alert-ready-title">{{ $siapDiantar->count() }} pesanan Siap Diantar dari Dapur</b>
                    <div class="ad-ready-list">
                        @foreach($siapDiantar->take(6) as $j)
                            <div class="ad-ready-item">
                                <div>
                                    <b class="ad-code" style="color:#FFFFFF">{{ $j->pesanan->kode_pesanan }}</b>
                                    <span style="color:rgba(255,255,255,.9)">· {{ $j->pesanan->user->name }} · hari ke-{{ $j->hari_ke }}</span>
                                </div>
                                <form
                                    method="POST"
                                    action="{{ route('admin.jadwal.kabari', $j) }}"
                                    target="_blank"
                                    data-swal-confirm="Kabari {{ $j->pesanan->user->name }} lewat WhatsApp?"
                                    data-swal-text="Status berubah menjadi Sedang Diantar dan WhatsApp terbuka."
                                    data-swal-ok="Ya, buka WhatsApp"
                                >
                                    @csrf
                                    <button type="submit" class="ad-btn wa sm">
                                        <x-fp-i name="whatsapp" :size="15" /> Kabari
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($perluKonfirmasi->isNotEmpty())
            <section class="ad-confirm-card ad-rise" style="--i:2" role="alert">
                <div class="ad-confirm-top">
                    <div>
                        <h2 class="ad-confirm-title">{{ $perluKonfirmasi->count() }} pesanan baru perlu dikonfirmasi</h2>
                        <p class="ad-confirm-sub">Konfirmasi agar masuk antrean Dapur tepat waktu.</p>
                    </div>
                    <div class="ad-confirm-acts">
                        @foreach($perluKonfirmasi->take(3) as $p)
                            <form
                                method="POST"
                                action="{{ route('admin.pesanan.konfirmasi', $p) }}"
                                data-swal-confirm="Konfirmasi {{ $p->kode_pesanan }}?"
                                data-swal-text="Pesanan akan diteruskan ke antrean produksi dapur."
                                data-swal-ok="Ya, konfirmasi"
                            >
                                @csrf
                                <button type="submit" class="ad-btn g sm">
                                    <x-fp-i name="check" :size="15" /> {{ $p->kode_pesanan }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="ad-stats" aria-label="Statistik utama">
            <div class="ad-stat gold ad-rise" style="--i:1">
                <span class="ad-stat-ic"><x-fp-i name="bell" :size="20" /></span>
                <div>
                    <div class="ad-stat-l">Perlu konfirmasi</div>
                    <div class="ad-stat-v">{{ $perluKonfirmasi->count() }}</div>
                </div>
            </div>
            <div class="ad-stat gold ad-rise" style="--i:2">
                <span class="ad-stat-ic"><x-fp-i name="truck" :size="20" /></span>
                <div>
                    <div class="ad-stat-l">Siap diantar</div>
                    <div class="ad-stat-v">{{ $siapDiantar->count() }}</div>
                </div>
            </div>
            <div class="ad-stat ad-rise" style="--i:3">
                <span class="ad-stat-ic"><x-fp-i name="flame" :size="20" /></span>
                <div>
                    <div class="ad-stat-l">Dimasak hari ini</div>
                    <div class="ad-stat-v">{{ $totalHariIni - $masakHariIni }}/{{ $totalHariIni }}</div>
                </div>
            </div>
            <div class="ad-stat ad-rise" style="--i:4">
                <span class="ad-stat-ic"><x-fp-i name="package" :size="20" /></span>
                <div>
                    <div class="ad-stat-l">Pesanan berjalan</div>
                    <div class="ad-stat-v">{{ $pesananAktif }}</div>
                </div>
            </div>
            <div class="ad-stat ad-rise" style="--i:5">
                <span class="ad-stat-ic"><x-fp-i name="users" :size="20" /></span>
                <div>
                    <div class="ad-stat-l">Pelanggan</div>
                    <div class="ad-stat-v">{{ $pelanggan }}</div>
                </div>
            </div>
            <div class="ad-stat ad-rise" style="--i:6">
                <span class="ad-stat-ic"><x-fp-i name="wallet" :size="20" /></span>
                <div>
                    <div class="ad-stat-l">Dibayar hari ini</div>
                    <div class="ad-stat-v">{{ Fmt::rp($bayarHariIni) }}</div>
                </div>
            </div>
            <div class="ad-stat ad-rise" style="--i:7">
                <span class="ad-stat-ic"><x-fp-i name="chart" :size="20" /></span>
                <div>
                    <div class="ad-stat-l">Pemasukan bulan ini</div>
                    <div class="ad-stat-v">{{ Fmt::rp($masukBulan) }}</div>
                </div>
            </div>
            <div class="ad-stat {{ $kasBulan < 0 ? 'red' : '' }} ad-rise" style="--i:8">
                <span class="ad-stat-ic"><x-fp-i name="receipt" :size="20" /></span>
                <div>
                    <div class="ad-stat-l">Arus kas bersih</div>
                    <div class="ad-stat-v">{{ Fmt::rp($kasBulan) }}</div>
                </div>
            </div>
        </section>

        <section class="ad-card ad-rise" style="--i:4" aria-label="Pesanan terbaru">
            <div class="ad-card-head">
                <h2 class="ad-card-title"><x-fp-i name="inbox" :size="20" /> Pesanan terbaru</h2>
                <a href="{{ route('admin.pesanan.index') }}" class="ad-link">Lihat semua</a>
            </div>

            @if($terbaru->isNotEmpty())
                <div class="ad-tablewrap">
                    <table class="ad-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($terbaru as $p)
                                <tr data-no-detail data-href="{{ route('admin.pesanan.show', $p) }}">
                                    <td data-label="Kode">
                                        <a href="{{ route('admin.pesanan.show', $p) }}" class="ad-code">{{ $p->kode_pesanan }}</a>
                                    </td>
                                    <td data-label="Pelanggan"><span class="ad-cust">{{ $p->user->name }}</span></td>
                                    <td data-label="Status">
                                        @include('partials.fp-badge', ['s' => $p->status_pesanan, 'label' => $p->status_label])
                                    </td>
                                    <td data-label="Pembayaran">
                                        @if($p->sudahLunas())
                                            <span class="fp-b done">Lunas</span>
                                        @else
                                            <span class="fp-b">Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td data-label="Total"><span class="ad-price">{{ Fmt::rp($p->total_harga) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="ad-empty">Belum ada pesanan terbaru.</div>
            @endif
        </section>

        <section class="ad-card ad-rise" style="--i:5">
            <div class="ad-card-head">
                <h2 class="ad-card-title"><x-fp-i name="chart" :size="20" /> Arus kas 6 bulan terakhir</h2>
            </div>
            @include('partials.fp-chart', ['id' => 'grafikDash', 'labels' => $labels, 'a' => $serieMasuk, 'b' => $serieKeluar, 'namaA' => 'Pemasukan', 'namaB' => 'Pengeluaran', 'tinggi' => 260])
        </section>
    </div>
</div>

@if(session('success') || session('error') || session('warning'))
@php
  $adFlashJson = json_encode([
      'success' => session('success'),
      'error' => session('error'),
      'warning' => session('warning'),
  ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp
<script type="application/json" id="adFlashData">{!! $adFlashJson !!}</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.getElementById('adminDashboardApp');
  if (!wrap) return;

  function ensureSwal(callback) {
    if (typeof window.Swal !== 'undefined') {
      callback(window.Swal);
      return;
    }
    const existing = document.getElementById('swal2CdnScript');
    if (existing) {
      existing.addEventListener('load', () => {
        if (typeof window.Swal !== 'undefined') callback(window.Swal);
      }, { once: true });
      return;
    }
    const script = document.createElement('script');
    script.id = 'swal2CdnScript';
    script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
    script.async = true;
    script.onload = () => {
      if (typeof window.Swal !== 'undefined') callback(window.Swal);
    };
    document.head.appendChild(script);
  }

  const flashEl = document.getElementById('adFlashData');
  if (flashEl) {
    let flash = {};
    try { flash = JSON.parse(flashEl.textContent || '{}'); } catch (e) {}
    const msg = flash.error || flash.warning || flash.success;
    const icon = flash.error ? 'error' : (flash.warning ? 'warning' : 'success');
    if (msg) {
      ensureSwal((Swal) => {
        Swal.fire({
          icon,
          title: flash.error ? 'Gagal' : (flash.warning ? 'Perhatian' : 'Berhasil'),
          text: msg,
          confirmButtonColor: '#136222',
          background: '#FFFFFF',
          color: '#1E3322',
        });
      });
    }
  }

  wrap.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-swal-confirm]');
    if (!form || form.dataset.swalConfirmed === '1') return;

    e.preventDefault();
    e.stopImmediatePropagation();

    const title = form.dataset.swalConfirm || 'Lanjutkan aksi ini?';
    const text = form.dataset.swalText || '';
    const confirmText = form.dataset.swalOk || 'Ya, lanjutkan';

    ensureSwal((Swal) => {
      Swal.fire({
        title,
        text,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#136222',
        cancelButtonColor: '#6b7280',
        reverseButtons: true,
        background: '#FFFFFF',
        color: '#1E3322',
      }).then((result) => {
        if (result.isConfirmed) {
          form.dataset.swalConfirmed = '1';
          if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
          } else {
            form.submit();
          }
          setTimeout(() => {
            delete form.dataset.swalConfirmed;
          }, 800);
        }
      });
    });
  }, true);

  function cleanEyeButtons() {
    wrap.querySelectorAll('[data-fp-detail], .fp-iconbtn.is-detail, .fp-detail-btn').forEach((el) => el.remove());
  }
  cleanEyeButtons();
  const observer = new MutationObserver(cleanEyeButtons);
  observer.observe(wrap, { childList: true, subtree: true });

  wrap.querySelectorAll('tr[data-href]').forEach((tr) => {
    tr.addEventListener('click', (e) => {
      if (e.target.closest('a, button, form')) return;
      const href = tr.dataset.href;
      if (href) window.location.href = href;
    });
  });
});
</script>
@endsection
