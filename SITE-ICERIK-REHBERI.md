# yucelayten.av.tr — Ne, nereye lazım?

Sitenin yayına çıkması için gereken bilgi, metin, görsel ve ayarların tek listesi. Her satırda: sitede **nerede göründüğü**, **nereye girileceği** ve **şu anki durumu**.

**Durum:** ✓ hazır · ◐ geçici/yer tutucu var, onay ya da gerçeği bekleniyor · ✗ eksik
**Kimden:** YA = Yücel Bey · BO = Burcu (site) · EK = ekip üyesi

---

## 1. Büro bilgileri

Hepsi tema içinde **tek dosyada** toplanır: `wp-content/themes/yucel-ayten/inc/yer-tutucular.php` (cPanel → Dosya Yöneticisi). Değer girildiği anda sitede kullanıldığı her yerde güncellenir. Boş bırakılan değer sitede hiç görünmez.

| Bilgi | Sitede nerede görünür | Dosyadaki anahtar | Kimden | Durum |
|---|---|---|---|---|
| Kayıtlı olunan baro | Alt bilgi, Yücel Bey ve Tuğba Hanım profilleri | `baro` | YA | ✗ |
| Yücel Bey baro sicil no | Alt bilgi, Yücel Bey profili | `yucel_baro_sicil` | YA | ✗ |
| Arabulucu sicil no | Alt bilgi, Arabuluculuk sayfası, Yücel Bey profili | `arabulucu_sicil` | YA | ✗ |
| Marmara Hukuk mezuniyet yılı | Yücel Bey profili | `yucel_mezuniyet` | YA | ✗ |
| Tuğba Hanım baro sicil no | Tuğba Hanım profili | `tugba_baro_sicil` | YA / EK | ✗ |
| Çalışma günleri ve saatleri | İletişim sayfası, ana sayfa iletişim şeridi | `calisma_saatleri` | YA | ✗ |
| Sitede görünecek e-posta | İletişim sayfası, alt bilgi (info@ kullanılmayacak) | `eposta` | YA | ✗ (boş, gizli) |
| KEP adresi | İletişim sayfası | `kep` | YA | ✗ (boş, gizli) |
| Adres (kat/daire teyidi) | Her sayfanın alt bilgisi, İletişim, Arabuluculuk | `adres_2` | YA | ◐ "Kat 2, Daire 8" teyit edilecek |
| Telefon 0212 296 59 39 | Başlık, menü, alt bilgi, İletişim | `telefon` | — | ✓ |
| Diğer telefonlar (0212 291 07 27, 0532 …) | — | — | YA | Onay gelmeden yayınlanmıyor |
| Form mesajlarının gideceği adres | (görünmez) | WordPress → Ayarlar → Genel → **Yönetici e-postası** | YA | ◐ Teslimde Yücel Bey'in Gmail'i yapılacak |

Bilgiler bitince aynı dosyada `YAT_YER_TUTUCU_VURGU` değeri `false` yapılır; sarı vurgular kalkar.

---

## 2. Görseller

**İki yol var:**
- **Ekip ve çalışma alanı fotoğrafları:** WordPress → Sayfalar → ilgili sayfa → sağda **Öne çıkan görsel**. Bu, temadaki dosyanın önüne geçer; kod gerekmez.
- **Diğerleri:** cPanel → Dosya Yöneticisi → `public_html/wp-content/themes/yucel-ayten/assets/images/` klasörüne, tablodaki **tam adla** yüklenir. Dosya adları küçük harf, Türkçe karaktersiz, tireli olmalı.

Kişi fotoğrafları yalnızca **gerçek çekim** olmalı; yapay zekâ ile kişi/yüz üretilmez. Atmosfer ve nesne görselleri AI olabilir.

