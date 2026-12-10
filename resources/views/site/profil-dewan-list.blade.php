@extends('layouts.site')

@section('title', 'Profil Dewan '.($periode?->name ?? '').' — '.($siteSettings['site_name'] ?? 'DPM UII'))
@section('meta_description', 'Susunan pimpinan dan anggota Dewan Permusyawaratan Mahasiswa Universitas Islam Indonesia pada periode kepengurusan aktif.')

@push('styles')
<style>
  .pf-page { color: rgba(255,255,255,.85); }
  .pf-hero { position: relative; overflow: hidden; padding: 56px 0 48px; border-bottom: 1px solid var(--b-default); background: linear-gradient(135deg, #002A5A 0%, #001E43 55%, #001633 100%); }
  .pf-hero::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.035) 0 1px, transparent 1px 28px); }
  .pf-hero .container { position: relative; }
  .pf-hero h1 { font-size: clamp(32px, 5vw, 52px); letter-spacing: -1.4px; line-height: 1.08; margin-bottom: 14px; }
  .pf-hero .crumb { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 28px; font-size: 12.5px; color: var(--t-cap); }
  .pf-hero .crumb a { transition: color .2s; } .pf-hero .crumb a:hover { color: var(--white); }
  .pf-hero .crumb span[aria-hidden] { opacity: .5; }
  .pf-hero .crumb span[aria-current] { color: var(--white); font-weight: 600; }
  .pg-desc { max-width: 620px; margin-bottom: 0; font-size: 16px; line-height: 1.7; color: var(--t-sub); }
  .pers { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 22px; }
  .pers a { padding: 7px 16px; border: 1px solid var(--b-btn); border-radius: 100px; font-size: 13px; font-weight: 600; transition: border-color .2s, background .2s; }
  .pers a:hover { border-color: var(--b-btn-hover); background: var(--bg-hover); }
  .pers a[aria-current] { background: var(--bg-hover); border-color: var(--b-btn-hover); }

  /* Navigasi bagian hanya menempel selama bagian Pimpinan (batas: .pf-pim). */
  .pf-pim { position: relative; }
  .subnav { position: sticky; top: 73px; z-index: 50; background: rgba(0,22,51,.95); border-bottom: 1px solid var(--b-default); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); }
  .subnav-inner { display: flex; align-items: center; justify-content: space-between; gap: 20px; }
  .subnav ol { list-style: none; display: flex; gap: 4px; padding: 8px 0; overflow-x: auto; scrollbar-width: none; }
  .subnav ol::-webkit-scrollbar { display: none; }
  .subnav li a { display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 100px; border: 1px solid transparent; white-space: nowrap; font-size: 13.5px; font-weight: 600; color: var(--t-cap); transition: color .2s, background .2s, border-color .2s; }
  .subnav li a:hover { color: var(--white); }

  .pf-sec { padding: 80px 0; border-bottom: 1px solid var(--b-default); }
  .pf-sec.alt { background: var(--navy-footer); }
  /* Section pertama langsung di bawah sticky nav, tanpa jeda besar. */
  .pf-sec-lead { padding-top: 28px; }
  #pimpinan, #anggota { scroll-margin-top: 128px; }
  .pf-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 36px; }
  .pf-head h2 { font-size: clamp(26px, 3.2vw, 38px); letter-spacing: -.9px; }
  .pf-head p { margin-top: 6px; font-size: 14.5px; color: var(--t-cap); }
  .hint { font-size: 12.5px; font-weight: 600; letter-spacing: 1.2px; text-transform: uppercase; color: var(--t-cap); }

  .av { position: relative; display: grid; place-items: center; overflow: hidden; background: linear-gradient(135deg, #002A5A, #001633); }
  .av::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0 1px, transparent 1px 18px); }
  .av .sil { position: absolute; left: 12%; right: 12%; bottom: 0; width: 76%; height: auto; fill: rgba(255,255,255,.10); stroke: rgba(255,255,255,.28); stroke-width: 1.2; }
  .av b { position: relative; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; letter-spacing: -1px; color: rgba(255,255,255,.4); }
  .av img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }

  .pc-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 20px; }
  .pc { display: block; overflow: hidden; border: 1px solid var(--b-default); border-radius: 12px; background: var(--navy-card); box-shadow: var(--sh-md); transition: border-color .2s, transform .2s; }
  .pc:hover { border-color: var(--b-btn-hover); transform: translateY(-3px); }
  .pc .av { aspect-ratio: 4 / 5; width: 100%; }
  .pc .av b { font-size: 88px; }
  .pc-i { padding: 22px 24px 26px; border-top: 1px solid var(--b-default); }
  .pc-i small { display: block; margin-bottom: 8px; font-size: 11.5px; font-weight: 600; letter-spacing: 1.6px; text-transform: uppercase; color: var(--t-cap); }
  .pc-i h3 { font-size: 24px; letter-spacing: -.6px; line-height: 1.2; }
  .pc-i span { display: block; margin-top: 4px; font-size: 13.5px; line-height: 1.5; color: var(--t-sub); }
  .pc-i em { display: inline-block; margin-top: 16px; font-style: normal; font-size: 13px; font-weight: 600; color: var(--white); }
  .pc-i em::after { content: ' →'; }

  .rail { display: flex; gap: 20px; overflow-x: auto; scroll-snap-type: x mandatory; padding: 2px 2px 22px; scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.35) transparent; }
  .rail::-webkit-scrollbar { height: 6px; } .rail::-webkit-scrollbar-thumb { background: rgba(255,255,255,.3); border-radius: 100px; }
  .rail .pc { flex: 0 0 calc((100% - 40px) / 3); scroll-snap-align: start; }

  .empty { padding: 28px; border: 1px dashed var(--b-default); border-radius: 8px; text-align: center; color: var(--t-cap); font-size: 14px; }

  @media (max-width: 1080px) {
    .subnav { top: 89px; }
    #pimpinan, #anggota { scroll-margin-top: 144px; }
    .pc-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } .rail .pc { flex-basis: calc((100% - 20px) / 2); }
  }
  @media (max-width: 720px) {
    .pf-hero { padding: 36px 0 32px; } .pf-sec { padding: 52px 0; } .pf-sec-lead { padding-top: 20px; }
    #pimpinan, #anggota { scroll-margin-top: 140px; }
    .pc-grid { grid-template-columns: minmax(0,1fr); } .rail .pc { flex-basis: 78%; } .pc-i h3 { font-size: 21px; }
  }
