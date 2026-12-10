<div class="pf-carousel" data-carousel>
  <div class="pc-rail">
    <div class="pc-track">
      @foreach ($profils as $profil)
        @include('site.partials.profil-card', ['profil' => $profil])
      @endforeach
    </div>
  </div>
  <div class="car-nav" aria-label="Navigasi karosel">
    <button type="button" class="car-btn" data-prev aria-label="Sebelumnya">‹</button>
    <div class="dots" data-dots></div>
    <button type="button" class="car-btn" data-next aria-label="Berikutnya">›</button>
  </div>
</div>
