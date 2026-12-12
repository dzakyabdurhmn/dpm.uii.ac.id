@extends('layouts.site')

@section('title', $activity->title.' — Dokumentasi Kegiatan '.($siteSettings['site_name'] ?? 'DPM UII'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($activity->description ?? 'Dokumentasi kegiatan DPM UII.'), 160))

@push('styles')
    @include('site.documentation.partials.styles')
@endpush

@section('content')
    @php($photoCount = count($photos))

    <div class="doc-detail">
        <section class="doc-hero">
            <div class="doc-wrap doc-hero-inner">
                <nav class="doc-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a>
                    <span>/</span>
                    <a href="{{ route('documentation.index') }}">Dokumentasi Kegiatan</a>
                    <span>/</span>
                    <span>{{ $activity->title }}</span>
                </nav>

                <h1>{{ $activity->title }}</h1>

                <div class="doc-detail-meta">
                    <span>Album Google Drive</span>
                    <span>{{ $activity->created_at?->locale('id')->translatedFormat('d F Y') }}</span>
                </div>
            </div>
        </section>

        <section class="doc-detail-body">
            <div class="doc-wrap">
                @if ($activity->description)
                    <div class="doc-detail-description">{{ $activity->description }}</div>
                @endif

                <div class="doc-gallery-head">
                    <div>
                        <p class="doc-eyebrow">Album Media</p>
                        <h2>Semua konten kegiatan</h2>
                    </div>

                    @if ($photoCount > 0)
                        <span class="doc-gallery-total">{{ $photoCount }} konten</span>
                    @endif
                </div>

                @if ($photoCount > 0)
                    <div class="doc-gallery-grid" data-drive-gallery>
                        @foreach ($photos as $photo)
                            @php($isVideo = $photo['type'] === 'video')
                            @php($isFile = $photo['type'] === 'file')
                            <a href="{{ $photo['url'] }}"
                               class="doc-photo{{ $isVideo ? ' doc-photo-video' : '' }}{{ $isFile ? ' doc-photo-file' : '' }}"
                               title="{{ $photo['title'] }}"
                               aria-label="{{ $isFile ? 'Buka berkas' : ($isVideo ? 'Putar video' : 'Perbesar foto') }}: {{ $photo['title'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               @unless ($isFile)
                                   data-gallery-item
                                   data-type="{{ $photo['type'] }}"
                                   data-file-id="{{ $photo['id'] }}"
                                   data-full="{{ $photo['full'] }}"
                                   data-title="{{ $photo['title'] }}"
                               @endunless>
                                @if ($isFile)
                                    <span class="doc-photo-file-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8M16 17H8M10 9H8"/></svg>
                                    </span>
                                @endif

                                <img src="{{ $photo['thumbnail'] }}"
                                     alt="{{ $photo['title'] }}"
                                     loading="lazy"
                                     decoding="async"
                                     @if ($isFile) onerror="this.style.display='none'" @endif>

                                @if ($isVideo)
                                    <span class="doc-photo-badge">Video</span>
                                    <span class="doc-photo-play" aria-hidden="true">
                                        <span>
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
                                        </span>
                                    </span>
                                @endif

                                @if ($isFile)
                                    <span class="doc-photo-badge">Berkas</span>
                                @endif

                                <span class="doc-photo-shade" aria-hidden="true"></span>
                                <span class="doc-photo-hint">
                                    @if ($isFile)
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M10 14L21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/></svg>
                                        Buka berkas
                                    @elseif ($isVideo)
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 5v14l11-7z"/></svg>
                                        Putar video
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3M16 3h3a2 2 0 0 1 2 2v3M8 21H5a2 2 0 0 1-2-2v-3M16 21h3a2 2 0 0 0 2-2v-3"/></svg>
                                        Perbesar
                                    @endif
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <div class="doc-lightbox" data-lightbox hidden>
                        <div class="doc-lightbox-stage" role="dialog" aria-modal="true" aria-label="Galeri media {{ $activity->title }}">
                            <button type="button" class="doc-lightbox-close" data-lightbox-close aria-label="Tutup galeri">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                            </button>

                            <div class="doc-lightbox-frame">
                                <span class="doc-lightbox-loader" data-lightbox-loader aria-hidden="true"></span>
                                <img src="" alt="" data-lightbox-image>
                                <div class="doc-lightbox-player" data-lightbox-player hidden></div>
                            </div>

                            <div class="doc-lightbox-footer">
                                <button type="button" class="doc-lightbox-nav" data-lightbox-prev aria-label="Media sebelumnya">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                                </button>

                                <div class="doc-lightbox-meta">
                                    <p data-lightbox-title></p>
                                    <span data-lightbox-counter></span>
                                </div>

                                <button type="button" class="doc-lightbox-nav" data-lightbox-next aria-label="Media berikutnya">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="doc-gallery-empty">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 15-4.5-4.5L7 20"/></svg>
                        <h2>Album belum bisa ditampilkan</h2>
                        <p>
                            Pastikan folder Google Drive sudah dibagikan sebagai
                            <strong>“Siapa saja yang memiliki link”</strong> dan berisi konten.
                            Jika sudah, coba muat ulang halaman beberapa saat lagi.
                        </p>
                    </div>
                @endif
            </div>
        </section>

        @if ($otherActivities->isNotEmpty())
            <section class="doc-related">
                <div class="doc-wrap">
                    <div class="doc-related-head">
                        <h2>Dokumentasi Lainnya</h2>
                        <a href="{{ route('documentation.index') }}">Lihat semua →</a>
                    </div>

                    <div class="doc-related-grid">
                        @foreach ($otherActivities as $item)
                            <a class="doc-related-card" href="{{ route('documentation.show', $item) }}">
                                <div class="doc-related-thumb">
                                    @if ($item->thumbnail_url)
                                        <img src="{{ $item->thumbnail_url }}" alt="" loading="lazy">
                                    @else
                                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 15-4.5-4.5L7 20"/></svg></span>
                                    @endif
                                </div>
                                <h3>{{ $item->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const gallery = document.querySelector('[data-drive-gallery]');
            const lightbox = document.querySelector('[data-lightbox]');

            if (!gallery || !lightbox) {
                return;
            }

            const items = Array.from(gallery.querySelectorAll('[data-gallery-item]'));
            const image = lightbox.querySelector('[data-lightbox-image]');
            const loader = lightbox.querySelector('[data-lightbox-loader]');
            const player = lightbox.querySelector('[data-lightbox-player]');
            const title = lightbox.querySelector('[data-lightbox-title]');
            const counter = lightbox.querySelector('[data-lightbox-counter]');
            const closeButton = lightbox.querySelector('[data-lightbox-close]');
            const prevButton = lightbox.querySelector('[data-lightbox-prev]');
            const nextButton = lightbox.querySelector('[data-lightbox-next]');

            if (!items.length || !image || !loader || !player || !closeButton || !prevButton || !nextButton) {
                return;
            }

            let currentIndex = 0;
            let lastFocused = null;
            let videoFrame = null;

            const clearVideo = () => {
                if (videoFrame) {
                    videoFrame.remove();
                    videoFrame = null;
                }

                player.hidden = true;
            };

            const renderVideo = (item) => {
                videoFrame = document.createElement('iframe');
                videoFrame.src = 'https://drive.google.com/file/d/' + item.dataset.fileId + '/preview';
                videoFrame.title = 'Video: ' + item.dataset.title;
                videoFrame.allow = 'autoplay; fullscreen; encrypted-media';
                videoFrame.setAttribute('allowfullscreen', '');
                videoFrame.loading = 'eager';
                videoFrame.referrerPolicy = 'no-referrer';
                videoFrame.addEventListener('load', () => {
                    loader.hidden = true;
                });

                loader.hidden = false;
                image.hidden = true;
                image.removeAttribute('src');
                player.replaceChildren(videoFrame);
                player.hidden = false;
            };

            const render = () => {
                const item = items[currentIndex];

                clearVideo();
                loader.hidden = false;
                image.hidden = false;
                image.alt = item.dataset.title;
                title.textContent = item.dataset.title;
                counter.textContent = (currentIndex + 1) + ' / ' + items.length;

                if (item.dataset.type === 'video') {
                    renderVideo(item);
                } else {
                    image.src = item.dataset.full;
                }
            };

            const open = (index) => {
                currentIndex = index;
                lastFocused = document.activeElement;
                render();
                lightbox.hidden = false;
                document.body.style.overflow = 'hidden';
                closeButton.focus();
            };

            const close = () => {
                lightbox.hidden = true;
                document.body.style.overflow = '';
                clearVideo();
                image.hidden = false;
                image.removeAttribute('src');
                loader.hidden = true;

                if (lastFocused instanceof HTMLElement) {
                    lastFocused.focus();
                }
            };

            const step = (direction) => {
                currentIndex = (currentIndex + direction + items.length) % items.length;
                render();
            };

            items.forEach((item, index) => {
                item.addEventListener('click', (event) => {
                    event.preventDefault();
                    open(index);
                });
            });

            image.addEventListener('load', () => {
                if (!image.hidden) {
                    loader.hidden = true;
                }
            });

            image.addEventListener('error', () => {
                if (!image.hidden) {
                    loader.hidden = true;
                }
            });

            closeButton.addEventListener('click', close);

            prevButton.addEventListener('click', () => {
                step(-1);
            });

            nextButton.addEventListener('click', () => {
                step(1);
            });

            lightbox.addEventListener('click', (event) => {
                if (event.target === lightbox) {
                    close();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (lightbox.hidden) {
                    return;
                }

                if (event.key === 'Escape') {
                    close();
                }

                if (event.key === 'ArrowLeft') {
                    step(-1);
                }

                if (event.key === 'ArrowRight') {
                    step(1);
                }
            });
        })();
    </script>
@endpush
