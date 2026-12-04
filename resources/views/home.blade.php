@extends('layouts.fitmeal')

@section('title', 'Beranda')

@push('styles')
<style>
  :root {
    --forest: #136222;
    --forest-deep: #0e611e;
    --sage: #5ea361;
    --sage-soft: rgba(94, 163, 97, 0.2);
    --orange: #f7bd53;
    --orange-hover: #e5a536;
    --orange-soft: rgba(247, 189, 83, 0.22);
    --cream: #fbf4e4;
    --surface: #fffdf8;
    --surface-alt: #f4ecda;
    --ink: #1e3322;
    --muted: #526856;
    --border: rgba(19, 98, 34, 0.16);

    --belt: #136222;
    --belt-side: #0e611e;
    --rail: #f7bd53;
    --island: #18732a;
    --island-low: #0e611e;
    --island-wall: #2b873d;

    --t1: #136222;
    --t2: #5ea361;
    --t3: #f7bd53;
    --t4: #e09224;
    --t5: #2c7a3b;

    --hero-bg: #07260d;
    --hero-ink: #fbf4e4;
    --hero-muted: #cbe2cf;
    --hero-green: #5ea361;
    --hero-orange: #f7bd53;
    --hero-glow: rgba(94, 163, 97, 0.24);
    --hero-orange-glow: rgba(247, 189, 83, 0.22);
    --hero-ring: rgba(251, 244, 228, 0.22);
    --hero-ring-dash: rgba(247, 189, 83, 0.38);
  }

  html {
    scroll-behavior: smooth;
  }

  .section-jump-veil {
    position: fixed;
    inset: 0;
    z-index: 90;
    pointer-events: none;
    opacity: 0;
    background: radial-gradient(circle at 50% 35%, rgba(247, 189, 83, 0.16), rgba(19, 98, 34, 0.22) 65%, transparent 100%);
    transition: opacity 0.36s cubic-bezier(0.22, 1, 0.36, 1);
  }

  body.is-jumping .section-jump-veil {
    opacity: 1;
  }

  .num {
    font-variant-numeric: tabular-nums;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 8px 16px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
    white-space: nowrap;
    transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.18s ease, box-shadow 0.2s ease;
  }

  .btn svg {
    width: 16px;
    height: 16px;
    display: block;
    flex-shrink: 0;
    transition: transform 0.2s ease, color 0.2s ease;
  }

  .btn:hover {
    transform: translateY(-1px);
  }

  .btn:hover svg {
    transform: scale(1.1);
  }

  .btn:active {
    transform: scale(0.98);
  }

  .btn-xl {
    min-height: 46px;
    padding: 12px 24px;
    font-size: 14.5px;
  }

  .btn-primary {
    background: var(--forest);
    color: var(--cream);
  }

  .btn-primary:hover {
    background: var(--forest-deep);
  }

  .btn-accent {
    background: var(--orange);
    color: var(--ink);
  }

  .btn-accent:hover {
    background: var(--orange-hover);
    box-shadow: 0 10px 22px rgba(247, 189, 83, 0.32);
  }

  .btn-glass-light {
    background: rgba(251, 244, 228, 0.12);
    color: var(--cream);
    border-color: rgba(251, 244, 228, 0.28);
  }

  .btn-glass-light:hover {
    border-color: var(--orange);
    color: #fff;
  }

  .btn-wa {
    background: var(--forest);
    color: var(--cream);
  }

  .btn-wa:hover {
    background: var(--forest-deep);
    color: var(--orange);
  }

  .btn-line {
    background: var(--surface);
    color: var(--ink);
    border-color: var(--border);
  }

  .btn-line:hover {
    border-color: var(--forest);
    color: var(--forest);
    background: var(--sage-soft);
  }

  /* ================= 1. HERO UTAMA: FITMEAL DAILY 3D TUNNEL ================= */
  .fitmeal-hero {
    position: relative;
    width: 100%;
    height: 100svh;
    min-height: 620px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    user-select: none;
    perspective: 1200px;
    transform-style: preserve-3d;
    color: var(--hero-ink);
    background:
      radial-gradient(circle at 50% 46%, rgba(19, 98, 34, 0.72), transparent 64%),
      radial-gradient(circle at 80% 24%, rgba(247, 189, 83, 0.18), transparent 48%),
      var(--hero-bg);
  }

  .tunnel-grid {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background-image: radial-gradient(rgba(94, 163, 97, 0.3) 1px, transparent 1px);
    background-size: 28px 28px;
    -webkit-mask-image: radial-gradient(ellipse 74% 74% at 50% 50%, #000 54%, transparent 100%);
    mask-image: radial-gradient(ellipse 74% 74% at 50% 50%, #000 54%, transparent 100%);
    opacity: 0.72;
  }

  .tunnel-glow {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
      radial-gradient(circle at 50% 50%, var(--hero-glow) 0%, transparent 66%),
      radial-gradient(circle at 50% 62%, var(--hero-orange-glow) 0%, transparent 55%);
  }

  .tunnel-ring {
    position: absolute;
    border-radius: 999px;
    pointer-events: none;
  }

  .tunnel-ring.inner {
    width: 48vmin;
    height: 48vmin;
    border: 1px solid var(--hero-ring);
    box-shadow: inset 0 0 32px rgba(94, 163, 97, 0.12);
  }

  .tunnel-ring.outer {
    width: 76vmin;
    height: 76vmin;
    border: 1px dashed var(--hero-ring-dash);
  }

  .tunnel-center {
    position: relative;
    z-index: 8;
    max-width: 740px;
    padding: 52px 24px 0;
    text-align: center;
    will-change: transform, opacity;
    transform-origin: center center;
  }

  .tunnel-eyebrow {
    display: inline-block;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.24em;
    text-transform: uppercase;
    color: var(--hero-orange);
    background: rgba(7, 38, 13, 0.72);
    border: 1px solid rgba(247, 189, 83, 0.36);
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 16px;
  }

  .discount-banner-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 14px;
    padding: 7px 16px;
    border-radius: 999px;
    background: var(--orange);
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 800;
    letter-spacing: 0.02em;
    text-decoration: none;
    box-shadow: 0 10px 24px rgba(247, 189, 83, 0.32);
  }

  .tunnel-title {
    font-size: clamp(2.6rem, 6.8vw, 5.4rem);
    font-weight: 800;
    line-height: 0.96;
    letter-spacing: -0.04em;
    background: linear-gradient(180deg, #ffffff 15%, var(--cream) 60%, var(--hero-orange) 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    filter: drop-shadow(0 6px 24px rgba(7, 38, 13, 0.78));
  }

  .tunnel-sub {
    margin: 16px auto 0;
    max-width: 48ch;
    padding: 4px 12px;
    border-radius: 12px;
    background: radial-gradient(ellipse at center, rgba(7, 38, 13, 0.52) 0%, rgba(7, 38, 13, 0) 78%);
    font-size: clamp(0.95rem, 1.32vw, 1.08rem);
    font-weight: 400;
    line-height: 1.65;
    color: var(--hero-muted);
    text-shadow: 0 2px 14px rgba(7, 38, 13, 0.9);
  }

  .hero-actions {
    margin-top: 20px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    pointer-events: auto;
  }

  .tunnel-plane {
    position: absolute;
    inset: 0;
    pointer-events: none;
    transform-style: preserve-3d;
  }

  .tunnel-card {
    position: absolute;
    left: 50%;
    top: 50%;
    aspect-ratio: 4 / 5;
    border-radius: 18px;
    overflow: hidden;
    background: var(--forest-deep);
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.78);
    border: 1px solid rgba(247, 189, 83, 0.28);
    will-change: transform, opacity;
    pointer-events: auto;
    cursor: pointer;
    transition: box-shadow 0.35s ease, border-color 0.35s ease;
  }

  .tunnel-card:hover {
    border-color: var(--hero-orange);
    box-shadow: 0 28px 70px rgba(247, 189, 83, 0.26);
  }

  .tunnel-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    pointer-events: none;
    transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .tunnel-card:hover img {
    transform: scale(1.08);
  }

  .tunnel-label {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: flex-end;
    padding: 16px;
    background: linear-gradient(to top, rgba(7, 38, 13, 0.92), rgba(7, 38, 13, 0.14) 55%, transparent);
  }

  .tunnel-label span {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 11px;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--cream);
    border-left: 2.5px solid var(--hero-orange);
    padding-left: 8px;
  }

  .tunnel-hint {
    position: absolute;
    bottom: 24px;
    z-index: 20;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 10.5px;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--hero-muted);
    pointer-events: none;
    will-change: opacity;
  }

  .tunnel-hint-line {
    width: 1.5px;
    height: 24px;
    background: linear-gradient(to bottom, var(--hero-orange), var(--hero-green), transparent);
  }

  /* ================= 2. CONVEYOR MELINGKAR DI BAWAH NAVBAR ================= */
  .below-nav-conveyor {
    padding: 96px 0 28px;
    position: relative;
    z-index: 20;
    background: var(--cream);
  }

  .conv-hero {
    background: transparent;
    border: 0;
    padding: 0;
  }

  .conv-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 24px;
    align-items: center;
  }

  @media (min-width: 1024px) {
    .conv-grid {
      grid-template-columns: minmax(0, 23rem) minmax(0, 1fr);
      gap: 36px;
      align-items: center;
    }
  }

  .eyebrow {
    display: inline-block;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--forest);
    background: var(--sage-soft);
    padding: 5px 11px;
    border-radius: 8px;
    margin-bottom: 10px;
  }

  .eyebrow.orange {
    background: var(--orange-soft);
    color: #8c5308;
  }

  .discount-badge-inline {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    background: var(--orange);
    color: var(--ink);
    font-size: 11.5px;
    font-weight: 800;
  }

  .conv-heading {
    font-size: clamp(1.65rem, 2.7vw, 2.15rem);
    font-weight: 800;
    line-height: 1.18;
    letter-spacing: -0.025em;
    color: var(--forest);
    word-spacing: 0.04em;
  }

  .conv-heading em {
    font-style: italic;
    font-weight: 800;
    color: var(--orange-hover);
    padding: 0 2px;
  }

  .conv-lede {
    margin-top: 12px;
    max-width: 34ch;
    font-size: 14px;
    line-height: 1.65;
    letter-spacing: 0.005em;
    color: var(--muted);
  }

  .conv-stage {
    position: relative;
    width: 100%;
    min-height: 270px;
    user-select: none;
    overflow: visible;
    background: transparent;
    border: 0;
    border-radius: 0;
    pointer-events: none;
  }

  .conv-svg {
    position: absolute;
    left: 0;
    top: 0;
    overflow: visible;
    pointer-events: none;
  }

  #conv-belt-path,
  #conv-side-path,
  #conv-island-top {
    pointer-events: auto;
    cursor: pointer;
  }

  .conv-plate {
    position: absolute;
    left: 0;
    top: 0;
    border: 0;
    padding: 0;
    background: transparent;
    border-radius: 50%;
    cursor: pointer;
    outline: none;
    pointer-events: auto;
    transform-origin: center center;
    will-change: transform;
  }

  .conv-plate-shadow {
    position: absolute;
    inset: 0;
    pointer-events: none;
    opacity: 0.7;
  }

  .conv-plate-shadow span {
    position: absolute;
    inset: 16% 5% -9%;
    border-radius: 50%;
    background: var(--forest-deep);
    filter: blur(5px);
  }

  .conv-plate-lift {
    position: absolute;
    inset: 0;
    will-change: transform;
  }

  .conv-plate-base {
    position: absolute;
    inset: 6%;
    border-radius: 50%;
    background: var(--surface);
    border: 1px solid var(--border);
  }

  .conv-plate-img {
    position: relative;
    z-index: 1;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    pointer-events: none;
    user-select: none;
  }

  .conv-plate-placeholder {
    position: relative;
    z-index: 1;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: var(--surface-alt);
    color: var(--forest);
    display: grid;
    place-items: center;
    font-size: 14px;
    font-weight: 800;
  }

  .conv-plate-shade {
    position: absolute;
    z-index: 2;
    inset: 0;
    border-radius: 50%;
    background: var(--forest-deep);
    opacity: 0;
    pointer-events: none;
  }

  .conv-plate-ring {
    position: absolute;
    z-index: 3;
    inset: -2%;
    border-radius: 50%;
    border: 2.5px solid var(--t1);
    pointer-events: none;
  }
  .conv-plate-ring.t1 { border-color: var(--t1); }
  .conv-plate-ring.t2 { border-color: var(--t2); }
  .conv-plate-ring.t3 { border-color: var(--t3); }
  .conv-plate-ring.t4 { border-color: var(--t4); }
  .conv-plate-ring.t5 { border-color: var(--t5); }

  .conv-plate-chip {
    position: absolute;
    z-index: 4;
    left: 50%;
    bottom: calc(100% + 8px);
    transform: translateX(-50%) translateY(4px);
    opacity: 0;
    pointer-events: none;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    background: var(--surface);
    color: var(--ink);
    border: 1px solid var(--border);
    box-shadow: 0 8px 20px rgba(14, 97, 30, 0.16);
    font-size: 11px;
    font-weight: 700;
    transition: opacity 0.2s ease, transform 0.2s ease;
  }

  .conv-plate.is-active .conv-plate-chip {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
  }

  .conv-plate-chip .price {
    color: var(--orange-hover);
  }

  /* ================= RINGKASAN CEPAT ================= */
  .strip-wrap {
    margin-top: 22px;
    position: relative;
    z-index: 15;
  }

  .strip {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 20px 24px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 18px;
    box-shadow: 0 12px 28px rgba(19, 98, 34, 0.08);
  }

  .strip b {
    display: block;
    font-size: 16px;
    font-weight: 800;
    color: var(--forest);
  }

  .strip span {
    display: block;
    font-size: 13px;
    color: var(--muted);
  }

  /* ================= SCROLL REVEAL ================= */
  [data-reveal] {
    opacity: 0;
    transform: translateY(28px) scale(0.985);
    transition:
      opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1) var(--reveal-delay, 0ms),
      transform 0.85s cubic-bezier(0.22, 1, 0.36, 1) var(--reveal-delay, 0ms);
    will-change: opacity, transform;
  }

  [data-reveal].is-revealed {
    opacity: 1;
    transform: translateY(0) scale(1);
    will-change: auto;
  }

  /* ================= SECTIONS ================= */
  .sect {
    padding: 74px 0;
    scroll-margin-top: 84px;
  }

  .sect.alt {
    background: var(--surface-alt);
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
  }

  .sect-h {
    text-align: center;
    max-width: 640px;
    margin: 0 auto 40px;
  }

  .sect-h h2 {
    font-size: clamp(1.7rem, 3.4vw, 2.35rem);
    font-weight: 800;
    letter-spacing: -0.025em;
    color: var(--forest);
  }

  .sect-h p {
    margin-top: 8px;
    color: var(--muted);
    font-size: 15px;
  }

  /* ================= CARA PESAN SIMPLE ================= */
  .steps-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
  }

  @media (max-width: 1024px) {
    .steps-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 560px) {
    .steps-grid {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  .step-card {
    position: relative;
    background: var(--surface);
    border: 1.5px solid var(--border);
    border-radius: 20px;
    padding: 24px 22px;
    overflow: hidden;
  }

  .step-card::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--forest), var(--orange));
    transform: scaleX(0);
    transform-origin: left center;
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .step-card.is-revealed:hover {
    transform: translateY(-7px);
    border-color: var(--orange);
    box-shadow: 0 20px 38px rgba(19, 98, 34, 0.12);
    transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
  }

  .step-card:hover::after {
    transform: scaleX(1);
  }

  .step-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
  }

  .step-num {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: var(--sage-soft);
    color: var(--forest);
    font-weight: 800;
    font-size: 14px;
    display: grid;
    place-items: center;
    transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease;
  }

  .step-card:hover .step-num {
    background: var(--orange);
    color: var(--ink);
    transform: rotate(-6deg) scale(1.08);
  }

  .step-tag {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 11px;
    font-weight: 700;
    color: var(--muted);
    letter-spacing: 0.08em;
    text-transform: uppercase;
  }

  .step-card h3 {
    font-size: 17px;
    font-weight: 800;
    color: var(--forest);
    margin-bottom: 6px;
  }

  .step-card p {
    font-size: 13.5px;
    color: var(--muted);
  }

  /* ================= FILTER & PILIHAN MENU (PAKET, MAKANAN, MINUMAN) ================= */
  .filter-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 24px;
  }

  .filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .filter-btn {
    min-height: 40px;
    padding: 8px 16px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--muted);
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
  }

  .filter-btn:hover {
    border-color: var(--forest);
    color: var(--forest);
  }

  .filter-btn.is-active {
    background: var(--forest);
    color: var(--cream);
    border-color: var(--forest);
  }

  .days-bar {
    display: flex;
    align-items: center;
    gap: 6px;
    background: var(--surface);
    border: 1px solid var(--border);
    padding: 4px;
    border-radius: 999px;
    transition: opacity 0.2s ease;
  }

  .days-bar.is-disabled {
    opacity: 0.45;
    pointer-events: none;
  }

  .day-pill {
    min-height: 34px;
    padding: 0 13px;
    border-radius: 999px;
    border: 0;
    background: transparent;
    color: var(--muted);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
  }

  .day-pill.is-active {
    background: var(--orange);
    color: var(--ink);
  }

  .paket-showcase {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 36px;
    align-items: center;
    min-height: 430px;
    background: var(--surface);
    border: 1.5px solid var(--border);
    border-radius: 28px;
    padding: 28px 24px;
    box-shadow: 0 18px 42px rgba(19, 98, 34, 0.08);
    overflow: hidden;
  }

  @media (min-width: 960px) {
    .paket-showcase {
      grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
      gap: 44px;
      min-height: 450px;
      padding: 40px 44px;
    }
  }

  .paket-showcase-left {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 24px;
    min-width: 0;
  }

  .paket-text-stage {
    will-change: transform, opacity;
  }

  .paket-text-stage.anim-in-right {
    animation: paketTextInRight 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }

  .paket-text-stage.anim-in-left {
    animation: paketTextInLeft 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }

  @keyframes paketTextInRight {
    0% {
      transform: translateX(-28px);
      opacity: 0.15;
    }
    100% {
      transform: translateX(0);
      opacity: 1;
    }
  }

  @keyframes paketTextInLeft {
    0% {
      transform: translateX(28px);
      opacity: 0.15;
    }
    100% {
      transform: translateX(0);
      opacity: 1;
    }
  }

  .paket-showcase-badge-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 10px;
  }

  .paket-type-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    background: var(--sage-soft);
    color: var(--forest);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  .paket-type-pill.is-drink {
    background: rgba(22, 91, 122, 0.12);
    color: #165B7A;
  }

  .paket-cat {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--muted);
  }

  .paket-discount-tag {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    background: var(--orange-soft);
    color: #8c5308;
    border: 1px solid rgba(247, 189, 83, 0.55);
    font-size: 10.5px;
    font-weight: 800;
  }

  .paket-showcase-title {
    font-size: clamp(1.85rem, 3.6vw, 2.75rem);
    font-weight: 800;
    line-height: 1.08;
    letter-spacing: -0.03em;
    color: var(--ink);
  }

  .paket-showcase-desc {
    margin-top: 12px;
    font-size: 15px;
    line-height: 1.65;
    color: var(--muted);
    max-width: 48ch;
  }

  .paket-showcase-price-box {
    margin-top: 18px;
    display: flex;
    align-items: baseline;
    gap: 10px;
    flex-wrap: wrap;
  }

  .paket-showcase-price {
    font-size: clamp(1.35rem, 2.4vw, 1.75rem);
    font-weight: 800;
    color: var(--forest);
  }

  .paket-showcase-meta {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--muted);
  }

  .paket-showcase-actions {
    margin-top: 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
  }

  .paket-thumbs-row {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
  }

  .paket-nav-arrow {
    width: 34px;
    height: 34px;
    min-width: 34px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: var(--surface-alt);
    color: var(--forest);
    display: grid;
    place-items: center;
    cursor: pointer;
    font-size: 14px;
    font-weight: 800;
    transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.18s ease;
  }

  .paket-nav-arrow:hover {
    background: var(--forest);
    color: var(--cream);
    border-color: var(--forest);
    transform: scale(1.06);
  }

  .paket-thumbs-strip {
    display: flex;
    align-items: center;
    gap: 10px;
    overflow-x: auto;
    padding: 8px 4px 10px;
    scrollbar-width: none;
    flex: 1;
    min-width: 0;
  }

  .paket-thumbs-strip::-webkit-scrollbar {
    display: none;
  }

  .paket-thumb-item {
    position: relative;
    width: 58px;
    height: 58px;
    min-width: 58px;
    border-radius: 50%;
    padding: 3px;
    border: 2px solid transparent;
    background: var(--surface-alt);
    cursor: pointer;
    overflow: hidden;
    transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .paket-thumb-item.is-hidden {
    display: none;
  }

  .paket-thumb-item:hover {
    transform: translateY(-2px) scale(1.05);
    border-color: var(--sage);
  }

  .paket-thumb-item.is-selected {
    border-color: var(--orange);
    box-shadow: 0 0 0 3px rgba(247, 189, 83, 0.25);
    transform: translateY(-2px) scale(1.07);
  }

  .paket-thumb-item img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    display: block;
  }

  .paket-thumb-item-fallback {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: var(--sage-soft);
    color: var(--forest);
    display: grid;
    place-items: center;
    font-size: 11px;
    font-weight: 800;
  }

  .paket-showcase-right {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 16px;
    min-width: 0;
    width: 100%;
  }

  .paket-hero-plate-wrap {
    position: relative;
    width: clamp(230px, 34vw, 350px);
    aspect-ratio: 1 / 1;
    border-radius: 50%;
    padding: 10px;
    background: radial-gradient(circle at 35% 30%, rgba(247, 189, 83, 0.28), rgba(94, 163, 97, 0.14) 70%, transparent 100%);
    box-shadow:
      0 24px 50px rgba(19, 98, 34, 0.18),
      0 0 0 1px rgba(19, 98, 34, 0.12);
    display: grid;
    place-items: center;
  }

  .paket-hero-plate-stage {
    position: relative;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    overflow: hidden;
    background: var(--surface-alt);
    border: 3px solid var(--surface);
    isolation: isolate;
  }

  .paket-plate-slide {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    overflow: hidden;
    will-change: transform, opacity;
  }

  .paket-plate-slide.anim-in-right {
    z-index: 3;
    animation: plateSlideInRight 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }

  .paket-plate-slide.anim-out-right {
    z-index: 2;
    animation: plateSlideOutRight 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }

  .paket-plate-slide.anim-in-left {
    z-index: 3;
    animation: plateSlideInLeft 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }

  .paket-plate-slide.anim-out-left {
    z-index: 2;
    animation: plateSlideOutLeft 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }

  @keyframes plateSlideInRight {
    0% {
      transform: translateX(-78%) scale(0.84) rotate(-14deg);
      opacity: 0.2;
    }
    100% {
      transform: translateX(0%) scale(1) rotate(0deg);
      opacity: 1;
    }
  }

  @keyframes plateSlideOutRight {
    0% {
      transform: translateX(0%) scale(1) rotate(0deg);
      opacity: 1;
    }
    100% {
      transform: translateX(78%) scale(0.84) rotate(14deg);
      opacity: 0;
    }
  }

  @keyframes plateSlideInLeft {
    0% {
      transform: translateX(78%) scale(0.84) rotate(14deg);
      opacity: 0.2;
    }
    100% {
      transform: translateX(0%) scale(1) rotate(0deg);
      opacity: 1;
    }
  }

  @keyframes plateSlideOutLeft {
    0% {
      transform: translateX(0%) scale(1) rotate(0deg);
      opacity: 1;
    }
    100% {
      transform: translateX(-78%) scale(0.84) rotate(-14deg);
      opacity: 0;
    }
  }

  .paket-hero-plate-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    pointer-events: none;
    user-select: none;
  }

  .paket-hero-plate-empty {
    width: 100%;
    height: 100%;
    display: grid;
    place-items: center;
    padding: 24px;
    text-align: center;
    font-size: 18px;
    font-weight: 800;
    color: var(--forest);
    background: var(--surface-alt);
  }

  .paket-showcase-note {
    max-width: 38ch;
    text-align: center;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: var(--muted);
    line-height: 1.5;
  }

  .paket-showcase-note-dot {
    width: 18px;
    height: 18px;
    min-width: 18px;
    border-radius: 50%;
    background: var(--forest);
    color: var(--cream);
    font-size: 11px;
    font-weight: 800;
    display: grid;
    place-items: center;
  }

  /* KOTAK BESAR SAAT MENU KOSONG */
  .paket-empty-filter-box {
    min-height: 430px;
    background: var(--surface);
    border: 1.5px dashed var(--border);
    border-radius: 28px;
    padding: 56px 28px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: var(--muted);
    box-shadow: 0 18px 42px rgba(19, 98, 34, 0.06);
  }

  @media (min-width: 960px) {
    .paket-empty-filter-box {
      min-height: 450px;
    }
  }

  .paket-empty-icon {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    background: var(--sage-soft);
    color: var(--forest);
    border: 1px solid rgba(19, 98, 34, 0.16);
    display: grid;
    place-items: center;
    margin-bottom: 18px;
  }

  .paket-empty-icon svg {
    width: 34px;
    height: 34px;
    display: block;
  }

  .paket-empty-filter-box p {
    max-width: 46ch;
    font-size: 15px;
    line-height: 1.65;
    color: var(--muted);
  }

  /* ================= TESTIMONI PELANGGAN ================= */
  .testi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
  }

  .testi-card {
    background: var(--surface);
    border: 1.5px solid var(--border);
    border-radius: 20px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 18px;
  }

  .testi-card.is-revealed:hover {
    transform: translateY(-5px);
    border-color: var(--orange);
    box-shadow: 0 16px 32px rgba(19, 98, 34, 0.11);
    transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
  }

  .testi-stars {
    color: var(--orange);
    font-size: 14px;
    letter-spacing: 2px;
    font-weight: 800;
  }

  .testi-quote {
    margin-top: 10px;
    font-size: 14px;
    color: var(--ink);
    line-height: 1.65;
  }

  .testi-user {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 14px;
    border-top: 1px solid var(--border);
  }

  .testi-avatar {
    position: relative;
    width: 44px;
    height: 44px;
    min-width: 44px;
    min-height: 44px;
    border-radius: 50%;
    background: var(--sage-soft);
    color: var(--forest);
    border: 1px solid rgba(19, 98, 34, 0.18);
    display: grid;
    place-items: center;
    flex-shrink: 0;
    overflow: hidden;
    transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.25s ease;
  }

  .testi-avatar svg.avatar-svg {
    width: 22px !important;
    height: 22px !important;
    max-width: 22px !important;
    max-height: 22px !important;
    margin: 0 !important;
    padding: 0 !important;
    display: block !important;
    flex-shrink: 0;
    transform: translate(0.5px, 9px);
    transition: transform 0.25s ease;
  }

  .testi-card:hover .testi-avatar {
    background: var(--forest);
    color: var(--orange);
    border-color: var(--forest);
    transform: scale(1.06);
  }

  .testi-card:hover .testi-avatar svg.avatar-svg {
    transform: translate(0.5px, 9px) scale(1.05);
  }

  .testi-user b {
    display: block;
    font-size: 14px;
    color: var(--forest);
  }

  .testi-user span {
    display: block;
    font-size: 12px;
    color: var(--muted);
  }

  /* ================= LOKASI & KONTAK ================= */
  .loc {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
  }

  @media (min-width: 900px) {
    .loc {
      grid-template-columns: 1fr 1.15fr;
      align-items: stretch;
    }
  }

  .loc-info {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 20px;
  }

  .loc-list {
    list-style: none;
    display: grid;
    gap: 16px;
  }

  .loc-list li {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 6px;
    margin: -6px;
    border-radius: 14px;
    transition: background 0.22s ease;
  }

  .loc-list li:hover {
    background: rgba(94, 163, 97, 0.08);
  }

  .loc-list .ic {
    width: 42px;
    height: 42px;
    min-width: 42px;
    min-height: 42px;
    border-radius: 12px;
    background: var(--sage-soft);
    color: var(--forest);
    border: 1px solid rgba(19, 98, 34, 0.16);
    display: grid;
    place-items: center;
    flex-shrink: 0;
    transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
  }

  .loc-list .ic svg {
    width: 20px !important;
    height: 20px !important;
    margin: 0 !important;
    display: block !important;
    flex-shrink: 0;
    transition: transform 0.25s ease;
  }

  .loc-list li:hover .ic {
    background: var(--forest);
    color: var(--orange);
    border-color: var(--forest);
    transform: translateY(-2px) scale(1.06);
    box-shadow: 0 8px 18px rgba(19, 98, 34, 0.18);
  }

  .loc-list li:hover .ic svg {
    transform: scale(1.08);
  }

  .loc-list li:hover b {
    color: var(--orange-hover);
  }

  .loc-list b {
    display: block;
    font-size: 13.5px;
    color: var(--forest);
    transition: color 0.22s ease;
  }

  .loc-list span,
  .loc-list a {
    font-size: 13.5px;
    color: var(--muted);
    text-decoration: none;
    transition: color 0.2s ease;
  }

  .loc-list a:hover {
    color: var(--forest);
    text-decoration: underline;
  }

  .loc-acts {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }

  .loc-map {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 18px;
    overflow: hidden;
    min-height: 320px;
  }

  .loc-map iframe {
    width: 100%;
    height: 100%;
    min-height: 320px;
    border: 0;
    display: block;
  }

  /* ================= MODAL DETAIL PIRING (HIJAU TANPA BLUR) ================= */
  .conv-dialog {
    position: fixed;
    inset: 0;
    z-index: 999;
    display: grid;
    place-items: center;
    padding: 16px;
    opacity: 0;
    transition: opacity 0.2s ease;
  }

  .conv-dialog.is-open {
    opacity: 1;
  }

  .conv-dialog[hidden] {
    display: none;
  }

  .conv-dlg-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(7, 38, 13, 0.72);
  }

  .conv-dlg-card {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 700px;
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
    align-items: center;
    padding: 28px;
    border-radius: 22px;
    background: var(--surface);
    border: 1.5px solid rgba(19, 98, 34, 0.28);
    box-shadow: 0 24px 56px rgba(7, 38, 13, 0.42);
  }

  @media (min-width: 640px) {
    .conv-dlg-card {
      grid-template-columns: 1fr 1.2fr;
      padding: 32px;
    }
  }

  .conv-dlg-close {
    position: absolute;
    right: 16px;
    top: 16px;
    border: 1px solid rgba(19, 98, 34, 0.24);
    background: #f3f8f4;
    color: var(--forest);
    border-radius: 10px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
  }

  .conv-dlg-close:hover {
    background: var(--forest);
    color: var(--cream);
  }

  .conv-dlg-fig {
    position: relative;
    width: 196px;
    height: 196px;
    margin: 0 auto;
    border-radius: 50%;
    padding: 8px;
    background: var(--surface-alt);
    display: grid;
    place-items: center;
  }

  .conv-dlg-fig img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
  }

  .conv-dlg-ring {
    position: absolute;
    inset: -3px;
    border-radius: 50%;
    border: 3px solid var(--t1);
    pointer-events: none;
  }
  .conv-dlg-ring.t1 { border-color: var(--t1); }
  .conv-dlg-ring.t2 { border-color: var(--t2); }
  .conv-dlg-ring.t3 { border-color: var(--t3); }
  .conv-dlg-ring.t4 { border-color: var(--t4); }
  .conv-dlg-ring.t5 { border-color: var(--t5); }

  .conv-dlg-idx {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 11px;
    letter-spacing: 0.2em;
    color: var(--muted);
    margin-bottom: 6px;
  }

  .conv-chip-dot {
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: var(--t1);
  }
  .conv-chip-dot.t1 { background: var(--t1); }
  .conv-chip-dot.t2 { background: var(--t2); }
  .conv-chip-dot.t3 { background: var(--t3); }
  .conv-chip-dot.t4 { background: var(--t4); }
  .conv-chip-dot.t5 { background: var(--t5); }

  .conv-dlg-body h3 {
    font-size: 24px;
    font-weight: 800;
    color: var(--forest);
    margin-bottom: 8px;
  }

  .conv-dlg-body p {
    font-size: 14px;
    color: var(--muted);
  }

  .conv-dlg-chips {
    list-style: none;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 12px;
  }

  .conv-dlg-chips li {
    font-size: 12px;
    font-weight: 600;
    color: var(--forest);
    background: var(--sage-soft);
    padding: 4px 12px;
    border-radius: 999px;
  }

  .conv-dlg-chips li.is-discount {
    background: var(--orange-soft);
    color: #8c5308;
    font-weight: 800;
  }

  .conv-dlg-foot {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-top: 18px;
  }

  .conv-dlg-price {
    font-size: 20px;
    font-weight: 800;
    color: var(--orange-hover) !important;
  }

  @media (prefers-reduced-motion: reduce) {
    html {
      scroll-behavior: auto;
    }
    [data-reveal] {
      opacity: 1 !important;
      transform: none !important;
      transition: none !important;
    }
    .paket-plate-slide,
    .paket-text-stage {
      animation: none !important;
    }
  }
