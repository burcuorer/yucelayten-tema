/* Ana sayfa sinematik açılış: çoklu video sahneleri arası kesintisiz çapraz geçiş (dissolve loop) ve görsel yedek. */
(function (w) {
  'use strict';
  var Y = w.YAT, acilis = Y.$('[data-acilis]');
  if (!acilis) return;

  acilis.classList.add('yuklendi');

  var katmanlar = Y.$$('[data-sahne-katman]', acilis);
  var seciciler = Y.$$('[data-sahne-sec]', acilis);
  var dugme = Y.$('[data-video-dugme]', acilis);
  if (!katmanlar.length) return;

  var videolar = katmanlar.map(function (k) { return Y.$('video[data-sahne-video]', k); });
  var baglanti = navigator.connection || {};
  var videoIzinli = !baglanti.saveData && videolar.some(Boolean);
  var aktif = 0;
  var duraklatildi = Y.azalt();
  var gecisYapiliyor = false;
  var gorselZamanlayici = null;

  function guncelleSeciciler(idx) {
    seciciler.forEach(function (b, i) {
      b.classList.toggle('aktif', i === idx);
      b.setAttribute('aria-pressed', i === idx ? 'true' : 'false');
    });
  }

  function oynatVideo(v) {
    if (!v) return;
    if (!v.getAttribute('src')) {
      v.src = v.getAttribute('data-sahne-video');
    }
    var p = v.play();
    if (p && p.catch) p.catch(function () {});
  }

  function sahneyeGec(hedef) {
    if (hedef === aktif || hedef < 0 || hedef >= katmanlar.length) return;
    var onceki = aktif;
    aktif = hedef;
    gecisYapiliyor = true;

    katmanlar.forEach(function (k, i) { k.classList.toggle('aktif', i === aktif); });
    guncelleSeciciler(aktif);

    if (videoIzinli && !duraklatildi) {
      var yeniV = videolar[aktif];
      if (yeniV) {
        try { yeniV.currentTime = 0; } catch (e) {}
        oynatVideo(yeniV);
      }
      var eskiV = videolar[onceki];
      setTimeout(function () {
        if (eskiV && onceki !== aktif) {
          eskiV.pause();
          try { eskiV.currentTime = 0; } catch (e) {}
        }
        gecisYapiliyor = false;
      }, 1300);
    } else {
      gecisYapiliyor = false;
    }
  }

  function sonrakiSahne() {
    if (katmanlar.length < 2) return;
    sahneyeGec((aktif + 1) % katmanlar.length);
  }

  function gorselDongusuBaslat() {
    clearInterval(gorselZamanlayici);
    if (duraklatildi || katmanlar.length < 2) return;
    gorselZamanlayici = setInterval(sonrakiSahne, 6500);
  }

  function duraklatAyarla(evet) {
    duraklatildi = evet;
    if (dugme) {
      dugme.setAttribute('aria-pressed', evet ? 'true' : 'false');
      var yazi = Y.$('span', dugme);
      if (yazi) yazi.textContent = evet ? 'Oynat' : 'Duraklat';
    }
    if (videoIzinli) {
      videolar.forEach(function (v, i) {
        if (!v) return;
        if (evet) v.pause();
        else if (i === aktif) oynatVideo(v);
      });
    } else {
      if (evet) clearInterval(gorselZamanlayici);
      else gorselDongusuBaslat();
    }
  }

  seciciler.forEach(function (b) {
    b.addEventListener('click', function () {
      var idx = parseInt(b.getAttribute('data-sahne-sec'), 10);
      if (!isNaN(idx)) {
        sahneyeGec(idx);
        if (!videoIzinli) gorselDongusuBaslat();
      }
    });
  });

  if (videoIzinli) {
    videolar.forEach(function (v, i) {
      if (!v) return;
      v.src = v.getAttribute('data-sahne-video');
      v.addEventListener('playing', function () { v.classList.add('oynuyor'); });
      v.addEventListener('timeupdate', function () {
        if (duraklatildi || gecisYapiliyor || i !== aktif || katmanlar.length < 2) return;
        if (v.duration && v.duration - v.currentTime <= 1.15) {
          sonrakiSahne();
        }
      });
      v.addEventListener('ended', function () {
        if (duraklatildi || i !== aktif) return;
        if (katmanlar.length > 1) sonrakiSahne();
        else { v.currentTime = 0; oynatVideo(v); }
      });
    });

    if (dugme) {
      dugme.hidden = false;
      dugme.addEventListener('click', function () { duraklatAyarla(!duraklatildi); });
    }
    duraklatAyarla(duraklatildi);
  } else {
    gorselDongusuBaslat();
  }

  Y.hareketDegisince(function (az) { duraklatAyarla(az); });
})(window);
