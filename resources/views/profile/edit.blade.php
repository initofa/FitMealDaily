@extends('layouts.fitmeal')
@section('title', 'Pengaturan Akun')

@push('head')
<style>
  .pf-wrap, .pf-wrap *, .pf-wrap *::before, .pf-wrap *::after { box-sizing: border-box; }

  .pf-wrap {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --sage: #5EA361;
    --gold: #F7BD53;
    --gold-deep: #8A5A07;
    --surface: #FFFFFF;
    --ink: #1E3322;
    --muted: #526856;
    --red: #B91C1C;
    --line: rgba(19, 98, 34, .13);
    --line-strong: rgba(19, 98, 34, .26);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    min-width: 0;
    width: 100%;
    max-width: 740px;
    margin: 0 auto;
    display: grid;
    gap: 18px;
    color: var(--ink);
    background: transparent !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    position: relative;
  }

  :has(> .pf-wrap) {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
  }

  .pf-wrap a:focus-visible,
  .pf-wrap button:focus-visible,
  .pf-wrap input:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }

  @keyframes pfRise {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: none; }
  }
  .pf-view {
    display: none;
    animation: pfRise .45s var(--ease) both;
  }
  .pf-view.is-active {
    display: grid;
    gap: 18px;
  }

  @media (prefers-reduced-motion: reduce) {
    .pf-wrap *, .pf-wrap *::before, .pf-wrap *::after {
      animation: none !important;
      transition: none !important;
    }
    .pf-view { animation: none; }
  }

  .pf-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 4px;
  }

  .pf-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 40px;
    padding: 0 16px;
    border-radius: 12px;
    background: var(--surface);
    border: 1.5px solid rgba(19, 98, 34, .2);
    color: var(--g);
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    font-family: inherit;
    cursor: pointer;
    transition: background-color .18s ease, border-color .18s ease, color .18s ease, transform .2s var(--spring);
  }
  .pf-back:hover {
    background: #F4FAF5;
    border-color: var(--g);
    transform: translateY(-2px);
  }
  .pf-back:active { transform: scale(.97); }
  .pf-back svg { transition: transform .3s var(--spring); }
  .pf-back:hover svg { transform: translateX(-3px); }

  .pf-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 36px;
    padding: 0 14px;
    border-radius: 999px;
    background: var(--surface);
    border: 1px solid var(--line);
    color: var(--muted);
    font-size: 12.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }
  .pf-chip-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--sage); }

  .pf-card {
    width: 100%;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 1px 2px rgba(19, 98, 34, .05), 0 14px 28px -20px rgba(19, 98, 34, .35);
    transition: border-color .2s ease, box-shadow .28s var(--ease);
  }
  .pf-card:hover { border-color: rgba(19, 98, 34, .24); }

  .pf-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 22px 26px;
    background: linear-gradient(135deg, var(--g-mid) 0%, var(--g-deep) 100%);
    color: #FFFFFF;
  }
  .pf-head h1, .pf-head h2 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #FFFFFF;
    letter-spacing: -.02em;
    line-height: 1.2;
  }
  .pf-head p {
    margin: 4px 0 0;
    font-size: 12.5px;
    color: rgba(255, 255, 255, .82);
    font-weight: 500;
    line-height: 1.5;
  }
  .pf-head-badge {
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(247, 189, 83, .18);
    border: 1px solid rgba(247, 189, 83, .45);
    color: #FDE6B0;
    font-size: 11.5px;
    font-weight: 800;
    white-space: nowrap;
    letter-spacing: .02em;
  }
  @media (max-width: 600px) { .pf-head { padding: 18px; } }

  .pf-body {
    padding: 24px 26px 26px;
    display: grid;
    gap: 16px;
  }
  @media (max-width: 600px) { .pf-body { padding: 18px 16px 20px; } }

  .pf-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
  }
  @media (max-width: 600px) { .pf-grid-2 { grid-template-columns: 1fr; } }

  .pf-field { display: flex; flex-direction: column; gap: 6px; }
  .pf-label {
    font-size: 12.5px;
    font-weight: 800;
    color: var(--g-ink);
    letter-spacing: -.005em;
  }
  .pf-input-wrap { position: relative; display: flex; align-items: center; }

  .pf-input {
    width: 100%;
    min-height: 44px;
    padding: 10px 14px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: #FCFDFC;
    color: var(--ink);
    font-size: 14px;
    font-weight: 600;
    font-family: inherit;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
  }
  .pf-input.has-toggle { padding-right: 46px; }
  .pf-input:focus {
    outline: none;
    background: #FFFFFF;
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }

  .pf-toggle {
    position: absolute;
    right: 10px;
    width: 32px;
    height: 32px;
    border: none;
    background: transparent;
    color: var(--muted);
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color .18s ease, color .18s ease;
  }
  .pf-toggle:hover { background: rgba(19, 98, 34, .08); color: var(--g); }
  .pf-err { margin: 0; font-size: 12px; font-weight: 700; color: var(--red); }

  /* ---------- Footer & Buttons Update ---------- */
  .pf-foot {
    padding-top: 6px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: nowrap;
    width: 100%;
  }

  .pf-foot .pf-btn {
    flex: 1 1 50%;
    width: 50%;
  }

  @media (max-width: 600px) {
    .pf-foot { flex-wrap: wrap; }
    .pf-foot .pf-btn { flex: 1 1 100%; width: 100%; }
  }

  .pf-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 46px;
    padding: 0 20px;
    border-radius: 12px;
    border: 1.5px solid var(--g);
    background: var(--g);
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 800;
    font-family: inherit;
    cursor: pointer;
    transition: background-color .18s ease, border-color .18s ease, transform .2s var(--spring), box-shadow .18s ease;
    box-shadow: 0 8px 18px -8px rgba(19, 98, 34, .55);
  }
  .pf-btn:hover:not(:disabled) {
    background: var(--g-deep);
    border-color: var(--g-deep);
    transform: translateY(-2px);
  }
  .pf-btn:active:not(:disabled) { transform: scale(.97); }
  .pf-btn:disabled {
    background: #B8C7BC;
    border-color: #B8C7BC;
    color: #F4F7F5;
    box-shadow: none;
    cursor: not-allowed;
    pointer-events: none;
  }

  .pf-btn-outline {
    background: #FFFFFF;
    color: var(--g);
    border-color: rgba(19, 98, 34, .2);
    box-shadow: none;
  }
  .pf-btn-outline:hover:not(:disabled) {
    background: #F4FAF5;
    border-color: var(--g);
    color: var(--g-deep);
  }
  .pf-btn-outline svg { transition: transform .3s var(--spring); }
  .pf-btn-outline:hover:not(:disabled) svg { transform: translateX(3px); }

  .pf-btn-full { width: 100%; flex: 1 1 100%; }

  .pf-google {
    padding: 16px 20px;
    border-radius: 20px;
    background: #FFFDF6;
    border: 1px solid rgba(247, 189, 83, .7);
    border-left: 5px solid var(--gold);
    color: var(--ink);
    font-size: 13px;
    font-weight: 600;
    line-height: 1.5;
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }
  .pf-google svg { color: var(--gold-deep); flex-shrink: 0; margin-top: 1px; }
  .pf-google b { color: var(--gold-deep); font-weight: 800; }