</style>
@endpush

@section('content')
@php
  $f = config('fitmeal') ?? [];
  $wa = preg_replace('/\D/', '', $f['wa'] ?? '6281999925324');
  $namaLokasi = 'SPPG Dapur Ningrat Kemayoran Bangkalan (Jatim)';
  $alamatFix = 'Jl. KH. Moh. Kholil, Kemayoran, Kec. Bangkalan, Kabupaten Bangkalan, Jawa Timur 69116';
  $qMap = $namaLokasi . ', ' . $alamatFix;

  $fmtRp = function ($nominal) {
    if (class_exists(\App\Support\Fmt::class)) {
      return \App\Support\Fmt::rp($nominal);
    }
    return 'Rp ' . number_format((int) $nominal, 0, ',', '.');
  };

  $rpMulai = isset($mulai) && $mulai ? $fmtRp($mulai) : 'Rp 40.000';
  $katalogIndexUrl = \Illuminate\Support\Facades\Route::has('katalog.index')
    ? route('katalog.index')
    : url('/katalog');
  $hasGambarRoute = \Illuminate\Support\Facades\Route::has('gambar.tampil');

  $rawPakets = collect($pakets ?? [])->values();

  $rawMenus = collect($menus ?? $itemMenus ?? [])->values();
  if ($rawMenus->isEmpty() && !isset($menus) && !isset($itemMenus) && class_exists(\App\Models\Menu::class)) {
    try {
      $menuModel = new \App\Models\Menu();
      $menuTable = $menuModel->getTable();
      $cols = \Illuminate\Support\Facades\Schema::getColumnListing($menuTable);

      if (!empty($cols)) {
        $wantedCols = array_intersect(
          ['id', 'nama', 'jenis', 'deskripsi', 'kalori', 'estimasi_waktu_masak', 'harga', 'updated_at'],
          $cols
        );
        $imgCols = array_intersect(
          ['gambar_url', 'gambar', 'foto_url', 'foto', 'foto_menu', 'thumbnail', 'image'],
          $cols
        );

        $selectParts = $wantedCols;
        foreach ($imgCols as $ic) {
          $selectParts[] = "CASE WHEN {$ic} LIKE 'data:%' OR LENGTH(COALESCE({$ic}, '')) > 512 THEN 'data:' ELSE {$ic} END AS {$ic}";
        }

        if (!empty($selectParts)) {
          $query = \App\Models\Menu::selectRaw(implode(', ', $selectParts));
          if (in_array('id', $cols, true)) {
            $query->latest('id');
          }
          $rawMenus = $query->limit(18)->get()->values();
        }
      }
    } catch (\Throwable $e) {
      $rawMenus = collect();
    }
  }

  $rawDiskons = collect($diskons ?? $promos ?? $discounts ?? [])->filter(function ($d) {
    if (is_array($d)) {
      return ($d['is_active'] ?? $d['aktif'] ?? $d['active'] ?? true) == true;
    }
    if (is_object($d)) {
      $activeVal = $d->is_active ?? $d->aktif ?? $d->active ?? true;
      if ($activeVal == false) return false;
      if (!empty($d->berlaku_sampai) && now()->gt(\Carbon\Carbon::parse($d->berlaku_sampai))) return false;
      if (!empty($d->tanggal_selesai) && now()->gt(\Carbon\Carbon::parse($d->tanggal_selesai))) return false;
      return true;
    }
    return false;
  })->values();

  $configDiskon = $f['diskon_aktif'] ?? $f['promo_aktif'] ?? false;
  $hasDiscount = $rawDiskons->count() > 0 || (bool) $configDiskon;

  $firstDiskon = $rawDiskons->first();
  $discountLabelText = 'Dapatkan Diskon';
  if ($hasDiscount && $firstDiskon) {
    $persen = is_array($firstDiskon)
      ? ($firstDiskon['persen'] ?? $firstDiskon['diskon_persen'] ?? $firstDiskon['potongan_persen'] ?? null)
      : ($firstDiskon->persen ?? $firstDiskon->diskon_persen ?? $firstDiskon->potongan_persen ?? null);
    $nominal = is_array($firstDiskon)
      ? ($firstDiskon['nominal'] ?? $firstDiskon['potongan'] ?? $firstDiskon['jumlah'] ?? null)
      : ($firstDiskon->nominal ?? $firstDiskon->potongan ?? $firstDiskon->jumlah ?? null);

    if ($persen) {
      $discountLabelText = 'Dapatkan Diskon ' . rtrim(rtrim((string) $persen, '0'), '.') . '%';
    } elseif ($nominal) {
      $discountLabelText = 'Dapatkan Diskon ' . $fmtRp((int) $nominal);
    }
  }

  $isBase64Payload = function (string $val): bool {
    if (stripos($val, 'data:') === 0) {
      return true;
    }
    if (strlen($val) > 512) {
      return true;
    }
    return (bool) preg_match('#^(/9j/|iVBORw0KGgo|R0lGOD|UklGR)#', $val);
  };

  $resolveRealImage = function ($record, string $tipe = 'menu') use ($hasGambarRoute, $isBase64Payload) {
    if (!$record) {
      return null;
    }

    $raw = is_array($record)
      ? ($record['gambar_url'] ?? $record['gambar'] ?? $record['foto_url'] ?? $record['foto'] ?? $record['foto_menu'] ?? $record['thumbnail'] ?? $record['image'] ?? null)
      : ($record->gambar_url ?? $record->gambar ?? $record->foto_url ?? $record->foto ?? $record->foto_menu ?? $record->thumbnail ?? $record->image ?? null);

    if (!$raw || !is_string($raw) || trim($raw) === '') {
      return null;
    }

    $raw = trim($raw);

    if ($isBase64Payload($raw)) {
      $recId = is_array($record) ? ($record['id'] ?? null) : ($record->id ?? null);
      if (!$recId || !$hasGambarRoute) {
        return null;
      }

      $updatedAt = is_array($record) ? ($record['updated_at'] ?? null) : ($record->updated_at ?? null);
      $ver = null;
      if (!empty($updatedAt)) {
        if ($updatedAt instanceof \DateTimeInterface) {
          $ver = $updatedAt->getTimestamp();
        } elseif (is_numeric($updatedAt)) {
          $ver = (int) $updatedAt;
        } else {
          $ts = strtotime((string) $updatedAt);
          $ver = $ts !== false ? $ts : null;
        }
      }

      return route('gambar.tampil', array_filter([
        'tipe' => $tipe,
        'id' => $recId,
        'v' => $ver,
      ]));
    }

    if (\Illuminate\Support\Str::startsWith($raw, ['http://', 'https://'])) {
      return $raw;
    }

    $clean = preg_replace('#^/?(storage|public)/#', '', ltrim($raw, '/'));

    if ($clean === '' || strlen($clean) > 512 || str_contains($clean, "\0")) {
      return null;
    }

    if (file_exists(public_path('storage/' . $clean))) {
      return asset('storage/' . $clean);
    }

    if (file_exists(public_path($clean))) {
      return asset($clean);
    }

    if (file_exists(public_path('images/' . $clean))) {
      return asset('images/' . $clean);
    }

    if (file_exists(public_path('uploads/' . $clean))) {
      return asset('uploads/' . $clean);
    }

    $s3Base = rtrim((string) config('filesystems.disks.s3.url', env('AWS_URL', '')), '/');
    if ($s3Base !== '' && config('filesystems.default') === 's3') {
      return $s3Base . '/' . $clean;
    }

    return asset('storage/' . $clean);
  };

  $paketItems = [];
  $seqIdx = 0;

  // 1. Item Paket Diet
  foreach ($rawPakets as $p) {
    $katNama = $p->kategori->nama ?? $p->kategori ?? 'Paket Diet';
    $itemHasDiscount = $hasDiscount
      || !empty($p->diskon_persen)
      || !empty($p->potongan_harga)
      || !empty($p->has_discount);

    $itemDiscountText = $itemHasDiscount ? $discountLabelText : null;
    if (!empty($p->diskon_persen)) {
      $itemDiscountText = 'Dapatkan Diskon ' . rtrim(rtrim((string) $p->diskon_persen, '0'), '.') . '%';
    } elseif (!empty($p->potongan_harga)) {
      $itemDiscountText = 'Dapatkan Diskon ' . $fmtRp((int) $p->potongan_harga);
    }

    $realImg = $resolveRealImage($p, 'paket');
    $hargaHari = (int) ($p->harga_per_hari ?? $p->harga ?? 0);
    $kalori = $p->kalori ?? null;

    $details = array_values(array_filter([
      'Paket Diet',
      is_string($katNama) ? $katNama : null,
      $kalori ? $kalori . ' kkal' : null,
      'Gratis ongkir zona / 5 km',
      $itemDiscountText,
    ]));

    $paketUrl = (isset($p->id) && \Illuminate\Support\Facades\Route::has('katalog.show'))
      ? route('katalog.show', $p)
      : $katalogIndexUrl;

    $paketItems[] = [
      'id' => 'paket-' . ($p->id ?? $seqIdx),
      'name' => $p->nama ?? 'Paket Diet FitMeal',
      'cat' => 'paket',
      'typeLabel' => 'Paket',
      'catLabel' => (is_string($katNama) ? $katNama : 'Paket Diet') . ($kalori ? ' · ' . $kalori . ' kkal' : ''),
      'rate' => $hargaHari,
      'description' => \Illuminate\Support\Str::limit($p->deskripsi ?? 'Santapan diet harian bergizi seimbang disiapkan segar.', 220),
      'price' => $fmtRp($hargaHari) . ' / hari',
      'tier' => ($seqIdx % 5) + 1,
      'image' => $realImg,
      'has_discount' => $itemHasDiscount,
      'discount_text' => $itemDiscountText,
      'url' => $paketUrl,
      'ctaText' => 'Pesan Paket →',
      'details' => $details,
    ];
    $seqIdx++;
  }

  // Hero 3D Tunnel & Conveyor Belt TETAP maksimal 6 menu paket saja
  $beltItems = array_slice($paketItems, 0, 6);

  // 2. Gabungan untuk section Pilihan Menu (#katalog): Paket + Makanan + Minuman
  $showcaseItems = $paketItems;
  foreach ($rawMenus as $m) {
    $jenis = ($m->jenis ?? 'makanan') === 'minuman' ? 'minuman' : 'makanan';
    $typeLabel = $jenis === 'minuman' ? 'Minuman' : 'Makanan';
    $realImg = $resolveRealImage($m, 'menu');
    $hargaSatuan = (int) round((float) ($m->harga ?? 0));
    $kalori = $m->kalori ?? null;
    $waktu = $m->estimasi_waktu_masak ?? null;

    $subInfo = array_values(array_filter([
      $kalori ? $kalori . ' kkal' : null,
      $waktu ? $waktu . ' menit' : null,
    ]));

    $details = array_values(array_filter([
      'Menu ' . $typeLabel,
      $kalori ? $kalori . ' kkal / porsi' : null,
      $waktu ? 'Waktu siap ' . $waktu . ' menit' : null,
      'Disiapkan segar setiap hari',
    ]));

    $showcaseItems[] = [
      'id' => 'menu-' . ($m->id ?? $seqIdx),
      'name' => $m->nama ?? 'Menu FitMeal',
      'cat' => $jenis,
      'typeLabel' => $typeLabel,
      'catLabel' => count($subInfo) ? implode(' · ', $subInfo) : ('Menu ' . $typeLabel . ' Sehat'),
      'rate' => $hargaSatuan,
      'description' => \Illuminate\Support\Str::limit($m->deskripsi ?: ('Menu ' . strtolower($typeLabel) . ' diet sehat yang diracik segar dengan takaran nutrisi terukur.'), 220),
      'price' => $hargaSatuan > 0
        ? ($fmtRp($hargaSatuan) . ($jenis === 'minuman' ? ' / botol' : ' / porsi'))
        : 'Menu Paket',
      'tier' => ($seqIdx % 5) + 1,
      'image' => $realImg,
      'has_discount' => false,
      'discount_text' => null,
      'url' => $katalogIndexUrl,
      'ctaText' => 'Pesan Menu →',
      'details' => $details,
    ];
    $seqIdx++;
  }

  unset($rawPakets, $rawMenus);
  $firstPaket = $showcaseItems[0] ?? null;