| Dosya adı | Ölçü (px) | Sitede nerede | Kimden | Durum |
|---|---|---|---|---|
| `yucel-ayten-portre-kutuphane.jpg` | 1200×1500 (dikey) | Ana sayfa açılışı (en üst), Ekip sayfasında büyüyen portre | YA | ◐ Gerçek çekim olduğu teyit edilecek |
| `yucel-ayten-portre-ofis.jpg` | 1200×1500 | Ekip kartı, Yücel Bey profil sayfası | YA | ◐ Gerçek çekim olduğu teyit edilecek |
| `ekip-tugba-siner.jpg` | 1200×1500 | Tuğba Hanım kartı ve profili | EK | ✗ Gri siluet görünüyor |
| `ekip-yeni-uye.jpg` | 1200×1500 | Yeni üye kartı ve profili | EK | ✗ Gri siluet görünüyor |
| `ofis-1.jpg`, `ofis-2.jpg`, `ofis-3.jpg` | 1600×1200 | Hakkımızda → ofis galerisi | YA / BO | ✗ Yerine atmosfer görselleri gösteriliyor |
| `banner-hakkimizda.jpg` | 2400×800 (yatay) | Hakkımızda başlığının altı | BO | ✗ Yoksa görsel bandı çıkmaz (sorun değil) |
| `banner-ekip.jpg` | 2400×800 | Ekip başlığının altı | BO | ✗ İsteğe bağlı |
| `banner-iletisim.jpg` | 2400×800 | İletişim başlığının altı | BO | ✗ İsteğe bağlı |
| `banner-calisma-alanlari.jpg` | 2400×800 | Çalışma Alanları başlığı, galeri yedeği | BO | ✓ (AI, kitap sırtları) |
| `banner-arabuluculuk.jpg` | 2400×800 | Arabuluculuk başlığı, ana sayfa arabuluculuk kartı | BO | ✓ (AI, görüşme odası) |
| `banner-makaleler.jpg` | 2400×800 | Makaleler başlığı | BO | ✓ (AI, mühürlü mektup) |
| `alan-saglik-hukuku.jpg` … `alan-tuketici.jpg` (8 adet) | 1200×900 | Çalışma Alanları fihristinde imleci izleyen kart | BO | ✗ Yerine cilt derisi dokusu görünüyor |
| `assets/video/hero-loop.mp4` | 1920×1080, 8–10 sn, sessiz, <3 MB | (İsteğe bağlı) açılış arka planı, yalnız masaüstü | BO | ✗ Kullanılmıyor |
| `paylasim-gorseli-1200x630.jpg` | 1200×630 | WhatsApp/LinkedIn'de bağlantı önizlemesi | — | ✓ |
| Logo (`logo/*.svg`) ve sekme simgesi (`favicon/`) | vektör | Başlık, açılış, alt bilgi, tarayıcı sekmesi | YA | ◐ Orijinal vektör dosya (AI/EPS/PDF) istendi |

Alan görsellerinin dosya adları: `alan-saglik-hukuku`, `alan-sigorta-hukuku`, `alan-borclar-sozlesmeler`, `alan-ticaret-sirketler`, `alan-icra-iflas`, `alan-gayrimenkul-imar`, `alan-miras`, `alan-tuketici` (hepsi `.jpg`).

---

## 3. Sayfa metinleri

Hepsi **WordPress → Sayfalar** altından düzenlenir. "Özet" alanı, sayfa düzenleyicide sağ paneldedir. `[yat_…]` yazan kilitli HTML bloklar tasarım parçasıdır (raf, form, süreç); silinmez.

