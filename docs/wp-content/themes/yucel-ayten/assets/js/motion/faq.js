/* SSS akordeonu: WordPress "Ayrıntılar" bloklarını yumuşak açılıp kapanır hâle getirir (520ms, ease-fold). */
(function (w) {
  'use strict';
  var Y = w.YAT;
  Y.$$('.sss details').forEach(function (det) {
    var ozet = Y.$('summary', det); if (!ozet) return;
    var govde = document.createElement('div'); govde.className = 'sss-govde';
    while (ozet.nextSibling) govde.appendChild(ozet.nextSibling);
    det.appendChild(govde);
    var anim = null;
    ozet.addEventListener('click', function (e) {
      if (Y.azalt() || !govde.animate) return;
      e.preventDefault();
      if (anim) anim.cancel();
      var ac = !det.open;
      if (ac) det.open = true;
      var yuk = govde.scrollHeight;
      anim = govde.animate([{ height: (ac ? 0 : yuk) + 'px', opacity: ac ? 0 : 1 }, { height: (ac ? yuk : 0) + 'px', opacity: ac ? 1 : 0 }],
        { duration: 520, easing: 'cubic-bezier(.65,0,.35,1)' });
      anim.onfinish = function () { if (!ac) det.open = false; anim = null; };
    });
  });
})(window);
