# Yücel Ayten Hukuk Bürosu — Revizyon 2: Tarz, animasyon ve etkileşim (27 Kasım 2026)

Bu dosya sitenin görsel tarzını ve hareket sistemini tanımlar. **Animasyon ve etkileşim zorunludur**; aşağıdaki katalog uygulanacak. Stil ve hareket konusunda önceki dosyalarla çelişki olursa bu dosya geçerlidir. Değişmeyen kurallar (reklam yasağı, eski ortağa ait hiçbir bilginin kullanılmaması, gerçek kişi fotoğrafı) aynen sürer.

---

## 1. Benchmark özeti

Yöntem: Awwwards'ta hukuk kategorisinde hareketle öne çıkan siteler, 2026 "en iyi hukuk sitesi" listeleri ve aşağıdaki dört site tarayıcıda incelendi.

| Site | Öne çıkan | Alıyoruz | Almıyoruz |
|---|---|---|---|
| Ario Law Firm — ario.law (Awwwards Honorable Mention, Mayıs 2026; GSAP, geçişler) | Dev logotip, kaydırdıkça büyüyen ortak portreleri, "10 years" ibaresi | Footer'da dev logotip; Ekip sayfasında Yücel Bey portresinin kaydırınca büyümesi | Siyah zemin, sert ve iddialı dil |
| Bick Law LLP — bicklawllp.com (Webby adayı) | Tam ekran duotone video + duraklatma düğmesi, tek renkten renkliye geçen görseller, 10. yıl rozeti, kaydırınca renk değiştiren başlık | Sepia→renk portre geçişi, "1990" mührü, video duraklatma düğmesi, şeffaf→kâğıt başlık | Sıralama ve ödül rozetleri |
| Rosenbaum IP — rosenbaumip.com | İtalik serif vurgu + el çizimi alt çizgi, değişen kelimeler, kartları bağlayan ve kaydırmayla çizilen eğri çizgi | Mürekkep alt çizgisi; kaydırmayla çizilen çizgi (zaman çizelgesi, arabuluculuk süreci) | Müvekkil logoları, neon degrade |
| Pitta & Baione — pittabaione.com | Gazete estetiği, editoryal serif, ofset baskı gölgeli buton, fihrist gibi alan listesi | Editoryal ızgara, fihrist listesi, baskı gölgeli buton | Dava tutarları sütunu (reklam yasağına aykırı) |

Diğer referanslar (Awwwards): Nothnagel Attorneys (animasyon, geçişler, jest/etkileşim), Maxima Legal (ana animasyon), The Law Practice, Affectio Societatis (Site of the Day), Kohen Avocats (tek bir metafor üzerine kurulu editoryal site).

**Ortak payda:** maskeyle açılan büyük başlıklar, sakin palet, sayfa geçişleri, sitenin tamamını taşıyan **tek bir güçlü metafor**.
**Türkiye'deki durum:** hukuk sitelerinin çoğu şablon; fark yaratacak alan hareket, tipografi ve metafor.
**Bizim farkımız:** lacivert+altın klişesi yerine sıcak ceviz/konyak paleti; metafor = **1990'dan beri işleyen bir hukuk kütüphanesi**.

---

## 2. Tarz: "Mürekkep ve Cilt"

Site, iyi bakılmış bir hukuk kütüphanesi gibi davranır: kitap sırtları, fihrist kartları, mürekkep çizgileri, ayraçlar, kaşe. Her hareket bu dünyadan gelir.

**Hareket ilkeleri**
1. **Kâğıt gibi:** Hareketler ağır ve sakin. Zıplama (bounce/elastic) yok. Nesneler kayar, açılır, mürekkep gibi yayılır.
2. **Anlam taşır:** Her animasyon bir şey anlatır: kitabı raftan çekmek alanı açar, çizginin uzaması zamanı, kaşe onayı anlatır.
3. **İçerik önce:** Metin hiçbir zaman animasyonu beklemez. JavaScript yoksa her şey görünür.
4. **Ekranda tek imza:** Her ekranda tek bir büyük hareket olur; gerisi mikro etkileşimdir.
5. **Tercihe saygı:** `prefers-reduced-motion` ve sitedeki "Hareketi azalt" anahtarı her hareketi sadeleştirir.

