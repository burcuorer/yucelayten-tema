/* Arabuluculuk süreci: A ve B merkeze yaklaşır, kesikli çizgi kısalır, son adımda halka çizilir. */
(function (w) {
  'use strict';
  var Y = w.YAT;
  Y.$$('[data-surec]').forEach(function (s) {
    var a = Y.$('[data-taraf="a"]', s), b = Y.$('[data-taraf="b"]', s), halka = Y.$('[data-halka]', s), kesik = Y.$('[data-kesik]', s);
    var etiket = Y.$('[data-etiket]', s), tutanak = Y.$('[data-tutanak]', s), adimlar = Y.$$('[data-adimlar] li', s);
    Y.$('path', a).setAttribute('d', Y.ciz.daire(0, 0, 46, 46, 31, 0.35));
    Y.$('path', b).setAttribute('d', Y.ciz.daire(0, 0, 46, 46, 57, 0.35));
    Y.$('path', halka).setAttribute('d', Y.ciz.daire(400, 170, 118, 104, 77, 0.5));
    a.setAttribute('transform', 'translate(342 170)');
    b.setAttribute('transform', 'translate(458 170)');
    kesik.style.opacity = 0;
    halka.style.setProperty('--h', '0');
    tutanak.style.setProperty('--t', '1');
    etiket.style.opacity = 0;
    adimlar.forEach(function (li) { li.classList.add('aktif'); });
  });
})(window);