| Sayfa | Ne lazım | Panelde nerede | Kimden | Durum |
|---|---|---|---|---|
| Ana Sayfa | Açılıştaki kısa tanım cümlesi | Ana Sayfa → **Özet** | YA | ◐ Taslak cümle var |
| Hakkımızda | Giriş paragrafı | İçerik | YA | ◐ Taslak var, onay |
| Hakkımızda | "Çalışma anlayışı" metni | İçerik | YA | ✗ |
| Hakkımızda | Zaman çizelgesi (1990 · 2018 · 2025) | Tema kodunda (`inc/bolumler.php`), değişiklik için BO'ya iletilir | YA | ◐ Onay |
| Ekip → Yücel Ayten | Biyografi | İçerik; unvan → **Özet** | YA | ◐ Taslak var, onay |
| Ekip → Tuğba Siner | Biyografi + çalıştığı alanlar | İçerik | EK | ◐ "[Çalıştığı alanlar.]" eksik |
| Ekip → Yeni üye | Ad soyad (sayfa başlığı), unvan (Özet), biyografi, fotoğraf | Sayfa başlığı, Özet, İçerik | EK | ✗ Tamamen yer tutucu |
| Çalışma Alanları (8 sayfa) | Her alan için 2–3 cümle ve madde listesi | Her alan sayfası → İçerik; tek cümlelik özet → **Özet** (raf ve fihristte görünür) | YA | ◐ Nötr taslaklar var, onay |
| Çalışma Alanları | Vergi, ceza, deniz hukuku eklensin mi? | Eklenecekse: Çalışma Alanları altına yeni sayfa, şablon "Çalışma alanı" + aynı kısa adla kategori | YA | ✗ Karar bekleniyor |
| Arabuluculuk | Nedir, zorunlu/isteğe bağlı, SSS metinleri | İçerik | YA | ◐ Taslak var, hukuki onay |
| Makaleler | Bilgilendirme yazıları | **Yazılar → Yeni ekle**, kategori = ilgili çalışma alanı | YA | ✗ 3 yer tutucu yazı var, silinecek |
| KVKK Aydınlatma Metni | Tam metin | Sayfalar → KVKK | YA | ✗ |
| Çerez Politikası | Tam metin | Sayfalar → Çerez Politikası | YA | ✗ |
| Yasal Uyarı | Tam metin | Sayfalar → Yasal Uyarı | YA | ✗ |

Tüm metinler TBB Reklam Yasağı Yönetmeliği'ne uygun olmalı: müvekkil adı/yorumu, başarı/sayı iddiası, "en iyi / uzman" gibi ifadeler, ücret bilgisi yok. Son metinleri Yücel Bey onaylar.

---

## 4. Teknik ve ayarlar

| Ne | Nerede | Kimden | Durum |
|---|---|---|---|
| Yerel fontlar (Cormorant Garamond, Marcellus, Source Serif 4, IBM Plex Mono) | Tema içinde, `assets/fonts/` | BO | ✓ Ücretsiz (SIL OFL), temada |
| WebP görsel kopyaları | Bilgisayarda `brew install webp`, sonra `zsh araclar/gorselleri-hazirla.sh` | BO | ✗ |
| Form e-postası: WP Mail SMTP + Gmail | Eklentiler → WP Mail SMTP | BO + YA (Gmail onayı) | ✗ |
| Formun gerçek mesajla denenmesi | İletişim sayfası | BO | ✗ |
| SEO eklentisi (Rank Math veya Yoast), paylaşım görseli | Eklentiler | BO | ✗ |
| Yedekleme (UpdraftPlus) ve güvenlik (Wordfence) | Eklentiler | BO | ✗ |
| Çerez bildirimi (CookieYes veya Complianz) | Eklentiler; metin Çerez Politikası sayfasıyla aynı | BO + YA | ✗ |
| Google Search Console | Yayından sonra | BO | ✗ |
| Alan adı, hosting ve e-posta hesaplarının Yücel Bey adına kayıtlı olduğunun teyidi | Kayıt firması / cPanel | YA | ✗ |

---

## 5. Yayından hemen önce

1. Bölüm 1'deki tüm `[…]` değerleri dolduruldu, `YAT_YER_TUTUCU_VURGU` → `false`.
2. WordPress'in "Merhaba dünya" yazısı, "Örnek sayfa" ve 3 "Yer tutucu yazı" silindi.
3. KVKK, çerez ve yasal uyarı metinleri yerinde; formun KVKK bağlantısı açılıyor.
4. Form, WP Mail SMTP ile denendi ve mesaj Yücel Bey'e ulaştı.
5. Yönetici e-postası Yücel Bey'in Gmail'i.
6. WP Toolkit → **Maintenance mode kapalı**; Ayarlar → Okuma → "Arama motorlarının siteyi dizinlemesini engelle" **işaretsiz**.
7. Search Console'a eklendi, site haritası gönderildi.