---

## 3. Tasarım token'ları

```css
:root {
  /* Renkler — kontrast değerleri paper (#f4ede1) zemine göre */
  --paper: #f4ede1;        /* sayfa zemini, krem kâğıt */
  --paper-deep: #eae0cf;   /* kart, fiş, bölüm zemini */
  --paper-edge: #d9cbb3;   /* kıl çizgiler; yalnız dekoratif, metin/form sınırı değil */
  --ink: #1d2433;          /* metin ve başlıklar — 13.3:1 */
  --ink-muted: #645d50;    /* ikincil metin, form alt çizgisi — 5.6:1 (paper-deep üstünde 5.0:1) */
  --cognac: #8a4b2a;       /* tek vurgu: bağlantı, birincil buton, odak — 5.8:1; üstünde paper metin 5.8:1 */
  --cognac-deep: #6e3a1f;  /* cognac basılı hâli */
  --walnut: #3b2a20;       /* koyu yüzey: menü, footer, raf tahtası — üstünde paper 11.7:1 */
  --brass: #b08d57;        /* süs: mühür halkası, cilt bantları; paper üstünde metin OLMAZ (2.7:1); walnut üstünde yalnız 24px+ */
  --brass-light: #c9a76e;  /* walnut üstünde küçük metin (6.0:1), ör. menüdeki § numaraları */
  --stamp: #43407a;        /* kaşe mürekkebi: yalnız form "ALINDI" kaşesi — 8.2:1 */
  --error: #8e2b22;        /* form hataları, daima metin + simgeyle — 7.2:1 */
  --spine-1: #5a3825; --spine-2: #7a4a2e; --spine-3: #2e3a4f; --spine-4: #4b4a3a; --spine-5: #6b2e2a;
                           /* raf sırtları; üstlerinde paper metin ≥ 6.6:1 */

  /* Yazı tipleri — hepsi temaya gömülü woff2 (Google CDN yok, KVKK) */
  --font-display: "Cormorant Garamond", "EB Garamond", Georgia, serif;
  --font-text: "Source Serif 4", Georgia, serif;
  --font-mono: "IBM Plex Mono", ui-monospace, Menlo, monospace;

  /* Tip ölçeği */
  --fs-display-xl: clamp(56px, 8vw, 112px);  /* lh .95, 500 — açılış, footer logotipi */
  --fs-display:    clamp(44px, 6vw, 72px);   /* lh 1.0, 500 — sayfa başlığı */
  --fs-h2:         clamp(32px, 4vw, 48px);   /* lh 1.08, 500 */
  --fs-h3:         28px;                     /* lh 1.2, 600 */
  --fs-quote:      32px;                     /* lh 1.3, italik — vurgu ve alıntı */
  --fs-lead:       22px;                     /* lh 1.55 */
  --fs-body:       18px;                     /* lh 1.65, satır en çok 68 karakter */
  --fs-small:      15px;
  --fs-label:      13px;                     /* mono, 500, harf aralığı .12em, BÜYÜK HARF (lang="tr") */
  --fs-folio:      12px;                     /* mono, .08em — § numaraları, tarih, sicil */

  /* Boşluk (8px ritim) ve köşeler */
  --space-1: 4px; --space-2: 8px; --space-3: 12px; --space-4: 16px; --space-6: 24px;
  --space-8: 32px; --space-12: 48px; --space-16: 64px; --space-24: 96px; --space-32: 128px;
  --radius-0: 0; --radius-sm: 2px; --radius-round: 50%;   /* kâğıt köşesi keskin; varsayılan 0 */

  /* Gölgeler */
  --shadow-print: 4px 4px 0 #1d2433;   /* birincil buton, basınca 2px */
  --shadow-paper: 0 1px 0 rgba(29,36,51,.06), 0 12px 24px -12px rgba(59,42,32,.35);
  --shadow-spine: inset -8px 0 12px -8px rgba(0,0,0,.45), inset 6px 0 8px -6px rgba(255,255,255,.12);

  /* Hareket */
  --dur-micro: 180ms;       /* hover, basma, odak */
  --dur-short: 320ms;       /* buton dolumu, bağlantı çizgisi, kart kalkışı */
  --dur-reveal: 800ms;      /* kaydırınca belirme, başlık satırları */
  --dur-page: 520ms;        /* sayfa geçişi, menü kapağı, akordeon */
  --dur-signature: 1400ms;  /* ekran başına tek imza anı */
  --dur-stagger: 80ms;      /* ardışık öğeler arası */
  --ease-paper: cubic-bezier(0.22, 1, 0.36, 1);  /* girişler: hızlı başlar, yavaşça oturur */
  --ease-fold:  cubic-bezier(0.65, 0, 0.35, 1);  /* açılıp kapanan yüzeyler */
  --ease-ink:   cubic-bezier(0.5, 0, 0.1, 1);    /* çizilen çizgiler */
}
```

