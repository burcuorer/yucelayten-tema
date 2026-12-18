/* Makaleler: kategori filtresi; kartlar FLIP ile yeniden dizilir. JS yoksa kategori sayfalarına gidilir. */
(function (w) {
  'use strict';
  var Y = w.YAT, liste = Y.$('[data-yazilar]');
  if (!liste) return;
  Y.$$('.filtre button').forEach(function (b) {
    b.addEventListener('click', function () {
      var kat = b.getAttribute('data-kat'), kartlar = Y.$$('.yazi', liste), once = new Map();
      kartlar.forEach(function (k) { if (!k.hidden) once.set(k, k.getBoundingClientRect()); });
      Y.$$('.filtre button').forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
      kartlar.forEach(function (k) { k.hidden = !(kat === 'hepsi' || k.getAttribute('data-kat') === kat); k.classList.add('gorundu'); });
      if (Y.azalt() || !Element.prototype.animate) return;
      kartlar.forEach(function (k, i) {
        if (k.hidden) return;
        var s = k.getBoundingClientRect(), o = once.get(k);
        if (o) { var dx = o.left - s.left, dy = o.top - s.top; if (dx || dy) k.animate([{ transform: 'translate(' + dx + 'px,' + dy + 'px)' }, { transform: 'none' }], { duration: 520, easing: 'cubic-bezier(.65,0,.35,1)' }); }
        else k.animate([{ opacity: 0, transform: 'translateY(16px)' }, { opacity: 1, transform: 'none' }], { duration: 520, delay: i * 40, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' });
      });
    });
  });
})(window);
