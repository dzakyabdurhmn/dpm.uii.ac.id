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
  .kl { padding: 88px 0 104px; background: var(--navy-footer); border-top: 1px solid var(--b-default); color: var(--white); font-family: 'Inter', system-ui, sans-serif; line-height: 1.6; }
  .kl h2 { font-family: var(--font-heading); font-size: clamp(28px, 3.4vw, 40px); letter-spacing: -1px; line-height: 1.15; color: var(--white); margin-bottom: 10px; }
  .kl-sub { max-width: 640px; color: var(--t-sub); }

  .kl-bar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin: 28px 0 40px; padding-bottom: 20px; border-bottom: 1px solid var(--b-default); }
  .kl-tab { display: flex; gap: 4px; padding: 4px; border: 1px solid var(--b-default); border-radius: 10px; background: var(--navy-card); }
  .kl-tab button { padding: 8px 18px; border: 0; border-radius: 7px; background: transparent; font: 600 13px 'Inter', sans-serif; color: var(--t-cap); cursor: pointer; transition: background .2s, color .2s; }
  .kl-tab button:hover { background: var(--bg-hover); color: var(--white); }
  .kl-tab [aria-pressed="true"] { background: var(--navy-active); color: var(--white); }
  #kl-cari { width: 280px; padding: 10px 16px; border: 1px solid var(--b-default); border-radius: 10px; background: var(--navy-card); color: var(--white); font: 400 13px 'Inter', sans-serif; }
  #kl-cari::placeholder { color: var(--t-cap); }
  #kl-cari:focus { outline: none; border-color: var(--b-btn-hover); }

  .kl-level { margin-bottom: 56px; }
  .kl-level:last-of-type { margin-bottom: 0; }
  .kl-level > h3 { margin-bottom: 16px; font-family: var(--font-heading); font-size: 20px; letter-spacing: -.3px; color: var(--white); }
  .kl-judul { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; }
  .kl-judul > h3 { margin: 0; }

  .kl-kartu { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; align-items: stretch; }
  .kl-baris { padding: 26px; border: 1px solid var(--b-default); border-radius: 12px; background: var(--navy-card); transition: border-color .2s, transform .2s; }
  .kl-baris:hover { border-color: var(--b-btn); transform: translateY(-3px); }
  .kl-baris h4 { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; padding-bottom: 18px; border-bottom: 1px solid var(--b-default); font-family: var(--font-heading); font-size: 18px; letter-spacing: -.3px; color: var(--white); }
  .kl-baris svg { flex: none; width: 42px; height: 42px; padding: 9px; border: 1px solid var(--b-btn); border-radius: 10px; fill: none; stroke: var(--white); stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }

  .kl-grup + .kl-grup { margin-top: 20px; }
  .kl-grup h5 { margin-bottom: 10px; font-size: 11.5px; font-weight: 600; letter-spacing: 1.2px; text-transform: uppercase; color: var(--t-cap); }
  .kl-grid { display: flex; flex-wrap: wrap; gap: 8px; }
  .kl-item { display: block; padding: 9px 14px; border: 1px solid var(--b-default); border-radius: 8px; background: rgba(255,255,255,.05); text-align: left; font: inherit; color: var(--t-body); transition: border-color .2s, background .2s; }
  .kl button.kl-item { cursor: pointer; }
  .kl button.kl-item:hover { border-color: var(--b-btn); }
  .kl-item b { display: block; font-size: 13px; font-weight: 600; line-height: 1.4; color: var(--white); }
  .kl-item span { display: none; margin-top: 4px; font-size: 11.5px; line-height: 1.45; color: var(--t-sub); }
  .kl-item[aria-expanded="true"] { border-color: var(--b-btn-hover); background: var(--navy-hover); }
  .kl-item[aria-expanded="true"] span { display: block; }
  .kl-kosong { color: var(--t-cap); }

  .kl-dd { position: relative; width: 360px; max-width: 100%; }
  .kl-dd > button { display: flex; align-items: center; gap: 12px; width: 100%; padding: 10px 14px; border: 1px solid var(--b-btn); border-radius: 10px; background: var(--navy-card); color: var(--white); font: 600 13px 'Inter', sans-serif; text-align: left; cursor: pointer; }
  .kl-dd > button:hover { border-color: var(--b-btn-hover); }
  .kl-dd small { margin-left: auto; font-size: 11px; font-weight: 400; color: var(--t-cap); white-space: nowrap; }
  .kl-kode { flex: none; min-width: 46px; padding: 2px 6px; border: 1px solid var(--b-btn); border-radius: 5px; text-align: center; font-size: 11px; font-weight: 600; color: var(--t-sub); }
  .kl-menu { position: absolute; z-index: 20; top: calc(100% + 6px); right: 0; width: 100%; max-height: 420px; overflow: auto; padding: 6px; border: 1px solid var(--b-btn); border-radius: 10px; background: var(--navy-card); box-shadow: var(--sh-lg); }
  .kl-menu button { display: flex; align-items: center; gap: 12px; width: 100%; padding: 9px 8px; border: 0; border-radius: 7px; background: transparent; color: var(--t-body); font: 400 13px 'Inter', sans-serif; text-align: left; cursor: pointer; }
  .kl-menu button:hover, .kl-menu [aria-selected="true"] { background: var(--navy-active); color: var(--white); }
  .kl-menu button small { margin-left: auto; font-size: 11px; color: var(--t-cap); white-space: nowrap; }
  .kl[hidden], .kl [hidden] { display: none; }

  @media (max-width: 900px) {
    .kl { padding: 60px 0 72px; }
    .kl-kartu { grid-template-columns: 1fr; }
    .kl-baris { padding: 20px; }
  }
  @media (max-width: 600px) {
    .kl { padding: 52px 0 60px; }
    .kl-tab { width: 100%; }
    .kl-tab button { flex: 1; padding: 8px 6px; font-size: 12px; }
    #kl-cari, .kl-dd { width: 100%; }
  }