@endphp

  <div class="section-jump-veil" aria-hidden="true"></div>

  <!-- ============ 1. HERO UTAMA: FITMEAL DAILY 3D TUNNEL (6 PAKET) ============ -->
  <section class="fitmeal-hero" id="heroFitmeal" aria-label="FitMeal Daily 3D Menu Showcase">
    <div class="tunnel-grid" aria-hidden="true"></div>
    <div class="tunnel-glow" aria-hidden="true"></div>
    <div class="tunnel-ring inner" aria-hidden="true"></div>
    <div class="tunnel-ring outer" aria-hidden="true"></div>

    <div class="tunnel-center" id="tunnelCenter">
      <span class="tunnel-eyebrow">DIMASAK SEGAR SETIAP HARI · KALORI TERUKUR</span>
      <h1 class="tunnel-title">FITMEAL<br />DAILY</h1>
      <p class="tunnel-sub">Wujudkan target makan sehatmu lebih mudah dengan menu lezat, porsi terukur, bisa di-custom sesuai selera, dan diantar langsung ke depan pintu.</p>

      @if($hasDiscount)
        <div>
          <a href="#katalog" class="discount-banner-pill" data-nav-scroll>{{ $discountLabelText }}</a>
        </div>
      @endif

      <div class="hero-actions">
        <a href="#katalog" class="btn btn-accent btn-xl" data-nav-scroll>Mulai Pilih Paket →</a>
        <a href="#cara-pesan" class="btn btn-glass-light btn-xl" data-nav-scroll>Cara Pesan</a>
      </div>
    </div>

    <div class="tunnel-plane" id="tunnelPlane"></div>

    <div class="tunnel-hint" id="tunnelHint" aria-hidden="true">
      <span>SCROLL ATAU GESER MENU</span>
      <span class="tunnel-hint-line"></span>
    </div>
  </section>

  <!-- ============ 2. CONVEYOR MELINGKAR DI BAWAH NAVBAR (6 MENU PAKET) ============ -->
  <section class="below-nav-conveyor" id="menu-berputar" aria-label="Menu melingkar FitMeal Daily">
    <div class="wrap">
      <div id="conv-hero" class="conv-hero">
        <div class="conv-grid">
          <div data-reveal style="--reveal-delay: 0ms;">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
              @if($hasDiscount)
                <span class="discount-badge-inline">{{ $discountLabelText }}</span>
              @endif
            </div>
            <h2 class="conv-heading">Makan sehat tiap hari,<br><em>tanpa</em> perlu masak.</h2>
            <p class="conv-lede">Arahkan kursor ke jalur hijau atau piring untuk menghentikan putaran, lalu klik piring untuk melihat detail menu.</p>
          </div>

          <div data-reveal style="--reveal-delay: 120ms;">
            <div id="conv-stage" class="conv-stage" role="group" aria-label="Menu katering berputar" aria-roledescription="conveyor belt">
              <svg id="conv-svg" class="conv-svg" focusable="false">
                <defs>
                  <filter id="conv-soft" x="-10%" y="-30%" width="120%" height="160%">
                    <feGaussianBlur id="conv-blur" stdDeviation="6" />
                  </filter>
                  <linearGradient id="conv-island-grad" x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0" stop-color="var(--island)" />
                    <stop offset="1" stop-color="var(--island-low)" />
                  </linearGradient>
                </defs>
                <path id="conv-shadow-path" fill="black" opacity="0.24" filter="url(#conv-soft)" />
                <path id="conv-side-path" fill-rule="evenodd" style="fill:var(--belt-side)" />
                <path id="conv-belt-path" fill-rule="evenodd" style="fill:var(--belt)" />
                <path id="conv-seam" fill="none" stroke="black" stroke-opacity="0.38" stroke-linecap="round" />
                <path id="conv-glint" fill="none" stroke="white" stroke-opacity="0.2" stroke-linecap="round" />
                <path id="conv-rail-out" fill="none" style="stroke:var(--rail)" />
                <path id="conv-rail-out-hi" fill="none" stroke="white" stroke-opacity="0.55" transform="translate(0 -0.8)" />
                <path id="conv-rail-in" fill="none" style="stroke:var(--rail)" />
                <path id="conv-rail-in-hi" fill="none" stroke="white" stroke-opacity="0.4" transform="translate(0 -0.7)" />
                <path id="conv-island-wall" style="fill:var(--island-wall)" />
                <path id="conv-island-top" style="fill:url(#conv-island-grad)" />
                <path id="conv-island-hi" fill="none" stroke="white" stroke-opacity="0.55" />
              </svg>
              <div id="conv-plates-layer"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Ringkasan Cepat -->
      <div class="strip-wrap" data-reveal style="--reveal-delay: 180ms;">
        <div class="strip">
          <div><b class="num">{{ $rpMulai }}</b><span>mulai per hari</span></div>
          <div><b>Pembayaran Penuh</b><span>konfirmasi praktis di awal</span></div>
          <div><b>Gratis ongkir</b><span>wilayah sesuai zona / 5 km</span></div>
          <div>
            <b>Menu fleksibel</b>
            <span>custom sebelum checkout{{ $hasDiscount ? ' · ' . $discountLabelText : '' }}</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ 3. CARA PESAN SIMPLE + ANIMASI SCROLL & HOVER ============ -->
  <section class="sect" id="cara-pesan">
    <div class="wrap">
      <header class="sect-h" data-reveal style="--reveal-delay: 0ms;">
        <span class="eyebrow orange">Cara Pesan</span>
        <h2>Empat Langkah, Langsung Makan</h2>
        <p>Alur pemesanan cepat dari pilihan menu hingga paket diantar ke alamatmu.</p>
      </header>

      <div class="steps-grid" id="stepsGrid">
        <article class="step-card" data-reveal style="--reveal-delay: 0ms;">
          <div class="step-head">
            <span class="step-num">01</span>
            <span class="step-tag">Pelanggan</span>
          </div>
          <h3>Pilih Paket &amp; Custom</h3>
          <p>Pilih paket diet, sesuaikan komposisi menu{{ $hasDiscount ? ', nikmati promo & dapatkan diskon aktif' : '' }}, dan isi nomor WA (62xxx).</p>
        </article>

        <article class="step-card" data-reveal style="--reveal-delay: 110ms;">
          <div class="step-head">
            <span class="step-num">02</span>
            <span class="step-tag">Midtrans</span>
          </div>
          <h3>Selesaikan Pembayaran</h3>
          <p>Selesaikan transaksi lewat QRIS, VA, atau e-wallet. Struk digital langsung terbit otomatis.</p>
        </article>

        <article class="step-card" data-reveal style="--reveal-delay: 220ms;">
          <div class="step-head">
            <span class="step-num">03</span>
            <span class="step-tag">Dapur</span>
          </div>
          <h3>Dimasak Sesuai Resep</h3>
          <p>Tim Dapur menyiapkan pesanan sesuai gramasi diet dan mengirim notifikasi siap ke Admin.</p>
        </article>

        <article class="step-card" data-reveal style="--reveal-delay: 330ms;">
          <div class="step-head">
            <span class="step-num">04</span>
            <span class="step-tag">Pengantaran &amp; WA</span>
          </div>
          <h3>Diantar &amp; Kabar WA</h3>
          <p>Pesanan langsung diantar ke alamatmu (gratis ongkir untuk wilayah sesuai zona / 5 km) dan info antar dikirim ke WhatsAppmu.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ============ 4. KATALOG: PILIHAN MENU (PAKET, MAKANAN, MINUMAN) ============ -->
  <section class="sect alt" id="katalog">
    <div class="wrap">
      <header class="sect-h" data-reveal style="--reveal-delay: 0ms;">
        <span class="eyebrow">Katalog FitMeal</span>
        <h2>Pilihan Menu</h2>
        <p>Jelajahi paket langganan diet harian, hidangan makanan sehat, dan minuman segar racikan dapur kami.</p>
      </header>

      <div class="filter-row" data-reveal style="--reveal-delay: 80ms;">
        <div class="filter-bar" role="group" aria-label="Filter kategori katalog">
          <button type="button" class="filter-btn is-active" data-filter="all">Semua</button>
          <button type="button" class="filter-btn" data-filter="paket">Paket</button>
          <button type="button" class="filter-btn" data-filter="makanan">Makanan</button>
          <button type="button" class="filter-btn" data-filter="minuman">Minuman</button>
        </div>

        <div class="days-bar" id="showcaseDaysBar" role="group" aria-label="Durasi hari paket">
          <button type="button" class="day-pill is-active" data-days="1">1 Hari</button>
          <button type="button" class="day-pill" data-days="3">3 Hari</button>
          <button type="button" class="day-pill" data-days="7">7 Hari</button>
          <button type="button" class="day-pill" data-days="14">14 Hari</button>
        </div>
      </div>

      @if(count($showcaseItems) > 0 && $firstPaket)
        <div class="paket-showcase" id="paketShowcase" data-reveal style="--reveal-delay: 120ms;">
          <div class="paket-showcase-left" id="paketShowcaseActiveCol">
            <div class="paket-text-stage" id="paketTextStage">
              <div class="paket-showcase-badge-row">
                <span class="paket-type-pill {{ $firstPaket['cat'] === 'minuman' ? 'is-drink' : '' }}" id="showcaseTypeBadge">
                  {{ $firstPaket['typeLabel'] }}
                </span>
                <span class="paket-cat" id="showcaseCat">{{ $firstPaket['catLabel'] }}</span>
                <span class="paket-discount-tag" id="showcaseDiscount" style="{{ !empty($firstPaket['has_discount']) ? '' : 'display:none;' }}">
                  {{ $firstPaket['discount_text'] ?? 'Dapatkan Diskon' }}
                </span>
              </div>

              <h3 class="paket-showcase-title" id="showcaseTitle">{{ $firstPaket['name'] }}</h3>
              <p class="paket-showcase-desc" id="showcaseDesc">{{ $firstPaket['description'] }}</p>

              <div class="paket-showcase-price-box">
                <span class="paket-showcase-price num" id="showcasePrice" data-rate="{{ $firstPaket['rate'] }}">
                  @if($firstPaket['cat'] === 'paket')
                    Rp {{ number_format($firstPaket['rate'], 0, ',', '.') }}
                  @else
                    {{ $firstPaket['price'] }}
                  @endif
                </span>
                <span class="paket-showcase-meta" id="showcaseMeta">
                  {{ $firstPaket['cat'] === 'paket' ? '1 hari · gratis ongkir zona / 5 km' : 'Disiapkan segar · gratis ongkir zona / 5 km' }}
                </span>
              </div>

              <div class="paket-showcase-actions">
                <a href="{{ $firstPaket['url'] }}" class="btn btn-accent btn-xl" id="showcaseOrderBtn">{{ $firstPaket['ctaText'] }}</a>
                <button type="button" class="btn btn-line btn-xl" id="showcaseDetailBtn" data-open-showcase="0">Lihat Detail</button>
              </div>
            </div>

            <div class="paket-thumbs-row">
              <button type="button" class="paket-nav-arrow" id="paketPrevBtn" aria-label="Geser ke kiri">‹</button>
              <div class="paket-thumbs-strip" id="showcaseThumbs" role="tablist" aria-label="Pilih item katalog">
                @foreach($showcaseItems as $idx => $cp)
                  <button
                    type="button"
                    class="paket-thumb-item {{ $idx === 0 ? 'is-selected' : '' }}"
                    data-showcase-thumb="{{ $idx }}"
                    data-cat="{{ $cp['cat'] }}"
                    aria-label="Pilih {{ $cp['name'] }}"
                    title="{{ $cp['name'] }} ({{ $cp['typeLabel'] }})"
                  >
                    @if(!empty($cp['image']))
                      <img
                        src="{{ $cp['image'] }}"
                        alt="{{ $cp['name'] }}"
                        loading="lazy"
                        decoding="async"
                        onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='grid';"
                      >
                      <span class="paket-thumb-item-fallback" style="display:none;">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($cp['name'], 0, 2)) }}</span>
                    @else
                      <span class="paket-thumb-item-fallback">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($cp['name'], 0, 2)) }}</span>
                    @endif
                  </button>
                @endforeach
              </div>
              <button type="button" class="paket-nav-arrow" id="paketNextBtn" aria-label="Geser ke kanan">›</button>
            </div>
          </div>

          <div class="paket-showcase-right" id="paketShowcasePlateCol">
            <div class="paket-hero-plate-wrap">
              <div class="paket-hero-plate-stage" id="showcasePlateStage">
                <div class="paket-plate-slide" data-active-slide>
                  @if(!empty($firstPaket['image']))
                    <img class="paket-hero-plate-img" src="{{ $firstPaket['image'] }}" alt="{{ $firstPaket['name'] }}" decoding="async" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='grid';">
                    <div class="paket-hero-plate-empty" style="display:none;">{{ $firstPaket['name'] }}</div>
                  @else
                    <div class="paket-hero-plate-empty">{{ $firstPaket['name'] }}</div>
                  @endif
                </div>
              </div>
            </div>

            <div class="paket-showcase-note">
              <span class="paket-showcase-note-dot" aria-hidden="true">i</span>
              <span id="showcaseNote">Menu {{ $firstPaket['name'] }} disiapkan segar · gratis ongkir wilayah sesuai zona / 5 km.</span>
            </div>
          </div>
        </div>

        <div class="paket-empty-filter-box" id="paketEmptyFilterBox" style="display:none;">
          <div class="paket-empty-icon" aria-hidden="true">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
              <path d="m3.3 7 8.7 5 8.7-5"/>
              <path d="M12 22V12"/>
            </svg>
          </div>
          <p>Belum ada item pada kategori ini, tapi kamu tetap bisa jelajahi semua pilihan menu atau buka katalog lengkap.</p>
          <div style="margin-top:18px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
            <button type="button" class="btn btn-line" id="resetFilterAllBtn">Tampilkan Semua</button>
            <a href="{{ $katalogIndexUrl }}" class="btn btn-primary">Buka Katalog Lengkap →</a>
          </div>
        </div>
      @else
        <div class="paket-empty-filter-box">
          <div class="paket-empty-icon" aria-hidden="true">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
              <path d="m3.3 7 8.7 5 8.7-5"/>
              <path d="M12 22V12"/>
            </svg>
          </div>
          <p>Belum ada data paket, makanan, atau minuman yang tersedia di database.</p>
        </div>
      @endif

      <div data-reveal style="--reveal-delay: 140ms;text-align:center;margin-top:28px;">
        <a href="{{ $katalogIndexUrl }}" class="btn btn-primary btn-xl">Lihat Semua Katalog →</a>
      </div>
    </div>
  </section>

  <!-- ============ 5. TESTIMONI PELANGGAN ============ -->
  <section class="sect" id="testimoni">
    <div class="wrap">
      <header class="sect-h" data-reveal style="--reveal-delay: 0ms;">
        <span class="eyebrow orange">Testimoni</span>
        <h2>Kata Pelanggan {{ $f['nama'] ?? 'FitMeal Daily' }}</h2>
        <p>Pengalaman pelanggan yang rutin berlangganan menu diet harian.</p>
      </header>

      <div class="testi-grid">
        <article class="testi-card" data-reveal style="--reveal-delay: 0ms;">
          <div>
            <div class="testi-stars" aria-label="5 dari 5 bintang">★★★★★</div>
            <p class="testi-quote">"Takaran nasinya pas dan ayam panggangnya tetap juicy. Rumahku masuk zona gratis ongkir, jadi makin hemat langganan tiap hari."</p>
          </div>
          <div class="testi-user">
            <span class="testi-avatar" aria-hidden="true">
              <svg class="avatar-svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="12" cy="7.5" r="4"/>
                <path d="M4.5 19.5c0-3.3 3.36-5.5 7.5-5.5s7.5 2.2 7.5 5.5a1 1 0 0 1-1 1h-13a1 1 0 0 1-1-1Z"/>
              </svg>
            </span>
            <div>
              <b>Indriana Putri</b>
              <span>Paket High Protein · 7 Hari</span>
            </div>
          </div>
        </article>

        <article class="testi-card" data-reveal style="--reveal-delay: 110ms;">
          <div>
            <div class="testi-stars" aria-label="5 dari 5 bintang">★★★★★</div>
            <p class="testi-quote">"Begitu makanan selesai dimasak langsung dapat kabar WhatsApp saat diantar. Praktis banget buat jadwal kuliah dan kerja."</p>
          </div>
          <div class="testi-user">
            <span class="testi-avatar" aria-hidden="true">
              <svg class="avatar-svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="12" cy="7.5" r="4"/>
                <path d="M4.5 19.5c0-3.3 3.36-5.5 7.5-5.5s7.5 2.2 7.5 5.5a1 1 0 0 1-1 1h-13a1 1 0 0 1-1-1Z"/>
              </svg>
            </span>
            <div>
              <b>Rizky Pratama</b>
              <span>Paket Low Calorie · 14 Hari</span>
            </div>
          </div>
        </article>

        <article class="testi-card" data-reveal style="--reveal-delay: 220ms;">
          <div>
            <div class="testi-stars" aria-label="5 dari 5 bintang">★★★★★</div>
            <p class="testi-quote">"Bisa ganti karbohidrat sesuai target diet dan struk digitalnya rapi. Menu sayur dan jusnya segar setiap pagi."</p>
          </div>
          <div class="testi-user">
            <span class="testi-avatar" aria-hidden="true">
              <svg class="avatar-svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="12" cy="7.5" r="4"/>
                <path d="M4.5 19.5c0-3.3 3.36-5.5 7.5-5.5s7.5 2.2 7.5 5.5a1 1 0 0 1-1 1h-13a1 1 0 0 1-1-1Z"/>
              </svg>
            </span>
            <div>
              <b>Nadia Safitri</b>
              <span>Paket Plant Based · 7 Hari</span>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ============ 6. LOKASI & KONTAK ============ -->
  <section class="sect alt" id="lokasi">
    <div class="wrap">
      <header class="sect-h" data-reveal style="--reveal-delay: 0ms;">
        <span class="eyebrow">Lokasi &amp; Kontak</span>
        <h2>Temukan {{ $f['nama'] ?? 'FitMeal Daily' }}</h2>
        <p>Hubungi admin untuk informasi katalog, promo, atau jadwal pengiriman.</p>
      </header>

      <div class="loc">
        <div class="loc-info" data-reveal style="--reveal-delay: 0ms;">
          <ul class="loc-list">
            <li>
              <span class="ic" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5A2.5 2.5 0 1 1 14.5 9 2.5 2.5 0 0 1 12 11.5Z"/>
                </svg>
              </span>
              <div>
                <b>{{ $namaLokasi }}</b>
                <span>{{ $alamatFix }}</span>
              </div>
            </li>
            <li>
              <span class="ic" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="9"/>
                  <polyline points="12 7 12 12 15.5 14"/>
                </svg>
              </span>
              <div>
                <b>Jam Operasional</b>
                <span>{{ $f['jam_buka'] ?? 'Buka · Tutup pukul 00.00 WIB' }}</span>
              </div>
            </li>
            <li>
              <span class="ic" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2Zm5.82 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-3 0-1.43.75-2.13 1.02-2.42.27-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2.01.89 2.16.07.14.12.31.02.5-.1.19-.15.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.12.58.17.29.75 1.24 1.61 2.01 1.11.99 2.04 1.29 2.33 1.44.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.27.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.69-.17 1.37Z"/>
                </svg>
              </span>
              <div>
                <b>WhatsApp</b>
                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">+{{ $wa }}</a>
              </div>
            </li>
            <li>
              <span class="ic" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="4" width="20" height="16" rx="2.5"/>
                  <path d="m22 6.5-10 6.5L2 6.5"/>
                </svg>
              </span>
              <div>
                <b>Email</b>
                <a href="mailto:{{ $f['email'] ?? 'halo@fitmealdaily.id' }}">{{ $f['email'] ?? 'halo@fitmealdaily.id' }}</a>
              </div>
            </li>
          </ul>

          <div class="loc-acts">
            <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo ' . ($f['nama'] ?? 'FitMeal Daily') . ', saya ingin bertanya tentang katalog katering.') }}" target="_blank" rel="noopener" class="btn btn-wa">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2Zm5.82 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-3 0-1.43.75-2.13 1.02-2.42.27-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2.01.89 2.16.07.14.12.31.02.5-.1.19-.15.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.12.58.17.29.75 1.24 1.61 2.01 1.11.99 2.04 1.29 2.33 1.44.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.27.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.69-.17 1.37Z"/>
              </svg>
              <span>Chat WhatsApp</span>
            </a>
            <a href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($qMap) }}" target="_blank" rel="noopener" class="btn btn-line">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/>
                <line x1="9" y1="3" x2="9" y2="18"/>
                <line x1="15" y1="6" x2="15" y2="21"/>
              </svg>
              <span>Buka di Maps</span>
            </a>
          </div>
        </div>

        <div class="loc-map" data-reveal style="--reveal-delay: 120ms;">
          <iframe title="Peta lokasi {{ $namaLokasi }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                  src="https://www.google.com/maps?q={{ rawurlencode($qMap) }}&output=embed"></iframe>
        </div>
      </div>
    </div>
  </section>

  <!-- MODAL DETAIL PIRING (HIJAU TANPA BLUR) -->
  <div id="conv-dialog" class="conv-dialog" role="dialog" aria-modal="true" aria-labelledby="conv-dlg-title" hidden>
    <div class="conv-dlg-backdrop" data-close></div>
    <div class="conv-dlg-card">
      <button type="button" id="conv-dlg-close" class="conv-dlg-close" aria-label="Tutup">Tutup ✕</button>
      <div id="conv-dlg-fig" class="conv-dlg-fig">
        <img id="conv-dlg-img" src="" alt="" draggable="false" onerror="this.style.display='none'">
        <span id="conv-dlg-ring" class="conv-dlg-ring" aria-hidden="true"></span>
      </div>
      <div class="conv-dlg-body">
        <p class="conv-dlg-idx"><span id="conv-dlg-dot" class="conv-chip-dot"></span><span id="conv-dlg-num">01 / 01</span></p>
        <h3 id="conv-dlg-title"></h3>
        <p id="conv-dlg-desc"></p>
        <ul id="conv-dlg-details" class="conv-dlg-chips"></ul>
        <div class="conv-dlg-foot">
          <p id="conv-dlg-price" class="conv-dlg-price num"></p>
          <a id="conv-dlg-cta" href="{{ $katalogIndexUrl }}" class="btn btn-accent">Pesan Sekarang</a>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  (function () {
    const BELT_ITEMS = @json($beltItems);
    const SHOWCASE_ITEMS = @json($showcaseItems);

    /* ================= SMOOTH SCROLL ANTAR SECTION ================= */
    const navLinks = Array.from(document.querySelectorAll("[data-nav-scroll]"));
    const trackedSections = Array.from(document.querySelectorAll("section[id]"));
    let jumpTimer = null;
    let scrollRafId = null;

    function easeInOutCubic(t) {
      return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    function smoothScrollToY(targetY, duration = 680) {
      if (scrollRafId) {
        cancelAnimationFrame(scrollRafId);
        scrollRafId = null;
      }
      const startY = window.scrollY;
      const deltaY = targetY - startY;
      if (Math.abs(deltaY) < 2) {
        window.scrollTo(0, targetY);
        return;
      }
      const startTime = performance.now();
      function step(now) {
        const elapsed = now - startTime;
        const progress = Math.min(1, elapsed / duration);
        window.scrollTo(0, Math.round(startY + deltaY * easeInOutCubic(progress)));
        if (progress < 1) {
          scrollRafId = requestAnimationFrame(step);
        } else {
          scrollRafId = null;
        }
      }
      scrollRafId = requestAnimationFrame(step);
    }

    function triggerSectionJump(targetId) {
      const el = document.querySelector(targetId);
      if (!el) return;
      document.body.classList.add("is-jumping");
      clearTimeout(jumpTimer);
      jumpTimer = setTimeout(() => {
        document.body.classList.remove("is-jumping");
      }, 460);

      const navOffset = 84;
      const top = Math.max(0, el.getBoundingClientRect().top + window.scrollY - navOffset);
      smoothScrollToY(top, 700);
    }

    navLinks.forEach((link) => {
      link.addEventListener("click", (e) => {
        const href = link.getAttribute("href");
        const hashIndex = href ? href.indexOf("#") : -1;
        if (hashIndex !== -1) {
          const hashTarget = href.slice(hashIndex);
          const targetEl = document.querySelector(hashTarget);
          if (targetEl) {
            e.preventDefault();
            closeDishModal();
            triggerSectionJump(hashTarget);
          }
        }
      });
    });

    function syncActiveNav() {
      const scrollPos = window.scrollY + 150;
      let currentId = "heroFitmeal";
      trackedSections.forEach((sec) => {
        if (sec.offsetTop <= scrollPos) {
          currentId = sec.id;
        }
      });
      navLinks.forEach((a) => {
        const href = a.getAttribute("href") || "";
        const isMatch = href.endsWith("#" + currentId);
        if (!a.classList.contains("fm-nav-btn")) {
          a.classList.toggle("is-current", isMatch);
        }
      });
    }

    window.addEventListener("scroll", syncActiveNav, { passive: true });
    syncActiveNav();

    /* ================= MODAL DETAIL MENU ================= */
    const dlg = document.getElementById("conv-dialog");
    const dlgClose = document.getElementById("conv-dlg-close");
    const dlgImg = document.getElementById("conv-dlg-img");
    const dlgRing = document.getElementById("conv-dlg-ring");
    const dlgDot = document.getElementById("conv-dlg-dot");
    const dlgNum = document.getElementById("conv-dlg-num");
    const dlgTitle = document.getElementById("conv-dlg-title");
    const dlgDesc = document.getElementById("conv-dlg-desc");
    const dlgDetails = document.getElementById("conv-dlg-details");
    const dlgPrice = document.getElementById("conv-dlg-price");
    const dlgCta = document.getElementById("conv-dlg-cta");
    let isDialogOpen = false;
    let onDialogCloseCallback = null;

    function openDishModal(item, idx, totalCount, onCloseCb) {
      if (!item || !dlg) return;
      isDialogOpen = true;
      onDialogCloseCallback = onCloseCb || null;
      dlgNum.textContent = `${String(idx + 1).padStart(2, "0")} / ${String(totalCount).padStart(2, "0")} · ${(item.typeLabel || "Katalog").toUpperCase()}`;
      dlgTitle.textContent = item.name;
      dlgDesc.textContent = item.description || "";
      dlgPrice.textContent = item.price;
      dlgCta.href = item.url;
      dlgCta.textContent = item.cat === "paket" ? "Pesan Paket" : "Pesan Menu";
      dlgRing.className = `conv-dlg-ring t${item.tier}`;
      dlgDot.className = `conv-chip-dot t${item.tier}`;

      if (item.image) {
        dlgImg.src = item.image;
        dlgImg.alt = item.name;
        dlgImg.style.display = "block";
      } else {
        dlgImg.removeAttribute("src");
        dlgImg.alt = "";
        dlgImg.style.display = "none";
      }

      dlgDetails.innerHTML = "";
      (item.details || []).forEach((d) => {
        const li = document.createElement("li");
        li.textContent = d;
        if (item.discount_text && d === item.discount_text) {
          li.classList.add("is-discount");
        }
        dlgDetails.appendChild(li);
      });
      dlg.hidden = false;
      document.body.style.overflow = "hidden";
      requestAnimationFrame(() => dlg.classList.add("is-open"));
      dlgClose.focus();
    }

    function closeDishModal() {
      if (!isDialogOpen) return;
      dlg.classList.remove("is-open");
      isDialogOpen = false;
      document.body.style.overflow = "";
      setTimeout(() => {
        if (!isDialogOpen) dlg.hidden = true;
      }, 200);
      if (typeof onDialogCloseCallback === "function") {
        onDialogCloseCallback();
        onDialogCloseCallback = null;
      }
    }

    dlg?.addEventListener("click", (e) => {
      if (e.target.hasAttribute("data-close")) closeDishModal();
    });
    dlgClose?.addEventListener("click", closeDishModal);
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && isDialogOpen) closeDishModal();
    });

    document.querySelectorAll("[data-open-showcase]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const idx = parseInt(btn.getAttribute("data-open-showcase"), 10);
        openDishModal(SHOWCASE_ITEMS[idx], idx, SHOWCASE_ITEMS.length);
      });
    });

    /* ================= 1. HERO UTAMA: FITMEAL DAILY 3D TUNNEL (6 PAKET) ================= */
    const hero = document.getElementById("heroFitmeal");
    const plane = document.getElementById("tunnelPlane");
    const center = document.getElementById("tunnelCenter");
    const hint = document.getElementById("tunnelHint");
    const reducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (hero && plane && center && hint && BELT_ITEMS.length > 0) {
      const tunnelPool = BELT_ITEMS.length >= 6
        ? BELT_ITEMS
        : Array.from({ length: 6 }, (_, k) => BELT_ITEMS[k % BELT_ITEMS.length]);

      const cards = tunnelPool.concat(tunnelPool.slice(0, 3)).map((item, i) => {
        const goldenAngle = i * 137.5 * (Math.PI / 180);
        const radiusFactorX = 0.28 + (i % 3) * 0.08;
        const radiusFactorY = 0.26 + (i % 2) * 0.09;
        const rotationZ = (i % 2 === 0 ? 1 : -1) * (3 + (i % 5) * 2);
        const dishIdx = i % BELT_ITEMS.length;

        const el = document.createElement("div");
        el.className = "tunnel-card";
        el.style.zIndex = String(i + 1);
        const mediaHtml = item.image
          ? `<img src="${item.image}" alt="${item.name}" draggable="false" loading="eager" decoding="async" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='grid';" /><div class="paket-hero-plate-empty" style="display:none;">${item.name}</div>`
          : `<div class="paket-hero-plate-empty">${item.name}</div>`;
        el.innerHTML = `
          ${mediaHtml}
          <div class="tunnel-label"><span>${item.name}</span></div>
        `;
        el.addEventListener("click", () => {
          openDishModal(BELT_ITEMS[dishIdx], dishIdx, BELT_ITEMS.length);
        });
        plane.appendChild(el);

        return {
          el,
          index: i,
          angleCos: Math.cos(goldenAngle),
          angleSin: Math.sin(goldenAngle),
          radiusFactorX,
          radiusFactorY,
          rotationZ
        };
      });

      let stageW = window.innerWidth;
      let stageH = window.innerHeight;
      let isMobile = stageW < 768;

      function updateSize() {
        stageW = hero.clientWidth || window.innerWidth;
        stageH = hero.clientHeight || window.innerHeight;
        isMobile = stageW < 768;
        hero.style.perspective = isMobile ? "900px" : "1200px";
      }

      updateSize();
      window.addEventListener("resize", updateSize);

      let rawProgress = 0.16;
      let smoothProgress = 0.16;
      let targetPtrX = 0;
      let targetPtrY = 0;
      let ptrX = 0;
      let ptrY = 0;
      let touchStartY = 0;

      if (!reducedMotion) {
        window.addEventListener("pointermove", (e) => {
          targetPtrX = (e.clientX / window.innerWidth - 0.5) * 2;
          targetPtrY = (e.clientY / window.innerHeight - 0.5) * 2;
        }, { passive: true });
      }

      hero.addEventListener("wheel", (e) => {
        const next = rawProgress + e.deltaY * 0.00085;
        if (next >= 0 && next <= 1) {
          e.preventDefault();
          rawProgress = next;
        }
      }, { passive: false });

      hero.addEventListener("touchstart", (e) => {
        if (e.touches.length > 0) touchStartY = e.touches[0].clientY;
      }, { passive: true });

      hero.addEventListener("touchmove", (e) => {
        if (e.touches.length > 0) {
          const dy = touchStartY - e.touches[0].clientY;
          touchStartY = e.touches[0].clientY;
          rawProgress = Math.min(1, Math.max(0, rawProgress + dy * 0.0022));
        }
      }, { passive: true });

      const clamp01 = (v) => Math.max(0, Math.min(1, v));
      const lerp = (a, b, t) => a + (b - a) * t;

      function renderHero() {
        smoothProgress += (rawProgress - smoothProgress) * 0.085;
        ptrX += (targetPtrX - ptrX) * 0.075;
        ptrY += (targetPtrY - ptrY) * 0.075;

        const farZ = isMobile ? -1200 : -1700;
        const nearZ = isMobile ? 360 : 520;
        const cardW = isMobile
          ? Math.max(130, Math.min(180, stageW * 0.38))
          : Math.max(190, Math.min(285, stageW * 0.19));
        const panStrength = isMobile ? 22 : 48;
        const staggerSpan = 0.55;
        const total = cards.length;

        for (let i = 0; i < total; i++) {
          const c = cards[i];
          const start = (c.index / total) * (1 - staggerSpan);
          const end = start + staggerSpan;
          const localP = clamp01((smoothProgress - start) / (end - start));
          const z = lerp(farZ, nearZ, localP);

          let opacity = 1;
          if (localP < 0.18) opacity = localP / 0.18;
          else if (localP > 0.82) opacity = Math.max(0, (0.98 - localP) / 0.16);

          const baseX = c.angleCos * (stageW * c.radiusFactorX);
          const baseY = c.angleSin * (stageH * c.radiusFactorY);
          const offsetX = baseX - ptrX * panStrength;
          const offsetY = baseY - ptrY * panStrength;

          c.el.style.width = `${cardW}px`;
          c.el.style.opacity = opacity.toFixed(3);
          c.el.style.transform =
            `translate3d(calc(-50% + ${offsetX.toFixed(1)}px), calc(-50% + ${offsetY.toFixed(1)}px), ${z.toFixed(1)}px) rotateZ(${c.rotationZ}deg)`;
        }

        const titleScale = smoothProgress < 0.5
          ? lerp(0.78, 1.0, smoothProgress / 0.5)
          : lerp(1.0, 1.32, (smoothProgress - 0.5) / 0.5);

        let titleOpacity = 1;
        if (smoothProgress < 0.12) titleOpacity = lerp(0.4, 1, smoothProgress / 0.12);
        else if (smoothProgress > 0.72) titleOpacity = Math.max(0, 1 - (smoothProgress - 0.72) / 0.28);

        center.style.transform = `translate3d(${(-ptrX * 10).toFixed(1)}px, ${(-ptrY * 10).toFixed(1)}px, 0) scale(${titleScale.toFixed(3)})`;
        center.style.opacity = titleOpacity.toFixed(3);
        hint.style.opacity = Math.max(0, 1 - smoothProgress / 0.14).toFixed(3);

        requestAnimationFrame(renderHero);
      }

      requestAnimationFrame(renderHero);
    }

    /* ================= SCROLL REVEAL ================= */
    const revealEls = Array.from(document.querySelectorAll("[data-reveal]"));

    function showElementSmooth(el) {
      if (!el || el.classList.contains("is-revealed")) return;
      requestAnimationFrame(() => {
        el.classList.add("is-revealed");
      });
    }

    if (reducedMotion || !("IntersectionObserver" in window)) {
      revealEls.forEach((el) => el.classList.add("is-revealed"));
    } else {
      const revealObserver = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting || entry.boundingClientRect.top < window.innerHeight) {
            showElementSmooth(entry.target);
            obs.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.08,
        rootMargin: "0px 0px -30px 0px"
      });

      revealEls.forEach((el) => revealObserver.observe(el));

      window.addEventListener("scroll", () => {
        const vh = window.innerHeight || 800;
        revealEls.forEach((el) => {
          if (el.classList.contains("is-revealed")) return;
          if (el.getBoundingClientRect().top < vh * 0.92) {
            showElementSmooth(el);
            revealObserver.unobserve(el);
          }
        });
      }, { passive: true });
    }

    /* ================= SHOWCASE PILIHAN MENU (PAKET, MAKANAN, MINUMAN) ================= */
    const filterBtns = Array.from(document.querySelectorAll(".filter-btn"));
    const daysBar = document.getElementById("showcaseDaysBar");
    const dayPills = Array.from(document.querySelectorAll(".days-bar .day-pill"));
    const thumbBtns = Array.from(document.querySelectorAll("[data-showcase-thumb]"));
    const prevBtn = document.getElementById("paketPrevBtn");
    const nextBtn = document.getElementById("paketNextBtn");
    const showcaseWrap = document.getElementById("paketShowcase");
    const emptyFilterBox = document.getElementById("paketEmptyFilterBox");
    const resetFilterAllBtn = document.getElementById("resetFilterAllBtn");

    const paketTextStage = document.getElementById("paketTextStage");
    const showcaseTypeBadgeEl = document.getElementById("showcaseTypeBadge");
    const showcaseCatEl = document.getElementById("showcaseCat");
    const showcaseDiscountEl = document.getElementById("showcaseDiscount");
    const showcaseTitleEl = document.getElementById("showcaseTitle");
    const showcaseDescEl = document.getElementById("showcaseDesc");
    const showcasePriceEl = document.getElementById("showcasePrice");
    const showcaseMetaEl = document.getElementById("showcaseMeta");
    const showcaseOrderBtn = document.getElementById("showcaseOrderBtn");
    const showcaseDetailBtn = document.getElementById("showcaseDetailBtn");
    const showcaseNoteEl = document.getElementById("showcaseNote");
    const plateStage = document.getElementById("showcasePlateStage");

    let activeDays = 1;
    let activeShowcaseIdx = 0;

    const fmtRp = (n) => "Rp " + Math.round(n).toLocaleString("id-ID");

    function createSlideNode(item) {
      const slide = document.createElement("div");
      slide.className = "paket-plate-slide";

      if (item && item.image) {
        const img = document.createElement("img");
        img.className = "paket-hero-plate-img";
        img.src = item.image;
        img.alt = item.name || "";
        img.decoding = "async";

        const fallback = document.createElement("div");
        fallback.className = "paket-hero-plate-empty";
        fallback.style.display = "none";
        fallback.textContent = item.name || "";

        img.onerror = function () {
          img.style.display = "none";
          fallback.style.display = "grid";
        };

        slide.appendChild(img);
        slide.appendChild(fallback);
      } else {
        const empty = document.createElement("div");
        empty.className = "paket-hero-plate-empty";
        empty.textContent = (item && item.name) || "";
        slide.appendChild(empty);
      }

      return slide;
    }

    function applyTextContent(item, idx) {
      if (!item) return;

      const isPaket = item.cat === "paket";
      const isDrink = item.cat === "minuman";

      if (showcaseTypeBadgeEl) {
        showcaseTypeBadgeEl.textContent = item.typeLabel || "Paket";
        showcaseTypeBadgeEl.classList.toggle("is-drink", isDrink);
      }
      if (showcaseCatEl) showcaseCatEl.textContent = item.catLabel || "";
      if (showcaseDiscountEl) {
        if (item.has_discount) {
          showcaseDiscountEl.textContent = item.discount_text || "Dapatkan Diskon";
          showcaseDiscountEl.style.display = "";
        } else {
          showcaseDiscountEl.style.display = "none";
        }
      }
      if (showcaseTitleEl) showcaseTitleEl.textContent = item.name || "";
      if (showcaseDescEl) showcaseDescEl.textContent = item.description || "";

      if (daysBar) {
        daysBar.classList.toggle("is-disabled", !isPaket);
      }

      if (showcasePriceEl) {
        showcasePriceEl.setAttribute("data-rate", String(item.rate || 0));
        if (isPaket) {
          showcasePriceEl.textContent = fmtRp((item.rate || 0) * activeDays);
        } else {
          showcasePriceEl.textContent = item.price || "Menu Paket";
        }
      }

      if (showcaseMetaEl) {
        showcaseMetaEl.textContent = isPaket
          ? `${activeDays} hari · gratis ongkir zona / 5 km`
          : `Disiapkan segar · gratis ongkir zona / 5 km`;
      }

      if (showcaseOrderBtn) {
        showcaseOrderBtn.href = item.url || "#";
        showcaseOrderBtn.textContent = item.ctaText || (isPaket ? "Pesan Paket →" : "Pesan Menu →");
      }
      if (showcaseDetailBtn) showcaseDetailBtn.setAttribute("data-open-showcase", String(idx));
      if (showcaseNoteEl) {
        showcaseNoteEl.textContent = `Menu ${item.name} disiapkan segar · gratis ongkir wilayah sesuai zona / 5 km.`;
      }
    }

    function setShowcaseIdx(nextIdx, explicitDir = null) {
      const item = SHOWCASE_ITEMS[nextIdx];
      if (!item) return;

      const prevIdx = activeShowcaseIdx;
      activeShowcaseIdx = nextIdx;
      applyTextContent(item, nextIdx);

      thumbBtns.forEach((btn) => {
        const isSel = parseInt(btn.getAttribute("data-showcase-thumb"), 10) === nextIdx;
        btn.classList.toggle("is-selected", isSel);
        if (isSel) {
          btn.scrollIntoView({ behavior: "smooth", block: "nearest", inline: "center" });
        }
      });

      const dir = explicitDir || (nextIdx < prevIdx ? "left" : "right");
      const inAnimClass = dir === "left" ? "anim-in-left" : "anim-in-right";
      const outAnimClass = dir === "left" ? "anim-out-left" : "anim-out-right";

      if (paketTextStage && !reducedMotion && prevIdx !== nextIdx) {
        paketTextStage.classList.remove("anim-in-left", "anim-in-right");
        void paketTextStage.offsetWidth;
        paketTextStage.classList.add(inAnimClass);
      }

      if (!plateStage) return;

      const existingSlides = Array.from(plateStage.querySelectorAll(".paket-plate-slide"));
      const incomingSlide = createSlideNode(item);

      if (reducedMotion || prevIdx === nextIdx || existingSlides.length === 0) {
        plateStage.innerHTML = "";
        incomingSlide.setAttribute("data-active-slide", "");
        plateStage.appendChild(incomingSlide);
        return;
      }

      existingSlides.forEach((oldSlide) => {
        oldSlide.removeAttribute("data-active-slide");
        oldSlide.classList.remove("anim-in-left", "anim-in-right", "anim-out-left", "anim-out-right");
        oldSlide.classList.add(outAnimClass);
        setTimeout(() => {
          if (oldSlide.parentNode) oldSlide.parentNode.removeChild(oldSlide);
        }, 680);
      });

      incomingSlide.setAttribute("data-active-slide", "");
      plateStage.appendChild(incomingSlide);
      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          incomingSlide.classList.add(inAnimClass);
        });
      });
    }

    function refreshShowcasePrices() {
      const item = SHOWCASE_ITEMS[activeShowcaseIdx];
      if (!item || item.cat !== "paket" || !showcasePriceEl) return;
      const rate = parseInt(showcasePriceEl.getAttribute("data-rate") || "0", 10);
      showcasePriceEl.textContent = fmtRp(rate * activeDays);
      if (showcaseMetaEl) {
        showcaseMetaEl.textContent = `${activeDays} hari · gratis ongkir zona / 5 km`;
      }
    }

    function getVisibleIndices() {
      return thumbBtns
        .filter((b) => !b.classList.contains("is-hidden"))
        .map((b) => parseInt(b.getAttribute("data-showcase-thumb"), 10));
    }

    function stepShowcase(stepDir) {
      const visible = getVisibleIndices();
      if (!visible.length) return;
      const curPos = visible.indexOf(activeShowcaseIdx);
      const basePos = curPos >= 0 ? curPos : 0;
      const nextPos = (basePos + stepDir + visible.length) % visible.length;
      const dir = stepDir < 0 ? "left" : "right";
      setShowcaseIdx(visible[nextPos], dir);
    }

    thumbBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const idx = parseInt(btn.getAttribute("data-showcase-thumb"), 10);
        if (idx === activeShowcaseIdx) return;
        const dir = idx < activeShowcaseIdx ? "left" : "right";
        setShowcaseIdx(idx, dir);
      });
    });

    prevBtn?.addEventListener("click", () => {
      stepShowcase(-1);
    });

    nextBtn?.addEventListener("click", () => {
      stepShowcase(1);
    });

    function applyCategoryFilter(filterVal) {
      filterBtns.forEach((b) => {
        b.classList.toggle("is-active", b.getAttribute("data-filter") === filterVal);
      });

      let firstMatchingIdx = null;
      thumbBtns.forEach((tBtn) => {
        const tCat = tBtn.getAttribute("data-cat");
        const match = filterVal === "all" || tCat === filterVal;
        tBtn.classList.toggle("is-hidden", !match);
        if (match && firstMatchingIdx === null) {
          firstMatchingIdx = parseInt(tBtn.getAttribute("data-showcase-thumb"), 10);
        }
      });

      if (firstMatchingIdx !== null) {
        if (showcaseWrap) showcaseWrap.style.display = "";
        if (emptyFilterBox) emptyFilterBox.style.display = "none";
        setShowcaseIdx(firstMatchingIdx);
      } else {
        if (showcaseWrap) showcaseWrap.style.display = "none";
        if (emptyFilterBox) emptyFilterBox.style.display = "flex";
      }
    }

    filterBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        applyCategoryFilter(btn.getAttribute("data-filter") || "all");
      });
    });

    resetFilterAllBtn?.addEventListener("click", () => {
      applyCategoryFilter("all");
    });

    dayPills.forEach((pill) => {
      pill.addEventListener("click", () => {
        dayPills.forEach((p) => p.classList.remove("is-active"));
        pill.classList.add("is-active");
        activeDays = parseInt(pill.getAttribute("data-days"), 10) || 1;
        refreshShowcasePrices();
      });
    });

    if (SHOWCASE_ITEMS.length > 0) {
      applyTextContent(SHOWCASE_ITEMS[0], 0);
      if (plateStage) {
        plateStage.innerHTML = "";
        const initialSlide = createSlideNode(SHOWCASE_ITEMS[0]);
        initialSlide.setAttribute("data-active-slide", "");
        plateStage.appendChild(initialSlide);
      }
    }

    /* ================= CONVEYOR BELT (6 MENU PAKET) ================= */
    const convSection = document.getElementById("conv-hero");
    const stage = document.getElementById("conv-stage");
    const platesLayer = document.getElementById("conv-plates-layer");
    const svg = document.getElementById("conv-svg");
    const beltPathEl = document.getElementById("conv-belt-path");
    const sidePathEl = document.getElementById("conv-side-path");
    const islandTopEl = document.getElementById("conv-island-top");

    if (convSection && stage && platesLayer && svg && BELT_ITEMS.length) {
      const SPACING = 1.55, CURVE = 0.95, BAND = 1.22, TILT = 0.8, SLAT = 0.34;
      const LIFT_Y = -6, LIFT_SCALE = 0.08, BACK_SHADE = 0.06, CHIP_ROOM = 34;

      const plates = BELT_ITEMS.map((item, i) => {
        const btn = document.createElement("button");
        btn.type = "button";
        btn.className = "conv-plate";
        btn.dataset.dish = String(i);
        btn.tabIndex = i === 0 ? 0 : -1;
        btn.setAttribute("aria-label", `${item.name}, ${item.price}`);
        btn.setAttribute("aria-haspopup", "dialog");
        const dishMedia = item.image
          ? `<img src="${item.image}" alt="" draggable="false" loading="lazy" decoding="async" class="conv-plate-img" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='grid';"><span class="conv-plate-placeholder" style="display:none;">${(item.name || "FM").slice(0, 2).toUpperCase()}</span>`
          : `<span class="conv-plate-placeholder">${(item.name || "FM").slice(0, 2).toUpperCase()}</span>`;
        btn.innerHTML = `
          <span class="conv-plate-shadow" aria-hidden="true"><span data-shadow></span></span>
          <span class="conv-plate-lift" data-lift>
            <span class="conv-plate-base" aria-hidden="true"></span>
            ${dishMedia}
            <span class="conv-plate-shade" data-shade aria-hidden="true"></span>
            <span class="conv-plate-ring t${item.tier}" aria-hidden="true"></span>
          </span>
          <span class="conv-plate-chip" aria-hidden="true">
            <span>${item.name}</span>
            <span class="price num">${item.price}</span>
          </span>
        `;
        platesLayer.appendChild(btn);
        return btn;
      });

      const lifts = plates.map((p) => p.querySelector("[data-lift]"));
      const shades = plates.map((p) => p.querySelector("[data-shade]"));
      const shadows = plates.map((p) => p.querySelector("[data-shadow]"));

      let geo = null;
      let active = null;
      let isModalOpen = false;
      let hoverBeltCount = 0;
      let hoverPlateIdx = null;

      const sim = {
        offset: 0,
        v: 32,
        lift: [],
        vlift: [],
        z: [],
        raf: 0,
        last: 0,
        visible: true,
        init: false,
        l: 0,
        center: 0
      };

      const clamp = (v, mn, mx) => Math.max(mn, Math.min(mx, v));

      function isConveyorPaused() {
        return isModalOpen || hoverBeltCount > 0 || hoverPlateIdx !== null;
      }

      function along(g, u) {
        const s = g.s, r = g.r;
        let t = ((u % g.l) + g.l) % g.l;
        if (t < s) return { x: s / 2 - t, z: r, nx: 0, nz: 1, tx: -1, tz: 0 };
        t -= s;
        const arc = Math.PI * r;
        if (t < arc) {
          const f = t / r, sn = Math.sin(f), cs = Math.cos(f);
          return { x: -s / 2 - r * sn, z: r * cs, nx: -sn, nz: cs, tx: -cs, tz: -sn };
        }
        t -= arc;
        if (t < s) return { x: -s / 2 + t, z: -r, nx: 0, nz: -1, tx: 1, tz: 0 };
        t -= s;
        const f2 = Math.min(Math.PI, t / r), sn2 = Math.sin(f2), cs2 = Math.cos(f2);
        return { x: s / 2 + r * sn2, z: -r * cs2, nx: sn2, nz: -cs2, tx: cs2, tz: sn2 };
      }

      function project(g, x, z) {
        const k = g.a + g.b * z;
        return { x: g.cx + x * k, y: g.ym + TILT * (g.a * z + (g.b * z * z) / 2), k };
      }

      function makeGeo(width, n, d, kb) {
        const l = Math.max(1, n) * SPACING * d;
        const r = Math.min(CURVE * d, l / (2 * Math.PI));
        const s = Math.max(0, (l - 2 * Math.PI * r) / 2);
        const g = {
          width, height: 0, d, r, s, l,
          pitch: l / Math.max(1, n),
          n: Math.max(1, n),
          kb, cx: width / 2, ym: 0,
          a: (1 + kb) / 2,
          b: (1 - kb) / (2 * r),
          band: BAND * d,
          slats: Math.max(10, Math.round(l / (SLAT * d))),
          side: Math.max(3, d * 0.07),
          edgeTop: 0
        };
        let top = Infinity, bottom = -Infinity, edge = Infinity;
        for (let j = 0; j < 120; j++) {
          const p = along(g, (j / 120) * l);
          const rim = project(g, p.x + (p.nx * g.band) / 2, p.z + (p.nz * g.band) / 2);
          const plate = project(g, p.x, p.z);
          const half = (plate.k * d * TILT) / 2;
          edge = Math.min(edge, rim.y);
          top = Math.min(top, rim.y, plate.y + (LIFT_Y / 100) * half * 2 - half * (1 + LIFT_SCALE) - CHIP_ROOM);
          bottom = Math.max(bottom, rim.y + g.side + d * 0.06, plate.y + half + d * 0.08);
        }
        g.ym = Math.ceil(-top) + 2;
        g.height = Math.ceil(bottom - top) + 4;
        g.edgeTop = edge + g.ym;
        return g;
      }

      function halfSpan(g) {
        let span = 0;
        for (let j = 0; j < 120; j++) {
          const p = along(g, (j / 120) * g.l);
          const rim = project(g, p.x + (p.nx * g.band) / 2, p.z + (p.nz * g.band) / 2);
          const plate = project(g, p.x, p.z);
          span = Math.max(span, Math.abs(rim.x - g.cx) + 3, Math.abs(plate.x - g.cx) + (plate.k * g.d * (1 + LIFT_SCALE)) / 2);
        }
        return span;
      }

      function edgePath(g, offset) {
        let d = "";
        const steps = 168;
        for (let j = 0; j < steps; j++) {
          const p = along(g, (j / steps) * g.l);
          const q = project(g, p.x + p.nx * offset, p.z + p.nz * offset);
          d += `${j ? "L" : "M"}${q.x.toFixed(1)} ${q.y.toFixed(1)}`;
        }
        return `${d}Z`;
      }

      function slatPath(g, offset, shift) {
        const half = g.band * 0.46, pitch = g.l / g.slats, bulge = pitch * 0.2;
        let d = "";
        for (let j = 0; j < g.slats; j++) {
          const p = along(g, offset + shift + j * pitch);
          const inner = project(g, p.x - p.nx * half, p.z - p.nz * half);
          const outer = project(g, p.x + p.nx * half, p.z + p.nz * half);
          const mid = project(g, p.x + p.tx * bulge, p.z + p.tz * bulge);
          d += `M${inner.x.toFixed(1)} ${inner.y.toFixed(1)}Q${(2 * mid.x - (inner.x + outer.x) / 2).toFixed(1)} ${(2 * mid.y - (inner.y + outer.y) / 2).toFixed(1)} ${outer.x.toFixed(1)} ${outer.y.toFixed(1)}`;
        }
        return d;
      }

      function pose(g, offset, i) {
        const p = along(g, offset - i * g.pitch);
        const q = project(g, p.x, p.z);
        return { x: q.x, y: q.y, k: q.k, depth: (p.z + g.r) / (2 * g.r) };
      }

      function paintAll() {
        if (!geo) return;
        for (let i = 0; i < BELT_ITEMS.length; i++) {
          const q = pose(geo, sim.offset, i);
          const e = sim.lift[i] || 0;
          const btn = plates[i];
          btn.style.transform = `translate3d(${(q.x - geo.d / 2).toFixed(2)}px,${(q.y - (geo.d * TILT) / 2).toFixed(2)}px,0) scale(${q.k.toFixed(4)})`;
          const z = i === active ? 2000 : 100 + Math.round(q.y);
          if (sim.z[i] !== z) {
            sim.z[i] = z;
            btn.style.zIndex = String(z);
          }
          if (lifts[i]) {
            lifts[i].style.transform = `translateY(${(LIFT_Y * e).toFixed(3)}%) scale(${(1 + LIFT_SCALE * e).toFixed(4)})`;
          }
          if (shades[i]) {
            shades[i].style.opacity = (BACK_SHADE * clamp(1 - q.depth, 0, 1) * (1 - 0.7 * clamp(e, 0, 1))).toFixed(3);
          }
          if (shadows[i]) {
            shadows[i].style.transform = `translate3d(0,${(geo.d * TILT * 0.05 * e).toFixed(2)}px,0) scale(${(1 + 0.14 * e).toFixed(3)})`;
            shadows[i].style.opacity = (1 - 0.5 * clamp(e, 0, 1)).toFixed(3);
          }
        }
        document.getElementById("conv-seam").setAttribute("d", slatPath(geo, sim.offset, 0));
        document.getElementById("conv-glint").setAttribute("d", slatPath(geo, sim.offset, -Math.max(1.4, geo.d * 0.024)));
        sim.center = ((Math.round((sim.offset - geo.s / 2) / geo.pitch) % geo.n) + geo.n) % geo.n;
      }

      function setActive(next) {
        active = next;
        plates.forEach((btn, idx) => {
          btn.classList.toggle("is-active", idx === active);
          btn.tabIndex = idx === (active !== null ? active : sim.center) ? 0 : -1;
        });
        kick();
      }

      function kick() {
        if (sim.raf || !sim.visible) return;
        sim.last = 0;
        sim.raf = requestAnimationFrame(tick);
      }

      function tick(now) {
        sim.raf = 0;
        if (!geo || !sim.visible) {
          sim.last = 0;
          return;
        }
        const dt = sim.last ? clamp((now - sim.last) / 1000, 0, 0.25) : 1 / 60;
        sim.last = now;
        const steps = Math.max(1, Math.ceil(dt / 0.017));
        const h = dt / steps;

        const shouldStop = isConveyorPaused();
        const cruise = shouldStop ? 0 : 32;

        for (let s = 0; s < steps; s++) {
          if (shouldStop) {
            sim.v *= Math.exp(-12 * h);
            if (Math.abs(sim.v) < 0.02) sim.v = 0;
          } else {
            let err = sim.v - cruise;
            if (Math.abs(err) > Math.max(6, cruise * 0.5)) {
              err = Math.sign(err) * Math.max(0, Math.abs(err) * Math.exp(-2.4 * h) - 90 * h);
            } else {
              err *= Math.exp(-3.4 * h);
            }
            sim.v = cruise + (Math.abs(err) < 0.01 ? 0 : err);
          }
          sim.offset += sim.v * h;

          for (let i = 0; i < BELT_ITEMS.length; i++) {
            const goal = i === active ? 1 : 0;
            const x = sim.lift[i] || 0;
            let v = sim.vlift[i] || 0;
            v += (330 * (goal - x) - 23 * v) * h;
            sim.lift[i] = x + v * h;
            sim.vlift[i] = v;
          }
        }

        paintAll();
        if (sim.visible) {
          sim.raf = requestAnimationFrame(tick);
        } else {
          sim.last = 0;
        }
      }

      function measure() {
        const sw = stage.clientWidth;
        const hw = convSection.clientWidth;
        if (!sw) return;
        const narrow = hw > 0 && hw < 480;
        const wide = hw >= 1024;
        const kb = narrow ? 0.6 : 0.68;
        const span = halfSpan(makeGeo(1000, BELT_ITEMS.length, 100, kb)) / 100;
        const cap = wide ? 128 : clamp(hw * 0.13, 88, 128);
        const fit = (sw - 8) / (2 * span);
        const next = makeGeo(sw, BELT_ITEMS.length, Math.round(clamp(fit, Math.min(88, cap), cap)), kb);

        if (!sim.init) {
          sim.init = true;
          sim.offset = next.s / 2 - Math.min(26 * 1.62, next.pitch * 0.45);
        } else if (sim.l > 0 && sim.l !== next.l) {
          sim.offset *= next.l / sim.l;
        }

        geo = next;
        sim.l = next.l;
        stage.style.height = `${next.height}px`;
        svg.setAttribute("width", String(next.width));
        svg.setAttribute("height", String(next.height));
        svg.setAttribute("viewBox", `0 0 ${next.width} ${next.height}`);

        const outer = edgePath(next, next.band / 2);
        const inner = edgePath(next, -next.band / 2);
        const island = edgePath(next, -next.band / 2 - next.d * 0.035);

        document.getElementById("conv-blur").setAttribute("stdDeviation", (next.d * 0.06).toFixed(1));
        document.getElementById("conv-shadow-path").setAttribute("d", outer);
        document.getElementById("conv-shadow-path").setAttribute("transform", `translate(0 ${(next.side + next.d * 0.07).toFixed(1)})`);
        document.getElementById("conv-side-path").setAttribute("d", outer + inner);
        document.getElementById("conv-side-path").setAttribute("transform", `translate(0 ${next.side.toFixed(1)})`);
        document.getElementById("conv-belt-path").setAttribute("d", outer + inner);
        document.getElementById("conv-seam").setAttribute("stroke-width", String(Math.max(1, next.d * 0.013)));
        document.getElementById("conv-glint").setAttribute("stroke-width", String(Math.max(0.8, next.d * 0.009)));
        document.getElementById("conv-rail-out").setAttribute("d", outer);
        document.getElementById("conv-rail-out").setAttribute("stroke-width", String(Math.max(2, next.d * 0.026)));
        document.getElementById("conv-rail-out-hi").setAttribute("d", outer);
        document.getElementById("conv-rail-out-hi").setAttribute("stroke-width", String(Math.max(0.8, next.d * 0.008)));
        document.getElementById("conv-rail-in").setAttribute("d", inner);
        document.getElementById("conv-rail-in").setAttribute("stroke-width", String(Math.max(1.6, next.d * 0.02)));
        document.getElementById("conv-rail-in-hi").setAttribute("d", inner);
        document.getElementById("conv-rail-in-hi").setAttribute("stroke-width", String(Math.max(0.8, next.d * 0.008)));
        document.getElementById("conv-island-wall").setAttribute("d", island);
        document.getElementById("conv-island-top").setAttribute("d", island);
        document.getElementById("conv-island-top").setAttribute("transform", `translate(0 ${(-next.side * 0.6).toFixed(1)})`);
        document.getElementById("conv-island-hi").setAttribute("d", island);
        document.getElementById("conv-island-hi").setAttribute("transform", `translate(0 ${(-next.side * 0.6 - 0.6).toFixed(1)})`);

        plates.forEach((btn) => {
          btn.style.width = `${next.d}px`;
          btn.style.height = `${next.d * TILT}px`;
        });

        paintAll();
        kick();
      }

      [beltPathEl, sidePathEl, islandTopEl].forEach((shape) => {
        if (!shape) return;
        shape.addEventListener("pointerenter", () => {
          hoverBeltCount += 1;
          kick();
        });
        shape.addEventListener("pointerleave", () => {
          hoverBeltCount = Math.max(0, hoverBeltCount - 1);
          if (hoverPlateIdx === null) setActive(null);
          kick();
        });
      });

      plates.forEach((btn, idx) => {
        btn.addEventListener("pointerenter", () => {
          hoverPlateIdx = idx;
          setActive(idx);
          kick();
        });
        btn.addEventListener("pointerleave", () => {
          if (hoverPlateIdx === idx) hoverPlateIdx = null;
          setActive(null);
          kick();
        });
        btn.addEventListener("click", () => {
          isModalOpen = true;
          setActive(idx);
          openDishModal(BELT_ITEMS[idx], idx, BELT_ITEMS.length, () => {
            isModalOpen = false;
            hoverPlateIdx = null;
            setActive(null);
            kick();
          });
        });
      });

      document.addEventListener("visibilitychange", () => {
        sim.visible = !document.hidden;
        if (sim.visible) kick();
      });

      if (window.ResizeObserver) new ResizeObserver(measure).observe(convSection);
      window.addEventListener("resize", measure);
      measure();
      kick();
    }
  })();
</script>
@endpush