# Yücel Ayten Hukuk Bürosu — Revizyon 3: Logo ve "Gece Kütüphanesi" estetiği (27 Kasım 2026)

Bu revizyon iki şeyi getiriyor: büronun gerçek logosu (temizlenmiş vektör dosyalar) ve müşterinin onayladığı yeni estetik (koyu lacivert, altın varak, ceviz kütüphane). Renk ve logo konusunda Revizyon 2 ile çelişki varsa bu dosya geçerlidir. Revizyon 2'deki hareket kataloğu, kütüphane metaforu ve tüm kurallar aynen geçerli.

---

## 1. Logo dosyaları

Hepsi `assets/images/logo/` ve `assets/images/favicon/` altında.

| Dosya | Ne için |
|---|---|
| `yucel-ayten-logo.svg` | Ana dosya. Rengi `currentColor`; satır içi SVG olarak CSS ile renklenir |
| `yucel-ayten-logo-lacivert.svg` / `-siyah.svg` | Açık (kâğıt) zemin |
| `yucel-ayten-logo-altin.svg` | Koyu (gece) zemin, düz altın |
| `yucel-ayten-logo-altin-varak.svg` | Koyu zemin, varak efektli (açılış ve footer) |
| `yucel-ayten-logo-krem.svg` | Ceviz veya koyu fotoğraf zemini |
| `yucel-ayten-amblem.svg` / `-amblem-altin-varak.svg` | Yalnız "YÜCEL AYTEN" kutusu: site başlığı ve küçük kullanımlar |
| `png/*-2400.png`, `*-600.png` | Saydam PNG (e-posta imzası, belge, sosyal medya) |
| `favicon/` | `favicon.svg`, `favicon.ico`, `favicon-16/32/48.png`, `apple-touch-icon.png` (180), `icon-192.png`, `icon-512.png` |
| `paylasim-gorseli-1200x630.jpg` | Bağlantı paylaşım görseli (`og:image`) |

**Nasıl üretildi?**
- Elimizdeki tek kaynak yaklaşık 283 piksel genişliğinde, bulanık ve özensiz kırpılmış bir görseldi. **Bu bulanıklık ve kırpma tarzın parçası değil; taklit edilmeyecek.**
- Çerçeve ölçülerek tam dikdörtgenler hâlinde yeniden çizildi; "YÜCEL AYTEN" harfleri yüksek çözünürlükte izlendi.
- "HUKUK BÜROSU" ve "1990" satırı Marcellus yazı tipiyle, her harf orijinaldeki konumuna oturtularak yeniden dizildi. Terazi ölçülen yapısına göre vektör olarak yeniden çizildi.
- Müşteriden orijinal vektör dosya (AI / EPS / PDF) istendi; gelince bu dosyalar onunla değiştirilecek.
- **Logoyu yeniden çizme, yazı tipiyle taklit etme ya da yeniden yorumlama. Yalnız bu dosyaları kullan.**

## 2. Logo kullanım kuralları
- **Site başlığı (header):** Yalnız amblem. Yükseklik masaüstünde 52px, mobilde 40px. Tam logo header'da kullanılmaz; o boyutta "HUKUK BÜROSU" satırı okunmaz.
- **Tam logo:** Açılış (hero), footer, Hakkımızda, PDF ve antetli belgeler. Ekranda en az 180px genişlik, baskıda en az 35mm.
- **Boşluk:** Logonun çevresinde en az logo yüksekliğinin %15'i kadar boş alan bırak.
- **Renkler:**
  - Kâğıt zemin: lacivert `#1d2731`
  - Gece zemin: altın `#cdaf73` ya da varak
  - Ceviz zemin: krem `#efe6d6`
  - Harfler kutudan oyuk çizildiği için zemin rengi harflerin içinden görünür.
- **Yapılmayacaklar:**
  - Logoyu germe, eğme, döndürme
  - Gölge, parıltı veya varak dışında degrade
  - Harfleri yeniden yazma, amblemi başka bir çerçeveye koyma
  - Düşük kontrastlı fotoğrafın üstüne yerleştirme
  - Türk bayrağını logonun zemini veya bir parçası yapma (2893 sayılı Türk Bayrağı Kanunu, bayrağın kuruluş amblemlerinde esas veya fon olarak kullanılmasını yasaklıyor)
- **Hareket:**
  - Logonun kendisi animasyonsuz durur; sayfa geçişlerinde amblem yerinde sabit kalır (`view-transition-name: site-logo`).
  - İsteğe bağlı: açılışta varak logo üzerinden bir kez, çok yavaş (6s) ışık yansıması geçebilir (degrade konumu kayar). Azaltılmış harekette olmaz.
