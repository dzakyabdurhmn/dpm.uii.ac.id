@extends('layouts.site')

@section('title', 'Struktur Lembaga KM UII | DPM UII')
@section('meta_description', 'Bagan struktur lembaga dalam Keluarga Mahasiswa Universitas Islam Indonesia, dari tingkat universitas hingga fakultas.')

@push('styles')
<style>
  /* ============ STRUKTUR ============ */
  .nav-item.current > a::after { transform: scaleX(1); }
  .mega-links a[aria-current] { background: var(--bg-hover); }
  :focus-visible { outline: 2px solid var(--white); outline-offset: 2px; }
  html { scroll-padding-top: 150px; }

  /* hero */
  .pg-head { position: relative; overflow: hidden; border-bottom: 1px solid var(--b-default); padding: 56px 0 64px;
    background: linear-gradient(135deg, #002A5A 0%, #001E43 55%, #001633 100%); }
  .pg-head::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.035) 0 1px, transparent 1px 28px); }
  .hero-grid { position: relative; display: grid; grid-template-columns: 1.2fr .8fr; gap: 40px; align-items: center; }
  .crumb { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 28px; font-size: 12.5px; color: var(--t-cap); }
  .crumb a { transition: color .2s; } .crumb a:hover { color: var(--white); }
  .crumb span[aria-hidden] { opacity: .5; }
  .crumb span[aria-current] { color: var(--white); font-weight: 600; }
  .pg-head h1 { font-size: clamp(32px, 5vw, 52px); letter-spacing: -1.4px; line-height: 1.08; margin-bottom: 18px; }
  .pg-desc { max-width: 580px; margin-bottom: 28px; font-size: 16px; color: var(--t-sub); }
  .meta { display: flex; flex-wrap: wrap; gap: 10px; }
  .meta span { display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border: 1px solid var(--b-btn); border-radius: 100px; font-size: 12.5px; font-weight: 600; color: var(--white); background: rgba(0,22,51,.5); }
  .meta span small { font-size: 11px; font-weight: 500; letter-spacing: .8px; text-transform: uppercase; color: var(--t-cap); }
  .hero-art { display: flex; justify-content: flex-end; }
  .hero-art svg { width: min(100%, 460px); height: auto; }

  /* org chart */
  .org-wrap { padding: 72px 0 40px; }
  .org-card { border: 1px solid var(--b-default); border-radius: 12px; background: var(--navy-footer); padding: 28px; }
  .org-scroll { overflow-x: auto; }
  .org { display: block; width: 100%; min-width: 560px; max-width: 760px; margin: 0 auto; height: auto; }
  .org .ob rect { fill: #001A3A; stroke: rgba(255,255,255,.75); stroke-width: 2; transition: fill .2s, stroke .2s; }
  .org .ob.main rect { fill: #002451; stroke: #fff; stroke-width: 2.4; }
  .org .ob:hover rect { fill: #002A5A; stroke: #fff; }
  .org .ob text { fill: #fff; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 13.5px; letter-spacing: .3px; }
  .ln-s { stroke: #fff; stroke-width: 3; }
  .ln-d { stroke: rgba(255,255,255,.85); stroke-width: 3; stroke-dasharray: 3 7; }
  .ln-f { stroke: #DC2626; stroke-width: 4; }
  .legend { display: flex; flex-wrap: wrap; gap: 14px 32px; margin-top: 22px; padding-top: 20px; border-top: 1px solid var(--b-default); }
  .legend div { display: flex; align-items: center; gap: 12px; font-size: 13.5px; color: var(--t-sub); }
  .legend svg { width: 56px; height: 6px; overflow: visible; }
  .scroll-hint { display: none; margin-bottom: 10px; font-size: 12.5px; color: var(--t-cap); }
  .org-note { margin-top: 16px; padding: 14px 18px; border-left: 2px solid var(--b-btn-hover); background: rgba(255,255,255,.03); font-size: 13.5px; color: var(--t-sub); line-height: 1.7; }

  /* level groups */
  .lv { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
  .lv article { padding: 24px; background: var(--navy-card); border: 1px solid var(--b-default); border-radius: 8px; transition: border-color .2s, background .2s; }
  .lv article:hover { border-color: var(--b-btn); background: var(--navy-hover); }
  .lv h3 { margin: 16px 0 8px; font-size: 18px; letter-spacing: -.2px; }
  .lv p { font-size: 14px; color: var(--t-sub); line-height: 1.7; }
  .lv .tags { margin-top: 14px; }
  .tags { display: flex; flex-wrap: wrap; gap: 8px; }
  .tags span { padding: 5px 12px; border: 1px solid var(--b-default); border-radius: 6px; background: rgba(255,255,255,.04); font-size: 12.5px; font-weight: 500; color: var(--t-body); }

  .band { padding: 96px 0; border-bottom: 1px solid var(--b-default); }
  .band.alt { background: var(--navy-footer); }
  .band-grid { display: grid; grid-template-columns: 300px minmax(0, 1fr); gap: 72px; align-items: start; }
  .band-head { position: sticky; top: 150px; }
  .big-no { display: block; margin-bottom: 8px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 88px; font-weight: 800; line-height: 1; letter-spacing: -4px; color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,.28); }
  .band-head h2 { margin-bottom: 14px; font-size: clamp(28px, 3.2vw, 38px); letter-spacing: -.9px; line-height: 1.15; }
  .band-head p { font-size: 14.5px; color: var(--t-cap); line-height: 1.75; }
  .ic { width: 44px; height: 44px; display: grid; place-items: center; border: 1px solid var(--b-btn); border-radius: 8px; color: var(--white); }
  .ic svg { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }

  @media (max-width: 1080px) {
    .hero-grid { grid-template-columns: 1fr; }
    .hero-art { display: none; }
    .band { padding: 72px 0; }
    .band-grid { grid-template-columns: minmax(0, 1fr); gap: 32px; }
    .band-head { position: static; }
    .big-no { font-size: 64px; }
    .lv { grid-template-columns: 1fr; }
  }
  @media (max-width: 720px) {
    .pg-head { padding: 36px 0 44px; }
    .org-wrap { padding: 44px 0 24px; }
    .org-card { padding: 18px; }
    .scroll-hint { display: block; }
    .band { padding: 56px 0; }
    .band-head p { font-size: 14px; }
    .big-no { font-size: 56px; letter-spacing: -2px; }
    .org-scroll { -webkit-overflow-scrolling: touch; padding-bottom: 8px; }
    .org { min-width: 480px; }
    .lv article { padding: 20px; }
    .legend { gap: 12px 24px; }
    .org-note { padding: 12px 14px; }
  }
  @media (prefers-reduced-motion: reduce) { .reveal { opacity: 1; transform: none; } }
</style>
@endpush

@section('content')
<!-- ================= PAGE HEADER ================= -->
<section class="pg-head">
  <div class="container hero-grid">
    <div>
      <nav class="crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">/</span>
        <a href="{{ url('/#fungsi') }}">Tentang</a><span aria-hidden="true">/</span>
        <span aria-current="page">Struktur Lembaga</span>
      </nav>
      <span class="eyebrow">Tentang DPM UII</span>
      <h1>Struktur Lembaga KM UII</h1>
      <p class="pg-desc">Bagan Hubungan Lembaga dalam Keluarga Mahasiswa Universitas Islam Indonesia, dari Tingkat Universitas hingga Fakultas.</p>
      <div class="meta">
        <span><small>Tingkat</small> Universitas</span>
        <span><small>Tingkat</small> Fakultas</span>
      </div>
    </div>
    <div class="hero-art">
      <svg viewBox="0 0 640 520" fill="none" stroke="rgba(255,255,255,0.42)" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true">
        <defs><g id="col"><rect x="0" y="0" width="28" height="170"/><path d="M9 6V164M19 6V164" stroke="rgba(255,255,255,0.18)"/><rect x="-6" y="-8" width="40" height="8" fill="rgba(255,255,255,0.09)"/><rect x="-6" y="170" width="40" height="8" fill="rgba(255,255,255,0.09)"/></g></defs>
        <path d="M50 205 L320 62 L590 205 Z" fill="rgba(255,255,255,0.07)"/>
        <path d="M92 195 L320 76 L548 195"/>
        <circle cx="320" cy="150" r="30" fill="rgba(255,255,255,0.09)"/><circle cx="320" cy="150" r="20"/>
        <path d="M320 134 L324 146 L336 146 L326 154 L330 166 L320 159 L310 166 L314 154 L304 146 L316 146 Z" fill="rgba(255,255,255,0.3)" stroke="none"/>
        <rect x="50" y="205" width="540" height="22" fill="rgba(255,255,255,0.09)"/>
        <use href="#col" x="96" y="235"/><use href="#col" x="176" y="235"/><use href="#col" x="256" y="235"/>
        <use href="#col" x="336" y="235"/><use href="#col" x="416" y="235"/><use href="#col" x="496" y="235"/>
        <path d="M70 413 H570M50 433 H590M30 453 H610M10 473 H630"/>
      </svg>
    </div>
  </div>
</section>

<!-- ================= ORG CHART ================= -->
<section class="org-wrap">
  <div class="container">
    <div class="org-card">
      <p class="scroll-hint">Geser bagan ke samping untuk melihat seluruhnya.</p>
      <div class="org-scroll">
        <svg viewBox="80 150 560 535" role="img" aria-label="Bagan struktur lembaga KM UII: DPM Universitas, LEM Universitas, Lembaga Khusus Universitas, UKM, DPM Fakultas, LEM Fakultas, Lembaga Khusus Fakultas, Himpunan Mahasiswa Jurusan" class="org">
          <g fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path d="M290 193H258V257 M190 283H141V303 M360 474V516 M283 547H215 M436 547H527V562" class="ln-s"/>
            <path d="M255 309V328 M360 578V611" class="ln-f"/>
            <path d="M430 193H548V220 M360 223V414 M430 444H550V460" class="ln-d"/>
          </g>
          <g class="ob main">
            <rect x="290" y="163" width="140" height="60" rx="10"/>
            <text x="360.0" y="189.5" text-anchor="middle"><tspan x="360.0" dy="0">DPM</tspan><tspan x="360.0" dy="17">UNIVERSITAS</tspan></text>
          </g>
          <g class="ob ">
            <rect x="470" y="220" width="155" height="62" rx="10"/>
            <text x="547.5" y="247.5" text-anchor="middle"><tspan x="547.5" dy="0">LEMBAGA KHUSUS</tspan><tspan x="547.5" dy="17">UNIVERSITAS</tspan></text>
          </g>
          <g class="ob main">
            <rect x="190" y="257" width="130" height="52" rx="10"/>
            <text x="255.0" y="279.5" text-anchor="middle"><tspan x="255.0" dy="0">LEM</tspan><tspan x="255.0" dy="17">UNIVERSITAS</tspan></text>
          </g>
          <g class="ob ">
            <rect x="96" y="303" width="90" height="56" rx="10"/>
            <text x="141.0" y="336.0" text-anchor="middle"><tspan x="141.0" dy="0">UKM K</tspan></text>
          </g>
          <g class="ob ">
            <rect x="193" y="328" width="125" height="56" rx="10"/>
            <text x="255.5" y="352.5" text-anchor="middle"><tspan x="255.5" dy="0">UKM</tspan><tspan x="255.5" dy="17">UNIVERSITAS</tspan></text>
          </g>
          <g class="ob main">
            <rect x="290" y="414" width="140" height="60" rx="10"/>
            <text x="360.0" y="440.5" text-anchor="middle"><tspan x="360.0" dy="0">DPM</tspan><tspan x="360.0" dy="17">FAKULTAS</tspan></text>
          </g>
          <g class="ob ">
            <rect x="470" y="460" width="155" height="62" rx="10"/>
            <text x="547.5" y="487.5" text-anchor="middle"><tspan x="547.5" dy="0">LEMBAGA KHUSUS</tspan><tspan x="547.5" dy="17">FAKULTAS</tspan></text>
          </g>
          <g class="ob main">
            <rect x="283" y="516" width="153" height="62" rx="10"/>
            <text x="359.5" y="543.5" text-anchor="middle"><tspan x="359.5" dy="0">LEM</tspan><tspan x="359.5" dy="17">FAKULTAS</tspan></text>
          </g>
          <g class="ob ">
            <rect x="95" y="517" width="120" height="60" rx="10"/>
            <text x="155.0" y="535.0" text-anchor="middle"><tspan x="155.0" dy="0">HIMPUNAN</tspan><tspan x="155.0" dy="17">MAHASISWA</tspan><tspan x="155.0" dy="17">JURUSAN</tspan></text>
          </g>
          <g class="ob ">
            <rect x="482" y="562" width="90" height="56" rx="10"/>
            <text x="527.0" y="595.0" text-anchor="middle"><tspan x="527.0" dy="0">UKM K</tspan></text>
          </g>
          <g class="ob ">
            <rect x="280" y="611" width="162" height="60" rx="10"/>
            <text x="361.0" y="637.5" text-anchor="middle"><tspan x="361.0" dy="0">UKM</tspan><tspan x="361.0" dy="17">FAKULTAS</tspan></text>
          </g>
        </svg>
      </div>
      <div class="legend">
        <div><svg viewBox="0 0 56 6"><path d="M0 3H56" fill="none" stroke="#fff" stroke-width="3" /></svg>Garis Instruksi</div>
        <div><svg viewBox="0 0 56 6"><path d="M0 3H56" fill="none" stroke="#fff" stroke-width="3" stroke-dasharray="3 7" stroke-linecap="round"/></svg>Garis Koordinasi</div>
        <div><svg viewBox="0 0 56 6"><path d="M0 3H56" fill="none" stroke="#DC2626" stroke-width="4" stroke-dasharray="none"/></svg>Garis Instruksi Terusan</div>
      </div>
    </div>
    <p class="org-note"><strong style="color:#fff">Catatan.</strong> Beberapa fakultas memiliki struktur yang berbeda tergantung Garis Besar Program Kerja (GBPK) masing-masing.</p>
  </div>
</section>

<!-- ================= KELOMPOK LEMBAGA ================= -->
<style>
  :where(.kl, .kl *) { margin: 0; padding: 0; box-sizing: border-box; }
  :where(.kl) { --navy-footer:#001633; --navy-card:#001A3A; --navy-hover:#002451; --navy-active:#002A5A; --t-body:rgba(255,255,255,.85); --t-sub:rgba(255,255,255,.75); --t-cap:rgba(255,255,255,.62); --b-default:rgba(255,255,255,.1); --b-btn:rgba(255,255,255,.3); --b-btn-hover:rgba(255,255,255,.55); --bg-hover:rgba(255,255,255,.06); --font-heading:'Plus Jakarta Sans','Inter',sans-serif; font-family:'Inter',system-ui,sans-serif; line-height:1.7; }
  :where(.kl .container) { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
  .kl { padding: 88px 0 104px; background: var(--navy-footer); border-top: 1px solid var(--b-default); }
  .kl h2 { font-family: var(--font-heading); font-size: clamp(28px, 3.4vw, 40px); letter-spacing: -1px; line-height: 1.15; color: #fff; margin-bottom: 10px; }
  .kl-intro { color: var(--t-sub); max-width: 600px; }
  .kl-fil { display: inline-flex; flex-wrap: wrap; gap: 4px; margin: 32px 0 20px; padding: 6px; background: var(--navy-card); border: 1px solid var(--b-default); border-radius: 12px; }
  .kl-fil button { padding: 8px 18px; font: 600 13.5px 'Inter', sans-serif; color: var(--t-cap); background: transparent; border: 1px solid transparent; border-radius: 8px; cursor: pointer; transition: background .2s, color .2s, border-color .2s; }
  .kl-fil button:hover { background: var(--bg-hover); color: #fff; }
  .kl-fil button[aria-pressed="true"] { color: #fff; background: var(--navy-active); border-color: var(--b-btn); }
  .kl-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); grid-template-rows: auto auto auto; column-gap: 20px; }
  .kl-card { display: grid; grid-row: span 3; grid-template-rows: subgrid; row-gap: 0; align-content: start; padding: 32px; background: var(--navy-card); border: 1px solid var(--b-default); border-radius: 12px; transition: background .2s, border-color .2s; }
  .kl-card:hover { background: var(--navy-hover); border-color: var(--b-btn); }
  .kl-head { display: flex; align-items: center; gap: 16px; padding-bottom: 24px; }
  .kl-ic { flex: none; width: 52px; height: 52px; display: grid; place-items: center; border: 1px solid var(--b-btn); border-radius: 10px; color: #fff; }
  .kl-ic svg { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
  .kl-card h3 { font-family: var(--font-heading); font-size: 22px; letter-spacing: -.4px; line-height: 1.25; color: #fff; }
  .kl-sec { padding: 20px 0 4px; border-top: 1px solid var(--b-default); }
  .kl-card h4 { margin-bottom: 12px; font-size: 13px; font-weight: 500; color: var(--t-cap); }
  .kl-list { list-style: none; display: flex; flex-wrap: wrap; gap: 10px; padding-bottom: 16px; }
  .kl-list li { padding: 9px 16px; border: 1px solid var(--b-default); border-radius: 8px; background: rgba(255,255,255,.05); font-size: 14px; font-weight: 600; line-height: 1.6; color: var(--t-body); }
  /* animasi */
  .kl-fil { position: relative; }
  .kl-fil button { position: relative; z-index: 1; }
  .kl-fil button[aria-pressed="true"] { background: transparent; border-color: transparent; }
  .kl-pil { position: absolute; top: 0; left: 0; border-radius: 8px; background: var(--navy-active); border: 1px solid var(--b-btn); transition: transform .35s cubic-bezier(.3,.8,.3,1), width .35s cubic-bezier(.3,.8,.3,1); }
  .kl-sec.fak h4, .kl-sec.fak li { animation: kl-masuk .35s ease-out both; }
  .kl-sec.fak li { animation-delay: calc(var(--i) * 50ms + 60ms); }
  @keyframes kl-masuk { from { opacity: 0; transform: translateY(8px); } }
  .kl-card { transition: background .2s, border-color .2s, transform .2s; }
  .kl-card:hover { transform: translateY(-4px); }
  @media (prefers-reduced-motion: reduce) {
    .kl-pil, .kl-card { transition: none; }
    .kl-card:hover { transform: none; }
    .kl-sec.fak h4, .kl-sec.fak li { animation: none; }
  }
  @media (max-width: 900px) {
    .kl { padding: 56px 0 64px; }
    .kl-cards { display: flex; flex-direction: column; gap: 14px; }
    .kl-card { display: block; padding: 24px; }
    .kl-fil { display: flex; }
  }
</style>
<section class="kl" id="kelompok-lembaga">
  <div class="container">
    <h2>Kelompok Lembaga</h2>
    <p class="kl-intro">Daftar lembaga di bawah naungan Keluarga Mahasiswa UII, di tingkat universitas dan fakultas.</p>
    <div class="kl-fil" role="group" aria-label="Pilih fakultas" id="kl-fil"></div>
    <div class="kl-cards" id="kl-isi" aria-live="polite"></div>
  </div>
</section>
<script>
(function () {
  /* ===== ISI DATA DI SINI. Tambahkan nama lembaga di dalam [ ], contoh: ['LEM FH', 'LDF ...'] ===== */
  var fakultas = [
    // kode, nama,                              eksekutif,  lembaga khusus
    ['FH',    'Fakultas Hukum',
      ['LEMBAGA EKSEKUTIF MAHASISWA FAKULTAS HUKUM UNIVERSITAS ISLAM INDONESIA'],
      ['LEMBAGA PERS MAHASISWA KEADILAN FH UII'],
      ['Komunitas Peradilan Semu LEM FH UII (KPS)', 'Forum Kajian dan Penulisan Hukum LEM FH UII (FKPH)', 'Student Association of International Law LEM FH UII (SAIL)', 'Sanggar Terpidana LEM FH UII', 'UKM Musik TM #158 LEM FH UII', 'UKM Futsal & Sepak Bola LEM FH UII', 'UKM Bola Basket LEM FH UII'],
      ['Business Law Community LEM FH UII (BLC)', 'Criminal Law Discussion (CLD)', 'Study of Constitutional Law LEM FH UII (SCL)', 'Bankruptcy & Insolvency Legal Studies (BILS)', 'Administrative Legal Studies (ALS)'],
      'DEWAN PERWAKILAN MAHASISWA FAKULTAS HUKUM UNIVERSITAS ISLAM INDONESIA'],
    ['FBE',   'Fakultas Bisnis dan Ekonomika',         ['LEM FBE'],   ['Kopma Ekonomi', 'LPM Ekonomika']],
    ['FISB',  'Fakultas Ilmu Sosial Budaya',           ['LEM FISB'],  []],
    ['FK',    'Fakultas Kedokteran',                   ['LEM FK'],    []],
    ['FTI',   'Fakultas Teknologi Industri',           ['LEM FTI'],   []],
    ['FTSP',  'Fakultas Teknik Sipil dan Perencanaan', ['LEM FTSP'],  []],
    ['FMIPA', 'Fakultas MIPA',                         ['LEM FMIPA'], []],
    ['FIAI',  'Fakultas Ilmu Agama Islam',             ['LEM FIAI'],  []],
    ['FP',    'Fakultas Psikologi',                    ['LEM FP'],    []]
  ];
  var universitas = {
    legislatif: ['Dewan Permusyawaratan Mahasiswa Universitas Islam Indonesia (DPM UII)'],
    eksekutif:  ['LEM UII', 'UKMK LDK Al-Fath'],   // tambahkan UKM lain di sini
    khusus:     ['Mapala Unisi']
  };

  function list(items) {
    return items.length
      ? '<ul class="kl-list">' + items.map(function (i, n) { return '<li style="--i:' + n + '">' + i + '</li>'; }).join('') + '</ul>'
      : '';
  }
  var kelompok = [
    ['Legislatif', 'Dewan perwakilan mahasiswa', 'M12 3v18M5 21h14M5 7h14M5 7l-3 8a3.5 3.5 0 0 0 6 0zM19 7l-3 8a3.5 3.5 0 0 0 6 0z',
      ['DPM UII'], function (f) { return f[6] ? [f[6]] : ['DPM ' + f[0]]; }],
    ['Eksekutif', 'LEM, UKM, dan himpunan', 'M3 21h18M5 21V10M10 21V10M14 21V10M19 21V10M2 10 12 3l10 7z',
      universitas.eksekutif, function (f) { return f[2]; }],
    ['Lembaga Khusus', 'Berkoordinasi dengan DPM', 'M8.2 10.8l7.6-4.4M8.2 13.2l7.6 4.4M18 2.500a2.500 2.500 0 1 0 .01 0M6 9.500a2.500 2.500 0 1 0 .01 0M18 16.500a2.500 2.500 0 1 0 .01 0',
      universitas.khusus, function (f) { return f[3]; }],
    ['UKMF', 'Unit Kegiatan Mahasiswa Fakultas', 'M4 4v6a8 8 0 0 0 16 0V4M12 20H8M12 12a4 4 0 0 0 4-4V3M4 3h16',
      [], function (f) { return f[4] || []; }],
    ['Kelompok Studi', 'Komunitas ilmiah mahasiswa', 'M2 3h7a3 3 0 0 1 3 3v15a3 3 0 0 0-3-3H2zM22 3h-7a3 3 0 0 0-3 3v15a3 3 0 0 1 3-3h7z',
      [], function (f) { return f[5] || []; }]
  ];
  var fil = document.getElementById('kl-fil'), isi = document.getElementById('kl-isi');
  var aktif = 0, pil = document.createElement('span');
  pil.className = 'kl-pil'; pil.setAttribute('aria-hidden', 'true'); fil.appendChild(pil);
  function geser() {
    var t = fil.querySelectorAll('button')[aktif];
    pil.style.width = t.offsetWidth + 'px'; pil.style.height = t.offsetHeight + 'px';
    pil.style.transform = 'translate(' + t.offsetLeft + 'px,' + t.offsetTop + 'px)';
  }
  window.addEventListener('resize', geser);
  if (document.fonts) document.fonts.ready.then(geser);
  function pilih(n) {
    var f = fakultas[n];
    aktif = n;
    Array.prototype.forEach.call(fil.querySelectorAll('button'), function (t, i) { t.setAttribute('aria-pressed', i === n); });
    geser();
    isi.innerHTML = kelompok.map(function (k, kx) {
      var isExtra = kx > 2;   // kartu UKMF & Kelompok Studi hanya untuk fakultas yang berisi
      if (isExtra && !(k[4](f) || []).length) return '';
      return '<article class="kl-card"><div class="kl-head"><span class="kl-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="' + k[2] + '"></path></svg></span><h3>' + k[0] +
        '</h3></div>' +
        (k[3].length ? '<div class="kl-sec"><h4>Universitas</h4>' + list(k[3]) + '</div>' : '') +
        ((k[4](f) || []).length ? '<div class="kl-sec fak"><h4>' + f[1] + '</h4>' + list(k[4](f)) + '</div>' : '') + '</article>';
    }).join('');
  }
  fakultas.forEach(function (f, n) {
    var t = document.createElement('button');
    t.type = 'button'; t.textContent = f[0]; t.title = f[1];
    t.onclick = function () { pilih(n); };
    fil.appendChild(t);
  });
  pilih(0);
})();
</script>

@endsection

@push('scripts')
<script>
  // Reveal on scroll
  const io = new IntersectionObserver((entries) => {
    entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>
@endpush