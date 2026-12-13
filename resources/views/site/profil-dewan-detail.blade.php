@extends('layouts.site')

@section('title')
    {{ $profil->nama_lengkap }} — Profil Dewan — DPM UII
@endsection
@section('meta_description')
    Profil {{ $profil->nama_lengkap }}, {{ $profil->jabatan }} DPM UII periode {{ $profil->periode }}.
@endsection

@section('content')
@php
    $foto = $profil->fotoDetailUrl();
    $tugas = $profil->daftarTugas();
    $parts = array_slice(explode(' ', trim($profil->nama_lengkap)), 0, 2);
    $initials = strtoupper(implode('', array_map(fn($w) => mb_substr($w, 0, 1), $parts)));
@endphp

<style>
  .av { position: relative; display: grid; place-items: center; overflow: hidden; background: linear-gradient(135deg, #002A5A, #001633); }
  .av::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0 1px, transparent 1px 18px); }
  .av .sil { position: absolute; left: 12%; width: 76%; bottom: 0; height: auto; fill: rgba(255,255,255,.10); stroke: rgba(255,255,255,.28); stroke-width: 1.2; }
  .av img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }
  .av b { position: relative; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; letter-spacing: -1px; color: rgba(255,255,255,.4); }

  .soc { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; }
  .soc a { width: 42px; height: 42px; display: grid; place-items: center; border: 1px solid var(--b-btn); border-radius: 50%; color: var(--white); transition: background .2s, border-color .2s; }
  .soc a:hover { background: var(--bg-hover); border-color: var(--b-btn-hover); }
  .soc svg { width: 17px; height: 17px; fill: currentColor; }

  .ph-hero { padding: 28px 0 44px; border-bottom: 1px solid var(--b-default); background: linear-gradient(135deg, #002A5A 0%, #001E43 55%, #001633 100%); position: relative; }
  .ph-hero::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,.035) 0 1px, transparent 1px 26px); pointer-events: none; }
  .ph-hero .container { position: relative; }
  .ph-hero .crumb { margin-bottom: 28px; }
  .ph-row { display: flex; align-items: center; gap: 34px; }
  .ph-row .av { flex: none; width: 190px; height: 238px; border: 1px solid rgba(212,188,140,.55); border-radius: 12px; box-shadow: 0 0 0 1px rgba(212,188,140,.18), var(--sh-md); }
  .ph-row .av b { font-size: 46px; }
  .ph-t h1 { font-size: clamp(32px, 5vw, 52px); letter-spacing: -1.4px; line-height: 1.08; margin-bottom: 14px; }
  .ph-t p { font-size: 15px; color: var(--t-sub); line-height: 1.7; }
  .ph-t .soc { margin-top: 20px; }

  .dt-wrap { padding: 48px 0 72px; } .dt-wrap .main { max-width: 900px; }

  .main > section { margin-bottom: 48px; }
  .main > section:last-of-type { margin-bottom: 0; }

  .sh { margin-bottom: 18px; }
  .sh h2 { font-size: clamp(23px, 2.6vw, 30px); letter-spacing: -.6px; }

  .bio { max-width: 720px; font-size: 16px; line-height: 1.9; color: var(--t-body); margin-top: 4px; }

  .empty { padding: 24px; border: 1px dashed var(--b-default); border-radius: 10px; text-align: center; font-size: 14px; color: var(--t-cap); }

  /* Kartu data dengan ikon di kiri */
  .dl { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
  .dl > div { display: flex; align-items: center; gap: 16px; min-height: 68px; padding: 14px 18px; border: 1px solid rgba(255,255,255,.10); border-radius: 12px; background: var(--navy-card); }
  .dl .di-ic { flex: none; width: 34px; height: 34px; display: grid; place-items: center; border: 1px solid rgba(255,255,255,.14); border-radius: 9px; color: var(--t-sub); }
  .dl .di-ic svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
  .dl small { display: block; margin-bottom: 2px; font-size: 10.5px; font-weight: 600; letter-spacing: 1.3px; text-transform: uppercase; color: var(--t-cap); }
  .dl b { display: block; font-size: 15px; font-weight: 600; color: var(--white); }
  .dl b.mono { font-variant-numeric: tabular-nums; letter-spacing: 1.5px; }
  .dl .dot { display: inline-block; width: 7px; height: 7px; margin-left: 6px; border-radius: 50%; background: #4ade80; vertical-align: 1px; }

  /* Daftar tugas bernomor */
  .tg { list-style: none; display: grid; gap: 10px; }
  .tg li { display: flex; align-items: flex-start; gap: 18px; padding: 16px 20px; border: 1px solid rgba(255,255,255,.10); border-radius: 12px; background: var(--navy-card); font-size: 15px; line-height: 1.7; color: var(--t-body); transition: border-color .2s, background .2s; }
  .tg li:hover { border-color: var(--b-btn); background: var(--navy-hover); }
  .tg li b { flex: none; width: 34px; text-align: center; color: transparent; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; line-height: 1.4; letter-spacing: -.5px; -webkit-text-stroke: 1px rgba(255,255,255,.4); }
  .tg li span { padding-top: 6px; }

  .ct { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
  .ct a { display: flex; align-items: center; gap: 14px; padding: 16px 20px; border: 1px solid rgba(255,255,255,.10); border-radius: 12px; background: var(--navy-card); transition: border-color .2s, background .2s; }
  .ct a:hover { border-color: var(--b-btn); background: var(--navy-hover); }
  .ct svg { width: 20px; height: 20px; flex-shrink: 0; fill: currentColor; }
  .ct small { display: block; font-size: 10.5px; font-weight: 600; letter-spacing: 1.3px; text-transform: uppercase; color: var(--t-cap); }
  .ct b { font-size: 14.5px; font-weight: 600; color: var(--white); word-break: break-all; }

  @media (max-width: 720px) {
    .ph-row { flex-direction: column; align-items: flex-start; gap: 20px; }
    .ph-row .av { width: 140px; height: 176px; }
    .dl, .ct { grid-template-columns: 1fr; }
    .tg li { padding: 14px 16px; gap: 14px; }
  }
</style>

<section class="ph-hero">
  <div class="container">
    <nav class="crumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span aria-hidden="true">/</span>
      <a href="/#fungsi">Tentang</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('profil-dewan.index') }}">Profil Dewan</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page">{{ $profil->nama_lengkap }}</span>
    </nav>
    <div class="ph-row">
      <div class="av">
        <svg class="sil" viewBox="0 0 100 120" aria-hidden="true"><circle cx="50" cy="40" r="20"/><path d="M12 120c0-26 17-42 38-42s38 16 38 42z"/></svg>
        @if ($foto)
          <img src="{{ $foto }}" alt="Foto {{ $profil->nama_lengkap }}" onerror="this.remove()">
        @else
          <b>{{ $initials }}</b>
        @endif
      </div>
      <div class="ph-t">
        <h1>{{ $profil->nama_lengkap }}</h1>
        <p>{{ $profil->jabatan }} Dewan Permusyawaratan Mahasiswa<br>Universitas Islam Indonesia · Periode {{ $profil->periode }}</p>
        <div class="soc" aria-label="Sosial media">
          @if($profil->instagram)
          <a href="{{ $profil->instagram }}" target="_blank" rel="noopener" aria-label="Instagram {{ $profil->nama_lengkap }}">
            <svg viewBox="0 0 448 512"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></path></svg>
          </a>
          @endif
          @if($profil->linkedin)
          <a href="{{ $profil->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn {{ $profil->nama_lengkap }}">
            <svg viewBox="0 0 448 512"><path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"/></svg>
          </a>
          @endif
          @if($profil->email)
          <a href="mailto:{{ $profil->email }}" target="_blank" rel="noopener" aria-label="Email {{ $profil->nama_lengkap }}">
            <svg viewBox="0 0 512 512"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176v208c0 35.3 28.7 64 64 64h384c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
          </a>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>

<section class="dt-wrap">
  <div class="container">
    <div class="main">
      <section aria-labelledby="s1">
        <div class="sh"><h2 id="s1">Identitas</h2></div>
        <div class="dl">
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.4"/><path d="M4.8 20c0-3.6 3.2-6.2 7.2-6.2s7.2 2.6 7.2 6.2"/></svg></span>
            <div><small>Nama lengkap</small><b>{{ $profil->nama_lengkap }}</b></div>
          </div>
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><rect x="2.5" y="5" width="19" height="14" rx="2.2"/><circle cx="8.5" cy="11" r="1.9"/><path d="M5.6 15.7c.4-1.4 1.5-2.2 2.9-2.2s2.5.8 2.9 2.2M14 9.5h4M14 13h4"/></svg></span>
            <div><small>NIM</small><b class="mono">{{ $profil->nim }}</b></div>
          </div>
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="1.6"/><path d="M8 7h2M14 7h2M8 11h2M14 11h2M8 15h2M14 15h2M10 21v-3h4v3"/></svg></span>
            <div><small>Fakultas</small><b>{{ $profil->fakultas }}</b></div>
          </div>
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><path d="M2 9l10-4.8L22 9l-10 4.8L2 9z"/><path d="M6 11.2V15c0 1.6 2.7 3 6 3s6-1.4 6-3v-3.8M22 9v5.5"/></svg></span>
            <div><small>Program studi</small><b>{{ $profil->program_studi }}</b></div>
          </div>
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><path d="M3 8.5l9-4 9 4-9 4-9-4z"/><path d="M6.5 10.6V15c0 1.4 2.5 2.7 5.5 2.7s5.5-1.3 5.5-2.7v-4.4"/></svg></span>
            <div><small>Angkatan</small><b>{{ $profil->angkatan }}</b></div>
          </div>
        </div>
      </section>

      <section aria-labelledby="s1b">
        <div class="sh"><h2 id="s1b">Keanggotaan</h2></div>
        <div class="dl">
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><path d="M3 7.5l4 4L12 5l5 6.5 4-4v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 16.5v-9z"/></svg></span>
            <div><small>Jabatan</small><b>{{ $profil->jabatan }}</b></div>
          </div>
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M2.8 19.5c0-3 2.8-5.2 6.2-5.2s6.2 2.2 6.2 5.2"/><path d="M16.5 5.4a3 3 0 0 1 0 5.2M20.8 19.5c0-2.3-1.5-4-3.8-4.6"/></svg></span>
            <div><small>Unit kerja</small><b>{{ $profil->unit_kerja }}</b></div>
          </div>
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 9.5h18M8 3v4M16 3v4"/></svg></span>
            <div><small>Periode</small><b>{{ $profil->periode }}</b></div>
          </div>
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></svg></span>
            <div><small>Masa jabatan</small><b>{{ $profil->masa_jabatan }}</b></div>
          </div>
          <div>
            <span class="di-ic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="3.2" fill="currentColor" stroke="none"/></svg></span>
            <div><small>Status</small><b>{{ $profil->status }}@if (strtolower((string) $profil->status) === 'aktif')<span class="dot" aria-hidden="true"></span>@endif</b></div>
          </div>
        </div>
      </section>

      @if (filled($profil->bio))
      <section aria-labelledby="s0">
        <div class="sh"><h2 id="s0">Bio</h2></div>
        <p class="bio">{{ $profil->bio }}</p>
      </section>
      @endif

      <section aria-labelledby="s2">
        <div class="sh"><h2 id="s2">Tugas dan Wewenang</h2></div>
        @if ($tugas === [])
          <p class="empty">Tugas dan wewenang belum diisi.</p>
        @else
          <ol class="tg">
            @foreach ($tugas as $index => $item)
            <li><b>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</b><span>{{ $item }}</span></li>
            @endforeach
          </ol>
        @endif
      </section>

      <section aria-labelledby="s3">
        <div class="sh"><h2 id="s3">Sosial Media dan Kontak</h2></div>
        <div class="ct">
          @if($profil->instagram)
          <a href="{{ $profil->instagram }}" target="_blank" rel="noopener">
            <svg viewBox="0 0 448 512"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></path></svg>
            <small>Instagram</small><b>{{ '@' . \Illuminate\Support\Str::afterLast(rtrim($profil->instagram, '/'), '/') }}</b>
          </a>
          @endif
          @if($profil->linkedin)
          <a href="{{ $profil->linkedin }}" target="_blank" rel="noopener">
            <svg viewBox="0 0 448 512"><path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"/></svg>
            <small>LinkedIn</small><b>{{ \Illuminate\Support\Str::afterLast(rtrim($profil->linkedin, '/'), '/') }}</b>
          </a>
          @endif
          @if($profil->email)
          <a href="mailto:{{ $profil->email }}" target="_blank" rel="noopener">
            <svg viewBox="0 0 512 512"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176v208c0 35.3 28.7 64 64 64h384c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
            <small>Email</small><b>{{ $profil->email }}</b>
          </a>
          @endif
        </div>
      </section>

      @php
        $angkatan = (int) $profil->angkatan;
        $tampilkanCatatanFoto = $angkatan > 0 && $angkatan <= 22 && $profil->foto_detail_path;
      @endphp

      @if ($tampilkanCatatanFoto)
      <section aria-labelledby="catatan-foto" style="margin-top: 48px; padding-top: 24px; border-top: 1px solid var(--b-default);">
        <p id="catatan-foto" style="font-size: 13px; line-height: 1.7; color: var(--t-cap);">
          Catatan: Foto ini merupakan hasil restorasi dan perbaikan kualitas dari dokumentasi asli di Instagram Pemilwa.
        </p>
      </section>
      @endif
    </div>
  </div>
</section>
@endsection
