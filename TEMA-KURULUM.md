# Yücel Ayten teması — kurulum ve düzenleme notları

## Yükleme
1. `yucel-ayten-tema-1.0.0.zip` → WordPress paneli → Görünüm → Temalar → Yeni Ekle → Tema Yükle.
2. Etkinleştir. Tema şunları kendisi kurar (var olanlara dokunmaz):
   - Sayfalar: Ana Sayfa, Hakkımızda, Ekip (+3 kişi), Çalışma Alanları (+8 alan), Arabuluculuk, Makaleler, İletişim, KVKK, Çerez Politikası, Yasal Uyarı
   - Kategoriler: 8 çalışma alanı · 3 yer tutucu yazı
   - Ayarlar: ana sayfa = Ana Sayfa, yazılar sayfası = Makaleler, kalıcı bağlantılar `/%postname%/`
3. Sonuç: Görünüm → **Tema Kurulumu** (eksikleri tekrar kurma düğmesi de burada).
4. WP Mail SMTP'yi Gmail ile kur; Ayarlar → Genel → Yönetici e-postası formun alıcısıdır.

## Neyi nereden düzenlerim?
| Ne | Nerede |
|---|---|
| Sayfa metinleri, ekip biyografileri, alan açıklamaları | Panel → Sayfalar (içerik). Ekip unvanı ve alan kısa açıklaması = sayfanın **Özet** alanı |
| Ekip/alan fotoğrafı | Sayfanın **Öne çıkan görseli** (temadaki dosyanın önüne geçer) |
| Sicil no, çalışma saatleri, e-posta, KEP | `inc/yer-tutucular.php` (tek yer) |
| Cilt rengi/boyu, menü | `inc/icerik.php` |
| Yeni çalışma alanı | Çalışma Alanları'nın altına yeni sayfa, şablon "Çalışma alanı"; aynı kısa adla kategori. Raf ve fihriste kendiliğinden girer |
| Animasyon | Blok → Stiller: Belirme, Sıralı belirme, Satır maskesi, Mürekkep çizgisi, Paralaks, Sepia → renk |

"Tema bölümü" içeren sayfalarda `[yat_...]` yazan kilitli HTML blokları vardır; bunlar raf, süreç, form gibi tasarım parçalarıdır, silinmemelidir.

## Dosya beklentileri
- Görseller: `assets/images/` (adlar proje dosyasındaki tabloda). Yoksa tema nötr yer tutucu gösterir.
- Video: `assets/video/hero-loop.mp4` (isteğe bağlı, yalnız masaüstü).
- Fontlar: `assets/fonts/` içinde, her ağırlık için `-latin.woff2` ve `-latin-ext.woff2` (SIL OFL, ücretsiz). Ayrıntı: `assets/fonts/BENIOKU.txt`.
- Duyarlı görseller/WebP: `zsh araclar/gorselleri-hazirla.sh`.

## Yayından önce
- `inc/yer-tutucular.php` içindeki köşeli parantezli değerleri doldur; bitince `YAT_YER_TUTUCU_VURGU` false.
- KVKK, çerez ve yasal uyarı metinleri; yer tutucu yazıları sil.
- Bakım modu kapat, dizinlemeyi aç, Search Console.

## Önizleme modu (site hazırlanırken)
- Görünüm → Tema Kurulumu → **Önizleme modu**. Varsayılan AÇIK.
- Açıkken ziyaretçiler "Sitemiz hazırlanıyor" sayfasını görür (503, arama motorlarına noindex).
- Ekrandaki **gizli bağlantıyı** açan kişi siteyi 30 gün boyunca tam görür; hesap gerekmez. Giriş yapmış kullanıcılar her zaman görür.
- "Bağlantıyı yenile" eski bağlantıyı ve önceki erişimleri geçersiz kılar.
- Bu mod kullanılırken WP Toolkit'teki Maintenance mode KAPALI olmalı (o, herkesi engeller).
- Yayına çıkışta: "Önizleme modunu kapat".