</style>
@endpush

@section('content')
<div class="pf-page">

  {{-- HERO --}}
  <section class="pf-hero">
    <div class="container">
      <nav class="crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">/</span>
        <a href="{{ url('/#fungsi') }}">Tentang</a><span aria-hidden="true">/</span>
        <span aria-current="page">Profil Dewan</span>
      </nav>
      <span class="eyebrow">Tentang DPM UII</span>
      <h1>Profil Dewan</h1>
      <p class="pg-desc">
        Susunan pimpinan dan anggota Dewan Permusyawaratan Mahasiswa Universitas Islam Indonesia
        periode <strong style="color:#fff">{{ $periode?->name ?? '—' }}</strong>. Seluruh anggota dewan berkedudukan setara.
      </p>
      @if ($periodePilihan->isNotEmpty())
        <div class="pers" aria-label="Periode kepengurusan">
          @foreach ($periodePilihan as $pilihan)
            <a href="{{ route('profil-dewan.index', ['periode' => $pilihan->name]) }}"
               @if ($pilihan->name === $periode?->name) aria-current="page" @endif>{{ $pilihan->name }}</a>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  {{-- NAVIGASI + PIMPINAN (satu wadah: sticky nav berhenti di akhir section) --}}
  <div class="pf-pim">
    <div class="subnav" id="subnav">
      <div class="container subnav-inner">
        <ol id="toc" aria-label="Navigasi Profil Dewan">
          <li><a href="#pimpinan">Pimpinan</a></li>
          <li><a href="#anggota">Anggota</a></li>
        </ol>
      </div>
    </div>

    <section class="pf-sec pf-sec-lead" id="pimpinan" aria-labelledby="h-pim">
      <div class="container">
        <div class="pf-head">
          <div>
            <h2 id="h-pim">Pimpinan Dewan</h2>
            <p>Ketua Umum, Sekretaris Jenderal, dan Ketua Komisi. Seluruh pimpinan berkedudukan setara; urutan tampil mengikuti susunan jabatan, bukan tingkatan.</p>
          </div>
        </div>
        @if ($pimpinan->isEmpty())
          <p class="empty">Belum ada data pimpinan.</p>
        @else
          <div class="pc-grid">
            @foreach ($pimpinan as $profil)
              @include('site.partials.profil-card', ['profil' => $profil])
            @endforeach
          </div>
        @endif
      </div>
    </section>
  </div>

  {{-- ANGGOTA --}}
  <section class="pf-sec alt" id="anggota" aria-labelledby="h-anggota">
    <div class="container">
      <div class="pf-head">
        <div>
          <h2 id="h-anggota">Anggota Dewan</h2>
          <p>Seluruh anggota Dewan Permusyawaratan Mahasiswa selain pimpinan.</p>
        </div>
        <span class="hint">{{ $anggota->count() }} anggota</span>
      </div>
      @if ($anggota->isEmpty())
        <p class="empty">Belum ada data anggota.</p>
      @else
        <div class="pc-grid">
          @foreach ($anggota as $profil)
            @include('site.partials.profil-card', ['profil' => $profil])
          @endforeach
        </div>
      @endif
    </div>
  </section>

</div>
@endsection
