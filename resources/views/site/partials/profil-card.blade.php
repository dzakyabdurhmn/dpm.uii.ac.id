@php
    // NIM dipakai sebagai alamat detail; arsip lama tanpa NIM memakai id (lihat ProfilDewan::url()).
    $url = ($profil->nim || $profil->id) ? $profil->url() : null;
    $fakultas = collect([$profil->fakultas, $profil->program_studi])->filter()->implode(' · ');
    $foto = $profil->fotoIndexUrl();
    $initials = strtoupper(implode('', array_map(
        fn (string $kata) => mb_strtoupper(mb_substr($kata, 0, 1)),
        array_slice(explode(' ', trim($profil->nama_lengkap)), 0, 2)
    )));
@endphp
<div class="pc">
  @if ($url)<a class="pc-main" href="{{ $url }}">@else<div class="pc-main">@endif
    <div class="av">
      <svg class="sil" viewBox="0 0 100 120" aria-hidden="true"><circle cx="50" cy="40" r="20"/><path d="M12 120c0-26 17-42 38-42s38 16 38 42z"/></svg>
      @if ($foto)
        <img src="{{ $foto }}" alt="Foto {{ $profil->nama_lengkap }}" loading="lazy" draggable="false" onerror="this.remove()">
      @else
        <b>{{ $initials }}</b>
      @endif
    </div>
    <div class="pc-i">
      <h3>{{ $profil->nama_lengkap }}</h3>
      @if ($fakultas)
        <p class="pc-fak">{{ $fakultas }}</p>
      @endif
      @if ($profil->is_restored)
        <p class="pc-note">Catatan: Foto ini merupakan hasil restorasi dan perbaikan kualitas dari dokumentasi asli di Instagram Pemilwa.</p>
      @endif
      <p class="role">{{ $profil->jabatan }}</p>
    </div>
  @if ($url)</a>@else</div>@endif
    <div class="pc-soc" aria-label="Kontak {{ $profil->nama_lengkap }}">
      @if ($profil->instagram)
        <a href="{{ $profil->instagram }}" target="_blank" rel="noopener" aria-label="Instagram {{ $profil->nama_lengkap }}">
          <svg viewBox="0 0 448 512"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg>
        </a>
      @endif
      @if ($profil->linkedin)
        <a href="{{ $profil->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn {{ $profil->nama_lengkap }}">
          <svg viewBox="0 0 448 512"><path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"/></svg>
        </a>
      @endif
      @if ($profil->email)
        <a href="mailto:{{ $profil->email }}" rel="noopener" aria-label="Email {{ $profil->nama_lengkap }}">
          <svg viewBox="0 0 512 512"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176v208c0 35.3 28.7 64 64 64h384c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
        </a>
      @endif
    </div>
  @if ($url)</a>@else</div>@endif
</div>
