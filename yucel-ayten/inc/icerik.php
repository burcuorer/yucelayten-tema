<?php
/**
 * İçerik verisi: menü, çalışma alanları, ekip, kurulumda oluşturulan sayfalar.
 *
 * Buradaki metinler yalnızca İLK KURULUMDA sayfalara yazılır; sonrasında
 * WordPress panelinden düzenlenir. Raf görünümü (cilt rengi, boyu) buradan gelir.
 * Tüm metinler TBB Reklam Yasağı Yönetmeliği'ne uygun, bilgilendirici ve
 * nötrdür; yayından önce Yücel Bey'in onayına tabidir.
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

/** Ana menü: [etiket, yol]. */
function yat_menu() {
	return array(
		array( 'Ana Sayfa', '/' ),
		array( 'Hakkımızda', '/hakkimizda/' ),
		array( 'Ekip', '/ekip/' ),
		array( 'Çalışma Alanları', '/calisma-alanlari/' ),
		array( 'Arabuluculuk', '/arabuluculuk/' ),
		array( 'Makaleler', '/makaleler/' ),
		array( 'İletişim', '/iletisim/' ),
	);
}

/**
 * Çalışma alanları. Anahtar = sayfa kısa adı (slug) = makale kategorisi.
 * deri/etiket: assets/images/doku/deri-*.jpg · h/w: cilt boyu (px) · s: yatay etiketin iki satırı.
 * Vergi, ceza ve deniz hukuku müşteri onayı bekliyor; eklenmedi.
 */
function yat_alanlar() {
	return array(
		'saglik-hukuku'          => array(
			'ad'     => 'Sağlık Hukuku',
			's'      => array( 'Sağlık', 'Hukuku' ),
			'deri'   => 'lacivert', 'etiket' => 'bordo', 'h' => 338, 'w' => 74,
			'one'    => true,
			'gorsel' => 'alan-saglik-hukuku.jpg',
			'kisa'   => 'Sağlık hizmetlerinden doğan hukuki ilişkiler, hasta hakları ve sağlık kuruluşlarına ilişkin mevzuat.',
			'liste'  => array( 'Tıbbi uygulamadan doğan tazminat talepleri', 'Hasta hakları ve aydınlatılmış onam', 'Sağlık kuruluşlarının mevzuata uyumu ve sözleşmeleri', 'Sağlık meslek mensuplarına hukuki danışmanlık' ),
		),
		'sigorta-hukuku'         => array(
			'ad'     => 'Sigorta Hukuku',
			's'      => array( 'Sigorta', 'Hukuku' ),
			'deri'   => 'kahve', 'etiket' => 'yesil', 'h' => 318, 'w' => 70,
			'one'    => true,
			'gorsel' => 'alan-sigorta-hukuku.jpg',
			'kisa'   => 'Sigorta sözleşmelerinden doğan hak ve yükümlülükler, tazminat talepleri ve sigorta şirketleriyle yürütülen süreçler.',
			'liste'  => array( 'Poliçe ve genel şartların incelenmesi', 'Hasar ve tazminat taleplerinin takibi', 'Rücu davaları', 'Sigorta Tahkim Komisyonu başvuruları' ),
		),
		'borclar-ve-sozlesmeler' => array(
			'ad'     => 'Borçlar ve Sözleşmeler',
			's'      => array( 'Borçlar', 'Sözleşmeler' ),
			'deri'   => 'bordo', 'etiket' => 'lacivert', 'h' => 300, 'w' => 82,
			'gorsel' => 'alan-borclar-sozlesmeler.jpg',
			'kisa'   => 'Sözleşmelerin hazırlanması, incelenmesi ve sözleşmeden doğan uyuşmazlıklar.',
			'liste'  => array( 'Sözleşme hazırlama ve inceleme', 'Alacak ve tazminat davaları', 'İhtarname ve sulh görüşmeleri' ),
		),
		'ticaret-ve-sirketler'   => array(
			'ad'     => 'Ticaret ve Şirketler',
			's'      => array( 'Ticaret', 'Şirketler' ),
			'deri'   => 'yesil', 'etiket' => 'bordo', 'h' => 326, 'w' => 72,
			'gorsel' => 'alan-ticaret-sirketler.jpg',
			'kisa'   => 'Şirket kuruluşu, ortaklık ilişkileri ve ticari uyuşmazlıklarda danışmanlık ve dava takibi.',
			'liste'  => array( 'Şirket kuruluşu ve esas sözleşme değişiklikleri', 'Genel kurul ve ortaklar arası uyuşmazlıklar', 'Ticari sözleşmeler ve alacak davaları' ),
		),
		'icra-ve-iflas'          => array(
			'ad'     => 'İcra ve İflas',
			's'      => array( 'İcra', 'İflas' ),
			'deri'   => 'taba', 'etiket' => 'lacivert', 'h' => 282, 'w' => 64,
			'gorsel' => 'alan-icra-iflas.jpg',
			'kisa'   => 'Alacakların icra yoluyla takibi ve icra hukukundan doğan uyuşmazlıklar.',
			'liste'  => array( 'İlamlı ve ilamsız takipler', 'İtirazın iptali ve menfi tespit davaları', 'Haciz ve satış süreçleri' ),
		),
		'gayrimenkul-ve-imar'    => array(
			'ad'     => 'Gayrimenkul ve İmar',
			's'      => array( 'Gayrimenkul', 'İmar' ),
			'deri'   => 'kahve', 'etiket' => 'bordo', 'h' => 310, 'w' => 84,
			'gorsel' => 'alan-gayrimenkul-imar.jpg',
			'kisa'   => 'Taşınmaz mülkiyeti, kira ilişkileri ve imar mevzuatından doğan uyuşmazlıklar.',
			'liste'  => array( 'Tapu iptali ve tescil davaları', 'Kira tespit ve tahliye süreçleri', 'Kat mülkiyetinden doğan uyuşmazlıklar', 'İmar mevzuatı ve kültür varlıklarının korunmasına ilişkin işlemler' ),
		),
		'miras'                  => array(
			'ad'     => 'Miras',
			's'      => array( 'Miras', '' ),
			'deri'   => 'bordo', 'etiket' => 'yesil', 'h' => 272, 'w' => 60,
			'gorsel' => 'alan-miras.jpg',
			'kisa'   => 'Mirasçılık belgesi, vasiyetname ve mirasın paylaşımı.',
			'liste'  => array( 'Mirasçılık belgesi', 'Vasiyetname düzenlenmesi ve iptali', 'Ortaklığın giderilmesi', 'Tenkis davaları' ),
		),
		'tuketici'               => array(
			'ad'     => 'Tüketici',
			's'      => array( 'Tüketici', '' ),
			'deri'   => 'lacivert', 'etiket' => 'taba', 'h' => 294, 'w' => 66,
			'yasli'  => true,
			'gorsel' => 'alan-tuketici.jpg',
			'kisa'   => 'Tüketici işlemlerinden doğan uyuşmazlıklar ve tüketici hakem heyeti başvuruları.',
			'liste'  => array( 'Ayıplı mal ve hizmetten doğan talepler', 'Tüketici hakem heyeti başvuruları', 'Tüketici mahkemelerindeki davalar' ),
		),
	);
}

