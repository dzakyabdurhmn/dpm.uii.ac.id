<script>
  // Tarik-lepas kartu: ayunan pendulum dengan gravitasi dan redaman.
  (function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function attach(el) {
      let angle = 0, vel = 0, raf = 0, dragging = false, moved = false;
      let startX = 0, lastX = 0, lastT = 0, height = 240;

      function paint(a) {
        angle = a;
        el.style.animation = 'none';
        el.style.transform = 'rotate(' + a.toFixed(2) + 'deg)';
      }

      function step(now) {
        const dt = Math.min(48, now - (step.last || now)) || 16;
        step.last = now;
        vel -= 0.00048 * angle * dt;      // gravitasi: gaya pulih ke posisi tegak
        vel *= Math.pow(0.985, dt / 16);   // redaman udara
        angle += vel * dt / 16;

        if (Math.abs(angle) < 0.06 && Math.abs(vel) < 0.0009) {
          el.style.transform = '';
          el.style.animation = '';
          step.last = 0;
          raf = 0;
          return;
        }
        paint(angle);
        raf = requestAnimationFrame(step);
      }

      el.addEventListener('pointerdown', (e) => {
        if (e.button !== 0 || e.target.closest('a')) return;
        dragging = true;
        moved = false;
        el.classList.add('dragging');
        if (raf) { cancelAnimationFrame(raf); raf = 0; }
        startX = lastX = e.clientX;
        lastT = performance.now();
        vel = 0;
        height = Math.max(180, el.getBoundingClientRect().height);
        el.setPointerCapture(e.pointerId);
      });

      el.addEventListener('pointermove', (e) => {
        if (!dragging) return;
        const dx = e.clientX - startX;
        if (Math.abs(dx) > 4) moved = true;
        const a = Math.atan2(dx, height) * 180 / Math.PI;
        paint(Math.max(-34, Math.min(34, a)));

        const now = performance.now();
        if (now > lastT) {
          vel = ((e.clientX - lastX) / (now - lastT)) * 0.55;
        }
        lastX = e.clientX;
        lastT = now;
      });

      function release() {
        if (!dragging) return;
        dragging = false;
        el.classList.remove('dragging');
        if (reduceMotion) {
          el.style.transform = '';
          el.style.animation = '';
          return;
        }
        step.last = 0;
        raf = requestAnimationFrame(step);
      }

      el.addEventListener('pointerup', release);
      el.addEventListener('pointercancel', release);
      el.addEventListener('click', (e) => {
        if (!moved) return;
        e.preventDefault();
        e.stopPropagation();
        moved = false;
      }, true);
    }

    window.attachSwings = function () {
      document.querySelectorAll('.hg').forEach(attach);
    };
    window.attachSwings();
  })();
</script>
