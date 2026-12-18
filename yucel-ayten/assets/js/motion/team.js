/* Ekip: Yücel Bey portresi kaydırdıkça kart boyutundan geniş banda büyür. Kart renklenmesi reveal.js'de. */
(function (w) {
  'use strict';
  var Y = w.YAT;
  Y.$$('[data-portre-sahne]').forEach(function (s) {
    var pb = Y.$('[data-portre]', s);
    Y.kaydirma(function (y, vh) {
      var pp = Y.azalt() ? 1 : Y.ilerleme(s, vh), W = w.innerWidth, kw = Math.min(340, W * 0.7), kh = kw * 1.25;
      var e = Math.min(1, pp * 1.25);
      pb.style.setProperty('--it', (((vh - kh) / 2) * (1 - e)).toFixed(1) + 'px');
      pb.style.setProperty('--iy', (((W - kw) / 2) * (1 - e)).toFixed(1) + 'px');
      s.style.setProperty('--pp', Y.kis((pp - 0.55) / 0.35, 0, 1).toFixed(3));
    });
  });
})(window);
