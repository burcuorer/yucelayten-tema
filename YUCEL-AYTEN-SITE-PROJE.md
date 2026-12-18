# Yücel Ayten Hukuk Bürosu — yucelayten.av.tr WordPress teması (proje özeti)

Bu klasör, yucelayten.av.tr için özel bir WordPress temasının kaynağıdır. Tema `tema/yucel-ayten/` içinde yazılır, zip yapılır ve WordPress paneline (Görünüm → Temalar → Yeni Ekle → Tema Yükle) yüklenir.

Proje dosyası (tüm araştırma, form ve kararlar): https://claude.ai/artifact/TyyLqYxfNpSM1Qgdp2bKUR
Müşteriye gönderilen bilgi ve belge talebi: https://claude.ai/artifact/Bq6zMKz7RgyEQrkmXfnkHM

Son işlenen revizyon: **Revizyon 4 (27 Kasım 2026)**. Revizyon dosyaları: `YUCEL-AYTEN-REVIZYON-1.md` (site haritası, ekip, yer tutucular) · `-2.md` (hareket kataloğu, "Mürekkep ve Cilt") · `-3.md` (logo paketi ve kuralları) · `-4.md` (aydınlık antika tema, dokular, raf). Çelişki olursa en son revizyon geçerlidir.

## Güncel kararlar (Revizyon 2–4)
- **Estetik:** Aydınlık antika kütüphane. Zemin parşömen dokusu; lacivert `#1d2731` ve altın `#cdaf73` yalnız vurgu. Kâğıt zeminde vurgu/bağlantı rengi bronz `#7d5e28` (altın kâğıtta metin olamaz).
- **Logo:** Yalnız `assets/images/logo/` dosyaları kullanılır, yeniden çizilmez. Başlıkta amblem (52px, mobil 40px), açılış ve footer'da tam logo, lacivert.
- **Raf:** Antika ciltler, **yatay etiket (seçenek B)** onaylandı. Dokular Python ile üretildi (`araclar/dokulari-uret.py`), `assets/images/doku/`.
- **Hareket:** Revizyon 2 kataloğu; GSAP yerine kütüphanesiz JS modülleri (`assets/js/motion/`), sayfa başına yalnız gerekenler yüklenir.
- **Onay sayfaları:** `onizleme/hareket-demo/`, `onizleme/raf-ve-dokular.html`.
- **Bekleyenler:** Fontların gömülmesi (indirme onayı), WebP kopyaları (`brew install webp`), portrelerin gerçek çekim olduğunun teyidi.

## Çalışma biçimi
- Dil: Türkçe konuş, kısa ve adım adım ilerle; her büyük değişiklikten önce onay al.
- Şifre, cPanel oturum linki veya kişisel bilgi bu klasöre yazılmaz.
- Görseller `assets/images/`, videolar `assets/video/` altına konur (temada: `tema/yucel-ayten/assets/...`). Dosya adları küçük harf, Türkçe karaktersiz, tireli.

## Sunucu durumu (27 Kasım 2026)
- Hosting: cPanel (WP Toolkit), alan adı yucelayten.av.tr, SSL aktif, HTTPS yönlendirmesi açık.
- WordPress 7.1.5, PHP 8.2, Türkçe kurulum. Bakım modu AÇIK, arama motoru dizinleme KAPALI (yayında açılacak).
- Eski Word sayfası `public_html/eski-site/` içinde yedekli.
- Kurumsal e-posta kullanılmıyor; iletişim Gmail üzerinden. Form mailleri için WP Mail SMTP + Gmail kullanılacak. info@ adresi sitede yazılmayacak.

## Büro bilgileri (teyitli olanlar)
- Av. Yücel Ayten — Marmara Üniversitesi Hukuk Fakültesi (mezuniyet yılı bilinmiyor); Kasım 1990'dan beri serbest avukat.
- Arabulucu — "Yücel Ayten Arabuluculuk Bürosu", Ocak 2025'ten beri. Sicil numarası henüz yok; yer tutucu `[—]`.
- Öne çıkan alanlar: sağlık hukuku, sigorta hukuku.
- Adres: Abide-i Hürriyet Cad. No: 177, Abide Palas Apt., Kat 2, Daire 8, 34381 Şişli / İstanbul (kat bilgisi teyit edilecek).
- Telefon: 0212 296 59 39 (ana). Diğer numaralar onaysız yayınlanmaz.
- Ulaşım: M2 ve M7 metro hatları yakın (Şişli durağı ~60 m).

## Ekip (Revizyon 1)
- **Av. Yücel Ayten** · Kurucu Avukat, Arabulucu. Taslak biyografi:
  > Marmara Üniversitesi Hukuk Fakültesi'nden [yıl] yılında mezun oldu. 1990 yılından bu yana İstanbul'da serbest avukat olarak çalışıyor. Sağlık hukuku ve sigorta hukuku başta olmak üzere borçlar ve sözleşmeler, ticaret ve şirketler, icra ve gayrimenkul hukuku alanlarında danışmanlık ve dava takibi yürütüyor. 2025 yılından bu yana arabulucu olarak da görev yapıyor.
  > [Baro] Barosu Sicil No: [—] · Arabulucu Sicil No: [—]
