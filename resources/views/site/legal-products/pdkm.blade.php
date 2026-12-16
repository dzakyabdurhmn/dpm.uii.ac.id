@extends('layouts.site')

@php
    $editions = $products->map(function ($p, $idx) {
        $editionLabel = $p->edition ?: ($p->regulation_number ?: 'Ke-'.($p->number ?: ($idx + 1)));
        $shortEdition = preg_replace('/\s*\(.*?\)/', '', $editionLabel);

        return [
            'id' => $p->id,
            'no' => $p->number ?: ($idx + 1),
            'label' => $editionLabel,
            'short' => $shortEdition,
            'year' => (string) ($p->year ?? ''),
            'status' => $p->status === 'aktif' ? 'Berlaku' : 'Tidak Berlaku',
            'url' => $p->download_url,
            'title' => $p->title,
        ];
    })->values();

    $activeProduct = $products->firstWhere('status', 'aktif') ?? $products->first();
@endphp

@section('title', 'PDKM — Peraturan Dasar Keluarga Mahasiswa UII | DPM UII')
@section('meta_description', 'Konstitusi tertinggi KM UII yang mengatur asas, tujuan, kelembagaan, dan sistem pemerintahan mahasiswa. Hasil unifikasi naskah-naskah dasar yang sebelumnya terpisah menjadi Naskah Resmi Pertama, kini diamandemen melalui PDKM Perubahan Ke-1.')

