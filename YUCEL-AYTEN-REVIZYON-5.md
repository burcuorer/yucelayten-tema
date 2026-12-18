# YÜCEL AYTEN — REVİZYON 5: Müşteriden gelen kesin bilgiler

Tarih: 18 Aralık 2026. Bu dosya önceki brif ve revizyonlardaki yer tutucuların yerine geçer. Çelişki olursa bu dosya geçerlidir. Tasarım kararları (Revizyon 4: aydınlık antika, logo paketi) aynen kalır.

Yayından önce bütün metinleri Yücel Bey onaylayacak. `[SORULACAK]` ile işaretli yerleri sayfada yer tutucu olarak bırak.

---

## 1. İletişim ve künye (alt bilgi + İletişim sayfası)

| Alan | Değer |
|---|---|
| Büro adı | Yücel Ayten Hukuk Bürosu |
| Adres | Abide-i Hürriyet Cad. No: 177, Abide Palas Apt. Kat 2, Daire 8, 34381 Şişli / İstanbul |
| Telefon | 0212 296 59 39 |
| Cep | 0532 243 79 27 |
| Faks | 0212 291 07 27 (telefon olarak değil, "Faks" etiketiyle gösterilecek) |
| E-posta | yucelayten@gmail.com · av.yucelayten@gmail.com |
| KEP | yucel.ayten.1@hs01.kep.tr |
| Vergi | Şişli Vergi Dairesi · 1250026400 (yalnızca alt bilgi künyesinde, küçük punto) |
| Çalışma saatleri | Pazartesi – Cuma, 09.00 – 18.00 |

Uygulama kuralları:
- Telefon numaraları `tel:` linki, e-postalar `mailto:` linki olsun. Faks link olmasın.
- **WhatsApp butonu olmayacak.** Yüzen buton, sohbet balonu veya benzeri hiçbir şey eklenmeyecek.
- Eski `info@yucelayten.av.tr` adresi hiçbir yerde geçmeyecek.
- Yapısal veri: `LegalService` JSON-LD içine adres, telefon, faks, e-posta, çalışma saatleri ve `areaServed: İstanbul`. Puan (rating) ve yorum (review) alanı EKLEME.

## 2. İletişim formu

- Alanlar: Ad Soyad*, E-posta*, Telefon, Konu (açılır liste: çalışma alanları + Arabuluculuk + Diğer), Mesaj*, KVKK onay kutusu* ("Aydınlatma Metni'ni okudum" → KVKK sayfasına link).
- Gönderim adresi: **yucelayten@gmail.com** `[SORULACAK: iki adresten hangisi form için]`.
- Gmail'e güvenli ulaşması için SMTP gerekiyor: **WP Mail SMTP** eklentisini kur, ayarlarını boş bırak (Gmail/SMTP bilgisini Burcu girecek). Form eklentisi olarak hafif bir seçenek kullan (ör. Fluent Forms); spam koruması için honeypot + Cloudflare Turnstile (Google reCAPTCHA kullanma: çerez/KVKK yükü).
- Form altına kısa not: "Formla gönderilen bilgiler avukat-müvekkil ilişkisi kurmaz; acil süreli işler için lütfen telefonla ulaşın." `[Yücel Bey onaylayacak]`

## 3. Harita

