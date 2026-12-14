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
  .pers { display: flex; flex-wrap: nowrap; gap: 8px; margin-top: 22px; overflow-x: auto; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
  .pers::-webkit-scrollbar { display: none; }
  .pers a { padding: 7px 16px; border: 1px solid var(--b-btn); border-radius: 100px; font-size: 13px; font-weight: 600; transition: border-color .2s, background .2s; }
  .pers a:hover { border-color: var(--b-btn-hover); background: var(--bg-hover); }
  .pers a[aria-current] { background: var(--bg-hover); border-color: var(--b-btn-hover); }

  .subnav { position: sticky; top: 73px; z-index: 50; background: rgba(0,22,51,.95); border-bottom: 1px solid var(--b-default); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); }
  .subnav-inner { position: relative; }
  .subnav ol { list-style: none; margin: 0; padding: 0; display: flex; gap: 0; }
  .subnav li { position: relative; flex: 1 1 0; min-width: 0; }
  .subnav li a { display: block; padding: 14px 18px; white-space: nowrap; font-size: 14.5px; font-weight: 600; color: var(--t-cap); position: relative; transition: color .2s; text-align: center; }
  .subnav li a::after { content: ''; position: absolute; left: 18px; right: 18px; bottom: 0; height: 3px; border-radius: 3px 3px 0 0; background: var(--accent, #fff); opacity: 0; transform: scaleX(.4); transform-origin: center; transition: opacity .2s, transform .2s; }
  .subnav li a:hover { color: var(--white); }
  .subnav li a[aria-current] { color: var(--white); }
  .subnav li a[aria-current]::after { opacity: 1; transform: scaleX(1); }
  @media (max-width: 720px) { .subnav ol { overflow-x: auto; scrollbar-width: none; } .subnav ol::-webkit-scrollbar { display: none; } .subnav li a { padding: 14px 14px; font-size: 14px; } }

  .pf-sec { padding: 80px 0; border-bottom: 1px solid var(--b-default); }
  .pf-sec.alt { background: var(--navy-footer); }
  /* Section pertama langsung di bawah sticky nav, tanpa jeda besar. */
  .pf-sec-lead { padding-top: 16px; }
  #pimpinan, #anggota { scroll-margin-top: 128px; }
  .pf-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 36px; }
  .pf-sec-lead .pf-head { margin-bottom: 22px; }
  .pf-head h2 { font-size: clamp(26px, 3.2vw, 38px); letter-spacing: -.9px; }
  .pf-head p { margin-top: 6px; font-size: 14.5px; color: var(--t-cap); }
  .hint { font-size: 12.5px; font-weight: 600; letter-spacing: 1.2px; text-transform: uppercase; color: var(--t-cap); }

  .av { position: relative; display: grid; place-items: center; overflow: hidden; background: linear-gradient(135deg, #002A5A, #001633); }
  .av::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0 1px, transparent 1px 18px); }
  .av .sil { position: absolute; left: 12%; right: 12%; bottom: 0; width: 76%; height: auto; fill: rgba(255,255,255,.10); stroke: rgba(255,255,255,.28); stroke-width: 1.2; }
  .av b { position: relative; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; letter-spacing: -1px; color: rgba(255,255,255,.4); }
  .av img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center top; }
  .av:has(> img) .sil { display: none; }

  .pc { display: flex; flex-direction: column; overflow: hidden; border: 1px solid var(--b-default); border-radius: 14px; background: var(--navy-card); box-shadow: var(--sh-md); transition: border-color .2s, transform .2s; }
  .pc:hover { border-color: var(--b-btn-hover); transform: translateY(-3px); }
  .pc-main { display: flex; flex-direction: column; flex: 1; min-height: 0; }
  .pc-main:hover .pc-i h3 { color: var(--white); }
  .pc .av { aspect-ratio: 3 / 4; width: 100%; }
  .pc .av b { font-size: 84px; }
  .pc-i { flex: 1; display: flex; flex-direction: column; padding: 24px 20px 0; text-align: center; }
  .pc-i h3 { margin: auto 0 12px; font-size: 21px; font-weight: 700; letter-spacing: .3px; line-height: 1.15; text-transform: uppercase; }
  .pc-i .pc-fak { margin: 0 0 12px; font-size: 13px; line-height: 1.3; color: var(--t-cap); }
  .pc-i .pc-note { margin: 0 0 12px; font-size: 10.5px; line-height: 1.55; color: var(--t-cap); }
  /* Nama selalu rata bawah mengikuti nama terpanjang di baris kartu;
     band jabatan menempel tepat di bawah fakultas. */
  .pc-i .role { margin: 0 -20px 0; padding: 7px 10px; border-top: 1px solid rgba(119,151,181,.26); border-bottom: 1px solid rgba(119,151,181,.26); background: rgba(28,57,86,.38); font-size: 11px; font-weight: 700; letter-spacing: 1.6px; text-transform: uppercase; color: var(--white); font-style: italic; }
  /* Tinggi tetap agar band jabatan tidak bergeser antar kartu (0 ikon pun sama). */
  .pc-soc { display: flex; align-items: center; justify-content: center; gap: 16px; min-height: 86px; padding: 22px 14px 24px; }
  .pc-soc a { width: 40px; height: 40px; display: grid; place-items: center; border: 2px solid rgba(144,169,196,.52); border-radius: 50%; color: var(--white); transition: background .18s, border-color .18s, color .2s; }
  .pc-soc a:hover { background: rgba(255,255,255,.08); border-color: rgba(210,225,242,.8); }
  .pc-soc svg { width: 18px; height: 18px; fill: currentColor; }

  .empty { padding: 28px; border: 1px dashed var(--b-default); border-radius: 8px; text-align: center; color: var(--t-cap); font-size: 14px; }

  /* Karosel Profil Dewan — kartu rata & slide halus */
  .pf-carousel { position: relative; }
  .pc-rail { overflow: hidden; margin: 0; }
  .pc-track { display: flex; gap: 36px; align-items: stretch; will-change: transform; transition: transform .65s cubic-bezier(.22,.61,.36,1); touch-action: pan-y; cursor: grab; }
  .pc-track.dragging { cursor: grabbing; transition: none; user-select: none; }
  .pc-track .pc { flex: 0 0 auto; }
  .car-btn { position: absolute; top: 50%; transform: translateY(-50%); width: 42px; height: 42px; display: grid; place-items: center; border: 1px solid var(--b-btn); border-radius: 50%; background: rgba(0,26,58,.72); color: var(--white); font-size: 20px; cursor: pointer; z-index: 3; backdrop-filter: blur(2px); transition: background .2s, border-color .2s, opacity .3s; box-shadow: 0 4px 12px rgba(0,0,0,.25); }
  .car-prev { left: 0; }
  .car-next { right: 0; }
  .car-btn:hover { background: var(--bg-hover); border-color: var(--b-btn-hover); }
  .car-btn[disabled] { opacity: .35; cursor: default; }
  .car-btn[disabled]:hover { background: rgba(0,26,58,.72); border-color: var(--b-btn); }
  .car-dots { display: flex; justify-content: center; gap: 6px; margin-top: 22px; }
  .car-dots button { position: relative; width: 26px; height: 24px; display: grid; place-items: center; border: 0; background: transparent; padding: 0; cursor: pointer; }
  .car-dots button::after { content: ''; width: 8px; height: 8px; border-radius: 100px; background: rgba(255,255,255,.28); transition: width .3s, background .3s; }
  .car-dots button.on::after { width: 22px; background: var(--accent, #fff); }
  .car-dots button:focus-visible, .car-btn:focus-visible { outline: 2px solid var(--accent, #fff); outline-offset: 2px; }

  @media (max-width: 1080px) {
    .subnav { top: 89px; }
    #pimpinan, #anggota { scroll-margin-top: 144px; }
  }
  @media (max-width: 720px) {
    .pf-hero { padding: 36px 0 32px; } .pf-sec { padding: 52px 0; } .pf-sec-lead { padding-top: 20px; }
    #pimpinan, #anggota { scroll-margin-top: 140px; }
    .pc-i { padding: 14px 12px 0; }
    .pc-i h3 { font-size: 18px; }
    .pc-i .role { margin-left: -12px; margin-right: -12px; }
    .pc .av { aspect-ratio: 3 / 4; }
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
        periode <strong style="color:#fff">{{ $periode?->name ?? '—' }}</strong>. Seluruh pimpinan dan anggota dewan berkedudukan setara.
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
                    </div>
        </div>
        @if ($pimpinan->isEmpty())
          <p class="empty">Belum ada data pimpinan.</p>
        @else
          @include('site.partials.profil-carousel', ['profils' => $pimpinan])
        @endif
      </div>
    </section>
  </div>

  {{-- ANGGOTA --}}
  <section class="pf-sec pf-sec-lead alt" id="anggota" aria-labelledby="h-anggota">
    <div class="container">
      <div class="pf-head">
        <div>
          <h2 id="h-anggota">Anggota Dewan</h2>
        </div>
      </div>
      @if ($anggota->isEmpty())
        <p class="empty">Tidak ada anggota.</p>
      @else
        @include('site.partials.profil-carousel', ['profils' => $anggota])
      @endif
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
  const initProfilCarousel = (() => {
    const configs = [];

    function build(root) {
      const rail = root.querySelector('.pc-rail');
      const track = root.querySelector('.pc-track');
      const cards = Array.from(track.children);
      const dotsWrap = root.querySelector('[data-dots]');
      if (!cards.length) return;

      const GAP = 36;
      let idx = 0;

      cards.forEach((c) => { c.style.flex = '0 0 auto'; });

      // Lebar tiap kartu: desktop 3 per slide, tablet 2 per slide,
      // mobile 1 kartu penuh + kartu sebelah yang mengintip (tipis).
      function cardWidth(railW) {
        if (railW >= 1080) return (railW - GAP * 2) / 3;
        if (railW >= 680) return (railW - GAP) / 2;
        return railW / 1.25;
      }

      function measure(animate = true) {
        const railW = rail.clientWidth;
        const width = cardWidth(railW);
        cards.forEach((c) => { c.style.flex = `0 0 ${width}px`; });
        const max = maxIndex(railW);
        if (idx > max) idx = max;
        render(max, animate);
        buildDots(max);
      }

      function pageCount(railW) {
        return railW >= 1080 ? 3 : railW >= 680 ? 2 : 1;
      }

      function maxIndex(railW) {
        return Math.max(0, cards.length - pageCount(railW));
      }

      // Geser track. Di mobile (1 kartu + mengintip) posisi terakhir
      // membuat kartu terakhir TAMPIL FULL menempel kanan, dan foto
      // sebelumnya yang mengintip dari kiri (tak ada ruang kosong).
      function shiftFor(railW, i) {
        if (i === undefined) i = idx;
        const cw = cardWidth(railW);
        const step = cw + GAP;
        const n = cards.length;
        if (railW < 680 && i >= n - 1) {
          return Math.max(0, (n - 1) * step - (railW - cw));
        }
        return Math.min(i * step, (n - 1) * step - Math.max(0, railW - cw));
      }

      function render(max, animate = true) {
        // Render dari resize/load (animate=false) menerapkan posisi tanpa
        // transisi agar track tidak meluncur sendiri; animasi hanya untuk
        // navigasi yang disengaja (tombol, titik, akhir drag).
        track.style.transition = animate ? '' : 'none';
        track.style.transform = `translateX(-${shiftFor(rail.clientWidth)}px)`;
        if (!animate) {
          requestAnimationFrame(() => requestAnimationFrame(() => { track.style.transition = ''; }));
        }
        if (dotsWrap) dotsWrap.querySelectorAll('button').forEach((d, i) => d.classList.toggle('on', i === idx));
        const prev = root.querySelector('[data-prev]');
        const next = root.querySelector('[data-next]');
        if (prev) prev.disabled = idx === 0;
        if (next) next.disabled = idx === max;
      }

      function buildDots(max) {
        if (!dotsWrap) return;
        dotsWrap.replaceChildren();
        for (let i = 0; i <= max; i++) {
          const b = document.createElement('button');
          b.type = 'button';
          b.setAttribute('aria-label', 'Slide ' + (i + 1));
          b.classList.toggle('on', i === idx);
          b.addEventListener('click', () => { idx = i; render(max); });
          dotsWrap.appendChild(b);
        }
      }

      const prev = root.querySelector('[data-prev]');
      const next = root.querySelector('[data-next]');
      if (prev) prev.addEventListener('click', () => { idx = Math.max(0, idx - 1); measure(); });
      if (next) next.addEventListener('click', () => {
        const railW = rail.clientWidth;
        idx = Math.min(maxIndex(railW), idx + 1);
        measure();
      });

      // Daftar posisi berhenti untuk tiap idx yang valid.
      function stops() {
        const railW = rail.clientWidth;
        const max = maxIndex(railW);
        const arr = [];
        for (let i = 0; i <= max; i++) arr.push(shiftFor(railW, i));
        return arr;
      }

      // Geser bebas tanpa tombol: drag mouse / swipe jari.
      // Pointer capture baru diambil setelah gerak melewati ambang klik,
      // agar klik mouse biasa pada kartu (link detail) tidak tertelan
      // capture — di PC capture sejak pointerdown membuat event click
      // tidak lagi sampai ke <a> di dalam kartu.
      let dragging = false, startX = 0, startIdx = 0, captured = false, moved = false;
      rail.style.touchAction = 'pan-y';

      rail.addEventListener('pointerdown', (e) => {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        if (maxIndex(rail.clientWidth) === 0) return;
        dragging = true;
        captured = false;
        moved = false;
        startX = e.clientX;
        startIdx = idx;
        track.classList.add('dragging');
      });

      rail.addEventListener('pointermove', (e) => {
        if (!dragging) return;
        const delta = e.clientX - startX;
        if (!moved && Math.abs(delta) > 4) moved = true;
        if (moved && !captured) {
          try { track.setPointerCapture(e.pointerId); captured = true; } catch (_) {}
        }
        if (!moved) return;
        const railW = rail.clientWidth;
        const s = stops();
        const raw = (startIdx * (cardWidth(railW) + GAP)) - delta;
        const clamp = Math.max(s[0], Math.min(s[s.length - 1], raw));
        track.style.transform = `translateX(-${clamp}px)`;
      });

      function endDrag(e) {
        if (!dragging) return;
        dragging = false;
        const wasMoved = moved;
        moved = false;
        captured = false;
        track.classList.remove('dragging');
        const railW = rail.clientWidth;
        const s = stops();
        const max = maxIndex(railW);
        if (max === 0) { idx = 0; render(max); return; }
        const delta = (e && e.clientX != null) ? e.clientX - startX : 0;
        let ti = 0, best = Infinity;
        if (Math.abs(delta) < 4) {
          ti = startIdx;
        } else {
          for (let i = 0; i < s.length; i++) {
            const d = Math.abs(s[i] - (startIdx * (cardWidth(railW) + GAP) - delta));
            if (d < best) { best = d; ti = i; }
          }
        }
        idx = Math.max(0, Math.min(max, ti));
        render(max);
        buildDots(max);
        // Drag sungguhan: jangan sampai lepas mouse membuka detail kartu.
        if (wasMoved) {
          const suppress = (ev) => { ev.preventDefault(); ev.stopPropagation(); };
          document.addEventListener('click', suppress, { capture: true, once: true });
          setTimeout(() => document.removeEventListener('click', suppress, { capture: true }), 350);
        }
      }
      rail.addEventListener('pointerup', endDrag);
      rail.addEventListener('pointercancel', endDrag);
      rail.addEventListener('pointerleave', endDrag);
      // Drag mouse di PC tidak boleh berubah jadi drag gambar/teks bawaan browser.
      track.addEventListener('dragstart', (e) => e.preventDefault());

      if (typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(() => measure(false)).observe(rail);
      }
      measure();
    }

    return () => {
      document.querySelectorAll('[data-carousel]').forEach((root) => {
        if (configs.includes(root)) return;
        configs.push(root);
        build(root);
      });
    };
  })();

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProfilCarousel);
  } else {
    initProfilCarousel();
  }
</script>

<script>
  // Fokuskan bar periode: geser horizontal agar pill periode aktif
  // tampil di tepi kiri dan terlihat di layar, bukan kembali ke awal.
  (function fokusPillPeriode() {
    const bar = document.querySelector('.pers');
    const aktif = bar && bar.querySelector('[aria-current="page"]');
    if (!bar || !aktif) return;
    const fokus = () => {
      const barRect = bar.getBoundingClientRect();
      const pillRect = aktif.getBoundingClientRect();
      bar.scrollLeft += pillRect.left - barRect.left;
    };
    requestAnimationFrame(fokus);
    // Font selesai termuat dapat mengubah lebar pill; kunci ulang sekali.
    window.addEventListener('load', fokus);
  })();
</script>

<script>
  (function scrollspyProfilDewan() {
    const links = Array.prototype.slice.call(document.querySelectorAll('#subnav #toc a[href^="#"]'));
    if (!links.length) return;
    const sections = links.map((l) => document.querySelector(l.getAttribute('href'))).filter(Boolean);

    function setActive(id) {
      links.forEach((l) => {
        if (id && l.getAttribute('href') === '#' + id) l.setAttribute('aria-current', 'true');
        else l.removeAttribute('aria-current');
      });
    }

    const onScroll = function () {
      const probe = window.scrollY + (window.innerHeight * 0.35);
      let current = null;
      for (const sec of sections) {
        if (sec.offsetTop <= probe) current = sec.getAttribute('id');
      }
      // Jika melewati akhir seluruh bagian, tandai yang terakhir.
      const last = sections[sections.length - 1];
      if (last && window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) {
        current = last.getAttribute('id');
      }
      setActive(current);
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    onScroll();
  })();
</script>
@endpush