@push('styles')
<style>
  :root {
    --bg-nav: #051326;
    --bg-hero-top: #071930;
    --bg-hero-bottom: #0b2444;
    --bg-page: #040e1c;
    --bg-card-dark: #0a1829;
    --bg-card-active: #082038;
    --bg-card-inner: #0d1d31;
    --bg-teal-box-start: #082c42;
    --bg-teal-box-end: #0d4561;

    --border-subtle: rgba(148, 163, 184, 0.14);
    --border-card: rgba(56, 189, 248, 0.14);
    --border-cyan: #0ea5e9;
    --border-cyan-soft: rgba(14, 165, 233, 0.35);

    --text-white: #f8fafc;
    --text-light: #e2e8f0;
    --text-muted: #94a3b8;
    --text-dim: #64748b;

    --cyan-primary: #0ea5e9;
    --cyan-bright: #38bdf8;
    --cyan-btn: #0c7da3;
    --cyan-btn-hover: #0e93bf;
    --teal-accent: #2dd4bf;

    --amber-bg: rgba(234, 179, 8, 0.12);
    --amber-border: rgba(234, 179, 8, 0.35);
    --amber-text: #eab308;

    --emerald-bg: rgba(16, 185, 129, 0.14);
    --emerald-border: rgba(45, 212, 191, 0.38);
    --emerald-text: #2dd4bf;

    --container-max: 1180px;
    --font-main: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body { font-family: var(--font-main); background-color: var(--bg-page); color: var(--text-white); line-height: 1.5; overflow-x: hidden; }
  a { text-decoration: none; color: inherit; }
  button { font-family: inherit; cursor: pointer; border: none; background: none; }

  .container { width: 100%; max-width: var(--container-max); margin: 0 auto; padding: 0 28px; }

  /* Hero */
  .hero {
    background:
      radial-gradient(circle at 78% 45%, rgba(14, 165, 233, 0.14) 0%, transparent 48%),
      linear-gradient(180deg, #071930 0%, #0b2444 100%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    padding: 28px 0 48px;
  }

  .breadcrumb {
    display: flex; align-items: center; flex-wrap: wrap; gap: 8px;
    font-size: 12px; margin-bottom: 34px; color: var(--text-muted);
  }
  .breadcrumb a.home-link { color: #60a5fa; transition: color 0.2s; }
  .breadcrumb a.home-link:hover { color: var(--cyan-bright); }
  .breadcrumb .sep { color: #475569; }
  .breadcrumb .current { color: #e2e8f0; font-weight: 500; }

  .hero-grid { display: flex; align-items: center; justify-content: space-between; gap: 48px; }
  .hero-content { flex: 1; max-width: 630px; }

  .hero-overline {
    font-size: 11.5px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;
    color: #7dd3fc; margin-bottom: 10px; display: block;
  }
  .hero-title { font-size: 62px; font-weight: 800; line-height: 1.04; letter-spacing: -0.02em; color: #ffffff; margin-bottom: 10px; }
  .hero-subtitle { font-size: 22px; font-weight: 700; color: #f8fafc; margin-bottom: 16px; letter-spacing: -0.01em; }
  .hero-desc { font-size: 14px; line-height: 1.65; color: #cbd5e1; margin-bottom: 28px; max-width: 570px; }

  .hero-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; }

  .btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    font-size: 13px; font-weight: 600; padding: 11px 20px; border-radius: 7px;
    transition: all 0.2s ease;
  }
  .btn svg { width: 15px; height: 15px; flex-shrink: 0; }

  .btn-primary-cyan {
    background: linear-gradient(180deg, #1694bc 0%, #0d7497 100%);
    color: #ffffff; border: 1px solid rgba(56, 189, 248, 0.45);
    box-shadow: 0 4px 16px rgba(14, 165, 233, 0.22);
  }
  .btn-primary-cyan:hover {
    background: linear-gradient(180deg, #1ca6d2 0%, #1085ad 100%);
    transform: translateY(-1px); box-shadow: 0 6px 20px rgba(14, 165, 233, 0.32);
  }
  .btn-dark-outline {
    background: rgba(15, 35, 62, 0.65); color: #e2e8f0;
    border: 1px solid rgba(148, 163, 184, 0.24);
  }
  .btn-dark-outline:hover {
    background: rgba(23, 50, 86, 0.85); border-color: rgba(148, 163, 184, 0.4); color: #ffffff;
  }

  /* Constitution card */
  .hero-card-wrapper { position: relative; flex-shrink: 0; padding-right: 10px; }
  .doc-card-stack { position: relative; width: 248px; }
  .doc-card-stack::after {
    content: ''; position: absolute; top: 6px; right: -8px; bottom: 6px; width: 12px;
    background: linear-gradient(180deg, #122c4e 0%, #0b1e38 100%);
    border: 1px solid rgba(56, 189, 248, 0.22); border-left: none;
    border-radius: 0 10px 10px 0; z-index: 1;
  }
  .doc-card {
    position: relative; z-index: 2;
    background: linear-gradient(160deg, #0b213e 0%, #07162b 100%);
    border: 1px solid rgba(56, 189, 248, 0.32); border-radius: 12px; padding: 12px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.08);
  }
  .doc-card-inner {
    border: 1px solid rgba(56, 189, 248, 0.16); border-radius: 8px;
    padding: 18px 16px 20px; display: flex; flex-direction: column;
  }
  .doc-card-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 24px; }
  .doc-card-tag {
    font-size: 9.5px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
    color: #93c5fd; line-height: 1.35;
  }
  .doc-card-crest {
    width: 30px; height: 34px; border-radius: 6px;
    background: rgba(15, 42, 76, 0.85); border: 1px solid rgba(148, 163, 184, 0.28);
    display: flex; align-items: center; justify-content: center; color: #e2e8f0;
  }
  .doc-card-title { font-size: 38px; font-weight: 800; letter-spacing: -0.02em; text-align: center; color: #ffffff; line-height: 1.1; margin-bottom: 10px; }
  .doc-card-subtitle { font-size: 10.5px; line-height: 1.45; color: #cbd5e1; text-align: center; max-width: 165px; margin: 0 auto 22px; }
  .doc-card-divider { height: 1px; background: rgba(148, 163, 184, 0.16); margin-bottom: 14px; }
  .doc-card-status-label {
    font-size: 8.5px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
    color: #94a3b8; margin-bottom: 6px;
  }
  .doc-card-badge {
    display: inline-block; background: rgba(14, 116, 144, 0.28);
    border: 1px solid rgba(56, 189, 248, 0.35); color: #e0f2fe;
    font-size: 9px; font-weight: 700; letter-spacing: 0.04em; padding: 4px 9px;
    border-radius: 5px; text-transform: uppercase; width: fit-content;
  }

  /* Main body */
  .main-body { padding: 44px 0 64px; }
  .section-header { margin-bottom: 22px; }
  .section-overline {
    font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;
    color: #7dd3fc; margin-bottom: 5px; display: block;
  }
  .section-subtitle-muted { font-size: 13.5px; color: #94a3b8; }

  /* Version grid */
  .version-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 28px; }
  .version-card { border-radius: 12px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; }
  .version-card.archive { background: linear-gradient(180deg, #161d24 0%, #131920 100%); border: 1px solid rgba(148, 163, 184, 0.16); }
  .version-card.active { background: linear-gradient(165deg, #09253a 0%, #071c2e 100%); border: 1px solid rgba(14, 165, 233, 0.55); box-shadow: 0 8px 30px rgba(2, 132, 199, 0.12); }

  .vc-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
  .vc-label { font-size: 10.5px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
  .version-card.archive .vc-label { color: #d4a359; }
  .version-card.active .vc-label { color: #38bdf8; }

  .pill-badge {
    font-size: 10px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
    padding: 4px 10px; border-radius: 999px; white-space: nowrap;
  }
  .pill-amber { background-color: var(--amber-bg); border: 1px solid var(--amber-border); color: #facc15; }
  .pill-emerald { background-color: var(--emerald-bg); border: 1px solid var(--emerald-border); color: #2dd4bf; }

  .vc-title { font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 4px; }
  .vc-subtitle { font-size: 12.5px; margin-bottom: 14px; }
  .version-card.archive .vc-subtitle { color: #94a3b8; }
  .version-card.active .vc-subtitle { color: #7dd3fc; }

  .vc-desc { font-size: 13px; line-height: 1.6; color: #cbd5e1; margin-bottom: 16px; }

  .vc-highlight-bar {
    display: flex; align-items: center; gap: 8px; padding: 9px 12px; border-radius: 7px;
    font-size: 12px; font-weight: 500; margin-bottom: 18px;
  }
  .version-card.archive .vc-highlight-bar { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); color: #cbd5e1; }
  .version-card.active .vc-highlight-bar { background: rgba(14, 165, 233, 0.1); border: 1px solid rgba(56, 189, 248, 0.25); color: #bae6fd; }

  .check-icon-green { color: #4ade80; font-weight: 700; }

  .vc-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px; }
  .meta-label { font-size: 10px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #64748b; margin-bottom: 5px; }
  .meta-value { display: flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 600; color: #f1f5f9; }
  .status-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
  .dot-amber { background-color: #eab308; box-shadow: 0 0 6px rgba(234, 179, 8, 0.6); }
  .dot-teal { background-color: #2dd4bf; box-shadow: 0 0 6px rgba(45, 212, 191, 0.6); }
  .text-amber-muted { color: #e2e8f0; }
  .text-teal-bright { color: #5eead4; }

  .vc-divider { height: 1px; background: rgba(255, 255, 255, 0.08); margin-bottom: 16px; }
  .vc-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }

  .btn-sm { padding: 8px 14px; font-size: 12px; border-radius: 6px; }
  .btn-archive-outline { background: rgba(255, 255, 255, 0.04); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.14); }
  .btn-archive-outline:hover { background: rgba(255, 255, 255, 0.09); border-color: rgba(255, 255, 255, 0.25); }
  .btn-teal-outline { background: rgba(14, 165, 233, 0.08); color: #e0f2fe; border: 1px solid rgba(56, 189, 248, 0.28); }
  .btn-teal-outline:hover { background: rgba(14, 165, 233, 0.16); border-color: rgba(56, 189, 248, 0.5); }

  /* Focus / evolution */
  .focus-container {
    background: linear-gradient(180deg, #08182b 0%, #071425 100%);
    border: 1px solid rgba(56, 189, 248, 0.15); border-radius: 14px;
    padding: 26px 28px; margin-bottom: 42px;
  }
  .focus-title { font-size: 18px; font-weight: 700; color: #ffffff; margin-bottom: 6px; }
  .focus-subtitle { font-size: 13px; color: #94a3b8; margin-bottom: 22px; }

  .evolution-grid { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 18px; }
  .evo-box { border-radius: 10px; padding: 20px 22px; height: 100%; }
  .evo-box.before { background: #0d1d31; border: 1px solid rgba(148, 163, 184, 0.16); }
  .evo-box.after { background: linear-gradient(145deg, #0b3952 0%, #0e5273 100%); border: 1px solid rgba(56, 189, 248, 0.45); box-shadow: 0 8px 24px rgba(2, 132, 199, 0.16); }
  .evo-box-title { font-size: 13px; font-weight: 700; color: #ffffff; margin-bottom: 14px; }

  .evo-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }
  .evo-list li { position: relative; padding-left: 14px; font-size: 12px; line-height: 1.55; color: #cbd5e1; }
  .evo-box.after .evo-list li { color: #f0f9ff; }
  .evo-list li::before { content: '•'; position: absolute; left: 0; top: 0; font-weight: 700; }
  .evo-box.before .evo-list li::before { color: #64748b; }
  .evo-box.after .evo-list li::before { color: #38bdf8; }
  .evo-list strong { font-weight: 700; color: #ffffff; }

  .evo-connector { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 0 4px; }
  .evo-arrow-text { font-size: 11.5px; font-weight: 700; color: #7dd3fc; white-space: nowrap; margin-bottom: 3px; }
  .evo-arrow-sub { font-size: 10.5px; color: #64748b; white-space: nowrap; }

  /* Reader section */
  .reader-section-header { margin-bottom: 18px; }
  .reader-title { font-size: 20px; font-weight: 700; color: #ffffff; margin-bottom: 4px; }
  .reader-subtitle { font-size: 13px; color: #94a3b8; }

  .tab-bar { display: flex; align-items: center; flex-wrap: wrap; gap: 14px; }
  .tab-pill {
    display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px;
    border-radius: 8px; font-size: 12.5px; font-weight: 600; transition: all 0.2s ease;
  }
  .tab-pill.is-active { background: rgba(14, 165, 233, 0.14); border: 1px solid rgba(56, 189, 248, 0.45); color: #e0f2fe; box-shadow: 0 2px 12px rgba(14, 165, 233, 0.15); }
  .tab-pill.is-inactive { background: transparent; border: 1px solid transparent; color: #94a3b8; }
  .tab-pill.is-inactive:hover { color: #e2e8f0; background: rgba(255, 255, 255, 0.04); }

  .document-viewer { display: none; margin-top: 22px; background: #081628; border: 1px solid rgba(56, 189, 248, 0.25); border-radius: 12px; padding: 24px; animation: fadeIn 0.25s ease; }
  .document-viewer.open { display: block; }
  @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

  .viewer-toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding-bottom: 16px; margin-bottom: 18px; border-bottom: 1px solid rgba(255, 255, 255, 0.08); }
  .viewer-doc-title { font-size: 15px; font-weight: 700; color: #ffffff; }
  .viewer-doc-badge { font-size: 11px; color: #7dd3fc; margin-top: 2px; }
  .viewer-body { font-size: 13.5px; line-height: 1.75; color: #cbd5e1; max-height: 360px; overflow-y: auto; padding-right: 10px; }
  .viewer-body h4 { color: #ffffff; font-size: 14px; margin: 16px 0 6px; text-align: center; letter-spacing: 0.03em; }
  .viewer-body h4:first-child { margin-top: 0; }
  .viewer-body p { margin-bottom: 10px; }

  /* Toast */
  .toast {
    position: fixed; bottom: 24px; right: 24px; background: #0b2542; border: 1px solid #38bdf8;
    color: #f8fafc; padding: 12px 18px; border-radius: 8px; font-size: 13px; font-weight: 500;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); display: flex; align-items: center; gap: 10px;
    z-index: 999; opacity: 0; pointer-events: none; transform: translateY(12px); transition: all 0.25s ease;
  }
  .toast.show { opacity: 1; transform: translateY(0); }

  /* PDKM Admin table (sustainable, auto-differs for admin) */
  .pdkm-table-wrap { overflow-x: auto; }
  .pdkm-table { width: 100%; border-collapse: collapse; }
  .pdkm-table th, .pdkm-table td { padding: 12px 16px; text-align: left; border-bottom: 1px solid rgba(148, 163, 184, 0.1); }
  .pdkm-table thead th { font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: #94a3b8; background: rgba(14, 165, 233, 0.05); }
  .pdkm-table tbody tr { transition: background 0.2s; }
  .pdkm-table tbody tr:hover { background: rgba(14, 165, 233, 0.04); }
  .pdkm-table .status-chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
  .pdkm-table .status-chip.aktif { background: rgba(45, 212, 191, 0.14); border: 1px solid rgba(45, 212, 191, 0.38); color: #2dd4bf; }
  .pdkm-table .status-chip.tidak_aktif { background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.38); color: #f87171; }

  @media (max-width: 920px) {
    .hero-grid { flex-direction: column; align-items: flex-start; }
    .hero-card-wrapper { align-self: center; }
    .version-grid { grid-template-columns: 1fr; }
    .evolution-grid { grid-template-columns: 1fr; }
    .evo-connector { padding: 8px 0; }
  }
  @media (max-width: 560px) {
    .container { padding: 0 18px; }
    .hero-title { font-size: 46px; }
    .hero-subtitle { font-size: 18px; }
    .vc-meta-grid { grid-template-columns: 1fr; gap: 12px; }
    .focus-container { padding: 20px 18px; }
  }
</style>
@endpush

@section('content')
<section class="hero" id="top">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}" class="home-link">Beranda</a>
      <span class="sep">/</span>
      <span>Produk Hukum</span>
      <span class="sep">/</span>
      <span class="current">Peraturan Dasar Keluarga Mahasiswa (PDKM)</span>
    </nav>

    <div class="hero-grid">
      <div class="hero-content">
        <span class="hero-overline">PRODUK HUKUM &bull; KONSTITUSI KM UII</span>
        <h1 class="hero-title">PDKM</h1>
        <h2 class="hero-subtitle">Peraturan Dasar Keluarga Mahasiswa UII</h2>
        <p class="hero-desc">
          Konstitusi tertinggi KM UII yang mengatur asas, tujuan, kelembagaan, dan sistem pemerintahan mahasiswa. Hasil unifikasi naskah-naskah dasar yang sebelumnya terpisah menjadi Naskah Resmi Pertama, kini diamandemen melalui PDKM Perubahan Ke-1.
        </p>

        <div class="hero-actions">
          <button type="button" class="btn btn-primary-cyan" onclick="openReader('perubahan')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
              <circle cx="12" cy="12" r="3"></circle>
            </svg>
            Baca Naskah Berlaku
          </button>

          <button type="button" class="btn btn-dark-outline" onclick="triggerDownload('{{ $activeProduct->download_url ? basename($activeProduct->download_url) : 'Semua-Dokumen-Konstitusi-PDKM-UII.pdf' }}')">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
              <polyline points="7 10 12 15 17 10"></polyline>
              <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            Unduh Semua Dokumen
          </button>
        </div>
      </div>

      <div class="hero-card-wrapper">
        <div class="doc-card-stack">
          <div class="doc-card">
            <div class="doc-card-inner">
              <div class="doc-card-header">
                <div class="doc-card-tag">KONSTITUSI<br>KM UII</div>
                <div class="doc-card-crest" title="Lambang KM UII">
                  <svg width="16" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 2L4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3z"/>
                    <circle cx="12" cy="11" r="2.5"/>
                  </svg>
                </div>
              </div>

              <div class="doc-card-title">PDKM</div>
              <div class="doc-card-subtitle">
                Peraturan Dasar Keluarga Mahasiswa Universitas Islam Indonesia
              </div>

              <div class="doc-card-divider"></div>

              <div class="doc-card-status-label">STATUS:</div>
              <div class="doc-card-badge">{{ $activeProduct->status_label }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<main class="main-body">
  <div class="container">

    <!-- Versi & Riwayat Naskah PDKM -->
    <section aria-labelledby="versi-heading">
      <div class="section-header">
        <span class="section-overline" id="versi-heading">VERSI &amp; RIWAYAT NASKAH PDKM</span>
        <p class="section-subtitle-muted">Pahami perbedaan antara naskah dasar pertama dengan naskah amandemen saat ini</p>
      </div>

      <div class="version-grid">
        @foreach ($editions as $idx => $ed)
          @php
            $isActive = $ed['status'] === 'Berlaku';
            $isArchive = !$isActive;
            $label = $isArchive ? 'NASKAH DASAR RESMI PERTAMA' : 'PERUBAHAN KE-' . ($idx + 1) . ' (BERLAKU SAAT INI)';
            $title = $isArchive ? 'Naskah Asli PDKM UII' : 'PDKM Perubahan Ke-' . ($idx + 1);
            $subtitle = $isArchive ? 'Hasil Kodifikasi &amp; Unifikasi Pertama (Setara Naskah Asli UUD)' : 'Amandemen Pertama KM UII (Setara UUD Amandemen)';
            $desc = $isArchive
              ? 'Naskah resmi pertama hasil unifikasi berbagai peraturan dasar yang sebelumnya terpisah sebelum terkodifikasi dalam satu kesatuan hukum.'
              : 'Naskah amandemen resmi yang menyempurnakan naskah dasar pertama, terutama pada perluasan status keanggotaan mahasiswa (D3, D4, S1).';
            $highlight = $isArchive
              ? 'Kodifikasi resmi pertama dari berbagai naskah sebelumnya'
              : 'Fokus Utama: Unifikasi &amp; Perluasan Anggota KM UII (D3, D4, S1)';
            $meta1Label = 'STATUS';
            $meta1Value = $isArchive ? 'Arsip / Tidak Berlaku Lagi' : 'Berlaku Aktif';
            $meta1ColorClass = $isArchive ? 'text-amber-muted dot-amber' : 'text-teal-bright dot-teal';
            $meta2Label = 'MEKANISME PERUBAHAN';
            $meta2Value = $isArchive ? 'Kodifikasi Konstitusi Pertama' : 'Amandemen melalui Pasal 56';
            $btnRead = $isArchive ? 'Baca Naskah Asli' : 'Baca Naskah Perubahan';
            $btnDl = $isArchive ? 'Unduh' : 'Unduh PDKM Perubahan';
            $btnReadClass = $isArchive ? 'btn-archive-outline' : 'btn-primary-cyan';
            $btnDlClass = $isArchive ? 'btn-archive-outline' : 'btn-teal-outline';
            $btnReadFn = $isArchive ? "openReader('asli')" : "openReader('perubahan')";
            $btnDlFile = $isArchive ? 'Naskah-Asli-PDKM-UII-Arsip.pdf' : 'PDKM-UII-Perubahan-Ke-' . ($idx + 1) . '.pdf';
          @endphp

          <article class="version-card {{ $isArchive ? 'archive' : 'active' }}">
            <div>
              <div class="vc-top">
                <span class="vc-label">{{ $label }}</span>
                <span class="pill-badge {{ $isArchive ? 'pill-amber' : 'pill-emerald' }}">{{ $isArchive ? 'UNIFIKASI AWAL' : 'BERLAKU' }}</span>
              </div>

              <h3 class="vc-title">{{ $title }}</h3>
              <p class="vc-subtitle">{{ $subtitle }}</p>

              <p class="vc-desc">{{ $desc }}</p>

              <div class="vc-highlight-bar">
                <span class="check-icon-green">&#10003;</span>
                <span>{{ $highlight }}</span>
              </div>

              <div class="vc-meta-grid">
                <div>
                  <div class="meta-label">{{ $meta1Label }}</div>
                  <div class="meta-value {{ $meta1ColorClass }}">
                    <span class="status-dot {{ $isArchive ? 'dot-amber' : 'dot-teal' }}"></span>
                    <span>{{ $meta1Value }}</span>
                  </div>
                </div>
                <div>
                  <div class="meta-label">{{ $meta2Label }}</div>
                  <div class="meta-value">{{ $meta2Value }}</div>
                </div>
              </div>
            </div>

            <div>
              <div class="vc-divider"></div>
              <div class="vc-actions">
                <button type="button" class="btn btn-sm {{ $btnReadClass }}" onclick="{{ $btnReadFn }}">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                  {{ $btnRead }}
                </button>
                <button type="button" class="btn btn-sm {{ $btnDlClass }}" onclick="triggerDownload('{{ $btnDlFile }}')">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                  </svg>
                  {{ $btnDl }}
                </button>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </section>

    <!-- Fokus Perubahan Ke-1: Anggota KM UII -->
    <section class="focus-container" aria-labelledby="fokus-heading">
      <h3 class="focus-title" id="fokus-heading">Fokus Perubahan Ke-1: Anggota KM UII</h3>
      <p class="focus-subtitle">
        Mengapa Perubahan Ke-1 dilakukan? Berikut perbandingan evolusi aturan keanggotaan dari naskah dasar pertama ke perubahan ke-1:
      </p>

      <div class="evolution-grid">
        <div class="evo-box before">
          <h4 class="evo-box-title">Sebelum Perubahan (Naskah Dasar Pertama / Asli)</h4>
          <ul class="evo-list">
            <li><strong>Kondisi Awal:</strong> Berbagai aturan kemahasiswaan masih terpisah dan belum terintegrasi utuh.</li>
            <li><strong>Keanggotaan Terbatas:</strong> Belum mencakup jenjang D3 secara tegas (hanya fokus pada S1 dan D4).</li>
            <li><strong>Hak &amp; Kewajiban:</strong> Belum terspesifikasi secara rinci per jenjang studi.</li>
            <li><strong>Status:</strong> Kodifikasi awal yang kemudian disempurnakan.</li>
          </ul>
        </div>

        <div class="evo-connector">
          <div class="evo-arrow-text">&rarr; Diamandemen Menjadi &rarr;</div>
          <div class="evo-arrow-sub">Fokus Perubahan Ke-1</div>
        </div>

        <div class="evo-box after">
          <h4 class="evo-box-title">Setelah Perubahan (Perubahan Ke-1) &mdash; Fokus: Anggota KM UII</h4>
          <ul class="evo-list">
            <li><strong>Perluasan &amp; Penegasan Anggota:</strong> Resmi mencakup mahasiswa D3, D4, dan S1 secara utuh dan setara sebagai Anggota Biasa KM UII.</li>
            <li><strong>Klasifikasi Keanggotaan Jelas:</strong> Anggota Biasa (D3, D4, S1), Anggota Luar Biasa, dan Anggota Kehormatan.</li>
            <li><strong>Hak &amp; Kewajiban yang Adil:</strong> Hak suara, hak memilih &amp; dipilih, partisipasi, dan kontribusi sesuai jenjang studi mahasiswa.</li>
            <li><strong>Perlindungan &amp; Advokasi:</strong> Adanya mekanisme perlindungan hak anggota dan wadah keaktifan organisasi.</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- Baca Naskah Konstitusi -->
    <section id="baca-naskah" aria-labelledby="baca-heading">
      <div class="reader-section-header">
        <h3 class="reader-title" id="baca-heading">Baca Naskah Konstitusi</h3>
        <p class="reader-subtitle">Baca naskah di halaman ini atau unduh untuk dibaca secara luring.</p>
      </div>

      <div class="tab-bar" role="tablist">
        <button type="button" role="tab" id="tab-perubahan" class="tab-pill is-active" aria-selected="true" onclick="selectTab('perubahan')">
          <span class="status-dot dot-teal"></span>
          <span>PDKM Perubahan Ke-1 (Berlaku - Anggota D3, D4, S1)</span>
        </button>

        <button type="button" role="tab" id="tab-asli" class="tab-pill is-inactive" aria-selected="false" onclick="selectTab('asli')">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
          </svg>
          <span>Naskah Dasar Pertama / Asli (Arsip Sejarah)</span>
        </button>
      </div>

      <div class="document-viewer" id="documentViewer">
        <div class="viewer-toolbar">
          <div>
            <div class="viewer-doc-title" id="viewerTitle">PDKM Perubahan Ke-1 (Berlaku Aktif)</div>
            <div class="viewer-doc-badge" id="viewerMeta">Konstitusi Keluarga Mahasiswa Universitas Islam Indonesia &bull; Amandemen Pertama</div>
          </div>
          <div style="display:flex; gap:8px;">
            <button type="button" class="btn btn-sm btn-teal-outline" id="viewerDownloadBtn" onclick="triggerDownload('{{ $activeProduct->download_url ? basename($activeProduct->download_url) : 'PDKM-UII-Perubahan-Ke-1.pdf' }}')">
              Unduh PDF
            </button>
            <button type="button" class="btn btn-sm btn-archive-outline" onclick="closeReader()">Tutup Pratinjau</button>
          </div>
        </div>
        <div class="viewer-body" id="viewerContent"></div>
      </div>
    </section>

  </div>
</main>

<!-- Toast Notification -->
<div class="toast" id="toast" role="status" aria-live="polite">
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.2">
    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
    <polyline points="22 4 12 14.01 9 11.01"></polyline>
  </svg>
  <span id="toastText">Mengunduh dokumen...</span>
</div>

@push('scripts')
<script>
  const constitutionData = {
    perubahan: {
      title: 'PDKM Perubahan Ke-1 (Berlaku Aktif)',
      meta: 'Konstitusi Keluarga Mahasiswa Universitas Islam Indonesia &bull; Amandemen Pertama (Anggota D3, D4, S1)',
      filename: '{{ $activeProduct->download_url ? basename($activeProduct->download_url) : 'PDKM-UII-Perubahan-Ke-1-Berlaku.pdf' }}',
      html: `
        <h4>MUKADIMAH PERATURAN DASAR KELUARGA MAHASISWA UII</h4>
        <p>Dengan rahmat Allah Subhanahu Wa Ta'ala, bahwa sesungguhnya mahasiswa Universitas Islam Indonesia merupakan bagian integral dari umat dan bangsa yang mengemban amanah keilmuan, keislaman, dan kebangsaan.</p>
        <h4>BAB I — NAMA, WAKTU, DAN KEDUDUKAN</h4>
        <p><strong>Pasal 1:</strong> Organisasi kemahasiswaan tertinggi di tingkat universitas bernama Keluarga Mahasiswa Universitas Islam Indonesia yang disingkat KM UII.</p>
        <h4>BAB II — KEANGGOTAAN KM UII (HASIL PERUBAHAN KE-1)</h4>
        <p><strong>Pasal 7 (Keanggotaan):</strong> Anggota KM UII terdiri atas Anggota Biasa, Anggota Luar Biasa, dan Anggota Kehormatan.</p>
        <p><strong>Pasal 8 (Anggota Biasa):</strong> Anggota Biasa KM UII adalah seluruh mahasiswa aktif Universitas Islam Indonesia pada jenjang Diploma Tiga (D3), Sarjana Terapan (D4), dan Sarjana (S1) yang terdaftar secara sah.</p>
        <p><strong>Pasal 9 (Hak &amp; Kewajiban Anggota):</strong> Setiap Anggota Biasa memiliki hak suara, hak memilih dan dipilih dalam mekanisme demokrasi KM UII, serta hak memperoleh perlindungan dan advokasi kelembagaan secara adil dan setara.</p>
      `
    },
    asli: {
      title: 'Naskah Dasar Pertama / Asli PDKM UII (Arsip Sejarah)',
      meta: 'Hasil Kodifikasi & Unifikasi Pertama &bull; Status: Arsip / Tidak Berlaku Lagi',
      filename: 'Naskah-Asli-PDKM-UII-Arsip.pdf',
      html: `
        <h4>NASKAH DASAR RESMI PERTAMA PDKM UII</h4>
        <p>Naskah ini merupakan hasil kodifikasi dan unifikasi pertama dari berbagai peraturan dasar kemahasiswaan di lingkungan Universitas Islam Indonesia sebelum dilakukannya Perubahan Ke-1.</p>
        <h4>BAB I — KETENTUAN UMUM</h4>
        <p><strong>Pasal 1:</strong> Keluarga Mahasiswa Universitas Islam Indonesia (KM UII) adalah wadah kedaulatan mahasiswa di lingkungan Universitas Islam Indonesia.</p>
        <h4>BAB II — KEANGGOTAAN (NASKAH AWAL SEBELUM AMANDEMEN)</h4>
        <p><strong>Pasal 7:</strong> Anggota KM UII adalah mahasiswa aktif Universitas Islam Indonesia yang memenuhi ketentuan peraturan dasar ini (sebelum penegasan integrasi penuh jenjang D3, D4, dan S1 pada Perubahan Ke-1).</p>
        <p><em>Catatan Arsip: Ketentuan keanggotaan pada naskah dasar ini telah diamandemen melalui mekanisme Pasal 56 dan digantikan oleh PDKM Perubahan Ke-1.</em></p>
      `
    }
  };

  function selectTab(type) {
    const tabPerubahan = document.getElementById('tab-perubahan');
    const tabAsli = document.getElementById('tab-asli');

    if (type === 'perubahan') {
      tabPerubahan.className = 'tab-pill is-active';
      tabPerubahan.setAttribute('aria-selected', 'true');
      tabAsli.className = 'tab-pill is-inactive';
      tabAsli.setAttribute('aria-selected', 'false');
    } else {
      tabAsli.className = 'tab-pill is-active';
      tabAsli.setAttribute('aria-selected', 'true');
      tabPerubahan.className = 'tab-pill is-inactive';
      tabPerubahan.setAttribute('aria-selected', 'false');
    }

    renderViewer(type);
  }

  function renderViewer(type) {
    const viewer = document.getElementById('documentViewer');
    const data = constitutionData[type];
    document.getElementById('viewerTitle').textContent = data.title;
    document.getElementById('viewerMeta').textContent = data.meta;
    document.getElementById('viewerContent').innerHTML = data.html;
    document.getElementById('viewerDownloadBtn').onclick = () => triggerDownload(data.filename);
    viewer.classList.add('open');
  }

  function openReader(type) {
    selectTab(type);
    const section = document.getElementById('baca-naskah');
    if (section) {
      section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  function closeReader() {
    document.getElementById('documentViewer').classList.remove('open');
  }

  let toastTimer;
  function triggerDownload(filename) {
    const toast = document.getElementById('toast');
    const toastText = document.getElementById('toastText');
    toastText.textContent = 'Menyiapkan unduhan: ' + filename;
    toast.classList.add('show');

    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toast.classList.remove('show');
    }, 3200);
  }
</script>
@endpush