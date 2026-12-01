@extends('layouts.fitmeal')
@section('title', 'Email dan password')

@push('head')
<style>
  .fm-prof-wrap {
    max-width: 740px;
    margin: 0 auto;
    display: grid;
    gap: 18px;
  }
  .fm-prof-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .fm-prof-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1.5px solid rgba(19, 98, 34, .18);
    color: #1E3322;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all .18s ease;
  }
  .fm-prof-back:hover {
    background: #EDF6EE;
    border-color: #136222;
    color: #136222;
  }
  .fm-prof-chip {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 999px;
    background: #FBF4E4;
    border: 1px solid rgba(19, 98, 34, .16);
    color: #526856;
    font-size: 12px;
    font-weight: 700;
  }
  .fm-prof-card {
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, .14);
    border-radius: 22px;
    box-shadow: 0 14px 36px -18px rgba(7, 38, 13, .18);
    overflow: hidden;
  }
  .fm-prof-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 20px 24px;
    background: linear-gradient(135deg, #166F27 0%, #136222 100%);
    color: #FFFFFF;
  }
  .fm-prof-head h1,
  .fm-prof-head h2 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #FFFFFF;
    letter-spacing: -.01em;
  }
  .fm-prof-head p {
    margin: 4px 0 0;
    font-size: 12.5px;
    color: rgba(255, 255, 255, .86);
  }
  .fm-prof-badge {
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(247, 189, 83, .2);
    border: 1px solid rgba(247, 189, 83, .45);
    color: #FDE6B0;
    font-size: 11.5px;
    font-weight: 800;
    white-space: nowrap;
  }
  .fm-prof-body {
    padding: 22px 24px 24px;
    display: grid;
    gap: 16px;
  }
  @media (max-width: 600px) {
    .fm-prof-head { padding: 17px 18px; }
    .fm-prof-body { padding: 18px 16px 20px; }
  }
  .fm-prof-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
  }
  @media (max-width: 600px) {
    .fm-prof-grid-2 { grid-template-columns: 1fr; }
  }
  .fm-prof-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .fm-prof-label {
    font-size: 13px;
    font-weight: 700;
    color: #1E3322;
  }
  .fm-prof-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
  }
  .fm-prof-input {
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
    box-sizing: border-box;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
  }
  .fm-prof-input.has-toggle {
    padding-right: 44px;
  }
  .fm-prof-input:focus {
    outline: none;
    background: #FFFFFF;
    border-color: #136222;
    box-shadow: 0 0 0 3.5px rgba(19, 98, 34, .12);
  }
  .fm-prof-toggle {
    position: absolute;
    right: 10px;
    width: 30px;
    height: 30px;
    border: none;
    background: transparent;
    color: #526856;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }
  .fm-prof-toggle:hover {
    background: rgba(19, 98, 34, .08);
    color: #136222;
  }
  .fm-prof-err {
    margin: 0;
    font-size: 12px;
    font-weight: 700;
    color: #DC2626;
  }
  .fm-prof-foot {
    padding-top: 6px;
  }
  .fm-prof-btn {
    width: 100%;
    height: 46px;
    border-radius: 13px;
    border: 1.5px solid #136222;
    background: #136222;
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 800;
    font-family: inherit;
    cursor: pointer;
    transition: all .18s ease;
    box-shadow: 0 8px 18px -8px rgba(19, 98, 34, .55);
  }
  .fm-prof-btn:hover:not(:disabled) {
    background: #0D4618;
    border-color: #0D4618;
  }
  .fm-prof-btn:disabled {
    background: #B8C7BC;
    border-color: #B8C7BC;
    color: #F4F7F5;
    box-shadow: none;
    cursor: not-allowed;
    pointer-events: none;
  }
  .fm-prof-google {
    padding: 16px 20px;
    border-radius: 18px;
    background: #FBF4E4;
    border: 1.5px solid rgba(19, 98, 34, .16);
    color: #526856;
    font-size: 13px;
    font-weight: 600;
  }
</style>
@endpush

@section('content')
<div class="fm-prof-wrap">
    <div class="fm-prof-top">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isDapur() ? route('dapur.dashboard') : route('akun.edit')) }}" class="fm-prof-back">
            <x-icon name="back" :size="16" /><span>Kembali</span>
        </a>
        <span class="fm-prof-chip">Akun / Keamanan</span>
    </div>

    <section class="fm-prof-card" aria-labelledby="dataAkunHeading">
        <div class="fm-prof-head">
            <div>
                <h1 id="dataAkunHeading">Data akun</h1>
                <p>Ubah nama dan email yang dipakai untuk masuk.</p>
            </div>
            <span class="fm-prof-badge">Akun</span>
        </div>
        <form id="fmProfileForm" method="POST" action="{{ route('profile.update') }}" class="fm-prof-body">
            @csrf
            @method('PATCH')

            <div class="fm-prof-field">
                <label class="fm-prof-label" for="name">Nama</label>
                <input id="name" class="fm-prof-input" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                @error('name')<p class="fm-prof-err">{{ $message }}</p>@enderror
            </div>

            <div class="fm-prof-field">
                <label class="fm-prof-label" for="email">Email</label>
                <input id="email" class="fm-prof-input" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                @error('email')<p class="fm-prof-err">{{ $message }}</p>@enderror
            </div>

            <div class="fm-prof-foot">
                <button type="submit" id="fmSaveProfileBtn" class="fm-prof-btn" disabled>Simpan data akun</button>
            </div>
        </form>
    </section>

    @unless($user->google_id)
        <section class="fm-prof-card" aria-labelledby="passHeading">
            <div class="fm-prof-head">
                <div>
                    <h2 id="passHeading">Ganti password</h2>
                    <p>Gunakan password yang kuat dan belum dipakai di tempat lain.</p>
                </div>
                <span class="fm-prof-badge">Keamanan</span>
            </div>
            <form method="POST" action="{{ route('password.update') }}" class="fm-prof-body">
                @csrf
                @method('PUT')

                <div class="fm-prof-field">
                    <label class="fm-prof-label" for="current_password">Password saat ini</label>
                    <div class="fm-prof-input-wrap">
                        <input id="current_password" class="fm-prof-input has-toggle" type="password" name="current_password" required autocomplete="current-password">
                        <button type="button" class="fm-prof-toggle" data-toggle-pass="current_password" aria-label="Tampilkan password saat ini">
                            <x-icon name="eye" :size="17" />
                        </button>
                    </div>
                    @error('current_password', 'updatePassword')<p class="fm-prof-err">{{ $message }}</p>@enderror
                </div>

                <div class="fm-prof-grid-2">
                    <div class="fm-prof-field">
                        <label class="fm-prof-label" for="password">Password baru</label>
                        <div class="fm-prof-input-wrap">
                            <input id="password" class="fm-prof-input has-toggle" type="password" name="password" required autocomplete="new-password">
                            <button type="button" class="fm-prof-toggle" data-toggle-pass="password" aria-label="Tampilkan password baru">
                                <x-icon name="eye" :size="17" />
                            </button>
                        </div>
                        @error('password', 'updatePassword')<p class="fm-prof-err">{{ $message }}</p>@enderror
                    </div>

                    <div class="fm-prof-field">
                        <label class="fm-prof-label" for="password_confirmation">Ulangi password baru</label>
                        <div class="fm-prof-input-wrap">
                            <input id="password_confirmation" class="fm-prof-input has-toggle" type="password" name="password_confirmation" required autocomplete="new-password">
                            <button type="button" class="fm-prof-toggle" data-toggle-pass="password_confirmation" aria-label="Tampilkan ulangi password baru">
                                <x-icon name="eye" :size="17" />
                            </button>
                        </div>
                    </div>
                </div>

                <div class="fm-prof-foot">
                    <button type="submit" class="fm-prof-btn">Ganti password</button>
                </div>
            </form>
        </section>
    @else
        <div class="fm-prof-google">Akun ini masuk dengan Google, jadi password dikelola oleh Google.</div>
    @endunless
</div>
@endsection

@push('scripts')
<script>
(function () {
    var profileForm = document.getElementById('fmProfileForm');
    var saveBtn = document.getElementById('fmSaveProfileBtn');
    if (profileForm && saveBtn) {
        var nameInput = document.getElementById('name');
        var emailInput = document.getElementById('email');
        var initialName = nameInput ? nameInput.value : '';
        var initialEmail = emailInput ? emailInput.value : '';

        function syncProfileBtn() {
            var changed = (nameInput && nameInput.value !== initialName) || (emailInput && emailInput.value !== initialEmail);
            saveBtn.disabled = !changed;
        }

        profileForm.addEventListener('input', syncProfileBtn);
        profileForm.addEventListener('change', syncProfileBtn);
        syncProfileBtn();
    }

    document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-toggle-pass');
            var input = document.getElementById(targetId);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
})();
</script>
@endpush