- Renkleri ve yazı ölçeğini `theme.json`'a (palette, fontFamilies, fontSizes, spacingSizes) işle. Hareket ve gölge token'larını `settings.custom` altına koy.
- Yazı tiplerinde Türkçe karakterleri (ğ ş ı İ ç ö ü) kontrol et. `font-display: swap` kullan, display fontunu preload et.
- Izgara: 12 sütun, en geniş 1320px, 24px aralık. Bölümler § numaralı "folio" etiketleriyle başlar (`§ 03 — Çalışma Alanları`).
- Fotoğraf: kişi fotoğrafları gerçek olacak. Varsayılan hâlde hafif sepia, etkileşimde renkli.

---

## 4. Animasyon ve etkileşim kataloğu (zorunlu)

### A. Her sayfada
| # | Öğe | Davranış | Süre / eğri |
|---|---|---|---|
| A1 | Sayfa geçişi | Cross-document View Transitions: `@view-transition { navigation: auto; }`. Eski sayfa solar ve 12px yukarı kayar, yeni sayfa belirir. Adlandırılmış geçişler: raf sırtı → alan sayfası başlık bandı, ekip portresi → kişi sayfası. Chrome/Edge ve Safari 18.2+ destekler; desteklemeyen tarayıcıda normal geçiş olur, ek kod gerekmez. | 520ms, ease-fold |
| A2 | Başlık (header) | Açılışta hero üstünde şeffaf; 80px kaydırınca kâğıt zemin ve kıl çizgi gelir. Aşağı kaydırınca gizlenir, yukarı kaydırınca geri gelir. | 320ms, ease-paper |
| A3 | Menü "kitap kapağı" | Walnut panel soldan açılır (`clip-path: inset(0 100% 0 0)` → `inset(0)`). Öğeler § numaralarıyla 60ms arayla yükselir. Hamburger X'e döner. Esc ile kapanır; odak içeride kalır; `aria-expanded` güncellenir. | 520ms, ease-fold |
| A4 | Mürekkep bağlantı | Alt çizgi soldan sağa çizilir, renk cognac olur. Metin içi bağlantılarda ince bir alt çizgi (ink-muted) her zaman görünür. | 320ms, ease-ink |
| A5 | Mühür buton | 4px ofset baskı gölgesi. Hover'da cognac dolgu alttan yükselir, metin paper olur, ok 4px kayar. Basınca 2px içeri iner ve gölge 2px'e düşer. | 180 / 320ms |
| A6 | Kaydırınca belirme | `data-anim="reveal"`: opaklık 0→1, y 24px→0. `--i` ile sıralı gecikme. Ekranın %85'inde bir kez tetiklenir. | 800ms, ease-paper, 80ms arayla |
| A7 | Footer | Dev "Yücel Ayten" logotipi satır maskesiyle açılır; altında baro ve sicil bilgileri, KVKK bağlantıları ve "Hareketi azalt" anahtarı. | 900ms |
| A8 | Yukarı dön ayracı | Sağ altta cognac kitap ayracı; bir ekran kaydırınca aşağı sarkar, tıklayınca sayfa başına döner. | 320ms |

