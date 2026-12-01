{{-- ============================================================
     FLOATING PILL NAVBAR
     ============================================================ --}}
<header class="nav-float" id="navFloat">
  <div class="nav-pill">
    <a href="{{ route('home') }}" class="nav-brand">
      <img src="{{ asset('images/logo.png') }}" alt="{{ config('fitmeal.nama', 'FitMeal') }}" width="28" height="28">
      <span>{{ config('fitmeal.nama', 'FitMeal') }}</span>
    </a>

    <nav class="nav-links" aria-label="Navigasi utama">
      <a href="{{ route('home') }}#paket">Paket</a>
      <a href="{{ route('home') }}#cara-pesan">Cara Pesan</a>
      <a href="{{ route('home') }}#faq">FAQ</a>
      <a href="{{ route('home') }}#lokasi">Lokasi</a>
    </nav>

    <div class="nav-actions">
      @auth
        <a href="{{ url('/dashboard') }}" class="nav-cta">Dashboard</a>
      @else
        <a href="{{ route('login') }}" class="nav-ghost">Masuk</a>
        <a href="{{ route('register') }}" class="nav-cta">Mulai</a>
      @endauth
    </div>

    <button class="nav-burger" id="navBurger" aria-label="Buka menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>

  <div class="nav-mobile" id="navMobile" hidden>
    <a href="{{ route('home') }}#paket">Paket</a>
    <a href="{{ route('home') }}#cara-pesan">Cara Pesan</a>
    <a href="{{ route('home') }}#faq">FAQ</a>
    <a href="{{ route('home') }}#lokasi">Lokasi</a>
    @auth
      <a href="{{ url('/dashboard') }}" class="nav-cta">Dashboard</a>
    @else
      <a href="{{ route('login') }}">Masuk</a>
      <a href="{{ route('register') }}" class="nav-cta">Mulai</a>
    @endauth
  </div>
</header>