Google Haritalar kaydı henüz yok; Burcu ayrıca açacak. Siteye **Google Maps iframe gömme** (çerez yükler). Bunun yerine:
- Revizyon 4 temasına uygun, sepya tonlu statik bir harita görseli veya çizim (ör. antika şehir planı havasında Şişli/Abide-i Hürriyet çevresi, sadece işaretli konum).
- Altında "Google Haritalar'da aç" ve "Yol tarifi al" linkleri (adres sorgusuyla açılan normal Maps URL'si). İşletme kaydı açılınca link onunla değiştirilecek.

## 4. Çift dil: Türkçe + İngilizce

Site TR/EN olacak. Ekip İngilizce çalışabiliyor.
- **Polylang** (ücretsiz) kur. Yapı: Türkçe kök (`/`), İngilizce `/en/`. Her sayfanın, menünün ve alt bilginin EN karşılığı olsun.
- Başlıkta sade bir dil anahtarı: `TR | EN` (bayrak ikonu KULLANMA).
- `hreflang` etiketleri ve EN sayfalar için ayrı meta başlık/açıklama.
- EN metinleri TR metinlerden çevir; her EN sayfanın başına geçici `<!-- ONAY BEKLİYOR -->` notu koy. Hukuki terimleri doğru karşılıkla kullan: arabuluculuk = mediation, arabulucu = mediator, baro = Bar Association, sicil no = registration no.
- URL slug'ları EN'de İngilizce olsun (`/en/practice-areas/tax-law/` gibi).

## 5. Yücel Ayten — mesleki bilgiler (kesin)

- Marmara Üniversitesi Hukuk Fakültesi, mezuniyet **1989**
- **İstanbul Barosu**, kayıt **1990**, sicil no **16934**
- "1990'dan bu yana" ifadesi doğru; hero ve hakkımızda için geçerli.
- Diller: Türkçe, İngilizce
- Üyelikler: Spor hukuku ve vergi hukuku alanında üyelik `[SORULACAK: hangi kurum/komisyon/dernek, tam adı]`. Tam ad gelene kadar sayfada gösterme, sadece yorum satırı olarak bırak.

**Biyografi (TR taslak):**
> Marmara Üniversitesi Hukuk Fakültesi'nden 1989 yılında mezun oldu; 1990 yılından bu yana İstanbul Barosu'na kayıtlı olarak avukatlık yapıyor. Butik bir yapı olarak kurduğu Yücel Ayten Hukuk Bürosu'nda, otuz yılı aşan meslek birikimiyle vergi ve gümrük hukuku başta olmak üzere ticaret, gayrimenkul, aile ve miras hukuku, sermaye piyasası mevzuatı ve sigorta hukuku alanlarında danışmanlık ve dava takibi yürütüyor. 2025 yılından bu yana Adalet Bakanlığı arabulucular siciline kayıtlı arabulucu olarak da görev yapıyor.
>
> İstanbul Barosu Sicil No: 16934 · Arabulucu Sicil No: 45886

Eski biyografideki "sağlık hukuku" vurgusunu kaldır.

## 6. Büro tanıtımı (Hakkımızda girişi)

Yücel Bey'in kendi ifadesinden, reklam yasağına uygun nötr dille:
> Yücel Ayten Hukuk Bürosu, 1990'dan bu yana İstanbul'da hizmet veren butik bir hukuk bürosudur. Yıllara yayılan meslek birikimimizle, müvekkillerimize hukukun geniş bir alanında danışmanlık ve dava takibi hizmeti sunuyoruz.

## 7. Çalışma alanları: kesin liste ve sıra

Önceki listenin yerine geçer. Sıra aynen bu; ilk alan ana sayfada ve menüde öne çıkarılacak (rafta ilk kitap, kart vitrininde ilk kart):

1. **Vergi hukuku ve gümrük vergisi** (öne çıkan)
2. Ticaret hukuku
3. Gayrimenkul hukuku
4. Aile hukuku
5. Miras hukuku
6. Fon davaları `[SORULACAK: hangi fon? ör. TMSF, yatırım fonu… Sayfa metni buna göre yazılacak]`
7. SPK mevzuatı (sermaye piyasası hukuku)
8. Sigorta hukuku

Listeden çıkanlar (sayfaları silinecek / menüden kalkacak): sağlık, borçlar ve sözleşmeler, icra ve iflas, tüketici, ceza, deniz hukuku.
Spor hukuku: **ayrı çalışma alanı olarak eklenmeyecek** (teyit edildi).

**Dil kuralı (reklam yasağı):** Müşteri metninde "uzmanlığımız" diyor, ama sitede **"uzman", "uzmanlık" kelimelerini kullanma.** Başlık: "Çalışma Alanları", öne çıkan alan için "Öncelikli çalışma alanımız". "Her konuda danışmanlık" yerine "hukukun geniş bir alanında danışmanlık".

Raf (Revizyon 4 kitap sırtları): 8 kitap, yukarıdaki sırayla. Vergi ve gümrük kitabı en kalın ve hafif öne çekilmiş dursun.

## 8. Arabuluculuk sayfası (kesin bilgiler)

- Sicil no: **45886**
- Sicile kayıt tarihi: **09 Ocak 2025**
- Kurum: **T.C. Adalet Bakanlığı Hukuk İşleri Genel Müdürlüğü Arabuluculuk Daire Başkanlığı**
- İletişim: Büro bilgileri geçerli (ayrı adres/telefon yok).
- Arabuluculuk hizmeti verilen uyuşmazlık türleri: Bölüm 7'deki çalışma alanlarıyla aynı.

Dikkat: "Uzman arabulucu" ifadesi yalnızca Adalet Bakanlığı uzmanlık siciline kayıtlıysa kullanılabilir; belge gelene kadar **kullanma.** Bölüm başlığı: "Arabuluculuk hizmeti verdiğimiz uyuşmazlıklar".

Sayfaya sicil bilgisini bir "katalog kartı" (Revizyon 4 bileşeni) içinde göster:
```
ARABULUCU SİCİLİ
No. 45886 · Kayıt: 09.01.2025
T.C. Adalet Bakanlığı
Hukuk İşleri Genel Müdürlüğü
Arabuluculuk Daire Başkanlığı
```

## 9. Ekip: Av. Tuğba [YENİ SOYADI] (kesin biyografi)

Biyografi Tuğba Hanım'a ait (teyit edildi). Evlendiği için soyadı değişti: eski "Siner" soyadı sitede hiçbir yerde kalmasın. Yeni soyadı gelene kadar `Tuğba [Soyadı]` yer tutucusunu kullan; dosya adı ve URL'de geçici olarak `tugba` yaz (`/ekip/tugba/`, `assets/images/ekip/tugba.webp`).

**Unvan satırı:** Av. Tuğba [Soyadı] · İş birliği yapan avukat
**Biyografi (TR):**
> 2018 yılında İstanbul Üniversitesi Hukuk Fakültesi'nden mezun oldu. Yasal stajını Yücel Ayten Hukuk Bürosu'nda tamamlayarak Ocak 2020'de avukatlık ruhsatını aldı. 2023 yılında Manisa'da kendi hukuk ofisini kurdu; Yücel Ayten Hukuk Bürosu ile iş birliği içinde çalışmalarını sürdürüyor.

- Baro: **Manisa Barosu**, sicil no `[SORULACAK]`
- Diller: Türkçe, İngilizce
- Eski LinkedIn kaynaklı "2017 mezun / 2018'den bu yana büroda avukat" bilgisini her yerden kaldır.
- Fotoğraf: Burcu hazırlayacak. Gelene kadar Revizyon 1'deki yer tutucu kalsın.

Yeni ekip üyesi: bilgi yok, Revizyon 1'deki yer tutucu aynen kalır.

## 10. Yapılacaklar sırası

1. Bölüm 1–3: alt bilgi, İletişim sayfası, form, statik harita.
2. Bölüm 5–9: Hakkımızda, Yücel Ayten sayfası, Arabuluculuk, Tuğba [Soyadı], çalışma alanları sayfaları (yeni liste ve sıra, kaldırılanları sil).
3. Bölüm 4: Polylang ve İngilizce sayfalar.
4. Bölüm 11'deki açık soruların her biri sitede bir yer tutucu olarak dursun; bitince yer tutucuların listesini bana göster.
5. Sitede "uzman" kelimesi kalmadığını ara ve raporla (`grep -ri "uzman"`).

## 11. Açık sorular (Yücel Bey'e sorulacak)

Cevaplar gelince bir sonraki revizyonda işlenecek. O zamana kadar ilgili yerlerde yer tutucu kalsın.

**Ekip**
1. Tuğba Hanım'ın yeni soyadı nedir?
2. Tuğba Hanım'ın Manisa Barosu sicil numarası nedir?
3. Yeni ekip üyesinin bilgileri (ad, unvan, mezuniyet, baro/sicil, fotoğraf) ne zaman gelecek?

**İçerik**
4. "Fon davaları" hangi fonla ilgili (ör. TMSF, yatırım fonu)? Sayfa metni buna göre yazılacak.
5. Spor hukuku ve vergi hukuku üyeliği hangi kurumda (dernek, komisyon, baro kurulu)? Tam adı nedir?
6. İletişim formu mesajları hangi adrese gelsin: yucelayten@gmail.com mu, av.yucelayten@gmail.com mu?
7. Arabuluculukta Adalet Bakanlığı uzmanlık siciline kayıt (uzman arabulucu belgesi) var mı?

**KVKK ve ölçüm** (ayrıntılar "KVKK ve Çerez Metinleri" belgesinde)
8. Ziyaret istatistiği için Google Analytics mi kullanılsın, yoksa yurt dışına veri gönderen bir hizmet olmadığı için sitenin kendi sunucusunda çalışan çerezsiz bir araç (WP Statistics / Matomo) mı?
9. Google Analytics ve Gmail için yurt dışı aktarım güvencesi (standart sözleşme ve KVKK'ya bildirim) nasıl sağlanacak?
10. Hosting sunucusu hangi ülkede? (Hosting firmasına sorulacak.)
11. İletişim formu kayıtları ne kadar süre saklansın (taslakta 2 yıl)?

Not: Google Ads kurulmayacak (reklam yasağı). Reklam/remarketing etiketi eklenmeyecek.
