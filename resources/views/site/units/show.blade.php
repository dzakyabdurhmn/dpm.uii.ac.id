@extends('layouts.site')

@section('title')
    {{ $unit->name }} — {{ $siteSettings['site_name'] ?? 'DPM UII' }}
@endsection

@section('meta_description')
    Susunan pengurus {{ $unit->name }} DPM UII pada periode kepengurusan aktif.
@endsection

@push('styles')
<style>
  .unit-page { color: rgba(255,255,255,.85); }
  .unit-hero { position: relative; overflow: hidden; padding: 56px 0 48px; border-bottom: 1px solid var(--b-default); background: linear-gradient(135deg, #002A5A 0%, #001E43 55%, #001633 100%); }
  .unit-hero::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.035) 0 1px, transparent 1px 28px); }
  .unit-hero .container { position: relative; }
  .unit-hero h1 { font-size: clamp(32px, 5vw, 52px); letter-spacing: -1.4px; line-height: 1.08; margin-bottom: 14px; }
  .unit-hero .crumb { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; font-size: 12.5px; color: var(--t-cap); }
  .unit-hero .crumb a { transition: color .2s; } .unit-hero .crumb a:hover { color: var(--white); }
  .unit-hero .crumb span[aria-hidden] { opacity: .5; }
  .unit-hero .crumb span[aria-current] { color: var(--white); font-weight: 600; }
  .unit-hero .unit-desc { max-width: 640px; font-size: 15.5px; line-height: 1.7; color: var(--t-sub); margin-bottom: 18px; }
  .unit-hero .meta { display: flex; flex-wrap: wrap; gap: 10px; }
  .unit-hero .meta span { display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px; border: 1px solid var(--b-btn); border-radius: 100px; font-size: 12.5px; font-weight: 600; color: var(--white); background: rgba(0,22,51,.5); }
  .unit-hero .meta span b { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; line-height: 1; }
  .unit-hero .meta span small { font-size: 11px; font-weight: 500; letter-spacing: .8px; text-transform: uppercase; color: var(--t-cap); }

  .subnav { position: sticky; top: 73px; z-index: 50; background: rgba(0,22,51,.95); border-bottom: 1px solid var(--b-default); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); }
  .subnav::after { content: ''; position: absolute; left: 0; bottom: -1px; height: 2px; width: calc(var(--p, 0) * 100%); background: var(--white); transition: width .1s linear; }
  .subnav-inner { display: flex; align-items: center; justify-content: space-between; gap: 20px; }
  .subnav ol { list-style: none; display: flex; gap: 4px; padding: 10px 0; overflow-x: auto; scrollbar-width: none; }
  .subnav ol::-webkit-scrollbar { display: none; }
  .subnav li a { display: flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 100px; border: 1px solid transparent; white-space: nowrap; font-size: 13.5px; font-weight: 600; color: var(--t-cap); transition: color .2s, background .2s, border-color .2s; }
  .subnav li a em { font-style: normal; font-size: 11px; opacity: .6; }
  .subnav li a:hover { color: var(--white); }
  .subnav li a[aria-current="true"] { color: var(--white); background: rgba(255,255,255,.10); border-color: rgba(255,255,255,.35); }
  .periode-tabs { display: flex; align-items: center; gap: 6px; padding: 10px 0; overflow-x: auto; scrollbar-width: none; flex-shrink: 0; }
  .periode-tabs::-webkit-scrollbar { display: none; }
  .periode-tabs .plabel { flex: 0 0 auto; margin-right: 4px; font-size: 10.5px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--t-cap); }
  .periode-tab { flex: 0 0 auto; padding: 7px 15px; border-radius: 100px; border: 1px solid var(--b-btn); background: transparent; color: var(--t-sub); font: inherit; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; transition: color .2s, background .2s, border-color .2s; }
  .periode-tab:hover { color: var(--white); border-color: var(--b-btn-hover); background: rgba(255,255,255,.06); }
  .periode-tab:focus-visible { outline: 2px solid var(--white); outline-offset: 2px; }
  .periode-tab[aria-pressed="true"] { background: var(--white); border-color: var(--white); color: #001E43; }
  @media (max-width: 1080px) {
    .subnav-inner { flex-direction: column; align-items: stretch; gap: 0; }
    .periode-tabs { border-top: 1px solid var(--b-default); }
  }

  .unit-sec { padding: 80px 0; border-bottom: 1px solid var(--b-default); }
  .unit-sec.alt { background: var(--navy-footer); }
  .unit-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 36px; }
  .unit-head .no { display: block; margin-bottom: 4px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 56px; font-weight: 800; line-height: .9; letter-spacing: -2.4px; color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,.3); }
  .unit-head h2 { font-size: clamp(24px, 2.6vw, 30px); letter-spacing: -.6px; line-height: 1.15; }
  .unit-head p { margin-top: 6px; font-size: 14.5px; color: var(--t-cap); }
  .unit-head .cnt { font-size: 12.5px; font-weight: 600; letter-spacing: 1.2px; text-transform: uppercase; color: var(--t-cap); }

  .av { position: relative; display: grid; place-items: center; overflow: hidden; background: linear-gradient(135deg, #002A5A, #001633); }
  .av::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0 1px, transparent 1px 18px); }
  .av .sil { position: absolute; left: 12%; right: 12%; bottom: 0; width: 76%; height: auto; fill: rgba(255,255,255,.10); stroke: rgba(255,255,255,.28); stroke-width: 1.2; }
  .av b { position: relative; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; letter-spacing: -1px; color: rgba(255,255,255,.4); }
  .av img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }

  .lead { display: grid; grid-template-columns: 360px 1fr; border: 1px solid var(--b-btn); border-radius: 12px; background: var(--navy-card); overflow: hidden; box-shadow: var(--sh-md); cursor: pointer; transition: border-color .2s; }
  .lead:hover { border-color: var(--b-btn-hover); }
  .lead .av { min-height: 420px; } .lead .av b { font-size: 96px; }
  .lead-info { display: flex; flex-direction: column; justify-content: center; padding: 44px 48px; }
  .role { display: inline-block; align-self: flex-start; margin-bottom: 16px; padding: 4px 14px; border: 1px solid var(--b-btn); border-radius: 100px; font-size: 11.5px; font-weight: 600; letter-spacing: 1.6px; text-transform: uppercase; color: var(--white); }
  .lead-info h3 { font-size: clamp(30px, 4vw, 48px); letter-spacing: -1.4px; line-height: 1.08; margin-bottom: 14px; }
  .lead-info p { font-size: 15px; line-height: 1.8; color: var(--t-sub); max-width: 520px; }
  .facts-l { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 22px; }
  .facts-l span { padding: 6px 14px; border: 1px solid var(--b-default); border-radius: 6px; background: rgba(255,255,255,.04); font-size: 13px; color: var(--t-body); }
  .more { margin-top: 24px; font-size: 13px; font-weight: 600; color: var(--white); }
  .more::after { content: ' →'; }

  .g2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-top: 14px; }
  .g3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
  .mc { display: grid; grid-template-columns: 88px 1fr; gap: 18px; align-items: center; padding: 16px; width: 100%; text-align: left; font: inherit; color: inherit; background: var(--navy-card); border: 1px solid var(--b-default); border-radius: 8px; cursor: pointer; transition: border-color .2s, background .2s, transform .2s; }
  .mc:hover { border-color: var(--b-btn); background: var(--navy-hover); transform: translateY(-2px); }
  .mc .av { width: 88px; height: 88px; border-radius: 8px; } .mc .av b { font-size: 28px; }
  .mc.big { grid-template-columns: 112px 1fr; padding: 20px; } .mc.big .av { width: 112px; height: 112px; } .mc.big .av b { font-size: 34px; }
  .mc small { display: block; margin-bottom: 4px; font-size: 11px; font-weight: 600; letter-spacing: 1.4px; text-transform: uppercase; color: var(--t-cap); }
  .mc h3 { font-size: 17px; letter-spacing: -.2px; line-height: 1.3; margin-bottom: 4px; }
  .mc span.m { display: block; font-size: 12.5px; line-height: 1.5; color: var(--t-cap); }
  .empty { padding: 28px; border: 1px dashed var(--b-default); border-radius: 8px; text-align: center; color: var(--t-cap); font-size: 14px; }

  /* ===== GANTUNG-FLIP (gaya MENTARI, palet DPM) ===== */
  .hb-row { display: flex; flex-wrap: wrap; justify-content: center; gap: 24px 20px; margin-top: 8px; }
  .hg { width: calc((100% - 80px) / 5); padding-top: 56px; position: relative; transform-origin: 50% 0; animation: hb-ayun 1.6s ease-out both; animation-delay: calc(var(--i) * 90ms); touch-action: pan-y; cursor: grab; }
  .hg.dragging { cursor: grabbing; }
  .hg.kepala { width: min(100%, 320px); }
  .hg:hover { animation: hb-goyang 1.2s ease-in-out; }
  .hg::before { content: ''; position: absolute; top: 0; left: calc(50% - 9px); width: 18px; height: 66px; background: repeating-linear-gradient(180deg, #4c97f0 0 10px, #1d5fb0 10px 20px); border-radius: 3px 3px 1px 1px; }
  .hg::after { content: ''; position: absolute; top: 50px; left: calc(50% - 17px); width: 34px; height: 18px; border-radius: 5px; background: linear-gradient(#d6e2f0, #63789a); z-index: 2; box-shadow: 0 3px 6px rgba(0,0,0,.35); }
  .hc { display: block; width: 100%; aspect-ratio: 5 / 8; background: none; border: 0; color: inherit; text-decoration: none; text-align: center; padding: 0; cursor: pointer; }
  .hflip { display: block; position: relative; height: 100%; transform-style: preserve-3d; transition: transform .7s cubic-bezier(.3,.8,.3,1); }
  .hc[aria-expanded="true"] .hflip { transform: rotateY(180deg); }
  .hface { position: absolute; inset: 0; display: flex; flex-direction: column; overflow: hidden; border-radius: 18px; border: 1px solid var(--b-btn); background: var(--navy-card); box-shadow: var(--sh-md); backface-visibility: hidden; -webkit-backface-visibility: hidden; }
  .kepala .hface { border-color: var(--b-btn-hover); }
  .hphoto { position: relative; flex: 1; display: grid; place-items: center; overflow: hidden; background: linear-gradient(165deg, #002A5A, #001633 80%); }
  .hphoto::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0 1px, transparent 1px 18px); }
  .hphoto .sil { position: absolute; left: 15%; right: 15%; bottom: 0; width: 70%; height: auto; fill: rgba(255,255,255,.08); stroke: rgba(255,255,255,.24); stroke-width: 1.2; }
  .hphoto i { position: relative; font: 800 52px 'Plus Jakarta Sans', 'Inter', sans-serif; font-style: normal; color: rgba(255,255,255,.32); }
  .hphoto img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }
  .hname { display: block; padding: 12px 10px; }
  .hname strong { display: block; font: 700 15px/1.3 'Plus Jakarta Sans', 'Inter', sans-serif; color: var(--white); }
  .hname em { display: block; margin-top: 3px; font-style: normal; font-size: 12px; color: var(--t-cap); }
  .hsub { display: block; margin: 2px 0 0; font-size: 12px; color: var(--t-cap); }
  .kepala .hname strong { font-size: 21px; } .kepala .hname em { font-size: 13px; }
  .kepala .hsub { color: var(--t-sub); }
  .hback { transform: rotateY(180deg); justify-content: center; padding: 16px 12px; gap: 8px; background: linear-gradient(165deg, #002A5A, #001a3a); }
  .hback .hname { padding: 0; }
  .hback .hsub { line-height: 1.5; }
  .hback .hd { display: -webkit-box; overflow: hidden; font-size: 11.5px; line-height: 1.5; color: var(--t-cap); -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
  .hdetail { display: inline-flex; align-items: center; gap: 6px; margin-top: 4px; padding: 8px 14px; border: 1px solid var(--b-btn); border-radius: 8px; background: rgba(255,255,255,.05); font-size: 12px; font-weight: 600; color: var(--white); text-decoration: none; transition: background .2s, border-color .2s; }
  .hdetail:hover { background: var(--bg-hover); border-color: var(--b-btn-hover); }
  @keyframes hb-ayun { 0% { opacity: 0; transform: rotate(7deg); } 30% { opacity: 1; transform: rotate(-4deg); } 55% { transform: rotate(2.5deg); } 78% { transform: rotate(-1deg); } 100% { transform: rotate(0); } }
  @keyframes hb-goyang { 25% { transform: rotate(3deg); } 60% { transform: rotate(-2deg); } }
  @media (max-width: 1000px) { .hg { width: calc((100% - 40px) / 3); } }
  @media (max-width: 720px) { .hb-row { gap: 12px; } .hg { width: calc((100% - 12px) / 2); } .hg.kepala { width: min(80%, 300px); } .hname strong { font-size: 13px; } }
  @media (prefers-reduced-motion: reduce) { .hg, .hg:hover { animation: none; } .hflip { transition: none; } }

  .pdlg2 { margin: auto; width: min(520px, calc(100vw - 32px)); padding: 0; border: 1px solid var(--b-btn); border-radius: 12px; background: var(--navy-card); color: var(--t-body); box-shadow: var(--sh-lg); }
  .pdlg2::backdrop { background: rgba(0,10,25,.72); backdrop-filter: blur(3px); }
  .pdlg2 .av { height: 240px; } .pdlg2 .av b { font-size: 72px; }
  .pd-body { padding: 26px 28px 28px; }
  .pd-body h3 { font-size: 26px; letter-spacing: -.6px; margin-bottom: 4px; }
  .pd-body .rl { margin-bottom: 18px; font-size: 13px; font-weight: 600; letter-spacing: 1.2px; text-transform: uppercase; color: var(--t-cap); }
  .pd-body dl { display: grid; grid-template-columns: 110px 1fr; gap: 10px 14px; padding: 16px 0; border-top: 1px solid var(--b-default); border-bottom: 1px solid var(--b-default); font-size: 14px; }
  .pd-body dt { color: var(--t-cap); } .pd-body dd { color: var(--white); }
  .pd-body p { margin-top: 16px; font-size: 14px; line-height: 1.8; color: var(--t-sub); }
  .pd-x { position: absolute; top: 12px; right: 12px; width: 36px; height: 36px; display: grid; place-items: center; border: 1px solid var(--b-btn); border-radius: 50%; background: rgba(0,22,51,.8); color: var(--white); font-size: 20px; line-height: 1; cursor: pointer; z-index: 2; }
  .pd-x:hover { border-color: var(--b-btn-hover); }

  @media (max-width: 1080px) { .g3 { grid-template-columns: 1fr 1fr; } .lead { grid-template-columns: 280px 1fr; } .lead-info { padding: 32px; } }
  @media (max-width: 720px) { .unit-hero { padding: 36px 0 32px; } .unit-sec { padding: 52px 0; } .lead { grid-template-columns: 1fr; } .lead .av { min-height: 320px; } .lead-info { padding: 24px 22px 28px; } .g2, .g3 { grid-template-columns: 1fr; } .unit-head .no { font-size: 44px; } }

</style>
@endpush

@push('scripts')
<script>
  window.UNIT_DATA = @json($unitData ?? []);
  window.UNIT_SLUG = @json($unit->slug);
  const $ = id => document.getElementById(id);
  const esc = s => String(s ?? '').replace(/[&<>"]/g, c => '&#' + c.charCodeAt(0) + ';');
  const ini = n => n.split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase();
  const SIL = '<svg class="sil" viewBox="0 0 100 120" aria-hidden="true"><circle cx="50" cy="40" r="20"/><path d="M12 120c0-26 17-42 38-42s38 16 38 42z"/></svg>';

  function avatarHtml(a, size = 'default') {
    const cls = size === 'lead' ? 'av' : (size === 'big' ? 'av' : 'av');
    const hasPhoto = a.photo_path && a.photo_path.trim() !== '';
    const photoUrl = hasPhoto ? asset(a.photo_path) : '';
    const initials = ini(a.name);
    return '<div class="' + cls + '">' + SIL +
      (hasPhoto ? '<img src="' + esc(photoUrl) + '" alt="Foto ' + esc(a.name) + '" loading="lazy" onerror="this.remove()">' : '') +
      '<b>' + esc(initials) + '</b></div>';
  }

  function metaHtml(a) {
    const parts = [a.fakultas, a.prodi, a.angkatan ? 'Angkatan ' + a.angkatan : null].filter(Boolean);
    return parts.length ? '<span class="m">' + esc(parts.slice(0, 2).join(' · ')) + '</span>' : '';
  }

  let registry = [];
  function reg(a) { registry.push(a); return registry.length - 1; }

  function card(a, big = false) {
    return kartu(a, registry.length, big ? 'big' : '').replace(/ class="hg /, ' class="hg ' + (big ? 'big ' : ''));
  }

  function hangPhoto(a) {
    const src = a.photo_path ? asset(a.photo_path) : '';
    return '<span class="hphoto">' + SIL + '<i aria-hidden="true">' + esc(ini(a.name)) + '</i>' +
      (src ? '<img src="' + esc(src) + '" alt="" loading="lazy" onerror="this.remove()">' : '') + '</span>';
  }

  function infoRef(a) {
    const parts = [a.fakultas, a.prodi, a.angkatan ? 'Angkatan ' + a.angkatan : null].filter(Boolean);
    return esc(parts.slice(0, 2).join(', '));
  }

  function profUrl(a) {
    return '/unit/' + window.UNIT_SLUG + '/profil-fungsionaris/' + encodeURIComponent(a.nim || a.id);
  }

  function kartu(a, idx, cls) {
    const nm = '<span class="hname"><strong>' + esc(a.name) + '</strong><em>' + esc(a.position) + '</em></span>';
    const info = infoRef(a);
    return '<div class="hg ' + (cls || '') + '" style="--i:' + idx + '">' +
      '<div class="hc" role="button" tabindex="0" aria-expanded="false" aria-label="Balik kartu ' + esc(a.name) + '"><span class="hflip">' +
        '<span class="hface">' + hangPhoto(a) + nm + '</span>' +
        '<span class="hface hback">' + nm +
          (info ? '<span class="hsub">' + info + '</span>' : '') +
          (a.description ? '<span class="hd">' + esc(a.description) + '</span>' : '') +
          '<a class="hdetail" href="' + profUrl(a) + '">Lihat detail <span aria-hidden="true">→</span></a>' +
        '</span>' +
      '</span></div></div>';
  }

  function lead(a, period) {
    const nm = '<span class="hname"><strong>' + esc(a.name) + '</strong><em>' + esc(a.position) + '</em></span>';
    const parts = [a.fakultas, a.prodi, a.angkatan ? 'Angkatan ' + a.angkatan : null].filter(Boolean);
    return '<div class="hb-row"><div class="hg kepala" style="--i:0">' +
      '<div class="hc" role="button" tabindex="0" aria-expanded="false" aria-label="Balik kartu ' + esc(a.name) + '"><span class="hflip">' +
        '<span class="hface">' + hangPhoto(a) + nm +
          '<span class="hsub">' + esc(parts.join(' · ')) + '</span></span>' +
        '<span class="hface hback">' + nm +
          '<span class="hsub">' + esc(parts.join(' · ')) + '</span>' +
          (a.description ? '<span class="hd">' + esc(a.description) + '</span>' : '') +
          '<a class="hdetail" href="' + profUrl(a) + '">Lihat detail <span aria-hidden="true">→</span></a>' +
        '</span>' +
      '</span></div></div></div>';
  }

  // Periode aktif dipilih lewat tombol pill di subnav (berlaku untuk semua alat kelengkapan).
  let currentPeriode = document.querySelector('.periode-tab[aria-pressed="true"]')?.dataset.periode
    || Object.keys(window.UNIT_DATA)[0]
    || '';

  function render() {
    const per = currentPeriode;
    const d = window.UNIT_DATA[per];
    if (!d) return;
    registry = [];

    // Angka ringkas di hero ikut periode yang dipilih.
    const m = $('metaMembers');
    const p = $('metaPositions');
    const pc = $('metaPeriod');
    const chip = $('metaPeriodChip');
    if (m) m.textContent = d.total ?? 0;
    if (p) p.textContent = d.positions ?? 0;
    if (pc) pc.textContent = per;
    if (chip) chip.hidden = false;

    // Lead
    const leadMember = d.lead;
    const leadBox = $('leadBox');
    if (leadBox) {
      leadBox.innerHTML = leadMember ? lead({...leadMember, unit_name: d.unit_name}, per) : '';
    }

    // Regular members
    const membersBox = $('membersBox');
    if (membersBox) {
      membersBox.innerHTML = d.members.length
        ? '<div class="hb-row">' + d.members.map(a => card(a)).join('') + '</div>'
        : '<p class="empty">Belum ada data anggota.</p>';
    }

    // Unassigned
    if (d.unassigned && d.unassigned.length) {
      const unBox = $('unassignedBox');
      if (unBox) {
        unBox.innerHTML = '<div class="hb-row">' + d.unassigned.map(a => card(a)).join('') + '</div>';
        $('unassignedSec')?.classList.remove('hidden');
      }
    } else {
      $('unassignedSec')?.classList.add('hidden');
    }

    buildToc(d);
    observe();
    if (window.attachSwings) window.attachSwings();
  }

  function buildToc(d) {
    const toc = $('toc');
    if (!toc) return;
    let html = '<li><a href="#lead"><em>01</em>Kepala</a></li>';
    if (d.members?.length) {
      html += '<li><a href="#anggota"><em>02</em>Anggota</a></li>';
    }
    if (d.unassigned?.length) {
      html += '<li><a href="#unassigned"><em>03</em>Tanpa Periode</a></li>';
    }
    toc.innerHTML = html;
  }

  const dlg = $('dlg');
  function openDialog(i) {
    const a = registry[i]; if (!a) return;
    const parts = [['Fakultas', a.fakultas], ['Program Studi', a.prodi], ['Angkatan', a.angkatan], ['NIM', a.nim]].filter(x => x[1]);
    $('dlgBody').innerHTML = avatarHtml(a, 'lead') +
      '<div class="pd-body"><h3>' + esc(a.name) + '</h3>' +
      '<div class="rl">' + esc(a.position) + ' · Periode ' + esc(currentPeriode) + '</div>' +
      (parts.length ? '<dl>' + parts.map(x => '<dt>' + x[0] + '</dt><dd>' + esc(x[1]) + '</dd>').join('') + '</dl>' : '') +
      '<p>' + esc(a.name) + ' menjabat sebagai ' + esc(a.position) + ' ' + esc(a.unit_name || '') + ' Dewan Permusyawaratan Mahasiswa Universitas Islam Indonesia periode ' + esc(currentPeriode) + '.</p></div>';
    dlg.showModal();
  }

  document.addEventListener('click', e => {
    if (e.target.closest('.hdetail')) return;
    const flip = e.target.closest('.hc');
    if (flip && !e.target.closest('[data-i]')) {
      flip.setAttribute('aria-expanded', flip.getAttribute('aria-expanded') !== 'true');
      return;
    }
    const t = e.target.closest('[data-i]');
    if (t) openDialog(+t.dataset.i);
  });
  document.addEventListener('keydown', e => {
    if (e.target.closest && e.target.closest('.hdetail')) return;
    if (e.key !== 'Enter' && e.key !== ' ') return;
    const flip = e.target.closest ? e.target.closest('.hc') : null;
    const ti = e.target.closest ? e.target.closest('[data-i]') : null;
    if (flip && !ti) { e.preventDefault(); flip.setAttribute('aria-expanded', flip.getAttribute('aria-expanded') !== 'true'); }
    else if (ti) { e.preventDefault(); openDialog(+ti.dataset.i); }
  });
  $('dlgX').addEventListener('click', () => dlg.close());
  dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });

  // Scrollspy + progress bar
  const links = [];
  let io;
  function observe() {
    if (io) io.disconnect();
    links.length = 0;
    document.querySelectorAll('#toc a').forEach(a => links.push(a));
    io = new IntersectionObserver(es => es.forEach(en => {
      if (en.isIntersecting) {
        links.forEach(a => a.removeAttribute('aria-current'));
        const a = links.find(l => l.getAttribute('href') === '#' + en.target.id);
        if (a) {
          a.setAttribute('aria-current', 'true');
          a.scrollIntoView({ block: 'nearest', inline: 'center' });
        }
      }
    }), { rootMargin: '-30% 0px -60% 0px' });
    links.forEach(l => { const s = document.querySelector(l.getAttribute('href')); if (s) io.observe(s); });
  }

  const bar = $('subnav');
  function prog() {
    const f = $('leadSec');
    if (!f) return;
    const s = f.offsetTop - 200;
    const e = document.documentElement.scrollHeight - innerHeight;
    bar.style.setProperty('--p', Math.min(1, Math.max(0, (scrollY - s) / Math.max(1, e - s))).toFixed(3));
  }
  addEventListener('scroll', prog, { passive: true });

  const periodeTabs = Array.from(document.querySelectorAll('.periode-tab'));

  function pilihPeriode(value) {
    if (!value || value === currentPeriode) {
      return;
    }

    currentPeriode = value;
    periodeTabs.forEach((tab) => {
      tab.setAttribute('aria-pressed', String(tab.dataset.periode === value));
    });
    render();
  }

  periodeTabs.forEach((tab) => {
    tab.addEventListener('click', () => pilihPeriode(tab.dataset.periode));
  });

  render(); prog();

  // Tarik-lepas kartu: ayunan pendulum dengan gravitasi dan redaman.
  (function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function attach(el) {
      let angle = 0, vel = 0, raf = 0, dragging = false, moved = false;
      let startX = 0, startAngle = 0, lastX = 0, lastT = 0;

      function paint(a) {
        angle = a;
        el.style.animation = 'none';
        el.style.transform = 'rotate(' + a.toFixed(2) + 'deg)';
      }

      function step(now) {
        const dt = Math.min(48, now - (step.last || now)) || 16;
        step.last = now;
        vel -= 0.00048 * angle * dt;      // gravitasi: gaya pulih ke posisi tegak
        vel *= Math.pow(0.985, dt / 16);   // redaman udara
        angle += vel * dt / 16;

        if (Math.abs(angle) < 0.06 && Math.abs(vel) < 0.0009) {
          el.style.transform = '';
          el.style.animation = '';
          step.last = 0;
          raf = 0;
          return;
        }
        paint(angle);
        raf = requestAnimationFrame(step);
      }

      el.addEventListener('pointerdown', (e) => {
        if (e.button !== 0 || e.target.closest('a')) return;
        dragging = true;
        moved = false;
        el.classList.add('dragging');
        if (raf) { cancelAnimationFrame(raf); raf = 0; }
        const r = el.getBoundingClientRect();
        startX = lastX = e.clientX;
        startAngle = angle;
        lastT = performance.now();
        vel = 0;
        el.setPointerCapture(e.pointerId);
        el._h = Math.max(180, r.height);
      });

      el.addEventListener('pointermove', (e) => {
        if (!dragging) return;
        const dx = e.clientX - startX;
        if (Math.abs(dx) > 4) moved = true;
        const a = Math.atan2(dx, el._h) * 180 / Math.PI;
        paint(Math.max(-34, Math.min(34, a)));

        const now = performance.now();
        if (now > lastT) {
          vel = ((e.clientX - lastX) / (now - lastT)) * 0.55;
        }
        lastX = e.clientX;
        lastT = now;
      });

      function release() {
        if (!dragging) return;
        dragging = false;
        el.classList.remove('dragging');
        if (reduceMotion) {
          el.style.transform = '';
          el.style.animation = '';
          return;
        }
        step.last = 0;
        raf = requestAnimationFrame(step);
      }

      el.addEventListener('pointerup', release);
      el.addEventListener('pointercancel', release);
      el.addEventListener('click', (e) => {
        if (!moved) return;
        e.preventDefault();
        e.stopPropagation();
        moved = false;
      }, true);
    }

    window.attachSwings = function () {
      document.querySelectorAll('.hg').forEach(attach);
    };
    window.attachSwings();
  })();
</script>
@endpush

@section('content')
<div class="unit-page">

  <!-- HERO -->
  <section class="unit-hero">
    <div class="container">
      <nav class="crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('units.index') }}">ALAT KELENGKAPAN</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $unit->short_name }}</span>
      </nav>
      <span class="eyebrow">ALAT KELENGKAPAN</span>
      <h1>{{ $unit->name }}</h1>
      @if ($unit->abbreviation && $unit->abbreviation !== $unit->name)
        <p class="unit-desc">{{ $unit->short_name }}</p>
      @endif
      @if ($unit->description)
        <p class="unit-desc">{{ $unit->description }}</p>
      @endif
      <div class="meta">
        <span><b id="metaMembers">{{ $totalMembers ?? 0 }}</b> <small>Total Anggota</small></span>
        <span><b id="metaPositions">{{ $uniquePositions ?? 0 }}</b> <small>Jabatan Unik</small></span>
        <span id="metaPeriodChip" @if (! $activePeriod) hidden @endif><small>Periode</small> <b id="metaPeriod">{{ $activePeriod ?? '—' }}</b></span>
      </div>
    </div>
  </section>

  <!-- SUBNAV + PERIODE -->
  <div class="subnav" id="subnav">
    <div class="container subnav-inner">
      <ol id="toc" aria-label="Navigasi {{ $unit->short_name }}"></ol>
      @if (! empty($unitData))
        <div class="periode-tabs" role="group" aria-label="Periode kepengurusan">
          <span class="plabel">Periode</span>
          @foreach (array_keys($unitData) as $periodName)
            <button type="button" class="periode-tab" data-periode="{{ $periodName }}"
                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $periodName }}</button>
          @endforeach
        </div>
      @endif
    </div>
  </div>

  <!-- PIMPIMAN / LEAD -->
  <section class="unit-sec" id="leadSec" aria-labelledby="h-lead">
    <div class="container">
      <div class="unit-head">
        <div>
          <span class="no" aria-hidden="true">01</span>
          <h2 id="h-lead">Kepala {{ $unit->short_name }}</h2>
          <p>Ketua, Sekretaris, Bendahara, dan jajaran kepala.</p>
        </div>
      </div>
      <div id="leadBox"></div>
    </div>
  </section>

  <!-- ANGGOTA -->
  <section class="unit-sec alt" id="anggotaSec" aria-labelledby="h-anggota">
    <div class="container">
      <div class="unit-head">
        <div>
          <span class="no" aria-hidden="true">02</span>
          <h2 id="h-anggota">Anggota</h2>
          <p>Daftar anggota aktif pada periode terpilih.</p>
        </div>
      </div>
      <div id="membersBox"></div>
    </div>
  </section>

  <!-- TANPA PERIODE -->
  <section class="unit-sec" id="unassignedSec" aria-labelledby="h-unassigned" hidden>
    <div class="container">
      <div class="unit-head">
        <div>
          <span class="no" aria-hidden="true">03</span>
          <h2 id="h-unassigned">Anggota (Tanpa Periode)</h2>
          <p>Data anggota yang belum terikat periode kepengurusan.</p>
        </div>
      </div>
      <div id="unassignedBox"></div>
    </div>
  </section>

  <!-- DIALOG PROFIL -->
  <dialog class="pdlg2" id="dlg" aria-label="Profil anggota">
    <button class="pd-x" type="button" id="dlgX" aria-label="Tutup">&times;</button>
    <div id="dlgBody"></div>
  </dialog>

</div>
@endsection