/** Sonradan panelden eklenen bir alan için varsayılan cilt görünümü. */
function yat_alan_gorunum( $slug, $sira ) {
	$alanlar = yat_alanlar();
	if ( isset( $alanlar[ $slug ] ) ) {
		return $alanlar[ $slug ];
	}
	$deriler = array( 'lacivert', 'kahve', 'bordo', 'yesil', 'taba' );
	return array(
		'ad'     => '',
		's'      => array( '', '' ),
		'deri'   => $deriler[ $sira % 5 ],
		'etiket' => $deriler[ ( $sira + 2 ) % 5 ],
		'h'      => 280 + ( $sira * 17 ) % 56,
		'w'      => 62 + ( $sira * 7 ) % 20,
		'gorsel' => 'alan-' . $slug . '.jpg',
		'kisa'   => '',
		'liste'  => array(),
	);
}

/** Ekip. Anahtar = sayfa kısa adı. Görsel yoksa siluet gösterilir. */
function yat_ekip() {
	return array(
		'yucel-ayten' => array(
			'ad'      => 'Av. Yücel Ayten',
			'unvan'   => 'Kurucu Avukat · Arabulucu',
			'gorsel'  => 'yucel-ayten-portre-ofis.jpg',
			'buyuk'   => 'yucel-ayten-portre-kutuphane.jpg',
			'alt'     => 'Av. Yücel Ayten, bürosunda',
			'icerik'  => array(
				'Marmara Üniversitesi Hukuk Fakültesi\'nden [bilgi anahtar="yucel_mezuniyet"] yılında mezun oldu. 1990 yılından bu yana İstanbul\'da serbest avukat olarak çalışıyor.',
				'Sağlık hukuku ve sigorta hukuku başta olmak üzere borçlar ve sözleşmeler, ticaret ve şirketler, icra ve gayrimenkul hukuku alanlarında danışmanlık ve dava takibi yürütüyor. 2025 yılından bu yana arabulucu olarak da görev yapıyor.',
				'[bilgi anahtar="baro"] Barosu Sicil No: [bilgi anahtar="yucel_baro_sicil"] · Arabulucu Sicil No: [bilgi anahtar="arabulucu_sicil"]',
			),
		),
		'tugba-siner' => array(
			'ad'      => 'Av. Tuğba Siner',
			'unvan'   => 'Avukat',
			'gorsel'  => 'ekip-tugba-siner.jpg',
			'alt'     => 'Av. Tuğba Siner',
			'icerik'  => array(
				'2017 yılında İstanbul Üniversitesi Hukuk Fakültesi\'nden mezun oldu. 2018 yılından bu yana Yücel Ayten Hukuk Bürosu\'nda avukat olarak çalışıyor. [Çalıştığı alanlar.]',
				'[bilgi anahtar="baro"] Barosu Sicil No: [bilgi anahtar="tugba_baro_sicil"]',
			),
		),
		'yeni-uye'    => array(
			'ad'      => '[Ad Soyad]',
			'unvan'   => '[Avukat / Stajyer Avukat]',
			'gorsel'  => 'ekip-yeni-uye.jpg',
			'alt'     => 'Fotoğraf bekleniyor',
			'bos'     => true,
			'icerik'  => array(
				'[Yıl] yılında [Üniversite] Hukuk Fakültesi\'nden mezun oldu. [Yıl] yılından bu yana Yücel Ayten Hukuk Bürosu\'nda çalışıyor. [Çalıştığı alanlar.]',
			),
		),
	);
}

