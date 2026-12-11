@extends('layouts.site')

@section('title')
    {{ $official->name }} — {{ $unit->short_name }} — DPM UII
@endsection

@section('content')
@php
    $initials = strtoupper(collect(explode(' ', trim($official->name)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
@endphp

<style>
  .od { padding: 40px 0 96px; }
  .od-wrap { width: min(1040px, calc(100% - 40px)); margin: 0 auto; }
  .od-back { display: inline-block; padding: 8px 16px; border: 1px solid var(--b-default); border-radius: 100px; font-size: 13px; color: var(--t-sub); transition: color .2s, border-color .2s; }
  .od-back:hover { color: var(--white); border-color: var(--b-btn); }

  .od-grid { display: grid; grid-template-columns: 360px minmax(0, 1fr); gap: 64px; align-items: start; margin-top: 24px; }

  /* Kartu foto bergantung */
  .od-gantung { position: relative; padding-top: 56px; transform-origin: 50% 0; animation: od-ayun 1.6s ease-out both; }
  .od-gantung::before { content: ''; position: absolute; top: 0; left: calc(50% - 9px); width: 18px; height: 66px; background: repeating-linear-gradient(180deg, #4c97f0 0 10px, #1d5fb0 10px 20px); border-radius: 3px 3px 1px 1px; }
  .od-gantung::after { content: ''; position: absolute; top: 50px; left: calc(50% - 17px); width: 34px; height: 18px; border-radius: 5px; background: linear-gradient(#d6e2f0, #63789a); box-shadow: 0 3px 6px rgba(0,0,0,.35); }
  .od-foto { position: relative; display: grid; place-items: center; aspect-ratio: 4 / 5; overflow: hidden; border: 1px solid var(--b-btn); border-radius: 20px; background: linear-gradient(165deg, #002A5A, #001633 80%); box-shadow: var(--sh-md); }
  .od-foto::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0 1px, transparent 1px 18px); }
  .od-foto .sil { position: absolute; left: 18%; right: 18%; bottom: 0; width: 64%; height: auto; fill: rgba(255,255,255,.08); stroke: rgba(255,255,255,.24); stroke-width: 1.2; }
  .od-foto b { position: relative; font-family: var(--font-heading); font-weight: 800; font-size: 88px; letter-spacing: -2px; color: rgba(255,255,255,.32); }
  .od-foto img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }

  .od-isi { display: flex; flex-direction: column; margin-top: 56px; padding: 32px 36px; border: 1px solid var(--b-default); border-radius: 18px; background: var(--navy-card); box-shadow: var(--sh-md); }
  .od-role { align-self: flex-start; margin-bottom: 14px; padding: 5px 14px; border: 1px solid var(--b-btn); border-radius: 100px; font-size: 12px; font-weight: 600; color: var(--white); }
  .od-isi h1 { margin-bottom: 6px; font-size: clamp(30px, 3.8vw, 44px); line-height: 1.1; letter-spacing: -1.2px; color: var(--white); }
  .od-unit { font-size: 14px; color: var(--t-cap); }

  .od-info { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 24px 0; }
  .od-info > div { padding: 13px 16px; border: 1px solid var(--b-default); border-radius: 10px; background: var(--navy-footer); }
  .od-info small { display: block; margin-bottom: 3px; font-size: 10.5px; font-weight: 600; letter-spacing: 1.3px; text-transform: uppercase; color: var(--t-cap); }
  .od-info b { font-size: 14.5px; font-weight: 600; line-height: 1.4; color: var(--white); overflow-wrap: anywhere; }
  .od-info .lebar { grid-column: 1 / -1; }

  .od-sec { margin-bottom: 22px; }
  .od-sec h2 { margin-bottom: 6px; font-family: var(--font-heading); font-size: 16px; color: var(--white); }
  .od-desc { margin: 0; font-size: 15px; line-height: 1.85; color: var(--t-body); }

  .od-soc { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
  .od-soc a { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border: 1px solid var(--b-btn); border-radius: 100px; color: var(--white); font-size: 13px; transition: background .2s, border-color .2s; }
  .od-soc a:hover { background: var(--bg-hover); border-color: var(--b-btn-hover); }

  .od-mail { display: block; margin-top: auto; padding: 14px; border: 1px solid var(--b-btn); border-radius: 10px; background: var(--navy-active); text-align: center; font-size: 14px; font-weight: 600; color: var(--white); transition: background .2s, border-color .2s; }
  .od-mail:hover { background: var(--navy-hover); border-color: var(--b-btn-hover); }

  @media (min-width: 821px) { .od-gantung { position: sticky; top: 90px; } }
  @keyframes od-ayun { 0% { opacity: 0; transform: rotate(6deg); } 35% { opacity: 1; transform: rotate(-3deg); } 65% { transform: rotate(1.5deg); } 100% { transform: rotate(0); } }
  @media (max-width: 820px) {
    .od { padding: 24px 0 64px; }
    .od-wrap { width: min(100% - 36px, 1040px); }
    .od-grid { grid-template-columns: 1fr; gap: 28px; }
    .od-gantung { width: min(100%, 320px); margin: 0 auto; }
    .od-isi { margin-top: 0; padding: 24px 20px; }
  }
  @media (max-width: 520px) { .od-info { grid-template-columns: 1fr; } }
  @media (prefers-reduced-motion: reduce) { .od-gantung { animation: none; } }
</style>

<div class="od">
  <div class="od-wrap">
    <a class="od-back" href="{{ route('units.show', $unit->slug) }}">← Kembali ke {{ $unit->short_name }}</a>

    <div class="od-grid">
      <div class="od-gantung">
        <div class="od-foto">
          <svg class="sil" viewBox="0 0 100 120" aria-hidden="true"><circle cx="50" cy="40" r="20"/><path d="M12 120c0-26 17-42 38-42s38 16 38 42z"/></svg>
          <b aria-hidden="true">{{ $initials }}</b>
          @if ($official->photo_path)
            <img src="{{ asset($official->photo_path) }}" alt="Foto {{ $official->name }}" loading="lazy" onerror="this.remove()">
          @endif
        </div>
      </div>

      <div class="od-isi">
        <span class="od-role">{{ $official->position ?: 'Fungsionaris' }}</span>
        <h1>{{ $official->name }}</h1>
        <p class="od-unit">{{ $unit->short_name }} · periode {{ $official->period?->name ?? '—' }}</p>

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
          @if ($official->email)
            <div class="lebar"><small>Email</small><b>{{ $official->email }}</b></div>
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
          ])->filter();
        @endphp
        @if ($soc->isNotEmpty())
          <div class="od-soc">
            @foreach ($soc as $label => $value)
              <a href="{{ $value }}" target="_blank" rel="noopener">{{ $label }}</a>
            @endforeach
          </div>
        @endif

        @if ($official->email)
          <a class="od-mail" href="mailto:{{ $official->email }}">Kirim email</a>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
