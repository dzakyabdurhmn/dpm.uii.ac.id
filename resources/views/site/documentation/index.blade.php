@extends('layouts.site')

@section('title', 'Dokumentasi Kegiatan — '.($siteSettings['site_name'] ?? 'DPM UII'))
@section('meta_description', 'Galeri foto dan dokumentasi kegiatan Dewan Permusyawaratan Mahasiswa UII.')

@push('styles')
    @include('site.documentation.partials.styles')
@endpush

@section('content')
    <div class="doc-page">
        <section class="doc-hero">
            <div class="doc-wrap doc-hero-inner">
                <p class="doc-eyebrow">Galeri DPM UII</p>
                <h1>Dokumentasi Kegiatan</h1>
                <p class="doc-hero-copy">
                    Kumpulan foto dan dokumentasi kegiatan Dewan Permusyawaratan Mahasiswa UII.
                    Pilih kegiatan untuk melihat seluruh konten pada album Google Drive-nya.
                </p>
            </div>
        </section>

        <section class="doc-section">
            <div class="doc-wrap">
                @if ($activities->isEmpty())
                    <div class="doc-empty">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 15-4.5-4.5L7 20"/></svg>
                        <h2>Belum ada dokumentasi kegiatan</h2>
                        <p>Album foto kegiatan akan ditampilkan di halaman ini setelah ditambahkan oleh admin.</p>
                    </div>
                @else
                    <div class="doc-grid">
                        @foreach ($activities as $activity)
                            <a href="{{ route('documentation.show', $activity) }}" class="doc-card">
                                <div class="doc-card-media">
                                    @if ($activity->thumbnail_url)
                                        <img src="{{ $activity->thumbnail_url }}" alt="{{ $activity->title }}" loading="lazy">
                                    @else
                                        <div class="doc-card-media-placeholder">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 15-4.5-4.5L7 20"/></svg>
                                        </div>
                                    @endif

                                    <span class="doc-card-count">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 3 8 0 5 9h-8z"/><path d="m3 12 4-9 5 9-4 9z"/><path d="M7 21h13l-4-9"/></svg>
                                        Album Foto
                                    </span>
                                </div>

                                <div class="doc-card-body">
                                    <h2>{{ $activity->title }}</h2>

                                    @if ($activity->description)
                                        <p class="doc-card-desc">{{ \Illuminate\Support\Str::limit(strip_tags($activity->description), 150) }}</p>
                                    @else
                                        <p class="doc-card-desc">Dokumentasi foto kegiatan DPM UII.</p>
                                    @endif

                                    <div class="doc-card-footer">
                                        <span>Lihat Galeri</span>
                                        <span aria-hidden="true">→</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
