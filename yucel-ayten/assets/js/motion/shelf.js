/* Raf: cilde gelince/odaklanınca fihrist kartı güncellenir; yaldız yazı etikete sığdırılır. */
(function (w) {
  'use strict';
  var Y = w.YAT;
  Y.$$('[data-raf]').forEach(function (raf) {
    var fis = Y.$('[data-fis-ic]', raf), kase = Y.$('[data-kase-no]', raf), zaman;
    Y.$$('.kitap', raf).forEach(function (k) {
      function goster() {
        Y.$$('.kitap.secili', raf).forEach(function (x) { x.classList.remove('secili'); });
        k.classList.add('secili');
        if (!fis) return;
        fis.classList.add('degisiyor');
        clearTimeout(zaman);
        zaman = setTimeout(function () {
          fis.innerHTML = '';
          var p = document.createElement('p'); p.className = 'daktilo'; p.textContent = 'Fihrist · ' + k.getAttribute('data-roma') + '. cilt';
          var h = document.createElement('h3'); h.textContent = k.getAttribute('data-ad');
          var m = document.createElement('p'); m.textContent = k.getAttribute('data-kisa');
          var a = document.createElement('a'); a.className = 'git'; a.href = k.href; a.tabIndex = -1; a.textContent = 'Alan sayfasına git →';
          fis.appendChild(p); fis.appendChild(h); fis.appendChild(m); fis.appendChild(a);
          if (kase) kase.textContent = 'No ' + k.getAttribute('data-no');
          fis.classList.remove('degisiyor');
        }, Y.azalt() ? 0 : 200);
      }
      k.addEventListener('mouseenter', goster);
      k.addEventListener('focus', goster);
    });
  });

  function sigdir() {
    Y.$$('.kitap .etiket').forEach(function (et) {
      var y = Y.$('.yaldiz', et); if (!y) return;
      y.style.setProperty('--sig', 1);
      for (var s = 1, i = 0; i < 12 && y.scrollWidth > et.clientWidth - 6; i++) { s -= 0.06; y.style.setProperty('--sig', s.toFixed(2)); }
    });
  }
  sigdir();
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(sigdir);
})(window);
