@extends('frontend.layouts.app')

@section('title', 'Page Not Found - Zensoltech')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
  .zs-404{
    --bg:#0a1628;
    --panel:#0e1b30;
    --text:#e6edf7;
    --muted:#8aa0bd;
    --mint:#3ddcb0;
    --blue:#4a90ff;
    --border:rgba(255,255,255,.08);

    position:relative;
    font-family:'Inter',system-ui,-apple-system,sans-serif;
    color:var(--text);
    background:
      radial-gradient(1000px 500px at 85% -10%, rgba(61,220,176,.10), transparent 60%),
      radial-gradient(900px 500px at -10% 110%, rgba(74,144,255,.10), transparent 60%),
      var(--bg);
    padding:96px 24px;
    overflow:hidden;
    isolation:isolate;
  }
  /* subtle grid backdrop */
  .zs-404::before{
    content:"";position:absolute;inset:0;z-index:-1;opacity:.35;
    background-image:
      linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px),
      linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px);
    background-size:48px 48px;
    mask-image:radial-gradient(ellipse at center, #000 30%, transparent 75%);
  }

  .zs-404 .wrap{
    width:100%;max-width:1180px;margin:0 auto;
    display:grid;grid-template-columns:1.05fr 1fr;gap:64px;align-items:center;
  }

  /* LEFT */
  .zs-404 .eyebrow{
    display:inline-flex;align-items:center;gap:10px;
    padding:7px 14px;border:1px solid var(--border);
    border-radius:999px;background:rgba(255,255,255,.03);
    color:var(--mint);font-size:11px;font-weight:700;letter-spacing:.22em;text-transform:uppercase;
    font-family:'JetBrains Mono',monospace;
  }
  .zs-404 .eyebrow .dot{width:6px;height:6px;border-radius:50%;background:var(--mint);box-shadow:0 0 12px var(--mint);animation:zs-pulse 1.8s infinite}
  @keyframes zs-pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.35;transform:scale(.85)}}

  .zs-404 h1{
    font-size:clamp(44px,6.2vw,76px);line-height:1.02;font-weight:800;
    margin:22px 0 18px;letter-spacing:-.02em;
  }
  .zs-404 h1 .accent{
    background:linear-gradient(100deg,var(--mint) 0%,var(--blue) 100%);
    -webkit-background-clip:text;background-clip:text;color:transparent;
  }
  .zs-404 .lead{
    color:var(--muted);font-size:17px;line-height:1.65;max-width:520px;margin-bottom:34px;
  }

  .zs-404 .actions{display:flex;flex-wrap:wrap;gap:14px;margin-bottom:40px}
  .zs-404 .btn{
    display:inline-flex;align-items:center;gap:10px;
    padding:14px 26px;border-radius:12px;font-weight:600;font-size:14.5px;
    text-decoration:none;cursor:pointer;border:1px solid transparent;
    transition:transform .25s ease, box-shadow .25s ease, background .25s, border-color .25s;
  }
  .zs-404 .btn svg{width:18px;height:18px}
  .zs-404 .btn-primary{
    background:linear-gradient(135deg,var(--mint),#2bbf97);
    color:#04221a;box-shadow:0 12px 30px -10px rgba(61,220,176,.55);
  }
  .zs-404 .btn-primary:hover{transform:translateY(-2px);box-shadow:0 18px 38px -10px rgba(61,220,176,.7)}
  .zs-404 .btn-ghost{background:rgba(255,255,255,.03);color:var(--text);border-color:var(--border)}
  .zs-404 .btn-ghost:hover{background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.2);transform:translateY(-2px)}

  
  .zs-404 .meta{
    margin-top:28px;display:flex;gap:22px;color:var(--muted);font-size:13px;flex-wrap:wrap;
    font-family:'JetBrains Mono',monospace;
  }
  .zs-404 .meta a{color:var(--mint);text-decoration:none}
  .zs-404 .meta a:hover{text-decoration:underline}

  /* RIGHT — illustration */
  .zs-404 .art{position:relative;display:flex;justify-content:center;align-items:center;min-height:440px}
  .zs-404 .art svg{width:100%;max-width:480px;height:auto;filter:drop-shadow(0 30px 60px rgba(0,0,0,.5))}
  .zs-404 .float{animation:zs-float 6s ease-in-out infinite;transform-origin:center}
  @keyframes zs-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-14px)}}
  .zs-404 .spin-slow{transform-origin:center;animation:zs-spin 28s linear infinite}
  @keyframes zs-spin{to{transform:rotate(360deg)}}
  .zs-404 .spin-rev{transform-origin:center;animation:zs-spin 40s linear reverse infinite}
  .zs-404 .blink{transform-origin:center;animation:zs-blink 4s ease-in-out infinite}
  @keyframes zs-blink{0%,92%,100%{transform:scaleY(1)}94%,98%{transform:scaleY(.08)}}
  .zs-404 .dash{stroke-dasharray:6 8;animation:zs-dash 6s linear infinite}
  @keyframes zs-dash{to{stroke-dashoffset:-140}}
  .zs-404 .twinkle{animation:zs-twinkle 2.4s ease-in-out infinite}
  .zs-404 .twinkle.d2{animation-delay:.6s}
  .zs-404 .twinkle.d3{animation-delay:1.2s}
  @keyframes zs-twinkle{0%,100%{opacity:.3}50%{opacity:1}}
  .zs-404 .art:hover .float{animation-play-state:paused}

  @media (max-width:920px){
    .zs-404{padding:64px 20px}
    .zs-404 .wrap{grid-template-columns:1fr;gap:24px;text-align:center}
    .zs-404 .eyebrow,.zs-404 .actions,.zs-404 .meta{justify-content:center}
    .zs-404 .lead{margin-left:auto;margin-right:auto}
    .zs-404 .helpful{margin-left:auto;margin-right:auto;grid-template-columns:1fr}
    .zs-404 .art{order:-1;min-height:300px}
  }