</style>
@endpush

@section('content')
<div class="pf-wrap" id="profileApp">

  {{-- ================= HALAMAN 1: PROFIL ================= --}}
  <div class="pf-view is-active" id="viewProfile">
    <div class="pf-top">
      <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isDapur() ? route('dapur.dashboard') : route('akun.edit')) }}" class="pf-back">
        <x-icon name="back" :size="16" /><span>Kembali</span>
      </a>
      <span class="pf-chip">
        <span class="pf-chip-dot"></span>
        Akun / Keamanan
      </span>
    </div>

    <section class="pf-card" aria-labelledby="dataAkunHeading">
      <div class="pf-head">
        <div>
          <h1 id="dataAkunHeading">Data akun</h1>
          <p>Ubah nama dan email yang dipakai untuk masuk.</p>
        </div>
        <span class="pf-head-badge">Akun</span>
      </div>

      <form id="fmProfileForm" method="POST" action="{{ route('profile.update') }}" class="pf-body">
        @csrf
        @method('PATCH')

        <div class="pf-field">
          <label class="pf-label" for="name">Nama</label>
          <input id="name" class="pf-input" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
          @error('name')<p class="pf-err">{{ $message }}</p>@enderror
        </div>

        <div class="pf-field">
          <label class="pf-label" for="email">Email</label>
          <input id="email" class="pf-input" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
          @error('email')<p class="pf-err">{{ $message }}</p>@enderror
        </div>

        <div class="pf-foot">
          <button type="submit" id="fmSaveProfileBtn" class="pf-btn" disabled>Simpan data akun</button>

          @unless($user->google_id)
            <button type="button" class="pf-btn pf-btn-outline" id="btnGoToPassword">
              Ubah password
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>
          @endunless
        </div>
      </form>
    </section>

    @if($user->google_id)
      <div class="pf-google">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <div><b>Akun ini masuk dengan Google</b>, jadi password dikelola oleh Google.</div>
      </div>
    @endif
  </div>

  {{-- ================= HALAMAN 2: PASSWORD ================= --}}
  @unless($user->google_id)
    <div class="pf-view" id="viewPassword">
      <div class="pf-top">
        <button type="button" class="pf-back" id="btnGoToProfile">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
          </svg>
          <span>Kembali</span>
        </button>
        <span class="pf-chip">
          <span class="pf-chip-dot"></span>
          Keamanan Akun
        </span>
      </div>

      <section class="pf-card" aria-labelledby="passHeading">
        <div class="pf-head">
          <div>
            <h2 id="passHeading">Ganti password</h2>
            <p>Gunakan password yang kuat dan belum dipakai di tempat lain.</p>
          </div>
          <span class="pf-head-badge">Keamanan</span>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="pf-body">
          @csrf
          @method('PUT')

          <div class="pf-field">
            <label class="pf-label" for="current_password">Password saat ini</label>
            <div class="pf-input-wrap">
              <input id="current_password" class="pf-input has-toggle" type="password" name="current_password" required autocomplete="current-password">
              <button type="button" class="pf-toggle" data-toggle-pass="current_password" aria-label="Tampilkan password saat ini">
                <x-icon name="eye" :size="17" />
              </button>
            </div>
            @error('current_password', 'updatePassword')<p class="pf-err">{{ $message }}</p>@enderror
          </div>

          <div class="pf-grid-2">
            <div class="pf-field">
              <label class="pf-label" for="password">Password baru</label>
              <div class="pf-input-wrap">
                <input id="password" class="pf-input has-toggle" type="password" name="password" required autocomplete="new-password">
                <button type="button" class="pf-toggle" data-toggle-pass="password" aria-label="Tampilkan password baru">
                  <x-icon name="eye" :size="17" />
                </button>
              </div>
              @error('password', 'updatePassword')<p class="pf-err">{{ $message }}</p>@enderror
            </div>

            <div class="pf-field">
              <label class="pf-label" for="password_confirmation">Ulangi password baru</label>
              <div class="pf-input-wrap">
                <input id="password_confirmation" class="pf-input has-toggle" type="password" name="password_confirmation" required autocomplete="new-password">
                <button type="button" class="pf-toggle" data-toggle-pass="password_confirmation" aria-label="Tampilkan ulangi password baru">
                  <x-icon name="eye" :size="17" />
                </button>
              </div>
            </div>
          </div>

          <div class="pf-foot pf-btn-full">
            <button type="submit" class="pf-btn pf-btn-full">Ganti password</button>
          </div>
        </form>
      </section>
    </div>
  @endunless
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  var wrap = document.getElementById('profileApp');
  if (!wrap) return;

  var viewProfile = document.getElementById('viewProfile');
  var viewPassword = document.getElementById('viewPassword');
  var btnGoToPassword = document.getElementById('btnGoToPassword');
  var btnGoToProfile = document.getElementById('btnGoToProfile');

  if (btnGoToPassword && viewPassword) {
    btnGoToPassword.addEventListener('click', function () {
      viewProfile.classList.remove('is-active');
      viewPassword.classList.add('is-active');
    });
  }

  if (btnGoToProfile && viewProfile) {
    btnGoToProfile.addEventListener('click', function () {
      viewPassword.classList.remove('is-active');
      viewProfile.classList.add('is-active');
    });
  }

  var profileForm = document.getElementById('fmProfileForm');
  var saveBtn = document.getElementById('fmSaveProfileBtn');
  if (profileForm && saveBtn) {
    var nameInput = document.getElementById('name');
    var emailInput = document.getElementById('email');
    var initialName = nameInput ? nameInput.value : '';
    var initialEmail = emailInput ? emailInput.value : '';

    var syncProfileBtn = function () {
      var changed = (nameInput && nameInput.value !== initialName) ||
                    (emailInput && emailInput.value !== initialEmail);
      saveBtn.disabled = !changed;
    };

    profileForm.addEventListener('input', syncProfileBtn);
    profileForm.addEventListener('change', syncProfileBtn);
    syncProfileBtn();
  }

  wrap.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-toggle-pass');
      var input = document.getElementById(targetId);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
    });
  });
});
</script>
@endpush
