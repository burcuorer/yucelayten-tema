/* 1990 mührü: dönüş yalnız kaydırmaya bağlı (0→120°), kendi kendine dönmez (WCAG 2.2.2). */
(function (w) {
  'use strict';
  var Y = w.YAT, don = Y.$('[data-muhur]');
  if (!don) return;
  Y.kaydirma(function (y, vh) {
    if (y > vh * 1.5) return;
    don.style.transform = Y.azalt() ? '' : 'rotate(' + (Y.kis(y / vh, 0, 1) * 120).toFixed(2) + 'deg)';
  });
})(window);