</style>
@endpush

@section('content')
<section class="zs-404">
  <div class="wrap">
    {{-- LEFT --}}
    <div>
      <span class="eyebrow"><span class="dot"></span> Error 404 · Page Not Found</span>

      <h1>Lost in the <br><span class="accent">data stream.</span></h1>

      <p class="lead">
        The page you're looking for has been moved, renamed, or never existed.
        Don't worry — our systems haven't lost you. Let's get you back on track.
      </p>

      <div class="actions">
        <a href="{{ url('/') }}" class="btn btn-primary">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12l9-9 9 9"/><path d="M5 10v10h14V10"/></svg>
          Back to Home
        </a>
        <a href="{{ url('/contact') }}" class="btn btn-ghost">
          Contact Support
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 5l7 7-7 7"/></svg>
        </a>
      </div>

    

      <div class="meta">
        <span>Need help? <a href="mailto:sales@zensoltech.com">sales@zensoltech.com</a></span>
        <span>Call: <a href="tel:+12088046204">+1 208-804-6204</a></span>
      </div>
    </div>

    {{-- RIGHT — SVG illustration --}}
    <div class="art">
      <svg viewBox="0 0 460 440" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
          <linearGradient id="zs-g1" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#3ddcb0"/>
            <stop offset="100%" stop-color="#4a90ff"/>
          </linearGradient>
          <radialGradient id="zs-glow" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#3ddcb0" stop-opacity=".35"/>
            <stop offset="100%" stop-color="#3ddcb0" stop-opacity="0"/>
          </radialGradient>
          <filter id="zs-soft" x="-20%" y="-20%" width="140%" height="140%">
            <feGaussianBlur stdDeviation="2"/>
          </filter>
        </defs>

        {{-- glow halo --}}
        <circle cx="230" cy="220" r="190" fill="url(#zs-glow)"/>

        {{-- outer dashed ring --}}
        <g class="spin-slow">
          <circle cx="230" cy="220" r="180" fill="none" stroke="#3ddcb0" stroke-opacity=".35" stroke-width="1.5" class="dash"/>
        </g>
        {{-- inner ring --}}
        <g class="spin-rev">
          <circle cx="230" cy="220" r="140" fill="none" stroke="#4a90ff" stroke-opacity=".25" stroke-width="1"/>
          <circle cx="90" cy="220" r="3" fill="#4a90ff"/>
          <circle cx="370" cy="220" r="3" fill="#3ddcb0"/>
        </g>

        {{-- 404 group --}}
        <g class="float">
          {{-- left 4 --}}
          <text x="80" y="285" font-family="Inter, sans-serif" font-weight="900" font-size="180" fill="url(#zs-g1)">4</text>

          {{-- robot orb --}}
          <g transform="translate(190 130)">
            {{-- body --}}
            <rect x="0" y="0" width="120" height="130" rx="28" fill="#0e1b30" stroke="url(#zs-g1)" stroke-width="2.5"/>
            {{-- antenna --}}
            <line x1="60" y1="0" x2="60" y2="-18" stroke="#3ddcb0" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="60" cy="-22" r="4" fill="#3ddcb0"/>
            {{-- eyes --}}
            <g class="blink" transform-origin="60 60">
              <rect x="28" y="48" width="18" height="22" rx="4" fill="#3ddcb0"/>
              <rect x="74" y="48" width="18" height="22" rx="4" fill="#3ddcb0"/>
            </g>
            {{-- mouth --}}
            <path d="M40 92 Q60 108 80 92" fill="none" stroke="#4a90ff" stroke-width="2.5" stroke-linecap="round"/>
            {{-- side bolts --}}
            <circle cx="6" cy="40" r="3" fill="#4a90ff"/>
            <circle cx="6" cy="90" r="3" fill="#4a90ff"/>
            <circle cx="114" cy="40" r="3" fill="#4a90ff"/>
            <circle cx="114" cy="90" r="3" fill="#4a90ff"/>
          </g>

          {{-- right 4 --}}
          <text x="305" y="285" font-family="Inter, sans-serif" font-weight="900" font-size="180" fill="url(#zs-g1)">4</text>
        </g>

        {{-- floating particles --}}
        <circle class="twinkle"    cx="60"  cy="120" r="3" fill="#3ddcb0"/>
        <circle class="twinkle d2" cx="400" cy="160" r="2.5" fill="#4a90ff"/>
        <circle class="twinkle d3" cx="420" cy="320" r="3" fill="#3ddcb0"/>
        <circle class="twinkle"    cx="50"  cy="340" r="2" fill="#4a90ff"/>
        <circle class="twinkle d2" cx="380" cy="80"  r="2" fill="#3ddcb0"/>
        <circle class="twinkle d3" cx="100" cy="380" r="2.5" fill="#4a90ff"/>
      </svg>
    </div>
  </div>
</section>

  <!-- Chat Button -->
        @include('frontend.layouts.chatbot')
@endsection
