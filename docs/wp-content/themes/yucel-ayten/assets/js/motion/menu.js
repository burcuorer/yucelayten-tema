/* A3 Menü "kitap kapağı": soldan açılır, Esc ile kapanır, odak içeride kalır. */
(function (w, d) {
  'use strict';
  var Y = w.YAT, html = d.documentElement;
  var dugme = Y.$('[data-menu-dugme]'), kapak = Y.$('[data-kapak]'), perde = Y.$('[data-perde]');
  if (!dugme || !kapak) return;
  var yazi = Y.$('.menu-yazi', dugme);
  function acik() { return dugme.getAttribute('aria-expanded') === 'true'; }
  function ayarla(ac) {
    html.classList.toggle('menu-acik', ac);
    dugme.setAttribute('aria-expanded', ac);
    if (yazi) yazi.textContent = ac ? 'Kapat' : 'Menü';
    if (ac) { var u = Y.$('[data-ust]'); if (u) u.classList.remove('sakli'); setTimeout(function () { var a = Y.$('a', kapak); if (a) a.focus(); }, Y.azalt() ? 0 : 260); }
    else dugme.focus();
  }
  dugme.addEventListener('click', function () { ayarla(!acik()); });
  if (perde) perde.addEventListener('click', function () { ayarla(false); });
  d.addEventListener('keydown', function (e) {
    if (!acik()) return;
    if (e.key === 'Escape') { ayarla(false); return; }
    if (e.key === 'Tab') {
      var o = Y.$$('a', kapak).concat([dugme]), i = o.indexOf(d.activeElement);
      if (e.shiftKey && i <= 0) { e.preventDefault(); o[o.length - 1].focus(); }
      else if (!e.shiftKey && (i === o.length - 1 || i === -1)) { e.preventDefault(); o[0].focus(); }
    }
  });
})(window, document);