/* ---------------------------------------------------------------------------
 * Blok işaretleme yardımcıları (kurulumda sayfa içeriği yazmak için)
 * ------------------------------------------------------------------------- */
function yat_b_p( $metin ) {
	return "<!-- wp:paragraph -->\n<p>" . $metin . "</p>\n<!-- /wp:paragraph -->\n\n";
}
function yat_b_giris( $metin ) {
	return "<!-- wp:paragraph {\"className\":\"giris-metni\"} -->\n<p class=\"giris-metni\">" . $metin . "</p>\n<!-- /wp:paragraph -->\n\n";
}
function yat_b_h( $metin, $seviye = 2 ) {
	$ozellik = 2 === $seviye ? '' : ' {"level":' . (int) $seviye . '}';
	return '<!-- wp:heading' . $ozellik . " -->\n<h" . $seviye . ' class="wp-block-heading">' . $metin . '</h' . $seviye . ">\n<!-- /wp:heading -->\n\n";
}
function yat_b_liste( $maddeler, $sinif = '' ) {
	$ozellik = $sinif ? ' {"className":"' . $sinif . '"}' : '';
	$cikti   = '<!-- wp:list' . $ozellik . " -->\n<ul class=\"wp-block-list" . ( $sinif ? ' ' . $sinif : '' ) . '">';
	foreach ( $maddeler as $m ) {
		$cikti .= "<!-- wp:list-item -->\n<li>" . $m . "</li>\n<!-- /wp:list-item -->";
	}
	return $cikti . "</ul>\n<!-- /wp:list -->\n\n";
}
/** Tema bölümü: silinemeyen, taşınabilen HTML bloğu içinde kısa kod. */
function yat_b_bolum( $kisa_kod ) {
	return "<!-- wp:html {\"lock\":{\"move\":false,\"remove\":true}} -->\n[" . $kisa_kod . "]\n<!-- /wp:html -->\n\n";
}
function yat_b_sss( $sorular ) {
	$cikti = "<!-- wp:group {\"className\":\"sss\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group sss\">";
	foreach ( $sorular as $s ) {
		$cikti .= "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>" . $s[0] . "</summary><!-- wp:paragraph -->\n<p>" . $s[1] . "</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n\n";
	}
	return $cikti . "</div>\n<!-- /wp:group -->\n\n";
}

/**
 * Kurulumda oluşturulacak sayfalar (sıra önemli: üst sayfalar önce).
 *
 * @return array<string,array> yol => [baslik, ust, sablon, icerik, ozet, sira]
 */
