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
        .units-section { padding: 48px 0 64px; background: #001E43; }
        .units-strip { margin: 0 calc(50% - 50vw); padding: 30px 40px 34px; }

        .embla { position: relative; overflow: hidden; }
        .embla__viewport { overflow: hidden; }
        .embla__container { display: flex; gap: 24px; touch-action: pan-y; }
        .embla__slide { flex: 0 0 auto; width: min(320px, 82vw); }

        .unit-card { position: relative; display: block; color: rgba(255,255,255,.85); text-decoration: none; }
        .unit-card::before { content: ''; position: absolute; top: 0; left: calc(50% - 10px); width: 20px; height: 70px; z-index: 4; background: repeating-linear-gradient(180deg, #4c97f0 0 10px, #1d5fb0 10px 20px); border-radius: 3px 3px 1px 1px; box-shadow: 1px 0 2px rgba(0,0,0,.3); }
        .unit-card::after { content: ''; position: absolute; top: 52px; left: calc(50% - 19px); width: 38px; height: 20px; z-index: 5; border-radius: 6px; background: linear-gradient(#d6e2f0, #63789a); box-shadow: 0 3px 6px rgba(0,0,0,.45); }

        .card-flip { position: relative; width: 100%; perspective: 1200px; padding-top: 62px; cursor: pointer; }
        .card-inner { position: relative; display: grid; grid-template-areas: "stack"; width: 100%; transition: transform .7s cubic-bezier(.35,.8,.3,1); transform-style: preserve-3d; will-change: transform; }
        .card-flip[aria-expanded="true"] .card-inner { transform: rotateY(180deg); }
        .card-side { grid-area: stack; -webkit-backface-visibility: hidden; backface-visibility: hidden; display: flex; flex-direction: column; overflow: hidden; border: 1px solid rgba(255,255,255,.1); border-radius: 14px; background: #001A3A; box-shadow: 0 26px 54px -38px rgba(0,0,0,.9); }
        .card-back { transform: rotateY(180deg); background: #002451; }

        .unit-card-media { position: relative; width: 100%; height: 168px; flex: none; background: radial-gradient(circle at top, rgba(255,255,255,.08), transparent 70%), #001E43; border-bottom: 1px solid rgba(255,255,255,.06); }
        .unit-card-media::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,30,67,0) 40%, rgba(0,26,58,.9) 100%); pointer-events: none; }
        .unit-card-media img { position: relative; z-index: 1; width: 100%; height: 100%; object-fit: cover; }
        .unit-card-media-placeholder { position: relative; z-index: 1; display: grid; place-items: center; width: 100%; height: 100%; color: rgba(255,255,255,.4); font-size: 34px; }

        .unit-card-body { display: flex; flex-direction: column; gap: 10px; padding: 20px 24px 22px; }
        .unit-card-type { display: inline-block; align-self: flex-start; color: rgba(255,255,255,.6); font-size: 10px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase; }
        .unit-card h2 { margin: 0; color: #fff; font-size: 18px; font-weight: 800; line-height: 1.4; }
        .unit-card-sub { margin: -4px 0 0; color: rgba(255,255,255,.6); font-size: 12px; display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 1; overflow: hidden; }
        .unit-card-desc { display: -webkit-box; overflow: hidden; margin: 4px 0 0; color: rgba(255,255,255,.78); font-size: 13px; line-height: 1.9; -webkit-box-orient: vertical; -webkit-line-clamp: 4; }
        .card-go { margin: auto 0 0; display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; border: 1px solid rgba(255,255,255,.22); border-radius: 8px; color: #fff; font-size: 13px; font-weight: 600; letter-spacing: .04em; background: rgba(255,255,255,.05); transition: background .2s, border-color .2s; }
        .card-go:hover { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.4); }

        .card-hint { margin-top: 14px; text-align: center; font-size: 12px; letter-spacing: .14em; text-transform: uppercase; color: rgba(255,255,255,.5); }

        @media (max-width: 640px) { .units-wrap { width: min(100% - 28px, 1180px); } .units-hero-inner { padding: 48px 0 52px; } .units-section { padding: 34px 0 48px; } .embla__slide { width: min(300px, 82vw); } .units-strip { padding: 26px 18px 30px; } .card-flip { padding-top: 54px; } .unit-card::before { height: 58px; } .unit-card::after { top: 44px; } }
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
                <div class="units-strip">
                    <div class="embla">
                        <div class="embla__viewport">
                            <div class="embla__container">
                                @foreach ($units as $unit)
                                    <div class="embla__slide">
                                        <div class="unit-card">
                                            <div class="card-flip" data-card aria-expanded="false">
                                                <div class="card-inner">
                                                    <div class="card-side card-front">
                                                        <div class="unit-card-media">
                                                            @if ($unit->logo_path)
                                                                <img src="{{ asset($unit->logo_path) }}" alt="{{ $unit->short_name }}" loading="lazy">
                                                            @else
                                                                <div class="unit-card-media-placeholder"><i class="fa-solid fa-landmark"></i></div>
                                                            @endif
                                                        </div>
                                                        <div class="unit-card-body">
                                                            <span class="unit-card-type">{{ $unit->type }}</span>
                                                            <h2>{{ $unit->short_name }}</h2>
                                                            <p class="unit-card-sub">{{ $unit->name }}</p>
                                                            <span class="unit-card-desc">Ketuk untuk membalik &amp; lihat keterangan unit.</span>
                                                        </div>
                                                    </div>
                                                    <div class="card-side card-back">
                                                        <div class="unit-card-body">
                                                            <span class="unit-card-type">{{ $unit->type }}</span>
                                                            <h2>{{ $unit->short_name }}</h2>
                                                            <p class="unit-card-sub">{{ $unit->abbreviation && $unit->abbreviation !== $unit->name ? $unit->name : '' }}</p>
                                                            <p class="unit-card-desc">{{ $unit->description ?: 'Keterangan unit belum tersedia.' }}</p>
                                                            <a class="card-go" href="{{ $unit->url }}">Lihat detail <span aria-hidden="true">→</span></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <p class="card-hint">‹ Geser untuk melihat · ketuk kartu untuk membalik ›</p>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/embla-carousel@8.3.0/embla-carousel.umd.min.js"></script>
    <script>
        (function () {
            const viewport = document.querySelector('.embla__viewport');
            if (!viewport || typeof EmblaCarousel === 'undefined') return;

            const embla = EmblaCarousel(viewport, { align: 'start', containScroll: 'trimSnaps' });

            let dragging = false;
            embla.on('dragStart', () => { dragging = true; });
            embla.on('dragEnd', () => { setTimeout(() => { dragging = false; }, 0); });

            viewport.addEventListener('click', function (e) {
                if (dragging) return;
                const card = e.target.closest('[data-card]');
                if (!card) return;
                if (e.target.closest('.card-go')) return;
                const open = card.getAttribute('aria-expanded') === 'true';
                card.setAttribute('aria-expanded', open ? 'false' : 'true');
            });
        })();
    </script>
@endsection
