<script>
  // Tarik-lepas kartu: ayunan pendulum dengan gravitasi dan redaman.
  // Listener didelegasikan ke document supaya tetap hidup walau kartu di-render ulang.
  (function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const state = new WeakMap();
    let drag = null;

    function st(el) {
      let s = state.get(el);
      if (!s) {
        s = { angle: 0, vel: 0, raf: 0, last: 0, h: 240 };
        state.set(el, s);
      }
      return s;
    }

    function paint(el, s) {
      el.style.animation = 'none';
      el.style.transform = 'rotate(' + s.angle.toFixed(2) + 'deg)';
    }

    function step(el, s, now) {
      const dt = Math.min(48, now - (s.last || now)) || 16;
      s.last = now;
      s.vel -= 0.00048 * s.angle * dt;   // gravitasi: gaya pulih ke posisi tegak
      s.vel *= Math.pow(0.985, dt / 16); // redaman udara
      s.angle += s.vel * dt / 16;

      if (Math.abs(s.angle) < 0.06 && Math.abs(s.vel) < 0.0009) {
        s.angle = 0;
        s.vel = 0;
        s.last = 0;
        s.raf = 0;
        el.style.transform = '';
        el.style.animation = '';
        return;
      }
      paint(el, s);
      s.raf = requestAnimationFrame(function (t) { step(el, s, t); });
    }

    function begin(el, e) {
      const s = st(el);
      if (s.raf) {
        cancelAnimationFrame(s.raf);
        s.raf = 0;
      }
      s.last = 0;
      s.h = Math.max(180, el.getBoundingClientRect().height);
      el.classList.add('dragging');
      drag = { el: el, s: s, id: e.pointerId, x0: e.clientX, x1: e.clientX, t1: performance.now(), moved: false, captured: false };
    }

    document.addEventListener('pointerdown', function (e) {
      if (drag) { return; }
      if (e.pointerType === 'mouse' && e.button !== 0) { return; }
      const el = e.target.closest && e.target.closest('.hg');
      if (!el || e.target.closest('a')) { return; }
      begin(el, e);
    });

    document.addEventListener('pointermove', function (e) {
      if (!drag || e.pointerId !== drag.id) { return; }
      const dx = e.clientX - drag.x0;

      // Jangan rebut pointer sebelum benar-benar menyeret, supaya klik tetap normal.
      if (!drag.moved && Math.abs(dx) > 4) {
        drag.moved = true;
        try {
          drag.el.setPointerCapture(drag.id);
          drag.captured = true;
        } catch (err) { /* browser tanpa pointer capture tetap jalan */ }
      }
      if (!drag.moved) { return; }

      drag.s.angle = Math.max(-34, Math.min(34, Math.atan2(dx, drag.s.h) * 180 / Math.PI));
      paint(drag.el, drag.s);

      const now = performance.now();
      if (now > drag.t1) {
        drag.s.vel = ((e.clientX - drag.x1) / (now - drag.t1)) * 0.55;
      }
      drag.x1 = e.clientX;
      drag.t1 = now;
    });

    function end(e) {
      if (!drag) { return; }
      if (e && e.pointerId !== drag.id) { return; }
      const d = drag;
      drag = null;
      d.el.classList.remove('dragging');

      if (!d.moved) { return; }

      d.el._swingMoved = true;
      setTimeout(function () { d.el._swingMoved = false; }, 400);

      if (reduceMotion) {
        d.s.angle = 0;
        d.s.vel = 0;
        d.el.style.transform = '';
        d.el.style.animation = '';
        return;
      }
      d.s.last = 0;
      d.s.raf = requestAnimationFrame(function (t) { step(d.el, d.s, t); });
    }

    document.addEventListener('pointerup', end);
    document.addEventListener('pointercancel', end);

    // Tarikan tidak boleh ikut membalik/membuka kartu.
    document.addEventListener('click', function (e) {
      const el = e.target.closest && e.target.closest('.hg');
      if (el && el._swingMoved) {
        el._swingMoved = false;
        e.preventDefault();
        e.stopPropagation();
      }
    }, true);
  })();
</script>
