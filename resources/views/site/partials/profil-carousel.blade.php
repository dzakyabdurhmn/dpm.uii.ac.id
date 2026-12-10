<div class="pf-carousel" data-carousel>
  <div class="pc-rail">
    <div class="pc-track">
      @foreach ($profils as $profil)
        @include('site.partials.profil-card', ['profil' => $profil])
      @endforeach
    </div>
  </div>
  <button type="button" class="car-btn car-prev" data-prev aria-label="Sebelumnya">‹</button>
  <button type="button" class="car-btn car-next" data-next aria-label="Berikutnya">›</button>
  <div class="car-dots" data-dots></div>
</div>
