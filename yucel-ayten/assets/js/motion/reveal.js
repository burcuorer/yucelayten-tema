/* A6 Kaydırınca belirme · çizimler · satır maskesi · editör blok stilleri · paralaks · footer logo maskesi */
(function (w, d) {
  'use strict';
  var Y = w.YAT;

  /* Satır maskesi: başlığı gerçek satırlarına böl. */
  function satirla(h) {
    if (h.__satir) return; h.__satir = true;
    var metin = h.textContent.trim(); if (!metin) return;
    var kelimeler = metin.split(/\s+/);
    h.innerHTML = kelimeler.map(function (k) { return '<span class="k">' + k.replace(/</g, '&lt;') + '</span>'; }).join(' ');
    var satirlar = [], ust = null;
    Y.$$('.k', h).forEach(function (s) { var t = s.offsetTop; if (t !== ust) { satirlar.push([]); ust = t; } satirlar[satirlar.length - 1].push(s.textContent); });
    h.innerHTML = satirlar.map(function (s, i) { return '<span class="satir"><span style="--i:' + i + '">' + s.join(' ') + '</span></span>'; }).join('');
    h.setAttribute('aria-label', metin);
  }
  Y.$$('[data-satirlar], .is-style-ya-lines').forEach(function (h) { satirla(h); Y.gozle(h); });

  /* Mürekkep çizgisi stili: <em>/<mark> altına (yoksa tüm başlığa) çizgi */
  Y.$$('.is-style-ya-ink').forEach(function (b, i) {
    var hedef = Y.$('em, mark', b) || b;
    if (hedef === b) b.style.position = 'relative';
    var s = d.createElementNS('http://www.w3.org/2000/svg', 'svg');
    s.setAttribute('class', 'el ciz ya-ink-cizgi'); s.setAttribute('aria-hidden', 'true'); s.setAttribute('preserveAspectRatio', 'none');
    s.setAttribute('data-ciz', 'dalga'); s.setAttribute('data-tohum', String(30 + i)); s.style.setProperty('--g', '300ms');
    hedef.appendChild(s); Y.ciz.kur(s);
  });

  /* Sıralı belirme: çocuklara sıra numarası */
  Y.$$('.is-style-ya-reveal-stagger').forEach(function (g) { Array.prototype.forEach.call(g.children, function (c, i) { c.style.setProperty('--i', i); }); });

  /* Gözle: belirme, çizim, harita, footer logosu */
  Y.$$('[data-anim="reveal"], .is-style-ya-reveal, .is-style-ya-reveal-stagger, [data-harita], [data-maske], .el.ciz').forEach(function (el) {
    if (el.closest('[data-acilis]')) return; /* açılış kendi zamanlamasını kullanır */
    if (el.closest('[data-harita]') && !el.hasAttribute('data-harita')) return;
    if (el.hasAttribute('data-harita')) {
      Y.gozle(el, function () { Y.$$('.el.ciz', el).forEach(function (c) { c.classList.add('cizildi'); }); });
      return;
    }
    Y.gozle(el);
  });

  /* Sepia → renk: dokunmatikte görünürken renklen */
  if (!w.matchMedia('(hover:hover)').matches && 'IntersectionObserver' in w) {
    var io = new IntersectionObserver(function (k) { k.forEach(function (e) { e.target.classList.toggle('renkli', e.isIntersecting); }); }, { rootMargin: '-30% 0px -30% 0px' });
    Y.$$('.is-style-ya-sepia, .uye').forEach(function (u) { io.observe(u); });
  }

  /* Paralaks (±6%) */
  var paralaks = Y.$$('[data-paralaks], .is-style-ya-parallax');
  if (paralaks.length) Y.kaydirma(function (y, vh) {
    var a = Y.azalt();
    paralaks.forEach(function (f) {
      var r = f.getBoundingClientRect(); if (r.bottom < -100 || r.top > vh + 100) return;
      var p = Y.kis((vh - r.top) / (vh + r.height), 0, 1);
      f.style.setProperty('--p', a ? -6 : (-12 + p * 12).toFixed(2));
    });
  });
})(window, document);