- **WordPress'te uygulama:**
  - **Header:** amblemi `parts/header.html` şablon parçasına satır içi SVG olarak koy: `<a href="/" class="site-logo" aria-label="Yücel Ayten Hukuk Bürosu, ana sayfa">…</a>`. WordPress varsayılan olarak SVG yüklemeye izin vermez; tema dosyasından kullanmak en temizi.
  - **Site simgesi:** Ayarlar → Genel → Site simgesi alanına `icon-512.png` yüklenebilir, ya da `favicon.svg`, `favicon.ico` ve `apple-touch-icon.png` `wp_head` ile eklenir.
  - **Paylaşım görseli:** `og:image` olarak `paylasim-gorseli-1200x630.jpg` tanımlanır (Rank Math/Yoast ayarından).

## 3. Yeni estetik: "Gece Kütüphanesi"

Müşteri, koyu lacivert zemin, altın varak logo ve sıcak ışıklı ceviz kütüphane estetiğini onayladı. Site iki yüzeyle çalışır:
- **Gece yüzeyleri:** açılış, menü, raf, imza bölümleri, footer.
- **Kâğıt yüzeyleri:** uzun okuma gerektiren yerler (makaleler, alan sayfaları, form).

```css
:root {
  /* Gece yüzeyleri */
  --night: #12161c;       /* en koyu zemin: açılış, menü, footer */
  --navy: #1d2731;        /* bölüm ve kart zemini */
  --navy-line: #39414a;   /* koyu zeminde kıl çizgi, doku (yalnız süs) */
  --gold: #cdaf73;        /* logo altını, vurgu; --night üstünde 8.6:1, --navy üstünde 7.2:1 */
  --gold-light: #e5d099;  /* koyu zeminde başlık; --night üstünde 12:1 */
  --gold-deep: #a98952;   /* koyu zeminde çizgi, hover, ofset gölge; --night üstünde 5.5:1 */
  --cream: #c9bea3;       /* koyu zeminde gövde metni; --night üstünde 9.8:1 */
  /* Kâğıt yüzeyleri */
  --paper: #f4ede1;  --paper-deep: #eae0cf;
  --ink: #1d2731;         /* metin; --paper üstünde 13:1 */
  --ink-muted: #645d50;   /* ikincil metin; 5.6:1 */
  --bronze: #7d5e28;      /* kâğıt zeminde altın tonlu vurgu ve bağlantı; 5.2:1 */
  /* Ortak */
  --walnut: #342720;      /* ahşap raf, ceviz yüzey */
  --stamp: #43407a;  --error: #8e2b22;
  --spine-1: #5a3825; --spine-2: #7a4a2e; --spine-3: #2e3a4f; --spine-4: #4b4a3a; --spine-5: #6b2e2a;
}
```

**Kural:** `--gold` kâğıt zeminde metin olarak kullanılmaz (1.8:1). Kâğıt zeminde vurgu `--bronze`, gece zemininde `--gold` olur.

**Revizyon 2'den değişenler:**
- `cognac` yerine açık zeminde `--bronze`, koyu zeminde `--gold`.
- **Mühür buton:** Koyu zeminde altın çerçeve ve `--gold-deep` ofset gölge. Hover'da altın dolgu yükselir, metin `--night` olur (8.6:1).
- **Mürekkep alt çizgisi:** Koyu zeminde altın, açık zeminde bronz.
- **Kıl çizgiler:** Banner'daki gibi ince çapraz altın çizgiler, gece bölümlerinde bölüm ayracı olarak kullanılabilir (sayfa başına 1–2, 1px, `--gold-deep`).
- **Raf:** Gece zemininde, sıcak spot ışığıyla (raf üstünde yumuşak radyal aydınlık).

**Yazı tipleri:**
- **Marcellus:** etiketler ve üst başlıklar, BÜYÜK HARF, harf aralığı .18em. Logonun alt satırıyla aynı yazı tipi. Türkçe için latin-ext dosyası şart.
- **Cormorant Garamond:** büyük başlıklar.
- **Source Serif 4:** gövde metni.
- **IBM Plex Mono:** § numaraları ve tarihler.
- Hepsi temaya gömülü olacak.

## 4. Banner hakkında
- **Gömülü yazı:** Banner'da yazı ve logo görselin içine işlenmiş. Bunu sitenin açılışında olduğu gibi kullanma: mobilde okunmaz, arama motorları ve ekran okuyucular göremez. Açılışta yalnız kütüphane görselini kullan (yazısız sürüm), logo ve metni canlı SVG/HTML olarak üstüne yerleştir.
- **Yazısız sürüm:** Gemini'de aynı istem + "no text, no logo" ile üretilebilir.
- **Tokmak:** Masadaki yargıç tokmağının Türk yargı geleneğinde yeri yok; yazısız sürümde çıkarılması önerilir.
- **"SINCE 1990":** Türkçe sitede "1990'dan bu yana" kullan.
- **"Adalet, Güven ve Tecrübeyle":** Bu slogan, Reklam Yasağı Yönetmeliği açısından Yücel Bey onaylamadan sitede kullanılmayacak.
