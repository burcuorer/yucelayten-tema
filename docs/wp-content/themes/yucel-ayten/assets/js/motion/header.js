/* A2 Başlık (80px sonra kâğıt zemin; aşağı kaydırınca gizlen, yukarıda geri gel) · A8 Yukarı dön ayracı */
(function (w) {
  'use strict';
  var Y = w.YAT, ust = Y.$('[data-ust]'), yukari = Y.$('[data-yukari]'), son = w.scrollY;
  Y.kaydirma(function (y, vh) {
    if (ust) {
      ust.classList.toggle('kagit', y > 80);
      if (!d().classList.contains('menu-acik')) ust.classList.toggle('sakli', y > son && y > 240);
    }
    if (yukari) yukari.classList.toggle('goster', y > vh);
    son = y;
  });
  function d() { return document.documentElement; }
  if (yukari) yukari.addEventListener('click', function (e) {
    e.preventDefault();
    w.scrollTo({ top: 0, behavior: Y.azalt() ? 'auto' : 'smooth' });
    var logo = Y.$('.site-logo'); if (logo) logo.focus({ preventScroll: true });
  });
})(window);
