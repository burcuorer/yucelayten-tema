/* Fihrist: imleci yumuşakça izleyen küçük fiş kartı (lerp 0.15). Dokunmatikte yok. */
(function (w) {
  'use strict';
  var Y = w.YAT, goz = Y.$('[data-goz-fisi]');
  if (!goz || !w.matchMedia('(hover:hover) and (pointer:fine)').matches) return;
  var gorsel = Y.$('.goz-gorsel', goz), metin = Y.$('p', goz), hx = 0, hy = 0, gx = 0, gy = 0, calisiyor = false;
  function dongu() {
    var k = Y.azalt() ? 1 : 0.15; gx += (hx - gx) * k; gy += (hy - gy) * k;
    goz.style.transform = 'translate(' + gx.toFixed(1) + 'px,' + gy.toFixed(1) + 'px)';
    if (goz.classList.contains('acik') || Math.abs(hx - gx) > 0.5) w.requestAnimationFrame(dongu); else calisiyor = false;
  }
  Y.$$('.fihrist a').forEach(function (a) {
    a.addEventListener('mouseenter', function () {
      var g = a.getAttribute('data-gorsel');
      gorsel.style.backgroundImage = g ? 'url("' + g + '")' : 'url("' + a.getAttribute('data-deri') + '")';
      metin.textContent = a.getAttribute('data-kisa');
      goz.classList.add('acik');
      if (!calisiyor) { calisiyor = true; w.requestAnimationFrame(dongu); }
    });
    a.addEventListener('mouseleave', function () { goz.classList.remove('acik'); });
    a.addEventListener('mousemove', function (e) { hx = e.clientX + 24; hy = e.clientY - 130; });
  });
})(window);