</style>
<section class="kl" id="kelompok-lembaga">
  <div class="container">
    <h2>Kelompok Lembaga</h2>
    <p class="kl-sub">Daftar lembaga di bawah naungan Keluarga Mahasiswa UII, di tingkat universitas dan fakultas.</p>

    <div class="kl-bar">
      <div class="kl-tab" id="kl-tab" role="group" aria-label="Pilih tingkat lembaga">
        <button type="button" data-v="semua" aria-pressed="true">Semua Tingkat</button>
        <button type="button" data-v="univ" aria-pressed="false">Tingkat Universitas</button>
        <button type="button" data-v="fak" aria-pressed="false">Tingkat Fakultas</button>
      </div>
      <input id="kl-cari" type="search" placeholder="Cari nama lembaga..." aria-label="Cari nama lembaga">
    </div>

    <div class="kl-level" id="kl-univ">
      <h3>Tingkat Universitas</h3>
      <div id="kl-u"></div>
    </div>

    <div class="kl-level" id="kl-fak">
      <div class="kl-judul">
        <h3>Tingkat Fakultas</h3>
        <div class="kl-dd">
          <button type="button" id="kl-pilih" aria-haspopup="listbox" aria-controls="kl-menu" aria-expanded="false"></button>
          <div class="kl-menu" id="kl-menu" role="listbox" hidden></div>
        </div>
      </div>
      <div id="kl-f"></div>
    </div>

    <p class="kl-kosong" id="kl-kosong" hidden>Tidak ada lembaga dengan nama itu.</p>
  </div>