### B. Sayfa imzaları
**Ana Sayfa**
- **Açılış başlığı:** "İstanbul'da / avukatlık, / *1990'dan bu yana.*" SplitText ile satırlar maskeden yükselir (y 105%→0, 900ms, 120ms arayla). Ardından italik "1990'dan bu yana" altına mürekkep çizgisi çizilir (DrawSVG, 900ms ease-ink, 700ms gecikme), giriş paragrafı solarak gelir. Arabuluculuk 2025'te başladığı için "1990'dan bu yana" yalnız avukatlığa bağlanır.
- **Açılış görseli/videosu:** 1.08→1.0 yavaş yerleşme (2.4s), kaydırınca hafif paralaks (yPercent 0→10). Video sessiz, `playsinline`, `loop`, `preload="none"` ve posterli olur; duraklat düğmesi görünür. Mobilde ve veri tasarrufu açıkken video yerine görsel gösterilir.
- **1990 mührü:** Dairesel metin "YÜCEL AYTEN HUKUK BÜROSU · İSTANBUL · 1990'DAN BU YANA ·", ortada "1990". Dönüş kaydırmaya bağlıdır (scrub, 0→120°); kendi kendine sürekli dönmez (WCAG 2.2.2).
- **Raf (çalışma alanları):** Her alan bir kitap sırtı: farklı yükseklik ve genişlikler, spine renkleri, brass cilt bantları, dikey başlık. Hover ve odakta sırt raftan çekilir (translateY -18px, rotate -1.5°, gölge); yandaki fiş kartında alanın tek cümlelik açıklaması görünür. Tıklayınca A1 geçişiyle alan sayfasına gider. Mobilde yatay kaydırmalı (scroll-snap) raf olur. Tab ile gezilebilir.

