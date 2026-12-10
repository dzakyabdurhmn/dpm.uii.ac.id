@extends('layouts.site')

@section('title')
    {{ $official->name }} — {{ $unit->short_name }} — DPM UII
@endsection

@section('content')
@php
    $initials = strtoupper(collect(explode(' ', trim($official->name)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
@endphp

<style>
  .od { padding: 56px 0 88px; }
  .od-wrap { width: min(860px, calc(100% - 40px)); margin: 0 auto; }
  .od-card { display: grid; grid-template-columns: 220px 1fr; gap: 34px; padding: 28px; border: 1px solid var(--b-default); border-radius: 14px; background: var(--navy-card); box-shadow: var(--sh-md); }
  @media (max-width: 700px) { .od-card { grid-template-columns: 1fr; } }

  .od-av { position: relative; display: grid; place-items: center; overflow: hidden; border: 1px solid var(--b-btn); border-radius: 10px; background: linear-gradient(135deg, #002A5A, #001633); }
  .od-av::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0 1px, transparent 1px 18px); }
  .od-av .sil { position: absolute; left: 12%; width: 76%; bottom: 0; height: auto; fill: rgba(255,255,255,.10); stroke: rgba(255,255,255,.28); stroke-width: 1.2; }
  .od-av img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }
  .od-av b { position: relative; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 42px; letter-spacing: -1px; color: rgba(255,255,255,.42); }

  .od-role { display: inline-block; margin-bottom: 12px; padding: 4px 14px; border: 1px solid var(--b-btn); border-radius: 100px; font-size: 11.5px; font-weight: 600; letter-spacing: 1.6px; text-transform: uppercase; color: var(--white); }
  .od-t h1 { font-size: clamp(28px, 4vw, 42px); letter-spacing: -1px; line-height: 1.1; margin-bottom: 8px; color: var(--white); }
  .od-t .unit { margin: 0; font-size: 14px; color: var(--t-cap); }

  .od-info { margin-top: 22px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .od-info > div { padding: 12px 14px; border: 1px solid var(--b-default); border-radius: 8px; background: #001633; }
  .od-info small { display: block; margin-bottom: 3px; font-size: 10.5px; font-weight: 600; letter-spacing: 1.3px; text-transform: uppercase; color: var(--t-cap); }
  .od-info b { font-size: 14px; font-weight: 600; color: var(--white); }

  .od-sec { margin-top: 26px; }
  .od-sec h2 { font-size: 14px; letter-spacing: 1.4px; text-transform: uppercase; color: var(--white); margin-bottom: 10px; }
  .od-desc { margin: 0; font-size: 15px; line-height: 1.85; color: var(--t-body); }

  .od-soc { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
  .od-soc a { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border: 1px solid var(--b-btn); border-radius: 100px; color: var(--white); font-size: 13px; text-decoration: none; transition: background .2s, border-color .2s; }
  .od-soc a:hover { background: var(--navy-hover); border-color: var(--b-btn-hover); }
  .od-soc svg { width: 15px; height: 15px; fill: currentColor; }

  .od-back { display: inline-block; margin-top: 22px; font-size: 13.5px; color: var(--t-sub); }
  .od-back span { color: var(--white); }
</style>

<div class="od">
  <div class="od-wrap">
    <div class="od-card">
      <div class="od-av">
        <svg class="sil" viewBox="0 0 100 120" aria-hidden="true"><circle cx="50" cy="40" r="20"/><path d="M12 120c0-26 17-42 38-42s38 16 38 42z"/></svg>
        <b aria-hidden="true">{{ $initials }}</b>
        @if ($official->photo_path)
          <img src="{{ asset($official->photo_path) }}" alt="Foto {{ $official->name }}" loading="lazy">
        @endif
      </div>

      <div class="od-t">
        <span class="od-role">{{ $official->position ?: 'Fungsionaris' }}</span>
        <h1>{{ $official->name }}</h1>
        <p class="unit">{{ $unit->short_name }} · {{ $official->period?->name ?? '—' }}</p>

        <div class="od-info">
          @if ($official->fakultas)
            <div><small>Fakultas</small><b>{{ $official->fakultas }}</b></div>
          @endif
          @if ($official->prodi)
            <div><small>Prodi</small><b>{{ $official->prodi }}</b></div>
          @endif
          @if ($official->angkatan)
            <div><small>Angkatan</small><b>{{ $official->angkatan }}</b></div>
          @endif
          @if ($official->nim)
            <div><small>NIM</small><b>{{ $official->nim }}</b></div>
          @endif
        </div>

        @if ($official->description)
          <div class="od-sec">
            <h2>Profil</h2>
            <p class="od-desc">{{ $official->description }}</p>
          </div>
        @endif

        @php
          $soc = collect([
              'Instagram' => $official->instagram,
              'LinkedIn' => $official->linkedin,
              'Email' => $official->email,
          ])->filter();
        @endphp
        @if ($soc->isNotEmpty())
          <div class="od-soc">
            @php $icons = ['Instagram' => 'M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM17 7h.01']; @endphp
            @foreach ($soc as $label => $value)
              <a href="{{ $label === 'Email' ? "mailto:$value" : $value }}" target="{{ $label === 'Email' ? '_self' : '_blank' }}" rel="noopener">{{ $label }}</a>
            @endforeach
          </div>
        @endif

        <a class="od-back" href="{{ route('units.show', $unit->slug) }}"><span>←</span> Kembali ke {{ $unit->short_name }}</a>
      </div>
    </div>
  </div>
</div>
@endsection
