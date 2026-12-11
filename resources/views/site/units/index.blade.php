@extends('layouts.site')

@section('title', 'ALAT KELENGKAPAN — '.($siteSettings['site_name'] ?? 'DPM UII'))

@section('content')
    <style>
        .units-page { color: rgba(255,255,255,.85); }
        .units-hero { position: relative; background: #001E43; color: #fff; }
        .units-wrap { width: min(1180px, calc(100% - 40px)); margin: 0 auto; }
        .units-hero-inner { padding: 68px 0 70px; }
        .units-eyebrow { margin: 0 0 10px; color: rgba(255,255,255,.72); font-size: 12px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .units-hero h1 { margin: 0; color: #fff; font-size: clamp(32px, 5vw, 52px); font-weight: 800; letter-spacing: -1.4px; line-height: 1.08; }
        .units-hero-copy { max-width: 720px; margin: 14px 0 0; color: rgba(255,255,255,.82); font-size: 15px; line-height: 1.85; }
        .units-section { padding: 56px 0 64px; background: #001E43; }

        .hb-row { display: flex; flex-wrap: wrap; justify-content: center; gap: 30px 20px; }

        .hg { width: calc((100% - 80px) / 5); padding-top: 56px; position: relative; transform-origin: 50% 0; touch-action: pan-y; cursor: grab; animation: ub-ayun 1.4s ease-out both; }
        .hg.dragging { cursor: grabbing; }
        .hg:hover { animation: ub-goyang 1.2s ease-in-out; }
        .hg::before { content: ''; position: absolute; top: 0; left: calc(50% - 9px); width: 18px; height: 66px; background: repeating-linear-gradient(180deg, #4c97f0 0 10px, #1d5fb0 10px 20px); border-radius: 3px 3px 1px 1px; }
        .hg::after { content: ''; position: absolute; top: 50px; left: calc(50% - 17px); width: 34px; height: 18px; border-radius: 5px; background: linear-gradient(#d6e2f0, #63789a); z-index: 2; box-shadow: 0 3px 6px rgba(0,0,0,.35); }

        .hc { display: block; width: 100%; aspect-ratio: 5 / 8; background: none; border: 0; color: inherit; text-decoration: none; text-align: center; padding: 0; cursor: pointer; }
        .hflip { display: block; position: relative; height: 100%; transform-style: preserve-3d; transition: transform .7s cubic-bezier(.3,.8,.3,1); }
        .hc[aria-expanded="true"] .hflip { transform: rotateY(180deg); }
        .hface { position: absolute; inset: 0; display: flex; flex-direction: column; overflow: hidden; border-radius: 18px; border: 1px solid var(--b-btn); background: var(--navy-card); box-shadow: var(--sh-md); backface-visibility: hidden; -webkit-backface-visibility: hidden; }

        .un-media { position: relative; flex: 1; display: grid; place-items: center; overflow: hidden; background: linear-gradient(165deg, #002A5A, #001633 80%); border-bottom: 1px solid var(--b-default); }
        .un-media::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0 1px, transparent 1px 18px); }
        .un-media img { position: relative; z-index: 1; max-width: 62%; max-height: 62%; object-fit: contain; }
        .un-media i { position: relative; font-size: 40px; color: rgba(255,255,255,.35); }

        .un-name { display: block; padding: 12px 10px; }
        .un-name strong { display: block; font-family: var(--font-heading); font-size: 16px; font-weight: 700; line-height: 1.3; color: var(--white); }
        .un-name em { display: block; margin-top: 3px; font-style: normal; font-size: 11.5px; line-height: 1.3; color: var(--t-cap); }

        .hback { transform: rotateY(180deg); justify-content: center; align-items: center; gap: 8px; padding: 18px 14px; background: linear-gradient(165deg, #002A5A, #001a3a); text-align: center; }
        .hback .un-name { padding: 0; }
        .hback .hd { display: -webkit-box; overflow: hidden; font-size: 11.5px; line-height: 1.5; color: var(--t-sub); -webkit-box-orient: vertical; -webkit-line-clamp: 5; }
        .hdetail { display: inline-flex; align-items: center; gap: 6px; margin-top: 4px; padding: 8px 14px; border: 1px solid var(--b-btn); border-radius: 8px; background: rgba(255,255,255,.05); font-size: 12px; font-weight: 600; color: var(--white); text-decoration: none; transition: background .2s, border-color .2s; }
        .hdetail:hover { background: var(--bg-hover); border-color: var(--b-btn-hover); }

        .card-hint { margin-top: 26px; text-align: center; font-size: 12px; letter-spacing: .14em; text-transform: uppercase; color: rgba(255,255,255,.5); }

        @keyframes ub-ayun { 0% { opacity: 0; transform: rotate(7deg); } 30% { opacity: 1; transform: rotate(-4deg); } 55% { transform: rotate(2.5deg); } 78% { transform: rotate(-1deg); } 100% { transform: rotate(0); } }
        @keyframes ub-goyang { 25% { transform: rotate(3deg); } 60% { transform: rotate(-2deg); } }

        @media (max-width: 1000px) { .hg { width: calc((100% - 40px) / 3); } }
        @media (max-width: 720px) {
            .units-wrap { width: min(100% - 28px, 1180px); }
            .units-hero-inner { padding: 48px 0 52px; }
            .units-section { padding: 40px 0 48px; }
            .hb-row { gap: 24px 12px; }
            .hg { width: calc((100% - 12px) / 2); padding-top: 46px; }
            .un-name strong { font-size: 13px; }
        }
        @media (prefers-reduced-motion: reduce) { .hg, .hg:hover { animation: none; } .hflip { transition: none; } }
    </style>

    <div class="units-page">
        <section class="units-hero">
            <div class="units-wrap units-hero-inner">
                <p class="units-eyebrow">Kelembagaan</p>
                <h1>ALAT KELENGKAPAN DPM UII</h1>
                <p class="units-hero-copy">
                    Badan dan/atau tim kerja yang menjalankan fungsi legislasi, pengawasan, advokasi, dan pengelolaan aset DPM UII.
                </p>
            </div>
        </section>

        <section class="units-section">
            <div class="units-wrap">
                <div class="hb-row">
                    @foreach ($units as $unit)
                        <div class="hg">
                            <div class="hc" role="button" tabindex="0" aria-expanded="false" data-url="{{ $unit->url }}" aria-label="Balik kartu {{ $unit->short_name }}">
                                <span class="hflip">
                                    <span class="hface">
                                        <span class="un-media">
                                            @if ($unit->logo_path)
                                                <img src="{{ asset($unit->logo_path) }}" alt="{{ $unit->short_name }}" loading="lazy">
                                            @else
                                                <i class="fa-solid fa-landmark" aria-hidden="true"></i>
                                            @endif
                                        </span>
                                        <span class="un-name">
                                            <strong>{{ $unit->short_name }}</strong>
                                            <em>{{ $unit->type }}</em>
                                        </span>
                                    </span>
                                    <span class="hface hback">
                                        <span class="un-name">
                                            <strong>{{ $unit->short_name }}</strong>
                                            <em>{{ $unit->name }}</em>
                                        </span>
                                        <span class="hd">{{ $unit->description ?: 'Keterangan unit belum tersedia.' }}</span>
                                        <a class="hdetail" href="{{ $unit->url }}">Lihat detail <span aria-hidden="true">→</span></a>
                                    </span>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="card-hint">Tarik &amp; lepas kartu · ketuk untuk membalik</p>
            </div>
        </section>
    </div>

    <script>
        (function () {
            document.addEventListener('click', function (e) {
                if (e.target.closest('.hdetail')) return;
                const card = e.target.closest('.hc');
                if (!card) return;
                if (card.getAttribute('aria-expanded') === 'true') {
                    if (card.dataset.url) window.location.href = card.dataset.url;
                    return;
                }
                card.setAttribute('aria-expanded', 'true');
            });

            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Enter' && e.key !== ' ') return;
                if (e.target.closest && e.target.closest('.hdetail')) return;
                const card = e.target.closest ? e.target.closest('.hc') : null;
                if (!card) return;
                e.preventDefault();
                if (card.getAttribute('aria-expanded') === 'true') {
                    if (card.dataset.url) window.location.href = card.dataset.url;
                    return;
                }
                card.setAttribute('aria-expanded', 'true');
            });
        })();
    </script>
    @include('site.units.partials.swing-script')
@endsection
