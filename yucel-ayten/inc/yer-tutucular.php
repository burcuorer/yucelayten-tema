<?php
/**
 * YER TUTUCULAR — sitedeki tüm eksik bilgiler BURADA toplanır.
 *
 * Bilgi geldiğinde yalnızca bu dosyadaki değeri değiştirin; değer sitede her
 * kullanıldığı yerde (alt bilgi, ekip sayfaları, arabuluculuk, iletişim) güncellenir.
 *
 * - Köşeli parantezle başlayan değerler "[...]" yer tutucu sayılır ve sitede
 *   sarı vurguyla gösterilir (YAT_YER_TUTUCU_VURGU).
 * - Boş bırakılan değer ('') sitede hiç gösterilmez (ör. e-posta, KEP).
 * - Sayfa metinlerinde kullanım:  [bilgi anahtar="baro_sicil"]
 *
 * Sayfa içeriğine doğrudan yazılmış yer tutucular (WordPress panelinden düzenlenir):
 * - Ekip > Yeni Üye sayfası: başlık "[Ad Soyad]", özet "[Avukat / Stajyer Avukat]", biyografi metni.
 * - Ekip > Tuğba: yeni soyadı "[Soyadı]" ve Manisa Barosu sicil no.
 * - Çalışma Alanları > Fon Davaları: kapsam metni.
 * - Hakkımızda: "Çalışma anlayışı" metni.
 * - KVKK, Çerez Politikası, Yasal Uyarı sayfalarının metinleri.
 * - Makaleler: 3 adet "Yer tutucu yazı".
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

/** Yer tutucular sitede vurgulansın mı? Yayından önce gerçek bilgiler girilince false yapılabilir. */
if ( ! defined( 'YAT_YER_TUTUCU_VURGU' ) ) {
	define( 'YAT_YER_TUTUCU_VURGU', true );
}

/**
 * Tüm büro bilgileri.
 *
 * @return array<string,string>
 */
function yat_bilgiler() {
	$bilgiler = array(
		// Büro (teyitli).
		'buro_adi'           => 'Yücel Ayten Hukuk Bürosu',
		'arabuluculuk_adi'   => 'Yücel Ayten Arabuluculuk Bürosu',
		'kurulus_yili'       => '1990',
		'telefon'            => '0212 296 59 39',
		'telefon_link'       => '+902122965939',
		'adres_1'            => 'Abide-i Hürriyet Cad. No: 177',
		'adres_2'            => 'Abide Palas Apt., Kat 2, Daire 8',
		'adres_3'            => '34381 Şişli / İstanbul',
		'ulasim'             => 'M2 ve M7 metro hatları · Şişli durağına yaklaşık 60 m',
		'harita_url'         => 'https://yandex.com.tr/maps/org/yucel_ayten_hukuk_burosu/96076611568/',

		// Revizyon 5 ile teyit edildi (18.12.2026).
		'baro'               => 'İstanbul',
		'yucel_baro_sicil'   => '16934',
		'yucel_mezuniyet'    => '1989',
		'arabulucu_sicil'    => '45886',
		'arabulucu_kayit'    => '09.01.2025',
		'arabulucu_kurum'    => 'T.C. Adalet Bakanlığı Hukuk İşleri Genel Müdürlüğü Arabuluculuk Daire Başkanlığı',
		'tugba_ad'           => 'Av. Tuğba [Soyadı]',
		'tugba_baro'         => 'Manisa',
		'tugba_baro_sicil'   => '[Sicil no]',
		'calisma_saatleri'   => 'Pazartesi – Cuma, 09.00 – 18.00',
		'cep'                => '0532 243 79 27',
		'cep_link'           => '+905322437927',
		'faks'               => '0212 291 07 27',
		'eposta'             => 'yucelayten@gmail.com',
		'eposta_2'           => 'av.yucelayten@gmail.com',
		'kep'                => 'yucel.ayten.1@hs01.kep.tr',
		'vergi'              => 'Şişli Vergi Dairesi · 1250026400',

		// İletişim formu mesajlarının gideceği adres. Boşsa WordPress yönetici e-postası kullanılır.
		// Gerçek adres repoya yazılmaz; panelden yönetici e-postası ayarlanır.
		'form_alici'         => '',
	);

	/** Gerekirse bir eklentiden değiştirilebilsin. */
	return apply_filters( 'yat_bilgiler', $bilgiler );
}

/**
 * Tek bir bilgiyi ham olarak döndürür.
 *
 * @param string $anahtar Bilgi anahtarı.
 * @return string
 */
function yat_bilgi( $anahtar ) {
	$bilgiler = yat_bilgiler();
	return isset( $bilgiler[ $anahtar ] ) ? (string) $bilgiler[ $anahtar ] : '';
}

/**
 * Değer bir yer tutucu mu?
 *
 * @param string $deger Değer.
 * @return bool
 */
function yat_yer_tutucu_mu( $deger ) {
	return '' !== $deger && '[' === substr( $deger, 0, 1 );
}

/**
 * Bilgiyi HTML olarak (yer tutucuysa vurgulu) döndürür.
 *
 * @param string $anahtar Bilgi anahtarı.
 * @return string
 */
function yat_bilgi_html( $anahtar ) {
	$deger = yat_bilgi( $anahtar );
	if ( '' === $deger ) {
		return '';
	}
	if ( YAT_YER_TUTUCU_VURGU && yat_yer_tutucu_mu( $deger ) ) {
		return '<span class="yer-tutucu" title="Bilgi bekleniyor">' . esc_html( $deger ) . '</span>';
	}
	return esc_html( $deger );
}

/**
 * [bilgi anahtar="..."] kısa kodu.
 */
add_shortcode(
	'bilgi',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'anahtar' => '' ), $atts, 'bilgi' );
		return yat_bilgi_html( sanitize_key( $atts['anahtar'] ) );
	}
);

/**
 * Sayfa metinlerinde elle yazılmış "[...]" yer tutucularını da vurgular
 * (ör. "[Ad Soyad]", "[Çalıştığı alanlar.]"). Kısa kodlara dokunmaz.
 */
add_filter(
	'the_content',
	function ( $icerik ) {
		if ( ! YAT_YER_TUTUCU_VURGU || is_admin() ) {
			return $icerik;
		}
		// Yalnızca Türkçe büyük harf, —, yıl/ad gibi yer tutucu kalıpları: [Ad Soyad], [yıl], [—], [Çalıştığı alanlar.]
		return preg_replace(
			'/(?<![\w"=])(?<!bekleniyor">)\[((?:—|yıl|Yıl|[A-ZÇĞİÖŞÜ][^\[\]<>\n]{1,140}))\](?![\w"])/u',
			'<span class="yer-tutucu" title="Bilgi bekleniyor">[$1]</span>',
			$icerik
		);
	},
	20 // Kısa kodlardan (11) sonra.
);
