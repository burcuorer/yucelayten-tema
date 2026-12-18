/* Hakkımızda zaman çizelgesi: çizgi kaydırmayla çizilir, noktalar büyür, yıllar daktilo gibi yazılır. */
(function (w) {
  'use strict';
  var Y = w.YAT;
  Y.$$('[data-zaman]').forEach(function (z) {
    var svg = Y.$('.zaman-cizgi', z);
    Y.kaydirma(function (y, vh) {
      var p = Y.azalt() ? 1 : Y.kis((vh * 0.75 - z.getBoundingClientRect().top) / (z.offsetHeight || 1), 0, 1);
      var yol = svg && Y.$('path', svg);
      if (yol) { yol.style.strokeDasharray = '1'; yol.style.strokeDashoffset = (1 - p).toFixed(4); }
    });
    Y.$$('.durak', z).forEach(function (durak) {
      Y.gozle(durak);
    });
  });
})(window);
