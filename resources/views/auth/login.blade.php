<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk - FitMeal Daily</title>
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    }

    :root {
      --fm-forest: #136222;
      --fm-forest-deep: #07260d;
      --fm-hill: #0e611e;
      --fm-sage: #5ea361;
      --fm-sage-bright: #69b16c;
      --fm-gold: #f7bd53;
      --fm-gold-hover: #e5a536;
      --fm-cream: #fbf4e4;
      --fm-surface: #fffdf8;
      --fm-ink: #1e3322;
    }

    body {
      background:
        radial-gradient(circle at 15% 18%, rgba(94, 163, 97, 0.16), transparent 42%),
        radial-gradient(circle at 86% 22%, rgba(247, 189, 83, 0.18), transparent 40%),
        var(--fm-cream);
      color: var(--fm-ink);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px 16px;
      position: relative;
      overflow-x: hidden;
    }

    /* Overlay Transisi Antar Halaman Login <-> Daftar */
    .route-transition-veil {
      position: fixed;
      inset: 0;
      z-index: 99;
      background: radial-gradient(circle at center, rgba(251, 244, 228, 0.94), rgba(19, 98, 34, 0.28) 100%);
      backdrop-filter: blur(10px);
      opacity: 0;
      pointer-events: none;
      transform: scale(1.06);
      transition: opacity 0.34s cubic-bezier(0.22, 1, 0.36, 1), transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
    }

    body.is-transitioning .route-transition-veil {
      opacity: 1;
      pointer-events: auto;
      transform: scale(1);
    }

    @keyframes authCardIn {
      0% {
        opacity: 0;
        transform: translateX(-28px) translateY(12px) scale(0.96);
      }
      100% {
        opacity: 1;
        transform: translateX(0) translateY(0) scale(1);
      }
    }

    @keyframes decorFloat {
      0%, 100% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-6px);
      }
    }

    body.is-transitioning .auth-card {
      opacity: 0;
      transform: translateX(28px) scale(0.96);
      transition: opacity 0.28s ease, transform 0.28s ease;
    }

    .top-left-decor {
      position: fixed;
      top: -10px;
      left: -10px;
      width: 260px;
      height: 240px;
      z-index: 1;
      pointer-events: none;
      animation: decorFloat 6s ease-in-out infinite;
    }

    .sparkles-decor {
      position: fixed;
      top: -10px;
      right: 2%;
      width: 410px;
      height: 340px;
      z-index: 1;
      pointer-events: none;
      animation: decorFloat 5.2s ease-in-out infinite 0.6s;
    }

    .food-left {
      position: fixed;
      bottom: 82px;
      left: -10px;
      width: 480px;
      z-index: 2;
      pointer-events: none;
    }

    .food-right {
      position: fixed;
      bottom: 82px;
      right: -10px;
      width: 500px;
      z-index: 2;
      pointer-events: none;
    }

    .green-hill {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 29vh;
      min-height: 190px;
      z-index: 3;
      pointer-events: none;
    }

    .auth-card {
      position: relative;
      z-index: 10;
      background: linear-gradient(165deg, #166f27 0%, var(--fm-forest) 58%, var(--fm-forest-deep) 100%);
      width: 90%;
      max-width: 470px;
      padding: 34px 48px 40px;
      border-radius: 20px;
      border: 1px solid rgba(247, 189, 83, 0.34);
      box-shadow: 0 24px 48px rgba(7, 38, 13, 0.45), 0 8px 18px rgba(0, 0, 0, 0.28);
      text-align: center;
      animation: authCardIn 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Logo FitMeal Daily */
    .auth-brand {
      display: inline-flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      text-decoration: none;
      margin-bottom: 12px;
      transition: transform 0.2s ease;
    }

    .auth-brand:hover {
      transform: translateY(-2px) scale(1.02);
    }

    .auth-logo-img {
      width: 68px;
      height: 68px;
      object-fit: contain;
      filter: drop-shadow(0 -3px 8px rgba(255, 255, 255, 0.7))
              drop-shadow(0 6px 12px rgba(0, 0, 0, 0.35));
    }

    .auth-brand-text {
      color: var(--fm-gold);
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 0.14em;
      text-transform: uppercase;
    }

    .auth-title {
      color: var(--fm-cream);
      font-size: 27px;
      font-weight: 800;
      margin-bottom: 20px;
      letter-spacing: -0.02em;
      line-height: 1.25;
    }

    .session-status {
      background-color: rgba(247, 189, 83, 0.16);
      color: var(--fm-cream);
      border: 1px solid rgba(247, 189, 83, 0.45);
      border-radius: 12px;
      padding: 10px 14px;
      font-size: 13px;
      margin-bottom: 16px;
      text-align: left;
    }

    .btn-google-wrap {
      margin-bottom: 14px;
    }

    .btn-google-wrap button,
    .btn-google-wrap a {
      width: 100% !important;
      height: 46px !important;
      background-color: var(--fm-cream) !important;
      color: var(--fm-forest) !important;
      border: 1px solid rgba(247, 189, 83, 0.5) !important;
      border-radius: 50px !important;
      font-size: 14.5px !important;
      font-weight: 700 !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 10px !important;
      cursor: pointer;
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(7, 38, 13, 0.22) !important;
      transition: transform 0.15s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-google-wrap button:hover,
    .btn-google-wrap a:hover {
      background-color: var(--fm-surface) !important;
      box-shadow: 0 6px 16px rgba(7, 38, 13, 0.3) !important;
    }

    .btn-google-wrap button:active,
    .btn-google-wrap a:active {
      transform: scale(0.98);
    }

    .or-divider {
      display: flex;
      align-items: center;
      gap: 12px;
      color: rgba(251, 244, 228, 0.82);
      font-size: 12.5px;
      margin-bottom: 16px;
    }

    .or-divider::before,
    .or-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: rgba(251, 244, 228, 0.24);
    }

    .auth-form {
      display: flex;
      flex-direction: column;
      gap: 15px;
      text-align: left;
    }

    .field-label {
      display: block;
      color: var(--fm-cream);
      font-size: 12.5px;
      font-weight: 600;
      margin-bottom: 6px;
      padding-left: 8px;
    }

    .input-group {
      position: relative;
    }

    .input-group input {
      width: 100%;
      height: 48px;
      background-color: var(--fm-sage);
      border: 1px solid rgba(251, 244, 228, 0.18);
      border-radius: 50px;
      padding: 0 78px 0 24px;
      color: #ffffff;
      font-size: 14.5px;
      font-weight: 500;
      outline: none;
      transition: background-color 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .input-group input[type="email"] {
      padding-right: 50px;
    }

    .input-group input::placeholder {
      color: rgba(255, 255, 255, 0.85);
      font-weight: 400;
    }

    .input-group input:focus {
      background-color: var(--fm-sage-bright);
      border-color: var(--fm-gold);
      box-shadow: 0 0 0 3px rgba(247, 189, 83, 0.28);
    }

    .input-icon {
      position: absolute;
      right: 22px;
      top: 50%;
      transform: translateY(-50%);
      width: 18px;
      height: 18px;
      fill: #ffffff;
      pointer-events: none;
    }

    .toggle-password {
      position: absolute;
      right: 48px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 24px;
      height: 24px;
      color: #ffffff;
      opacity: 0.9;
      transition: opacity 0.2s ease, transform 0.15s ease;
    }

    .toggle-password:hover {
      opacity: 1;
      color: var(--fm-gold);
    }

    .toggle-password svg {
      width: 18px;
      height: 18px;
      fill: currentColor;
    }

    .field-error {
      color: var(--fm-gold);
      font-size: 12px;
      font-weight: 600;
      margin-top: 5px;
      padding-left: 10px;
    }

    .remember-row {
      display: flex;
      align-items: center;
      gap: 8px;
      color: rgba(251, 244, 228, 0.92);
      font-size: 13px;
      padding-left: 6px;
      cursor: pointer;
    }

    .remember-row input[type="checkbox"] {
      width: 16px;
      height: 16px;
      accent-color: var(--fm-gold);
      cursor: pointer;
    }

    .btn-submit {
      width: 100%;
      height: 46px;
      background-color: var(--fm-surface);
      color: var(--fm-forest);
      border: none;
      border-radius: 50px;
      font-size: 15.5px;
      font-weight: 800;
      cursor: pointer;
      margin-top: 4px;
      transition: transform 0.15s ease, background-color 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
      box-shadow: 0 4px 12px rgba(7, 38, 13, 0.25);
    }

    .btn-submit:hover {
      background-color: var(--fm-gold);
      color: var(--fm-ink);
      box-shadow: 0 8px 20px rgba(247, 189, 83, 0.34);
    }

    .btn-submit:active {
      transform: scale(0.98);
    }

    .auth-switch {
      margin-top: 18px;
      color: rgba(251, 244, 228, 0.88);
      font-size: 13px;
      text-align: center;
    }

    .auth-switch a {
      color: var(--fm-gold);
      font-weight: 700;
      text-decoration: none;
      display: inline-block;
      transition: transform 0.18s ease, color 0.18s ease;
    }

    .auth-switch a:hover {
      text-decoration: underline;
      color: var(--fm-gold-hover);
      transform: translateX(2px);
    }

    @media (max-width: 1024px) {
      .food-left, .food-right {
        width: 360px;
        bottom: 75px;
      }
    }

    @media (max-width: 768px) {
      .auth-card {
        padding: 30px 24px 34px;
      }
      .auth-title {
        font-size: 24px;
      }
      .top-left-decor {
        width: 160px;
      }
      .sparkles-decor {
        width: 250px;
        right: -10px;
      }
      .food-left, .food-right {
        width: 260px;
        bottom: 85px;
      }
    }
  </style>
</head>
<body>

  <div class="route-transition-veil" aria-hidden="true"></div>

  <!-- Ornamen Daun Segar & Biji-bijian Kiri Atas -->
  <svg class="top-left-decor" viewBox="0 0 240 220" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M-10 40 C40 15, 95 35, 115 80 C70 95, 25 80, -10 40 Z" fill="#6ab04c" />
    <path d="M-5 45 Q55 60 108 78" stroke="#bae39c" stroke-width="2.5" stroke-linecap="round" />
    <path d="M25 -10 C65 15, 75 65, 45 100 C15 70, 5 30, 25 -10 Z" fill="#449342" />
    <path d="M28 -5 Q42 45 45 92" stroke="#9ad489" stroke-width="2" stroke-linecap="round" />
    <ellipse cx="135" cy="45" rx="5" ry="2.5" transform="rotate(25 135 45)" fill="#d68c3a" />
    <ellipse cx="155" cy="75" rx="4.5" ry="2.5" transform="rotate(-15 155 75)" fill="#e0a952" />
    <ellipse cx="110" cy="115" rx="5" ry="2.5" transform="rotate(40 110 115)" fill="#6ab04c" />
    <circle cx="80" cy="135" r="4" fill="#f7bd53" />
  </svg>

  <!-- Dekorasi Kilauan Bintang Emas & Daun Mint Kanan Atas -->
  <svg class="sparkles-decor" viewBox="0 0 380 320" fill="none" xmlns="http://www.w3.org/2000/svg">
    <defs>
      <linearGradient id="sparkleGrad" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" stop-color="#ffd97d" />
        <stop offset="100%" stop-color="#f7bd53" />
      </linearGradient>
    </defs>
    <path d="M335 20 C300 40, 295 80, 325 105 C355 85, 360 45, 335 20 Z" fill="#5ea361" />
    <path d="M334 26 Q326 65 325 98" stroke="#b9e6b4" stroke-width="2" stroke-linecap="round" />
    <path d="M70 20 Q70 63 30 70 Q70 77 70 130 Q70 77 110 70 Q70 63 70 20 Z" fill="url(#sparkleGrad)" stroke="#e68a2e" stroke-width="2" />
    <path d="M65 37 Q65 61 45 67" stroke="#fff5d6" stroke-width="2.5" stroke-linecap="round" />
    <path d="M205 10 Q205 70 135 83 Q205 95 205 185 Q205 95 275 83 Q205 70 205 10 Z" fill="url(#sparkleGrad)" stroke="#e68a2e" stroke-width="2.5" />
    <path d="M198 33 Q198 65 162 77" stroke="#fff5d6" stroke-width="3" stroke-linecap="round" />
    <path d="M115 118 Q115 153 85 160 Q115 166 115 203 Q115 166 145 160 Q115 153 115 118 Z" fill="url(#sparkleGrad)" stroke="#e68a2e" stroke-width="2" />
    <path d="M295 148 Q285 193 245 198 Q275 213 255 263 Q285 228 325 233 Q295 203 295 148 Z" fill="url(#sparkleGrad)" stroke="#e68a2e" stroke-width="2" />
    <path d="M288 166 Q280 188 262 194" stroke="#fff5d6" stroke-width="2.5" stroke-linecap="round" />
    <path d="M175 215 Q175 232 158 235 Q175 238 175 255 Q175 238 192 235 Q175 232 175 215 Z" fill="#ffd97d" stroke="#e68a2e" stroke-width="1.5" />
  </svg>

  <!-- Ilustrasi Kiri Bawah -->
  <svg class="food-left" viewBox="0 0 410 275" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M210 130 C235 90, 295 95, 305 145 C315 185, 260 205, 225 185 Z" fill="#52a447" />
    <path d="M235 125 Q265 145 280 175" stroke="#9be082" stroke-width="3" stroke-linecap="round" />

    <g transform="translate(0, 22) rotate(-4 308 150)">
      <ellipse cx="308" cy="212" rx="34" ry="7" fill="#083d12" opacity="0.45" />
      <rect x="275" y="72" width="66" height="138" rx="18" fill="#8fd158" stroke="#5a9e33" stroke-width="3.5" />
      <rect x="284" y="85" width="10" height="102" rx="5" fill="#c7f296" opacity="0.75" />
      <rect x="283" y="54" width="50" height="20" rx="7" fill="#136222" />
      <rect x="281" y="122" width="54" height="36" rx="6" fill="#fbf4e4" />
      <text x="308" y="138" text-anchor="middle" fill="#136222" font-size="10" font-weight="700">120 KCAL</text>
      <text x="308" y="151" text-anchor="middle" fill="#5ea361" font-size="8.5" font-weight="600">DETOX</text>
    </g>

    <g transform="translate(0, 12) rotate(4 140 165)">
      <ellipse cx="138" cy="232" rx="88" ry="9" fill="#083d12" opacity="0.35" />
      <rect x="45" y="105" width="185" height="125" rx="18" fill="#e5b882" stroke="#b8844c" stroke-width="4" />
      <rect x="56" y="115" width="90" height="105" rx="10" fill="#fbf4e4" />
      <rect x="152" y="115" width="67" height="50" rx="8" fill="#fbf4e4" />
      <rect x="152" y="170" width="67" height="50" rx="8" fill="#fbf4e4" />

      <ellipse cx="100" cy="148" rx="34" ry="20" fill="#d9823b" />
      <path d="M80 140 L92 156 M94 137 L106 156 M108 139 L119 154" stroke="#7d3b11" stroke-width="3.5" stroke-linecap="round" />
      <circle cx="85" cy="190" r="20" fill="#b5654d" />
      <circle cx="112" cy="192" r="18" fill="#c7765d" />
      <circle cx="82" cy="186" r="2" fill="#f5d5c8" />
      <circle cx="108" cy="188" r="2" fill="#f5d5c8" />

      <circle cx="176" cy="138" r="12" fill="#2d7a31" />
      <circle cx="192" cy="134" r="11" fill="#3e9c42" />
      <circle cx="198" cy="146" r="10" fill="#256628" />

      <ellipse cx="176" cy="195" rx="14" ry="17" fill="#ffffff" stroke="#e2dcd0" stroke-width="2" />
      <circle cx="176" cy="196" r="8" fill="#f7bd53" />
      <circle cx="202" cy="194" r="9" fill="#e64833" />
      <circle cx="199" cy="191" r="2.5" fill="#ff9e8f" />
    </g>

    <g transform="translate(0, 14) rotate(-14 48 185)">
      <path d="M20 185 C20 145, 76 145, 76 185 C76 220, 62 235, 48 235 C34 235, 20 220, 20 185 Z" fill="#2c5e26" />
      <path d="M25 186 C25 152, 71 152, 71 186 C71 215, 59 229, 48 229 C37 229, 25 215, 25 186 Z" fill="#b8e063" />
      <circle cx="48" cy="198" r="13" fill="#7c4722" />
      <circle cx="44" cy="194" r="3.5" fill="#a8693e" />
    </g>
  </svg>

  <!-- Ilustrasi Kanan Bawah -->
  <svg class="food-right" viewBox="0 0 430 275" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M60 155 C45 115, 85 95, 115 125 C120 155, 85 175, 60 155 Z" fill="#4f9d45" />

    <g transform="translate(0, 12)">
      <ellipse cx="185" cy="276" rx="102" ry="9" fill="#083d12" opacity="0.35" />
      <circle cx="185" cy="175" r="108" fill="#2f4836" stroke="#e4ebe5" stroke-width="7" />
      <path d="M100 165 Q125 115 155 160 Q140 190 105 185 Z" fill="#3e8e41" />
      <path d="M120 130 Q150 95 175 145 Q155 170 125 155 Z" fill="#57b05a" />

      <rect x="175" y="108" width="32" height="28" rx="6" transform="rotate(12 175 108)" fill="#f27457" />
      <path d="M178 115 L202 122 M175 124 L199 131" stroke="#ffd2c7" stroke-width="2.5" stroke-linecap="round" />
      <rect x="208" y="122" width="30" height="26" rx="6" transform="rotate(24 208 122)" fill="#e86346" />
      <path d="M210 129 L232 139" stroke="#ffd2c7" stroke-width="2.5" stroke-linecap="round" />

      <circle cx="145" cy="172" r="8" fill="#82c953" />
      <circle cx="160" cy="166" r="8" fill="#6ab53e" />
      <circle cx="155" cy="182" r="8" fill="#82c953" />
      <circle cx="225" cy="162" r="7" fill="#f7bd53" />
      <circle cx="238" cy="172" r="7" fill="#ffd470" />
      <circle cx="218" cy="176" r="7" fill="#f7bd53" />

      <path d="M242 138 L225 178 M255 148 L238 185" stroke="#f08228" stroke-width="7" stroke-linecap="round" />

      <ellipse cx="185" cy="198" rx="40" ry="22" fill="#ffffff" />
      <circle cx="175" cy="195" r="2" fill="#cfd8d1" />
      <circle cx="192" cy="192" r="2" fill="#cfd8d1" />
      <circle cx="184" cy="202" r="2" fill="#cfd8d1" />
    </g>

    <g transform="translate(0, 24) rotate(3 342 162)">
      <ellipse cx="342" cy="230" rx="42" ry="7" fill="#083d12" opacity="0.45" />
      <rect x="352" y="45" width="7" height="75" rx="3.5" transform="rotate(14 352 45)" fill="#136222" />
      <path d="M302 95 L382 95 L372 216 C371 224, 364 229, 356 229 L328 229 C320 229, 313 224, 312 216 Z" fill="#d9f3f7" stroke="#89cdd9" stroke-width="3.5" />
      <circle cx="332" cy="145" r="18" fill="#f7bd53" stroke="#fff4cc" stroke-width="3" />
      <circle cx="356" cy="175" r="16" fill="#ffd66b" stroke="#fff4cc" stroke-width="2.5" />
      <ellipse cx="348" cy="118" rx="12" ry="6" transform="rotate(-25 348 118)" fill="#4ca64c" />
      <ellipse cx="332" cy="122" rx="10" ry="5" transform="rotate(20 332 122)" fill="#68bf68" />
    </g>
  </svg>

  <!-- Lengkungan Bukit Hijau Bawah -->
  <svg class="green-hill" viewBox="0 0 1440 320" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M0,120 Q720,-40 1440,120 L1440,320 L0,320 Z" fill="#0e611e" />
  </svg>

  <!-- Kartu Login -->
  <div class="auth-card">
    <a href="{{ url('/') }}" class="auth-brand" title="Kembali ke halaman utama FitMeal Daily">
      <img
        src="{{ file_exists(public_path('images/logo.png')) ? asset('images/logo.png') : asset('images/favicon.png') }}"
        alt="Logo FitMeal Daily"
        class="auth-logo-img"
      />
      <span class="auth-brand-text">FitMeal Daily</span>
    </a>

    <h1 class="auth-title">Login</h1>

    @if (session('status'))
      <div class="session-status">{{ session('status') }}</div>
    @endif

    <div class="btn-google-wrap">
      <x-google-button label="Masuk dengan Google" />
    </div>

    <div class="or-divider">atau dengan email</div>

    <form method="POST" action="{{ route('login') }}" class="auth-form">
      @csrf

      <div>
        <label class="field-label" for="email">Email</label>
        <div class="input-group">
          <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="username" />
          <svg class="input-icon" viewBox="0 0 24 24">
            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z" />
          </svg>
        </div>
        @error('email')
          <p class="field-error">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="field-label" for="password">Password</label>
        <div class="input-group">
          <input id="password" type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password" />
          <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
            <svg id="eyeOpen" viewBox="0 0 24 24">
              <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
            </svg>
            <svg id="eyeClosed" style="display: none;" viewBox="0 0 24 24">
              <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z" />
            </svg>
          </button>
          <svg class="input-icon" viewBox="0 0 24 24">
            <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z" />
          </svg>
        </div>
        @error('password')
          <p class="field-error">{{ $message }}</p>
        @enderror
      </div>

      <label class="remember-row">
        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
        <span>Ingat saya di perangkat ini</span>
      </label>

      <button type="submit" class="btn-submit">Masuk</button>
    </form>

    <p class="auth-switch">
      Belum punya akun?
      <a href="{{ route('register') }}" class="js-auth-transition">Daftar</a>
    </p>
  </div>

  <script>
    const togglePasswordBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    togglePasswordBtn.addEventListener('click', function () {
      const isPassword = passwordInput.getAttribute('type') === 'password';
      passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
      eyeOpen.style.display = isPassword ? 'none' : 'block';
      eyeClosed.style.display = isPassword ? 'block' : 'none';
    });

    document.querySelectorAll('.js-auth-transition').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        const targetUrl = this.getAttribute('href');
        document.body.classList.add('is-transitioning');
        setTimeout(function () {
          window.location.href = targetUrl;
        }, 300);
      });
    });

    window.addEventListener('pageshow', function () {
      document.body.classList.remove('is-transitioning');
    });
  </script>
</body>
</html>
