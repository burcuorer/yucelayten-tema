/* Dilekçe formu: istemci denetimi, 2px sallanma, kaşe. Gönderim sunucuya (admin-post) gider. */
(function (w) {
  'use strict';
  var Y = w.YAT;
  Y.$$('[data-dilekce]').forEach(function (form) {
    var durum = Y.$('[data-durum]', form), kvkk = Y.$('[data-kvkk]', form);
    function denet(el, kosul, kap) {
      var ok = kosul(el.value.trim(), el);
      kap.classList.toggle('hata', !ok); el.setAttribute('aria-invalid', !ok);
      return ok;
    }
    form.addEventListener('submit', function (e) {
      var hatali = [];
      [['#f-ad', function (v) { return v.length > 2; }],
       ['#f-eposta', function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v); }],
       ['#f-mesaj', function (v) { return v.length > 4; }]].forEach(function (k) {
        var el = Y.$(k[0], form); if (el && !denet(el, k[1], el.closest('.alan'))) hatali.push(el.closest('.alan'));
      });
      var kutu = Y.$('#f-kvkk', form);
      if (kutu && !denet(kutu, function (v, el) { return el.checked; }, kvkk)) hatali.push(kvkk);
      if (!hatali.length) { if (durum) durum.textContent = 'Gönderiliyor…'; return; }
      e.preventDefault();
      hatali.forEach(function (k) { k.classList.remove('salla'); void k.offsetWidth; k.classList.add('salla'); });
      if (durum) durum.textContent = hatali.length + ' alanda düzeltme gerekiyor.';
      var ilk = Y.$('input, textarea', hatali[0]); if (ilk) ilk.focus();
    });
    Y.$$('input, textarea', form).forEach(function (el) {
      el.addEventListener('input', function () { var k = el.closest('.alan') || kvkk; if (k && k.classList.contains('hata')) { k.classList.remove('hata'); el.removeAttribute('aria-invalid'); } });
      el.addEventListener('change', function () { if (el.type === 'checkbox' && el.checked && kvkk) { kvkk.classList.remove('hata'); el.removeAttribute('aria-invalid'); } });
    });
  });
})(window);