- **Av. Tuğba Siner** · Avukat. İstanbul Üniversitesi Hukuk Fakültesi 2013–2017; Mart 2018'den beri büroda. Taslak:
  > 2017 yılında İstanbul Üniversitesi Hukuk Fakültesi'nden mezun oldu. 2018 yılından bu yana Yücel Ayten Hukuk Bürosu'nda avukat olarak çalışıyor. [Çalıştığı alanlar.]
  > [Baro] Barosu Sicil No: [—]
- **Yeni ekip üyesi** · tamamen yer tutucu: `[Ad Soyad]`, `[Avukat / Stajyer Avukat]`, metin `[Yıl] yılında [üniversite] Hukuk Fakültesi'nden mezun oldu…`. Kart ve sayfa yapısı diğerleriyle birebir aynı; bilgi gelince yalnızca metin ve görsel değişir.

## Kesin kurallar
- Eski ortak (Vehbi Bey) ile ilgili hiçbir isim, bilgi, görsel, logo veya deniz ticareti danışmanlık kaydı kullanılmaz.
- TBB Reklam Yasağı Yönetmeliği: müvekkil listesi/referanslar, müvekkil yorumları, kazanılan dava/başarı oranı, "en iyi / uzman / garantili" gibi ifadeler, sayı/başarı iddiası, ücret/indirim, başka avukatlarla kıyas YOK. Dil bilgilendirici ve sade olur.
- Baro logosu ve gerçek kurum logoları kullanılmaz.
- Kişi görselleri yalnızca gerçek fotoğraflardır; yapay zekâ ile insan/yüz üretilmez. AI görselleri sadece atmosfer ve nesne içindir.
  - Not: Klasördeki `yucel2.jpeg` ve `yucelbey1.jpeg` AI ile değiştirilmiş portreler (yucelbey1'de baro bayrağı da var) → kullanılmaz. `banner.jpeg` (eski banner) terazili heykel içerir → kullanılmaz. Gerçek koltuk fotoğrafının kırpılmış hâli `ekip-yucel-ayten.jpg` olarak geçici kullanılıyor.
- Alt bilgide: baro ve sicil bilgisi, KVKK aydınlatma metni, çerez politikası, yasal uyarı bağlantıları.
- İletişim formunda KVKK onay kutusu zorunlu.

## Tasarım yönü
Konsept: "1990'dan bu yana" süren analog bir hukuk kütüphanesi — deri ciltli kitaplar, krem kâğıt, sıcak ışık, sakin ve ağırbaşlı.
- Renkler: koyu ceviz kahve, konyak deri, krem kâğıt, mürekkep laciverti, az miktarda soluk altın.
- Tipografi: başlıklar klasik serif (Cormorant Garamond veya EB Garamond), gövde okunaklı serif veya sade sans (Source Serif 4 veya Inter). Fontlar temaya gömülü (yerel dosya), Google'a dış istek yok (KVKK).
- Doku: hafif kâğıt greni, kitap sırtı çizgileri, ince çizgi ayraçlar.
- Kaçınılacaklar: terazi/tokmak klişeleri, parlak gradyanlar, stok "el sıkışma" görselleri.
- Logo yoksa sade "YA" monogramı.

## Site haritası (Revizyon 1 — çok sayfalı)
Ana menü: Ana Sayfa · Hakkımızda · Ekip · Çalışma Alanları · Arabuluculuk · Makaleler · İletişim

1. **Ana Sayfa** `/` — "1990'dan bu yana" giriş (hero görsel veya video döngüsü) ve kısa tanım · öne çıkan alanlar (sağlık, sigorta + tüm alanlar bağlantısı) · arabuluculuk kartı · ekip önizlemesi (3 kişi) · son makaleler · iletişim şeridi (adres, telefon, harita bağlantısı).
2. **Hakkımızda** `/hakkimizda` — kısa tarihçe ve zaman çizelgesi (1990 kuruluş · 2018 ekibe katılım · 2025 arabuluculuk) · çalışma anlayışı (yer tutucu, müşteri yazacak) · ofis galerisi (yer tutucu).
3. **Ekip** `/ekip` — `/ekip/yucel-ayten`, `/ekip/tugba-siner`, `/ekip/yeni-uye` (yer tutucu).
4. **Çalışma Alanları** `/calisma-alanlari` — `saglik-hukuku` (öne çıkan), `sigorta-hukuku` (öne çıkan), `borclar-ve-sozlesmeler`, `ticaret-ve-sirketler`, `icra-ve-iflas`, `gayrimenkul-ve-imar`, `miras`, `tuketici`. Vergi, ceza ve deniz hukuku müşteri onayı bekliyor → EKLENMEDİ.
5. **Arabuluculuk** `/arabuluculuk` — nedir · zorunlu ve isteğe bağlı · süreç (adım adım akış) · arabulucu bilgileri (Sicil No `[—]`) · SSS.
6. **Makaleler** `/makaleler` — WordPress yazıları; kategoriler = çalışma alanları; 2–3 yer tutucu yazı.
7. **İletişim** `/iletisim` — adres, harita bağlantısı, telefon, çalışma saatleri, ulaşım (M2/M7), KVKK onay kutulu form.
8. **Yasal:** `/kvkk`, `/cerez-politikasi`, `/yasal-uyari`, özel 404.

## Yer tutucu kuralları
- Henüz gelmeyen her bilgi köşeli parantezle: `[—]`, `[yıl]`, `[Ad Soyad]`.
- Hepsi temada tek yerde: `tema/yucel-ayten/inc/yer-tutucular.php`. Sayfa metinlerinde `[bilgi anahtar="..."]` kısa koduyla çağrılır.
- Gerçek bilgi gelmeden "uzman", "en iyi", sayı/başarı iddiası eklenmez.

## Görsel ve video dosyaları
Kullanıcı görselleri şimdilik yapay zekâ ile üretiyor; gerçek çekim sonra gelecek. Dosya yoksa tema nötr yer tutucu gösterir.

| Dosya | Kullanım | Boyut |
|---|---|---|
| `hero-kutuphane.jpg` | Ana sayfa giriş | 2400×1200 (+ mobil `hero-kutuphane-mobil.jpg` 1080×1350) |
| `hero-loop.mp4` (assets/video) | Giriş arka planı (isteğe bağlı) | 1920×1080, 8–10 sn, sessiz, <3 MB; poster hero-kutuphane.jpg; mobilde oynatılmaz |
| `banner-hakkimizda.jpg`, `banner-ekip.jpg`, `banner-calisma-alanlari.jpg`, `banner-arabuluculuk.jpg`, `banner-makaleler.jpg`, `banner-iletisim.jpg` | Sayfa üstleri (makaleler: varsayılan yazı görseli de) | 2400×800 |
| `alan-saglik-hukuku.jpg`, `alan-sigorta-hukuku.jpg`, `alan-borclar-sozlesmeler.jpg`, `alan-ticaret-sirketler.jpg`, `alan-icra-iflas.jpg`, `alan-gayrimenkul-imar.jpg`, `alan-miras.jpg`, `alan-tuketici.jpg` | Alan kartları ve sayfaları | 1200×900 |
| `doku-kagit.jpg` | Arka plan dokusu | 1024×1024, karo |
| `ekip-yucel-ayten.jpg`, `ekip-tugba-siner.jpg`, `ekip-yer-tutucu.jpg` | Ekip | 1200×1500 (4:5) |
| `ofis-1.jpg` … `ofis-4.jpg` | Hakkımızda galerisi | 1600×1200 |
| `paylasim-gorseli.jpg` | og:image | 1200×630 |
| `logo.svg`, `favicon.png` | Logo, sekme ikonu | — |

Teknik: WebP kopyaları ve `srcset` (tema `-800`/`-1600` ve `.webp` varyantları varsa kullanır; üretmek için `araclar/gorselleri-hazirla.sh`), ekran dışı görseller `loading="lazy"`, her görsele Türkçe `alt`.

## Müşteriden beklenenler
Baro ve arabulucu sicil numaraları, mezuniyet yılı, KEP adresi, sitede görünecek telefon ve e-posta, çalışma saatleri, çalışma alanları onayı (vergi/ceza/deniz dahil), yeni ekip üyesi bilgileri, logo, gerçek fotoğraflar, KVKK/çerez/yasal uyarı metinleri. Gelene kadar yer tutucuyla devam.

## Teknik tercih
- Hafif, özel bir blok teması (theme.json + şablonlar), sayfa oluşturucu eklentisi yok.
- Tema etkinleştirilince sayfa ağacı, kategoriler ve yer tutucu yazılar otomatik oluşturulur (var olan sayfalara dokunulmaz). Görünüm → Tema Kurulumu'ndan tekrar çalıştırılabilir.
- İletişim formu temanın kendi formu (KVKK onay kutusu zorunlu, veritabanına kayıt yok, e-postayla iletir); gönderim WP Mail SMTP + Gmail üzerinden.
- Harita gömülü değil, bağlantı ile açılır (Google'a dış istek yok).
- Önerilen eklentiler: UpdraftPlus, Wordfence, Rank Math veya Yoast, WP Mail SMTP, CookieYes veya Complianz.
- Teslimden önce: bakım modu kapat, dizinlemeyi aç, Search Console'a ekle, yönetici e-postasını Yücel Bey'in Gmail'i yap.