**Hakkımızda**
- **Zaman çizelgesi:** Dikey çizgi kaydırmayla çizilir (scaleY scrub). Noktalar 0→1 büyür, yıllar mono yazıyla daktilo gibi yazılır (60ms/karakter), fiş kartlar sağdan 24px kayarak gelir. Kilometre taşları: 1990 büro, 2018 ekibe katılım, 2025 arabuluculuk (metinler Yücel Bey'in onayına tabi).
- **Ofis galerisi:** Hafif paralaks (±6%).

**Ekip**
- **Yücel Bey portresi:** Kaydırdıkça kart boyutundan geniş banda büyür (pin + clip-path/scale).
- **Kartlar:** Sepia→renk (600ms), kart 4px yükselir, "Profili oku →" oku kayar. Dokunmatik cihazlarda kart görünür olunca renklenir.
- **Yer tutucu kart:** Kesikli çerçeve, gri siluet, "[Ad Soyad] · [Unvan]".

**Kişi sayfası:** Portre, A1 geçişiyle karttan sayfa başlığına uçar.

**Çalışma Alanları (liste sayfası):** Fihrist listesi, § numaralı büyük serif satırlardan oluşur. Hover'da başlık 10px sağa kayar, numara ve ok cognac olur, alt çizgi soldan çizilir. İmleci yumuşakça izleyen küçük bir fiş kartı (lerp 0.15) alanın görselini ve tek cümlesini gösterir. Dokunmatikte izleyen kart yoktur.

**Alan sayfası:** Başlık bandı, raftaki sırtın renginde olur ve A1 geçişiyle sırttan bu banda dönüşür. Altında ilgili makaleler yer alır.

**Arabuluculuk**
- **Süreç bölümü:** Pinlenir, dört adım kaydırmayla ilerler. Uçlardaki iki taraf dairesi (A, B, eşit stil) merkeze yaklaşır, aradaki kesikli çizgi kısalır, son adımda brass halka çizilir ve "Son tutanak" yazısı belirir. Adımlar:
  - 01 Başvuru
  - 02 Davet ve ilk toplantı
  - 03 Görüşmeler
  - 04 Son tutanak (anlaşma veya anlaşamama)
- **SSS akordeonu:** `grid-template-rows: 0fr → 1fr` ile açılır (520ms ease-fold); artı işareti eksiye döner.

**Makaleler**
- **Fiş kartları:** paper-deep zemin, üstte cognac kıl çizgi. Hover'da kart 4px yükselir, -0.4° döner, gölge gelir; sağ üstten cognac ayraç 0→40px sarkar.
- **Kategori filtresi:** GSAP Flip ile kartlar yeniden dizilir.
- **Yazı sayfası:** Üstte 3px cognac okuma ilerleme çubuğu. `animation-timeline: scroll(root)` ile yapılır, `@supports` ile korunur; desteklemeyen tarayıcıda JS yedeği çalışır.

**İletişim**
- **Dilekçe formu:** Alanlar alt çizgilidir. Odakta cognac çizgi soldan çizilir, etiket yukarı küçülür. KVKK kutusunda tik çizilir.
- **Hata durumu:** error rengi, açıklayıcı mesaj ve 2px sallanma (azaltılmış harekette sallanma yok).
- **Başarı durumu:** mor "ALINDI · [tarih]" kaşesi basılır (scale 1.7→1, rotate -16°→-8°, 420ms ease-fold) ve ekran okuyucuya yazılı mesaj okunur.
- **Harita:** Büro konumunda mürekkep damlası şeklinde bir pin belirir (600ms ease-paper, zıplama yok).

---

## 5. Teknik uygulama (WordPress blok teması)

- **Önce CSS:** Hover ve odak etkileşimleri saf CSS ile yapılır. JS modülleri `assets/js/motion/` altında: `header.js`, `menu.js`, `reveal.js`, `hero.js`, `seal.js`, `shelf.js`, `timeline.js`, `mediation.js`, `team.js`, `index-peek.js`, `form.js`, `reading.js`, `faq.js`, `filter-flip.js`.
- **GSAP:** npm `gsap`, 3.13 veya üstü. Artık tamamen ücretsiz; SplitText, DrawSVG ve Flip dahil. Temaya gömülür ve sürüm sabitlenir. Yalnız gereken sayfada yüklenir (`is_front_page()`, ilgili sayfa şablonu vb.); `defer` ile.
- **Kaydırma:** Yumuşak kaydırma kütüphanesi (Lenis, ScrollSmoother) kullanılmaz; tarayıcının doğal kaydırması korunur.
- **Editör için sınıflar:** `register_block_style` ile Gutenberg'e animasyon stilleri eklenir: "Belirme" (`ya-reveal`), "Sıralı belirme" (`ya-reveal-stagger`), "Satır maskesi" (`ya-lines`), "Mürekkep çizgisi" (`ya-ink`), "Paralaks" (`ya-parallax`), "Sepia→renk" (`ya-sepia`). Böylece içerik eklenirken animasyon kod yazmadan seçilir.
- **Aşamalı geliştirme:** `<head>`'de satır içi bir betik `html`'e `js` sınıfını ekler. Gizli başlangıç durumları yalnız `.js` altında tanımlanır, böylece JS yoksa içerik görünür kalır.
- **Azaltılmış hareket:** `prefers-reduced-motion: reduce` veya footer'daki "Hareketi azalt" anahtarı (`localStorage`, `html[data-motion="reduced"]`) etkin olduğunda:
  - transform, paralaks, pin ve scrub yok; yalnız 200ms'yi geçmeyen opaklık geçişleri
  - mühür sabit, video duraklatılmış (poster görünür)
- **Scroll-driven CSS:** Chrome, Edge ve Safari 26+ destekliyor; Firefox desteği çok yeni. Yalnız ilerleme çubuğu gibi küçük işlerde ve `@supports` ile kullanılır. Pinli ve scrub'lı sahneler GSAP ScrollTrigger ile yapılır.
- **Neler animasyonlanır:** Yalnız `transform`, `opacity`, `clip-path`, `stroke-dashoffset`. `will-change` yalnız animasyon süresince verilir.

**Performans bütçesi**
- Lighthouse mobil puanı ≥ 90.
- LCP < 2.5s: hero başlığı ilk boyamada görünür, animasyon 100ms içinde başlar ve toplam 1.2s'yi geçmez. Açılış ekranı (preloader) yok.
- CLS < 0.1, INP < 200ms.
- Sayfa başına JS ≤ 90 KB (gzip).
- Görseller WebP/AVIF ve `srcset` ile. Video ≤ 3 MB, yalnız masaüstünde.

---

## 6. Erişilebilirlik (WCAG 2.2 AA)
- Metin kontrastları token notlarındaki gibidir; `brass` paper üstünde metin olarak kullanılmaz.
- Odak: 2px cognac çerçeve, 3–4px boşlukla; her etkileşimli öğede görünür.
- Raf, fihrist, süreç adımları ve menü klavyeyle kullanılabilir. Dokunma hedefleri ≥ 44px.
- 5 saniyeden uzun kendi kendine hareket yok, ya da durdurma düğmesi var (2.2.2): mühür kaydırmaya bağlı, videoda duraklat düğmesi var, süreç sahnesi kaydırmayla ilerliyor.
- Yanıp sönme yok (2.3.1). "Hareketi azalt" anahtarı her sayfada var (2.3.3).
- Dekoratif SVG'ler `aria-hidden`. Kaşe onayı ve hatalar `aria-live` ile okunur.

## 7. Yapılmayacaklar
- **Kaydırma ve hareket:** Kaydırmayı ele geçirme (scroll-jacking), zıplayan veya elastik eğriler, içeriği bekleten açılış ekranı, metin üzerinde paralaks veya 3D eğme, ekranda aynı anda birden fazla imza hareketi.
- **Ses ve imleç:** Otomatik oynayan ses; sistem imlecini gizleyen özel imleç.
- **Reklam yasağı:** Sayaçla artan rakamlar veya dava sonuçları, müvekkil yorumu karuseli, sıralama rozetleri.
- **Görsel klişeler:** Terazi ve tokmak ikonları, lacivert+altın klişesi.

## 8. Test listesi
- Chrome, Safari (macOS ve iOS), Firefox
- "Azaltılmış hareket" açık
- Yalnız klavyeyle tam gezinme
- 375px mobil genişlik
- Yavaş 4G'de Lighthouse
- JavaScript kapalıyken tüm içeriğin görünmesi

## 9. İş sırası (Claude Code için)
1. Token'ları `theme.json`'a ve CSS özel özelliklerine işle; fontları göm.
2. Temel etkileşimleri kur (A1–A8).
3. **Önce `/hareket-demo` sayfası yap** (noindex): bölüm 4'teki tüm etkileşimleri tek sayfada göster ve onaya sun. Onaydan sonra sayfalara dağıt.
4. Ana sayfa imzaları: açılış başlığı, mühür, raf.
5. Diğer sayfaların imzaları.
6. Erişilebilirlik ve performans testlerini çalıştır, sonuçları raporla.
