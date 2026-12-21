/* Yazı sayfası okuma ilerlemesi: CSS scroll-timeline yoksa JS yedeği. */
(function (w, d) {
  'use strict';
  var Y = w.YAT, cubuk = Y.$('[data-ilerleme]');
  if (!cubuk || (w.CSS && CSS.supports && CSS.supports('animation-timeline: scroll()'))) return;
  Y.kaydirma(function (y, vh) {
    cubuk.style.transform = 'scaleX(' + (y / ((d.documentElement.scrollHeight - vh) || 1)).toFixed(4) + ')';
  });
})(window, document);
