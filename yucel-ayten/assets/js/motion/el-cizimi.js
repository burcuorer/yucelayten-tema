/* El çizimi yol üretici: tohumlu (her yüklemede aynı), elle çekilmiş gibi titrek çizgiler. */
(function (w, d) {
  'use strict';
  var Y = w.YAT;
  var NS = 'http://www.w3.org/2000/svg';

  function rng(t) { return function () { t |= 0; t = t + 0x6D2B79F5 | 0; var r = Math.imul(t ^ t >>> 15, 1 | t); r = r + Math.imul(r ^ r >>> 7, 61 | r) ^ r; return ((r ^ r >>> 14) >>> 0) / 4294967296; }; }
  function f(n) { return n.toFixed(1); }
  /* Catmull-Rom → Bezier */
  function egri(p) {
    var s = 'M' + f(p[0][0]) + ' ' + f(p[0][1]);
    for (var i = 0; i < p.length - 1; i++) {
      var a = p[i - 1] || p[i], b = p[i], c = p[i + 1], e = p[i + 2] || c;
      s += ' C' + f(b[0] + (c[0] - a[0]) / 6) + ' ' + f(b[1] + (c[1] - a[1]) / 6) + ',' + f(c[0] - (e[0] - b[0]) / 6) + ' ' + f(c[1] - (e[1] - b[1]) / 6) + ',' + f(c[0]) + ' ' + f(c[1]);
    }
    return s;
  }
  function cizgi(x1, y1, x2, y2, tohum, sap, adim, yay) {
    var r = rng(tohum), L = Math.hypot(x2 - x1, y2 - y1) || 1, nx = -(y2 - y1) / L, ny = (x2 - x1) / L, p = [];
    yay = (yay == null ? (r() - 0.5) * sap * 2 : yay);
    for (var i = 0; i <= adim; i++) {
      var t = i / adim, u = (i === 0 || i === adim) ? 0.25 : 1, o = (r() - 0.5) * 2 * sap * u + Math.sin(Math.PI * t) * yay;
      p.push([x1 + (x2 - x1) * t + nx * o, y1 + (y2 - y1) * t + ny * o]);
    }
    return egri(p);
  }
  function daire(cx, cy, rx, ry, tohum, tasma) {
    var r = rng(tohum), a0 = r() * Math.PI * 2, tur = Math.PI * 2 + (tasma || 0.42), n = 18, p = [];
    for (var i = 0; i <= n; i++) { var t = i / n, a = a0 + tur * t, s = 1 + (r() - 0.5) * 0.05 + t * 0.05; p.push([cx + Math.cos(a) * rx * s, cy + Math.sin(a) * ry * s]); }
    return egri(p);
  }
  function dalga(w, h, tohum) {
    var r = rng(tohum), p = [], n = 7;
    for (var i = 0; i <= n; i++) { var t = i / n; p.push([w * t, h * 0.62 - t * h * 0.22 + (r() - 0.5) * h * 0.28]); }
    p.push([w * 0.97, h * 0.2]); p.push([w * 0.82, h * 0.55]);
    return egri(p);
  }
  function yol(svg, dd) { var p = d.createElementNS(NS, 'path'); p.setAttribute('d', dd); p.setAttribute('pathLength', '1'); svg.appendChild(p); return p; }

  function kur(svg) {
    var tur = svg.getAttribute('data-ciz'), t = +svg.getAttribute('data-tohum') || 1, b = svg.getBoundingClientRect(), W = Math.max(1, b.width), H = Math.max(1, b.height);
    while (svg.firstChild) svg.removeChild(svg.firstChild);
    if (tur === 'dalga') { svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H); yol(svg, dalga(W, H, t)); }
    else if (tur === 'daire') { svg.setAttribute('viewBox', '0 0 200 200'); yol(svg, daire(100, 100, 92, 90, t, 0.5)); }
    else if (tur === 'dikey') { svg.setAttribute('viewBox', '0 0 24 ' + H); yol(svg, cizgi(12, 0, 12, H, t, 2.2, Math.max(4, Math.round(H / 70)), 0)); }
    else if (tur === 'cizgi') { yol(svg, cizgi(0, 4, 1000, 4, t, 1.4, 9, 0.6)); }
  }
  function hepsi() { Y.$$('svg[data-ciz]').forEach(kur); }

  Y.ciz = { daire: daire, cizgi: cizgi, dalga: dalga, kur: kur, hepsi: hepsi, yol: yol };
  hepsi();
  Y.boyut(function () { Y.$$('svg[data-ciz]').forEach(function (s) { if (s.getAttribute('data-ciz') !== 'cizgi') kur(s); }); });
})(window, document);
