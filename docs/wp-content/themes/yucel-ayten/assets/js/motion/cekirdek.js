/* Çekirdek: yardımcılar, tek rAF kaydırma döngüsü, görünürlük gözcüsü, "Hareketi azalt" anahtarı. */
(function (w, d) {
  'use strict';
  var html = d.documentElement;
  var Y = (w.YAT = w.YAT || {});

  Y.azalt = function () { return html.getAttribute('data-motion') === 'reduced'; };
  Y.$ = function (s, k) { return (k || d).querySelector(s); };
  Y.$$ = function (s, k) { return Array.prototype.slice.call((k || d).querySelectorAll(s)); };
  Y.kis = function (v, a, b) { return Math.min(b, Math.max(a, v)); };

  /* Kaydırma sahneleri: fn(scrollY, viewportHeight) */
  var sahneler = [], bekliyor = false;
  function calis() { bekliyor = false; var y = w.scrollY, vh = w.innerHeight; for (var i = 0; i < sahneler.length; i++) sahneler[i](y, vh); }
  Y.calistir = function () { if (!bekliyor) { bekliyor = true; w.requestAnimationFrame(calis); } };
  Y.kaydirma = function (fn) { sahneler.push(fn); Y.calistir(); };
  w.addEventListener('scroll', Y.calistir, { passive: true });

  var boyutlar = [], zaman;
  Y.boyut = function (fn) { boyutlar.push(fn); };
  w.addEventListener('resize', function () {
    clearTimeout(zaman);
    zaman = setTimeout(function () { boyutlar.forEach(function (f) { f(); }); Y.calistir(); }, 200);
  });

  /* Öğenin yapışkan sahnedeki ilerlemesi (0–1). */
  Y.ilerleme = function (el, vh) { var r = el.getBoundingClientRect(); return Y.kis(-r.top / ((r.height - vh) || 1), 0, 1); };

  /* Bir kez görünürlük (ekranın %85'i). */
  var gozcu = ('IntersectionObserver' in w) ? new IntersectionObserver(function (k) {
    k.forEach(function (e) {
      if (!e.isIntersecting) return;
      var el = e.target;
      el.classList.add('gorundu');
      if (el.classList.contains('el')) el.classList.add('cizildi');
      gozcu.unobserve(el);
      if (el.__gorundu) el.__gorundu();
    });
  }, { rootMargin: '0px 0px -4% 0px' }) : null;
  Y.gozle = function (el, fn) {
    if (fn) el.__gorundu = fn;
    if (gozcu) gozcu.observe(el);
    else { el.classList.add('gorundu', 'cizildi'); if (fn) fn(); }
  };

  /* Hareketi azalt anahtarı (footer) */
  var dinleyiciler = [];
  Y.hareketDegisince = function (fn) { dinleyiciler.push(fn); };
  function anahtarlar() {
    Y.$$('[data-hareket-anahtar]').forEach(function (a) {
      a.setAttribute('aria-checked', Y.azalt());
      if (a.__kuruldu) return; a.__kuruldu = true;
      a.addEventListener('click', function () {
        var yeni = !Y.azalt();
        if (yeni) html.setAttribute('data-motion', 'reduced'); else html.removeAttribute('data-motion');
        try { w.localStorage.setItem('ya-hareket', yeni ? 'azalt' : 'normal'); } catch (e) {}
        anahtarlar(); dinleyiciler.forEach(function (f) { f(yeni); }); Y.calistir();
      });
    });
  }
  if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', anahtarlar); else anahtarlar();

  /* A1: azaltılmış harekette sayfa geçişini atla */
  w.addEventListener('pageswap', function (e) { if (e.viewTransition && Y.azalt()) e.viewTransition.skipTransition(); });
  w.addEventListener('pagereveal', function (e) { if (e.viewTransition && Y.azalt()) e.viewTransition.skipTransition(); });
})(window, document);
