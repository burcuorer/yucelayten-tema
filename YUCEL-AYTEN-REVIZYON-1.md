# Yücel Ayten Hukuk Bürosu — Revizyon 1 (27 Kasım 2026)

Bu dosya YUCEL-AYTEN-SITE-PROJE.md'ye eklenecek güncellemeleri içerir. Okuduktan sonra bilgileri ana proje dosyasına işle; çelişki varsa bu dosya geçerlidir.

## 1. Site artık çok sayfalı
Tek sayfa değil. Ana menü:
Ana Sayfa · Hakkımızda · Ekip · Çalışma Alanları · Arabuluculuk · Makaleler · İletişim

### Site haritası
1. **Ana Sayfa** `/`
   - "1990'dan bu yana" giriş alanı (hero görsel veya video döngüsü) ve kısa büro tanımı
   - Öne çıkan alanlar: sağlık hukuku, sigorta hukuku (+ tüm alanlara bağlantı)
   - Arabuluculuk tanıtım kartı
   - Ekip önizlemesi (3 kişi)
   - Son makaleler
   - İletişim şeridi (adres, telefon, harita bağlantısı)
2. **Hakkımızda** `/hakkimizda`
   - Kısa tarihçe ve zaman çizelgesi: 1990 kuruluş · 2018 ekibe katılım · 2025 arabuluculuk
   - Çalışma anlayışı (kısa, nötr metin — yer tutucu, müşteri yazacak)
   - Ofis galerisi (gerçek çekim gelene kadar yer tutucu)
3. **Ekip** `/ekip` — her kişi için ayrı sayfa
   - `/ekip/yucel-ayten`
   - `/ekip/tugba-siner`
   - `/ekip/yeni-uye` → YER TUTUCU (bilgiler sonra gelecek)
4. **Çalışma Alanları** `/calisma-alanlari` — her alan ayrı sayfa
   - `/calisma-alanlari/saglik-hukuku` (öne çıkan)
   - `/calisma-alanlari/sigorta-hukuku` (öne çıkan)
   - `/calisma-alanlari/borclar-ve-sozlesmeler`
   - `/calisma-alanlari/ticaret-ve-sirketler`
   - `/calisma-alanlari/icra-ve-iflas`
   - `/calisma-alanlari/gayrimenkul-ve-imar`
   - `/calisma-alanlari/miras`
   - `/calisma-alanlari/tuketici`
   - Vergi, ceza ve deniz hukuku müşteri onayı bekliyor → şimdilik EKLEME.
5. **Arabuluculuk** `/arabuluculuk` — ayrı, kapsamlı bölüm
   - Arabuluculuk nedir
   - Zorunlu ve isteğe bağlı arabuluculuk
   - Süreç nasıl işler (adım adım, görsel akış)
   - Arabulucu bilgileri: "Arabulucu Sicil No: [—]" yer tutucu
   - Sık sorulan sorular
6. **Makaleler** `/makaleler` — WordPress yazıları; kategoriler = çalışma alanları; 2-3 yer tutucu yazı
7. **İletişim** `/iletisim` — adres, harita, telefon, çalışma saatleri, ulaşım (M2/M7), KVKK onay kutulu form
8. **Yasal sayfalar (alt bilgi):** `/kvkk`, `/cerez-politikasi`, `/yasal-uyari`, özel 404 sayfası

## 2. Ekip

### Av. Yücel Ayten · Kurucu Avukat, Arabulucu
Kaynak: LinkedIn (teyitli kısımlar)
- Marmara Üniversitesi Hukuk Fakültesi (mezuniyet yılı bilinmiyor)
- Kasım 1990'dan beri serbest avukat
- Ocak 2025'ten beri arabulucu ("Yücel Ayten Arabuluculuk Bürosu")
- Öne çıkan alanlar: sağlık hukuku, sigorta hukuku

Taslak biyografi:
> Marmara Üniversitesi Hukuk Fakültesi'nden [yıl] yılında mezun oldu. 1990 yılından bu yana İstanbul'da serbest avukat olarak çalışıyor. Sağlık hukuku ve sigorta hukuku başta olmak üzere borçlar ve sözleşmeler, ticaret ve şirketler, icra ve gayrimenkul hukuku alanlarında danışmanlık ve dava takibi yürütüyor. 2025 yılından bu yana arabulucu olarak da görev yapıyor.
> [Baro] Barosu Sicil No: [—] · Arabulucu Sicil No: [—]

Fotoğraf: `ekip-yucel-ayten.jpg` (gerçek fotoğraf; AI ile üretme)

### Av. Tuğba Siner · Avukat
Kaynak: LinkedIn — İstanbul Üniversitesi Hukuk Fakültesi 2013–2017; Mart 2018'den beri büroda avukat.

Taslak:
> 2017 yılında İstanbul Üniversitesi Hukuk Fakültesi'nden mezun oldu. 2018 yılından bu yana Yücel Ayten Hukuk Bürosu'nda avukat olarak çalışıyor. [Çalıştığı alanlar.]
> [Baro] Barosu Sicil No: [—]