</section>
<script>
(function () {
  // Format: 'NAMA|Kepanjangan' (kepanjangan boleh dikosongkan).
  var UNIV = {
    legislatif: ['DPM UII|Dewan Permusyawaratan Mahasiswa Universitas Islam Indonesia'],
    eksekutif: ['LEM UII|Lembaga Eksekutif Mahasiswa Universitas Islam Indonesia'],
    khususUkm: ['LDK AL-FATH|Lembaga Dakwah Kampus Al-Fath'],
    ukm: ['BASKET UII', 'BADMINTON UNISI', 'TAEKWONDO UII', 'UNISI MUSIC COMMUNITY', 'XAVIERA', 'UNISI SOFTBALL', 'UNISI PSHT UII'],
    lk: ['MAPALA UNISI|Mahasiswa Pecinta Alam Universitas Islam Indonesia', 'LPM HIMMAH|Lembaga Pers Mahasiswa Himmah', 'MB UII|Marching Band Universitas Islam Indonesia', 'KOPMA UII|Koperasi Mahasiswa Universitas Islam Indonesia']
  };

  var FAK = [
    { k: 'FH', n: 'Fakultas Hukum',
      ukm: [
        'KPS|Komunitas Peradilan Semu LEM FH UII',
        'FKPH|Forum Kajian dan Penulisan Hukum LEM FH UII',
        'SAIL|Student Association of International Law LEM FH UII',
        'Sanggar Terpidana|Sanggar Terpidana LEM FH UII',
        'UKM Musik TM #158 LEM FH UII',
        'UKM Futsal & Sepak Bola LEM FH UII',
        'UKM Bola Basket LEM FH UII'
      ],
      studi: [
        'BLC|Business Law Community LEM FH UII',
        'CLD|Criminal Law Discussion',
        'SCL|Study of Constitutional Law LEM FH UII',
        'BILS|Bankruptcy & Insolvency Legal Studies',
        'ALS|Administrative Legal Studies'
      ],
      lk: ['LPM KEADILAN|Lembaga Pers Mahasiswa Keadilan FH UII'] },
    { k: 'FBE', n: 'Fakultas Bisnis dan Ekonomika',
      lk: ['KOPMA EKONOMI|Koperasi Mahasiswa Ekonomi', 'LPM EKONOMIKA|Lembaga Pers Mahasiswa Ekonomika'] },
    { k: 'FISB', n: 'Fakultas Ilmu Sosial dan Budaya' },
    { k: 'FK', n: 'Fakultas Kedokteran' },
    { k: 'FTI', n: 'Fakultas Teknologi Industri',
      hmj: [
        'HMTI|Himpunan Mahasiswa Teknik Industri',
        'HMTK|Himpunan Mahasiswa Teknik Kimia',
        'HMTE|Himpunan Mahasiswa Teknik Elektro',
        'HMTM|Himpunan Mahasiswa Teknik Mesin',
        'HMTF|Himpunan Mahasiswa Teknik Informatika'
      ],
      khususUkm: ['LDF ULUL ALBAB|Lembaga Dakwah Fakultas Ulul Albab FTI UII'],
      ukm: ['KOMUNITAS ROBOTIKA FTI', 'FTI UNITED FC', 'STUDIO SENI FTI'],
      lk: ['LPM PROFESI|Lembaga Pers Mahasiswa Profesi FTI UII', 'KPUM FTI UII|Komisi Pemilihan Umum Mahasiswa FTI UII', 'MAPALA UNISI FTI|Mahasiswa Pecinta Alam Unisi FTI UII'] },
    { k: 'FTSP', n: 'Fakultas Teknik Sipil dan Perencanaan' },
    { k: 'FMIPA', n: 'Fakultas Matematika dan Ilmu Pengetahuan Alam',
      hmj: ['HIMFA FMIPA UII', 'IKS FMIPA UII', 'HMK FMIPA UII', 'HMAK FMIPA UII', 'HMPK FMIPA UII'],
      khususUkm: ['JAG FMIPA UII'],
      ukm: ['BASKET FMIPA UII', 'VOLI FMIPA UII', 'FUTSAL FMIPA UII', 'BADMINTON FMIPA UII', 'SARASWATI (TARI) FMIPA UII', 'FMIPUNK (BAND) FMIPA UII'],
      lk: ['LPM LINIER|Lembaga Pers Mahasiswa Linier FMIPA UII'] },
    { k: 'FIAI', n: 'Fakultas Ilmu Agama Islam' },
    { k: 'FP', n: 'Fakultas Psikologi' }
  ];

  var $ = function (id) { return document.getElementById(id); };
  var cari = $('kl-cari'), menu = $('kl-menu'), pilih = $('kl-pilih');
  var aktif = 0, mode = 'semua';

  function cocok(teks) {
    return teks.toLowerCase().indexOf(cari.value.trim().toLowerCase()) > -1;
  }

  function item(teks) {
    var p = teks.split('|');
    return p[1]
      ? '<button type="button" class="kl-item" aria-expanded="false" title="' + p[1] + '"><b>' + p[0] + '</b><span>' + p[1] + '</span></button>'
      : '<div class="kl-item"><b>' + p[0] + '</b></div>';
  }

  function grup(judul, arr) {
    var hasil = (arr || []).filter(cocok);
    return hasil.length
      ? '<div class="kl-grup">' + (judul ? '<h5>' + judul + '</h5>' : '') + '<div class="kl-grid">' + hasil.map(item).join('') + '</div></div>'
      : '';
  }

  function kartu(judul, ikon, isi) {
    return isi
      ? '<article class="kl-baris"><h4><svg viewBox="0 0 24 24" aria-hidden="true"><path d="' + ikon + '"/></svg>' + judul + '</h4><div>' + isi + '</div></article>'
      : '';
  }

  function tiga(dpm, lem, eks, lk) {
    var isi = kartu('Lembaga Legislatif', 'M12 3v18M6 21h12M4 7h16M4 7l-2 7h5zM20 7l-3 7h5z', grup('', [dpm])) +
      kartu('Lembaga Eksekutif', 'M3 21h18M5 21V10M10 21V10M14 21V10M19 21V10M2 10 12 3l10 7z', grup('', [lem]) + eks) +
      kartu('Lembaga Khusus', 'M8 11l8-4M8 13l8 4M18 3a2.5 2.5 0 1 0 .1 0M6 9.5a2.5 2.5 0 1 0 .1 0M18 16a2.5 2.5 0 1 0 .1 0', grup('', lk));
    return isi ? '<div class="kl-kartu">' + isi + '</div>' : '';
  }

  function semuaFak(f) {
    return ['DPM ' + f.k + '|Dewan Permusyawaratan Mahasiswa ' + f.n, 'LEM ' + f.k + '|Lembaga Eksekutif Mahasiswa ' + f.n]
      .concat(f.hmj || [], f.khususUkm || [], f.ukm || [], f.studi || [], f.lk || []);
  }

  function render() {
    if (cari.value.trim() && !semuaFak(FAK[aktif]).some(cocok)) {
      var i = FAK.findIndex(function (f) { return semuaFak(f).some(cocok); });
      if (i > -1) {
        aktif = i;
      }
    }

    var f = FAK[aktif];
    var u = tiga(
      'DPM UII|Dewan Permusyawaratan Mahasiswa Universitas Islam Indonesia',
      'LEM UII|Lembaga Eksekutif Mahasiswa Universitas Islam Indonesia',
      grup('Unit Kegiatan Mahasiswa Khusus', UNIV.khususUkm) + grup('Unit Kegiatan Mahasiswa', UNIV.ukm),
      UNIV.lk
    );
    var k = tiga(
      'DPM ' + f.k + '|Dewan Permusyawaratan Mahasiswa ' + f.n,
      'LEM ' + f.k + '|Lembaga Eksekutif Mahasiswa ' + f.n,
      grup('Himpunan Mahasiswa Jurusan', f.hmj) +
        grup('Unit Kegiatan Mahasiswa Khusus', f.khususUkm) +
        grup('Unit Kegiatan Mahasiswa', f.ukm) +
        grup('Kelompok Studi', f.studi),
      f.lk
    );

    $('kl-u').innerHTML = u;
    $('kl-f').innerHTML = k;

    function label(x) {
      return '<span class="kl-kode">' + x.k + '</span><span>' + x.n + '</span>';
    }

    pilih.innerHTML = label(f) + '<small>' + semuaFak(f).length + ' lembaga ▾</small>';
    menu.innerHTML = FAK.map(function (x, n) {
      return '<button type="button" role="option" aria-selected="' + (n === aktif) + '" data-i="' + n + '">' + label(x) + '<small>' + semuaFak(x).length + ' item</small></button>';
    }).join('');

    var tampilUniv = mode !== 'fak' && !!u;
    var tampilFak = mode !== 'univ' && !!k;
    $('kl-univ').hidden = !tampilUniv;
    $('kl-fak').hidden = !tampilFak;
    $('kl-kosong').hidden = tampilUniv || tampilFak;
  }

  function buka(terbuka) {
    menu.hidden = !terbuka;
    pilih.setAttribute('aria-expanded', terbuka);
  }

  pilih.addEventListener('click', function (e) { e.stopPropagation(); buka(menu.hidden); });
  menu.addEventListener('click', function (e) {
    var b = e.target.closest('button');
    if (b) {
      aktif = Number(b.dataset.i);
      cari.value = '';
      buka(false);
      render();
    }
  });
  document.addEventListener('click', function () { buka(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') buka(false); });

  $('kl-tab').addEventListener('click', function (e) {
    var b = e.target.closest('button');
    if (!b) { return; }
    mode = b.dataset.v;
    Array.prototype.forEach.call(this.children, function (x) { x.setAttribute('aria-pressed', x === b); });
    render();
  });

  document.querySelector('.kl').addEventListener('click', function (e) {
    var c = e.target.closest('button.kl-item');
    if (c) { c.setAttribute('aria-expanded', c.getAttribute('aria-expanded') !== 'true'); }
  });

  cari.addEventListener('input', render);
  render();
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