function yat_sayfalar() {
	$s = array();

	$s['ana-sayfa'] = array(
		'baslik' => 'Ana Sayfa',
		'icerik' => yat_b_p( 'Bireylere ve kurumlara avukatlık ve hukuki danışmanlık; 2025\'ten bu yana arabuluculuk.' ),
		'ozet'   => 'Bireylere ve kurumlara avukatlık ve hukuki danışmanlık; 2025\'ten bu yana arabuluculuk.',
		'sira'   => 0,
	);

	$s['hakkimizda'] = array(
		'baslik' => 'Hakkımızda',
		'ozet'   => 'Büronun kısa tarihi ve çalışma anlayışı.',
		'sira'   => 1,
		'icerik' =>
			yat_b_giris( 'Yücel Ayten Hukuk Bürosu, Av. Yücel Ayten tarafından 1990 yılında İstanbul\'da kuruldu. Büro, bireylere ve kurumlara avukatlık ve hukuki danışmanlık hizmeti veriyor; 2025 yılından bu yana arabuluculuk alanında da çalışıyor.' )
			. yat_b_bolum( 'yat_zaman_cizelgesi' )
			. yat_b_h( 'Çalışma anlayışı' )
			. yat_b_p( '[Büronun çalışma anlayışını anlatan kısa metin Yücel Bey tarafından yazılacak.]' )
			. yat_b_bolum( 'yat_ofis_galerisi' ),
	);

	$s['ekip'] = array(
		'baslik' => 'Ekip',
		'ozet'   => 'Büronun avukat kadrosu.',
		'sira'   => 2,
		'icerik' => yat_b_bolum( 'yat_portre_sahnesi' ) . yat_b_giris( 'Büronun avukat kadrosu aşağıda yer alıyor. Her profil sayfasında eğitim ve sicil bilgileri bulunur.' ) . yat_b_bolum( 'yat_ekip_kartlari' ),
	);
	$i = 0;
	foreach ( yat_ekip() as $slug => $k ) {
		$icerik = '';
		foreach ( $k['icerik'] as $p ) {
			$icerik .= yat_b_p( $p );
		}
		$s[ 'ekip/' . $slug ] = array(
			'baslik' => $k['ad'],
			'ust'    => 'ekip',
			'sablon' => 'ekip-uye',
			'ozet'   => $k['unvan'],
			'icerik' => $icerik,
			'sira'   => ++$i,
		);
	}

	$s['calisma-alanlari'] = array(
		'baslik' => 'Çalışma Alanları',
		'ozet'   => 'Büronun çalıştığı hukuk alanları.',
		'sira'   => 3,
		'icerik' => yat_b_giris( 'Büronun çalışmalarında sağlık hukuku ve sigorta hukuku öne çıkar. Aşağıdaki fihristte her alan için kısa bir açıklama yer alır.' ) . yat_b_bolum( 'yat_fihrist' ),
	);
	$i = 0;
	foreach ( yat_alanlar() as $slug => $a ) {
		$s[ 'calisma-alanlari/' . $slug ] = array(
			'baslik' => $a['ad'],
			'ust'    => 'calisma-alanlari',
			'sablon' => 'calisma-alani',
			'ozet'   => $a['kisa'],
			'icerik' => yat_b_giris( $a['kisa'] ) . yat_b_h( 'Bu alandaki çalışmalar' ) . yat_b_liste( $a['liste'], 'fihrist-maddeler' ),
			'sira'   => ++$i,
		);
	}

	$s['arabuluculuk'] = array(
		'baslik' => 'Arabuluculuk',
		'ozet'   => 'Arabuluculuk nedir, nasıl işler.',
		'sira'   => 4,
		'icerik' =>
			yat_b_giris( 'Av. Yücel Ayten, 2025 yılından bu yana Yücel Ayten Arabuluculuk Bürosu\'nda arabulucu olarak görev yapıyor.' )
			. yat_b_h( 'Arabuluculuk nedir' )
			. yat_b_p( 'Arabuluculuk, tarafların uyuşmazlıklarını tarafsız ve bağımsız bir arabulucunun katılımıyla görüşerek kendilerinin çözmeye çalıştıkları bir yöntemdir (6325 sayılı Hukuk Uyuşmazlıklarında Arabuluculuk Kanunu). Arabulucu karar vermez; tarafların iletişim kurmasına ve çözüm üretmesine yardımcı olur.' )
			. yat_b_h( 'Zorunlu ve isteğe bağlı arabuluculuk' )
			. yat_b_p( 'Bazı uyuşmazlıklarda dava açmadan önce arabulucuya başvurmak dava şartıdır. Kanunda sayılan başlıca örnekler şunlardır:' )
			. yat_b_liste( array( 'İşçi ve işveren arasındaki bazı alacak ve tazminat talepleri ile işe iade talepleri', 'Konusu bir miktar paranın ödenmesi olan ticari alacak ve tazminat talepleri', 'Belirli parasal sınırın üzerindeki tüketici uyuşmazlıkları', 'Kira ilişkisinden, ortaklığın giderilmesinden, kat mülkiyetinden ve komşu hukukundan doğan uyuşmazlıklar' ) )
			. yat_b_p( 'Tarafların üzerinde serbestçe tasarruf edebileceği diğer özel hukuk uyuşmazlıklarında ise arabuluculuğa dava açılmadan önce ya da dava sürerken isteğe bağlı olarak başvurulabilir. Kapsam mevzuat değişikliklerine göre güncellenir.' )
			. yat_b_h( 'Süreç nasıl işler' )
			. yat_b_bolum( 'yat_surec' )
			. yat_b_h( 'Arabulucu bilgileri' )
			. yat_b_bolum( 'yat_arabulucu_bilgileri' )
			. yat_b_h( 'Sık sorulan sorular' )
			. yat_b_sss(
				array(
					array( 'Arabulucu karar verir mi?', 'Hayır. Arabulucu tarafsızdır; tarafların iletişim kurmasına ve kendi çözümlerini bulmalarına yardımcı olur, karar vermez.' ),
					array( 'Görüşmeler gizli midir?', 'Taraflar aksini kararlaştırmadıkça, süreç kapsamında sunulan bilgi ve belgeler gizli tutulur.' ),
					array( 'Anlaşma belgesinin hukuki sonucu nedir?', 'Taraflar, avukatları ve arabulucu tarafından birlikte imzalanan anlaşma belgesi, ayrıca icra edilebilirlik şerhi gerekmeksizin ilam niteliğinde belge sayılır.' ),
					array( 'Anlaşma sağlanamazsa ne olur?', 'Son tutanak düzenlenir ve taraflar dava yoluna başvurabilir. Zorunlu arabuluculukta bu tutanak dava açarken sunulur.' ),
					array( 'Arabuluculuğa avukatla katılmak zorunlu mu?', 'Hayır. Taraflar görüşmelere kendileri katılabilir ya da avukatlarıyla birlikte katılabilir.' ),
				)
			)
			. yat_b_p( '<em>Bu sayfadaki bilgiler genel bilgilendirme amaçlıdır; hukuki görüş niteliği taşımaz.</em>' ),
	);

	$s['makaleler'] = array(
		'baslik' => 'Makaleler',
		'ozet'   => 'Hukuki bilgilendirme yazıları.',
		'sira'   => 5,
		'icerik' => '',
	);

	$s['iletisim'] = array(
		'baslik' => 'İletişim',
		'ozet'   => 'Adres, telefon ve iletişim formu.',
		'sira'   => 6,
		'icerik' => yat_b_giris( 'Bilgi almak veya görüşme planlamak için telefonla ya da aşağıdaki formla ulaşabilirsiniz.' ) . yat_b_bolum( 'yat_iletisim' ),
	);

	$yasal = array(
		'kvkk'              => array( 'KVKK Aydınlatma Metni', '[KVKK Aydınlatma Metni Yücel Bey tarafından sağlanacak.]' ),
		'cerez-politikasi'  => array( 'Çerez Politikası', '[Çerez Politikası metni Yücel Bey tarafından sağlanacak.]' ),
		'yasal-uyari'       => array( 'Yasal Uyarı', '[Yasal Uyarı metni Yücel Bey tarafından sağlanacak.]' ),
	);
	$i = 10;
	foreach ( $yasal as $slug => $y ) {
		$s[ $slug ] = array(
			'baslik' => $y[0],
			'sablon' => 'sade',
			'icerik' => yat_b_p( $y[1] ),
			'sira'   => $i++,
		);
	}

	return $s;
}

/** Kurulumda eklenen yer tutucu yazılar. */
function yat_ornek_yazilar() {
	$govde = yat_b_p( '[Bu yazının metni Yücel Bey tarafından hazırlanacak.]' )
		. yat_b_p( 'Bu yazı, makale sayfasının düzenini göstermek için eklenmiş geçici bir metindir. Gerçek yazı eklendiğinde bu yazı silinebilir.' );
	return array(
		array( 'Yer tutucu yazı: Tıbbi müdahalede aydınlatılmış onam', 'saglik-hukuku', $govde ),
		array( 'Yer tutucu yazı: Sigorta tazminatı başvurusunda temel adımlar', 'sigorta-hukuku', $govde ),
		array( 'Yer tutucu yazı: Kira uyuşmazlıklarında arabuluculuk', 'gayrimenkul-ve-imar', $govde ),
	);
}