Fotoğraf: `ekip-tugba-siner.jpg` — gelene kadar yer tutucu siluet.

### Yeni ekip üyesi — YER TUTUCU
- Ad: `[Ad Soyad]`, unvan: `[Avukat / Stajyer Avukat]`
- Metin: `[Yıl] yılında [üniversite] Hukuk Fakültesi'nden mezun oldu. [Yıl] yılından bu yana Yücel Ayten Hukuk Bürosu'nda çalışıyor. [Çalıştığı alanlar.]`
- Görsel: sade gri siluet (`ekip-yer-tutucu.jpg`, tasarımda üret)
- Kart ve sayfa yapısı diğerleriyle birebir aynı olsun; bilgiler gelince sadece metin ve görsel değişecek.

## 3. Yer tutucu kuralları
- Henüz gelmeyen her bilgi köşeli parantezle gösterilir: `[—]`, `[yıl]`, `[Ad Soyad]`.
- Yer tutucuları kolay bulmak için temada tek bir yerde (ör. `inc/placeholders.php` veya tema ayarları) topla.
- Gerçek bilgi gelmeden "uzman", "en iyi", sayı/başarı iddiası gibi ifadeler eklenmez.

## 4. Görsel ve video dosyaları
Kullanıcı görselleri şimdilik yapay zekâ ile üretiyor; gerçek çekim sonra gelecek. Dosyalar şu adlarla `assets/images/` ve `assets/video/` içine konacak. Dosya yoksa tasarımda nötr yer tutucu kullan.

| Dosya | Kullanım | Boyut |
|---|---|---|
| `hero-kutuphane.jpg` | Ana sayfa giriş | 2400×1200 (+ mobil 1080×1350) |
| `hero-loop.mp4` | Ana sayfa giriş arka planı (isteğe bağlı) | 1920×1080, 8–10 sn, sessiz, <3 MB; poster olarak hero-kutuphane.jpg |
| `banner-hakkimizda.jpg` | Hakkımızda üst | 2400×800 |
| `banner-ekip.jpg` | Ekip üst | 2400×800 |
| `banner-calisma-alanlari.jpg` | Çalışma alanları üst | 2400×800 |
| `banner-arabuluculuk.jpg` | Arabuluculuk üst | 2400×800 |
| `banner-makaleler.jpg` | Makaleler üst + varsayılan yazı görseli | 2400×800 |
| `banner-iletisim.jpg` | İletişim üst | 2400×800 |
| `alan-saglik-hukuku.jpg`, `alan-sigorta-hukuku.jpg`, `alan-borclar-sozlesmeler.jpg`, `alan-ticaret-sirketler.jpg`, `alan-icra-iflas.jpg`, `alan-gayrimenkul-imar.jpg`, `alan-miras.jpg`, `alan-tuketici.jpg` | Çalışma alanı kartları ve sayfaları | 1200×900 |
| `doku-kagit.jpg` | Arka plan dokusu | 1024×1024, karo |
| `ekip-yucel-ayten.jpg`, `ekip-tugba-siner.jpg`, `ekip-yer-tutucu.jpg` | Ekip | 1200×1500 (4:5) |
| `ofis-1.jpg` … `ofis-4.jpg` | Hakkımızda galerisi | 1600×1200 |
| `paylasim-gorseli.jpg` | Sosyal paylaşım önizlemesi (og:image) | 1200×630 |
| `logo.svg`, `favicon.png` | Logo ve sekme ikonu | Logo yoksa sade "YA" monogramı tasarla |

Teknik notlar:
- Görselleri WebP'ye de dönüştür, `srcset` ile duyarlı yükle, ekran dışındakileri `loading="lazy"`.
- Video mobilde oynatılmasın; mobilde sadece hero görseli.
- Her görsele anlamlı Türkçe `alt` metni yaz.

## 5. Müşteriden beklenen bilgiler
Yücel Bey'e ayrıntılı bir bilgi ve belge talebi gönderildi: https://claude.ai/artifact/Bq6zMKz7RgyEQrkmXfnkHM
Bekleyenler: baro ve arabulucu sicil numaraları, mezuniyet yılı, KEP adresi, sitede görünecek telefon ve e-posta, çalışma saatleri, çalışma alanları onayı, yeni ekip üyesi bilgileri, logo, gerçek fotoğraflar, KVKK/çerez/yasal uyarı metinleri.
Bunlar gelene kadar yer tutucuyla devam et.

## 6. Değişmeyen kurallar (hatırlatma)
- Eski ortakla (Vehbi Bey) ilgili hiçbir isim, bilgi, görsel veya deniz ticareti danışmanlık kaydı kullanılmaz.
- TBB Reklam Yasağı: referans/müvekkil listesi, yorumlar, başarı iddiaları, övücü ifadeler, ücret bilgisi yok.
- Baro logosu ve gerçek kurum logoları yok; kişi görselleri yalnızca gerçek fotoğraf.
