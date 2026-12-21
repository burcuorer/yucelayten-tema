<?php
/**
 * Tema bölümleri (kısa kodlar).
 *
 * Şablonlarda ve sayfa içeriklerinde "Özel HTML" bloğu içinde kullanılır:
 * [yat_ust_bilgi] [yat_alt_bilgi] [yat_acilis] [yat_raf] [yat_fihrist]
 * [yat_arabuluculuk_karti] [yat_ekip_kartlari] [yat_portre_sahnesi]
 * [yat_son_makaleler] [yat_makale_listesi] [yat_iletisim_seridi] [yat_iletisim]
 * [yat_zaman_cizelgesi] [yat_ofis_galerisi] [yat_surec] [yat_arabulucu_bilgileri]
 * [yat_sayfa_basligi] [yat_kisi_profili] [yat_alan_bandi] [yat_alan_yazilari]
 *
 * Her bölüm, ihtiyaç duyduğu hareket modülünü kendisi yükler (yat_js).
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

/* ===========================================================================
 * Yardımcılar
 * ========================================================================= */

/** Hareket modülünü kuyruğa ekler (inc/kafa.php'de kayıtlı). */
function yat_js( $modul ) {
	wp_enqueue_script( 'yat-' . $modul );
}

/** Logo SVG'sini satır içi döndürür (currentColor ile CSS'ten renklenir). */
function yat_svg( $dosya, $onek ) {
	static $onbellek = array();
	$anahtar = $dosya . '|' . $onek;
	if ( isset( $onbellek[ $anahtar ] ) ) {
		return $onbellek[ $anahtar ];
	}
	$yol = YAT_DIZIN . '/assets/images/logo/' . $dosya;
	if ( ! file_exists( $yol ) ) {
		return '';
	}
	$svg = (string) file_get_contents( $yol ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$svg = preg_replace( '#<\?xml[^>]*>#', '', $svg );
	$svg = preg_replace( '#<title[^>]*>.*?</title>#s', '', $svg );
	$svg = str_replace( 'role="img" aria-labelledby="t"', 'aria-hidden="true" focusable="false"', $svg );
	$svg = preg_replace( '/\bid="([^"]+)"/', 'id="' . $onek . '-$1"', $svg );
	$svg = preg_replace( '/url\(#([^)]+)\)/', 'url(#' . $onek . '-$1)', $svg );
	$svg = preg_replace( '/href="#([^"]+)"/', 'href="#' . $onek . '-$1"', $svg );
	$onbellek[ $anahtar ] = trim( $svg );
	return $onbellek[ $anahtar ];
}

/** "§ 03 · Çalışma Alanları" folio satırı. */
function yat_folio( $no, $etiket, $ek = '' ) {
	return '<p class="folio"><span class="folio-no">' . esc_html( $no ) . '</span><span class="ust-baslik">' . esc_html( $etiket ) . '</span>' . ( $ek ? '<span class="folio-ek">' . $ek . '</span>' : '' ) . '</p>';
}

/** Menüdeki sırasına göre "§ 0N". */
function yat_sayfa_no( $slug ) {
	foreach ( yat_menu() as $i => $m ) {
		if ( trim( $m[1], '/' ) === $slug ) {
			return '§ ' . str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
		}
	}
	return '§';
}

function yat_roma( $n ) {
	$r = array( 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII', 'XIII', 'XIV', 'XV', 'XVI', 'XVII', 'XVIII', 'XIX', 'XX' );
	return $r[ $n - 1 ] ?? (string) $n;
}

/** Deterministik "rastgele" (0–1): her yüklemede aynı. */
function yat_rnd( $i, $s ) {
	$x = sin( $i * 12.9898 + $s * 78.233 ) * 43758.5453;
	return abs( $x - floor( $x ) );
}

/** Bir üst sayfanın yayımlanmış alt sayfaları (menü sırasıyla). */
function yat_alt_sayfalar( $ust_yol ) {
	$ust = get_page_by_path( $ust_yol );
	if ( ! $ust ) {
		return array();
	}
	return get_pages(
		array(
			'parent'      => $ust->ID,
			'sort_column' => 'menu_order,post_title',
			'post_status' => 'publish',
		)
	);
}

/** Sayfanın düz metin özeti (özet alanı yoksa içerikten). */
function yat_ozet( $post, $kelime = 26 ) {
	$ozet = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	return wp_trim_words( $ozet, $kelime, '…' );
}

/** Raftaki ciltlerin verisi: panelden eklenen alan sayfaları + tema görünümü. */
function yat_alan_kitaplari() {
	$sayfalar = yat_alt_sayfalar( 'calisma-alanlari' );
	$kitaplar = array();
	if ( $sayfalar ) {
		foreach ( $sayfalar as $i => $p ) {
			$g          = yat_alan_gorunum( $p->post_name, $i );
			$baslik     = get_the_title( $p );
			$kitaplar[] = array_merge(
				$g,
				array(
					'slug' => $p->post_name,
					'ad'   => $baslik,
					'kisa' => has_excerpt( $p ) ? get_the_excerpt( $p ) : ( $g['kisa'] ?: yat_ozet( $p, 18 ) ),
					'url'  => get_permalink( $p ),
					'id'   => $p->ID,
				)
			);
		}
	} else {
		foreach ( yat_alanlar() as $slug => $g ) {
			$kitaplar[] = array_merge( $g, array( 'slug' => $slug, 'url' => home_url( '/calisma-alanlari/' . $slug . '/' ), 'id' => 0 ) );
		}
	}
	foreach ( $kitaplar as $i => &$k ) {
		if ( empty( $k['s'][0] ) ) {
			$parca   = preg_split( '/\s+(ve\s+)?/u', $k['ad'], 2 );
			$k['s']  = array( $parca[0], $parca[1] ?? '' );
		}
		$k['no']   = $i + 1;
		$k['roma'] = yat_roma( $i + 1 );
	}
	unset( $k );
	return $kitaplar;
}

/** Deri doku URL'si. */
function yat_deri( $renk ) {
	return yat_gorsel_url( 'doku/deri-' . $renk . '.jpg' );
}

/* ===========================================================================
 * A2 · A3 — Başlık ve "kitap kapağı" menü
 * ========================================================================= */
add_shortcode(
	'yat_ust_bilgi',
	function () {
		yat_js( 'header' );
		yat_js( 'menu' );
		$istek = '/' . trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ), '/' ) . '/'; // phpcs:ignore
		$istek = str_replace( '//', '/', $istek );
		$liste = '';
		$kapak = '';
		foreach ( yat_menu() as $i => $m ) {
			$yol    = $m[1];
			$aktif  = ( '/' === $yol ) ? ( '/' === $istek ) : ( 0 === strpos( $istek, $yol ) );
			if ( '/makaleler/' === $yol && ( is_singular( 'post' ) || is_category() ) ) {
				$aktif = true;
			}
			$akim   = $aktif ? ' aria-current="page"' : '';
			$url    = esc_url( home_url( $yol ) );
			$liste .= '<li><a href="' . $url . '"' . $akim . '>' . esc_html( $m[0] ) . '</a></li>';
			$kapak .= '<li style="--i:' . $i . '"><a href="' . $url . '"' . $akim . '><span>§ ' . str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) . '</span><em>' . esc_html( $m[0] ) . '</em></a></li>';
		}
		$tel = yat_bilgi( 'telefon' );
		ob_start();
		?>
<header class="ust" id="ust" data-ust>
	<div class="kap ust-ic">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Yücel Ayten Hukuk Bürosu, ana sayfa"><?php echo yat_svg( 'yucel-ayten-amblem.svg', 'amblem' ); // phpcs:ignore ?></a>
		<nav class="ust-menu" aria-label="Ana menü"><ul><?php echo $liste; // phpcs:ignore ?></ul></nav>
		<div class="ust-sag">
			<a class="ust-tel" href="tel:<?php echo esc_attr( yat_bilgi( 'telefon_link' ) ); ?>"><?php echo esc_html( $tel ); ?></a>
			<button class="menu-dugme" type="button" aria-expanded="false" aria-controls="kapak-menu" data-menu-dugme>
				<span class="menu-yazi">Menü</span><span class="hamburger" aria-hidden="true"><i></i><i></i></span>
			</button>
		</div>
	</div>
</header>
<div class="perde" data-perde></div>
<nav class="kapak" id="kapak-menu" aria-label="Menü" data-kapak>
	<ol><?php echo $kapak; // phpcs:ignore ?></ol>
	<p class="kapak-alt"><?php echo esc_html( yat_bilgi( 'adres_1' ) ); ?>, Şişli / İstanbul<br><a href="tel:<?php echo esc_attr( yat_bilgi( 'telefon_link' ) ); ?>"><?php echo esc_html( $tel ); ?></a></p>
</nav>
		<?php
		return ob_get_clean();
	}
);

/* ===========================================================================
 * A7 · A8 — Alt bilgi ve yukarı dön ayracı
 * ========================================================================= */
add_shortcode(
	'yat_alt_bilgi',
	function () {
		yat_js( 'reveal' );
		ob_start();
		?>
<div class="ebru-ayrac" role="presentation"></div>
<footer class="alt" id="alt">
	<div class="kap">
		<div class="alt-logo" data-maske><?php echo yat_svg( 'yucel-ayten-logo.svg', 'altlogo' ); // phpcs:ignore ?><span class="gorunmez">Yücel Ayten Hukuk Bürosu</span></div>
		<div class="alt-izgara">
			<div>
				<h2 class="alt-baslik">Büro</h2>
				<ul>
					<li>Av. Yücel Ayten</li>
					<li><?php echo yat_bilgi_html( 'baro' ); // phpcs:ignore ?> Barosu · Sicil No <?php echo yat_bilgi_html( 'yucel_baro_sicil' ); // phpcs:ignore ?></li>
					<li>Arabulucu Sicil No <?php echo yat_bilgi_html( 'arabulucu_sicil' ); // phpcs:ignore ?></li>
					<li><?php echo esc_html( yat_bilgi( 'vergi' ) ); ?></li>
				</ul>
			</div>
			<div>
				<h2 class="alt-baslik">İletişim</h2>
				<ul>
					<li><?php echo esc_html( yat_bilgi( 'adres_1' ) ); ?><br><?php echo esc_html( yat_bilgi( 'adres_3' ) ); ?></li>
					<li><a class="bag" href="tel:<?php echo esc_attr( yat_bilgi( 'telefon_link' ) ); ?>"><?php echo esc_html( yat_bilgi( 'telefon' ) ); ?></a></li>
					<li><a class="bag" href="tel:<?php echo esc_attr( yat_bilgi( 'cep_link' ) ); ?>"><?php echo esc_html( yat_bilgi( 'cep' ) ); ?></a> · Faks <?php echo esc_html( yat_bilgi( 'faks' ) ); ?></li>
					<li><a class="bag" href="mailto:<?php echo esc_attr( yat_bilgi( 'eposta' ) ); ?>"><?php echo esc_html( yat_bilgi( 'eposta' ) ); ?></a></li>
					<li>KEP: <?php echo esc_html( yat_bilgi( 'kep' ) ); ?></li>
					<li><?php echo esc_html( yat_bilgi( 'calisma_saatleri' ) ); ?></li>
				</ul>
			</div>
			<div>
				<h2 class="alt-baslik">Yasal</h2>
				<ul>
					<li><a class="bag" href="<?php echo esc_url( home_url( '/kvkk/' ) ); ?>">KVKK Aydınlatma Metni</a></li>
					<li><a class="bag" href="<?php echo esc_url( home_url( '/cerez-politikasi/' ) ); ?>">Çerez Politikası</a></li>
					<li><a class="bag" href="<?php echo esc_url( home_url( '/yasal-uyari/' ) ); ?>">Yasal Uyarı</a></li>
				</ul>
			</div>
			<div>
				<h2 class="alt-baslik">Erişilebilirlik</h2>
				<button class="anahtar" type="button" role="switch" aria-checked="false" data-hareket-anahtar><span class="yuva" aria-hidden="true"></span>Hareketi azalt</button>
			</div>
		</div>
		<div class="alt-satir"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Yücel Ayten Hukuk Bürosu</span><span>Bu sitedeki bilgiler genel bilgilendirme amaçlıdır; hukuki görüş niteliği taşımaz.</span></div>
	</div>
</footer>
<a class="yukari" href="#ust" data-yukari aria-label="Sayfa başına dön"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M7 12V2M2.5 6.5 7 2l4.5 4.5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></a>
		<?php
		return ob_get_clean();
	}
);

/* ===========================================================================
 * Ana sayfa — açılış
 * ========================================================================= */
add_shortcode(
	'yat_acilis',
	function () {
		yat_js( 'hero' );
		$on    = get_option( 'page_on_front' );
		$giris = ( $on && has_excerpt( $on ) ) ? get_the_excerpt( $on ) : 'Bireylere ve kurumlara avukatlık ve hukuki danışmanlık; 2025\'ten bu yana arabuluculuk.';

		$sahneler = array(
			array(
				'video'  => 'hero-1.mp4',
				'poster' => 'hero-terazi.jpg',
				'etiket' => 'Terazi',
			),
			array(
				'video'  => 'hero-2.mp4',
				'poster' => 'hero-kutuphane-yeni.jpg',
				'etiket' => 'Kütüphane',
			),
		);
		if ( file_exists( YAT_DIZIN . '/assets/video/hero-3.mp4' ) ) {
			$sahneler[] = array(
				'video'  => 'hero-3.mp4',
				'poster' => 'hero-kutuphane.jpg',
				'etiket' => 'Adliye',
			);
		}

		$aktif_sahneler = array();
		foreach ( $sahneler as $s ) {
			$v_var = file_exists( YAT_DIZIN . '/assets/video/' . $s['video'] );
			$p_url = yat_gorsel_url( $s['poster'] ) ?: yat_gorsel_url( 'hero-kutuphane.jpg' );
			if ( $v_var || $p_url ) {
				$aktif_sahneler[] = array(
					'video_url' => $v_var ? YAT_URL . '/assets/video/' . $s['video'] : '',
					'poster'    => $p_url,
					'etiket'    => $s['etiket'],
				);
			}
		}

		ob_start();
		?>
<section class="acilis acilis-sinema alignfull" data-acilis aria-labelledby="acilis-baslik">
	<div class="acilis-sahne" aria-hidden="true">
		<?php foreach ( $aktif_sahneler as $i => $s ) : ?>
		<div class="acilis-katman<?php echo 0 === $i ? ' aktif' : ''; ?>" data-sahne-katman="<?php echo esc_attr( (string) $i ); ?>">
			<img class="acilis-poster" src="<?php echo esc_url( $s['poster'] ); ?>" alt=""<?php echo 0 === $i ? ' loading="eager" fetchpriority="high"' : ' loading="lazy"'; ?>>
			<?php if ( $s['video_url'] ) : ?>
			<video class="acilis-video" muted playsinline preload="<?php echo 0 === $i ? 'auto' : 'metadata'; ?>" poster="<?php echo esc_url( $s['poster'] ); ?>" data-sahne-video="<?php echo esc_url( $s['video_url'] ); ?>"></video>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
		<div class="acilis-perde"></div>
	</div>

	<div class="kap acilis-ic">
		<div class="acilis-kol">
			<p class="folio acilis-folio"><span class="folio-no">§ 1990</span><span class="ust-baslik">Yücel Ayten Hukuk Bürosu · İstanbul</span></p>
			<h1 class="acilis-baslik" id="acilis-baslik">
				<span class="satir"><span style="--i:0">İstanbul'da avukatlık,</span></span>
				<span class="satir"><span style="--i:1"><em>1990'dan bu yana.</em></span></span>
			</h1>
			<p class="acilis-slogan">Hukukta birikim, temsilde sükûnet.</p>
			<p class="acilis-giris"><?php echo esc_html( $giris ); ?></p>
			<div class="dugmeler">
				<a class="muhur" href="<?php echo esc_url( home_url( '/iletisim/' ) ); ?>">Görüşme için iletişim <span class="ok" aria-hidden="true">→</span></a>
				<a class="bag" href="<?php echo esc_url( home_url( '/calisma-alanlari/' ) ); ?>">Çalışma alanları</a>
			</div>
		</div>
	</div>

	<?php if ( count( $aktif_sahneler ) > 1 ) : ?>
	<div class="acilis-kontrol kap">
		<div class="acilis-gosterge" role="tablist" aria-label="Açılış sahneleri">
			<?php foreach ( $aktif_sahneler as $i => $s ) : ?>
			<button type="button" class="sahne-sec<?php echo 0 === $i ? ' aktif' : ''; ?>" data-sahne-sec="<?php echo esc_attr( (string) $i ); ?>" aria-label="<?php echo esc_attr( 'Sahne ' . ( $i + 1 ) . ': ' . $s['etiket'] ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>">
				<span><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
				<i></i>
			</button>
			<?php endforeach; ?>
		</div>
		<button class="video-dugme" type="button" aria-pressed="false" data-video-dugme hidden>
			<svg viewBox="0 0 14 14" aria-hidden="true"><rect x="2" y="1" width="3" height="12" fill="currentColor"/><rect x="9" y="1" width="3" height="12" fill="currentColor"/></svg><span>Duraklat</span>
		</button>
	</div>
	<?php endif; ?>
</section>
		<?php
		return ob_get_clean();
	}
);

/* ===========================================================================
 * Raf (ana sayfa) — antika ciltler + fihrist kartı
 * ========================================================================= */
function yat_kitap_html( $k, $i ) {
	$n = array( 9, 23, 41, 59, 77, 90 );
	foreach ( $n as $j => $v ) {
		if ( $j > 0 && $j < 5 ) {
			$n[ $j ] = (int) round( $v + ( yat_rnd( $i, $j ) - 0.5 ) * 3 );
		}
	}
	$stil = sprintf(
		'--w:%dpx;--h:%dpx;--deri:url(%s);--etiket-deri:url(%s);--bp:%dpx %dpx;--bp2:%dpx %dpx;--parlak:%.2f;--doy:%.2f;--n1:%d%%;--n2:%d%%;--n3:%d%%;--n4:%d%%;--n5:%d%%;view-transition-name:alan-%s',
		$k['w'], $k['h'], esc_url( yat_deri( $k['deri'] ) ), esc_url( yat_deri( $k['etiket'] ) ),
		round( yat_rnd( $i, 7 ) * 360 ), round( yat_rnd( $i, 8 ) * 360 ), round( yat_rnd( $i, 9 ) * 300 ), round( yat_rnd( $i, 10 ) * 300 ),
		0.92 + yat_rnd( $i, 11 ) * 0.16, 0.85 + yat_rnd( $i, 12 ) * 0.25,
		$n[0], $n[1], $n[2], $n[3], $n[4], sanitize_html_class( $k['slug'] )
	);
	$nervur = '';
	foreach ( array( 0, 1, 2, 3, 4 ) as $j ) {
		$nervur .= '<i class="nervur n' . ( $j + 1 ) . '" style="--y:' . $n[ $j ] . '%"></i>';
	}
	return '<a class="kitap' . ( ! empty( $k['yasli'] ) ? ' yasli' : '' ) . '" href="' . esc_url( $k['url'] ) . '" style="' . esc_attr( $stil ) . '" data-ad="' . esc_attr( $k['ad'] ) . '" data-kisa="' . esc_attr( $k['kisa'] ) . '" data-no="' . esc_attr( str_pad( (string) $k['no'], 2, '0', STR_PAD_LEFT ) ) . '" data-roma="' . esc_attr( $k['roma'] ) . '">'
		. '<span class="sayfa-ust" aria-hidden="true"></span>'
		. '<span class="sirt" aria-hidden="true">' . $nervur
		. '<i class="sus" style="--y:' . ( ( $n[2] + $n[3] ) / 2 ) . '%"></i><i class="sus" style="--y:' . ( ( $n[4] + $n[5] ) / 2 + 1 ) . '%"></i>'
		. '<span class="etiket"><span class="yaldiz"><b>' . esc_html( $k['s'][0] ) . '</b>' . esc_html( $k['s'][1] ) . '</span></span>'
		. '<span class="cilt-no yaldiz" style="top:calc(' . ( ( $n[3] + $n[4] ) / 2 ) . '% - 5px)">' . esc_html( $k['roma'] ) . '</span>'
		. '</span><span class="gorunmez">' . esc_html( $k['ad'] ) . '</span></a>';
}

function yat_fis_karti( $baslik_ust, $baslik, $metin, $id = '' ) {
	return '<aside class="fis" aria-live="polite"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>'
		. '<span class="delik" aria-hidden="true"></span><span class="fis-kurdele" aria-hidden="true"></span><span class="fis-cizgi" aria-hidden="true"></span>'
		. '<div class="fis-ic" data-fis-ic><p class="daktilo">' . esc_html( $baslik_ust ) . '</p><h3>' . esc_html( $baslik ) . '</h3><p>' . esc_html( $metin ) . '</p></div>'
		. '<span class="kase-no" aria-hidden="true" data-kase-no>No —</span></aside>';
}

/* ===========================================================================
 * Ana sayfa — Kurucu (Av. Yücel Ayten) bölümü
 * ========================================================================= */
add_shortcode(
	'yat_kurucu',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'no' => '§ 01' ), $atts, 'yat_kurucu' );
		$p    = get_page_by_path( 'ekip/yucel-ayten' );
		$url  = $p ? get_permalink( $p ) : home_url( '/ekip/yucel-ayten/' );
		ob_start();
		?>
<section class="kurucu-bolum alignfull" aria-labelledby="kurucu-baslik">
	<div class="kap kurucu-ic">
		<div class="kurucu-metin" data-anim="reveal">
			<?php echo yat_folio( $atts['no'], 'Kurucu Avukat · Arabulucu' ); // phpcs:ignore ?>
			<h2 class="bolum-baslik" id="kurucu-baslik">Av. Yücel Ayten</h2>
			<p class="kurucu-giris">Kasım 1990'dan bu yana İstanbul'da bireylere ve kurumlara avukatlık ve hukuki danışmanlık hizmeti veriyor; 2025'ten itibaren arabulucu olarak uyuşmazlıkların uzlaşmayla çözümüne katkı sunuyor.</p>
			<p>Otuz beş yılı aşan mesleki birikim, titiz dosya incelemesi ve müvekkille kurulan doğrudan güven ilişkisi, büronun tüm çalışma alanlarının temelini oluşturur.</p>
			<div class="dugmeler">
				<a class="muhur" href="<?php echo esc_url( $url ); ?>">Özgeçmişi incele <span class="ok" aria-hidden="true">→</span></a>
				<a class="bag" href="<?php echo esc_url( home_url( '/hakkimizda/' ) ); ?>">Büro hakkında</a>
			</div>
		</div>
		<figure class="kurucu-gorsel" data-anim="reveal" style="--i:1">
			<div class="kurucu-cerceve">
				<?php echo yat_picture( 'yucel-ayten-portre-kutuphane.jpg', 'Av. Yücel Ayten, kütüphanesinin önünde', array( 'sizes' => '(max-width: 900px) 100vw, 42vw', 'yedek' => 'yucel-ayten-portre-ofis.jpg' ) ); // phpcs:ignore ?>
			</div>
			<figcaption class="kurucu-imza"><span>Av. Yücel Ayten</span>Kurucu avukat · Arabulucu · 1990'dan bu yana</figcaption>
		</figure>
	</div>
</section>
		<?php
		return ob_get_clean();
	}
);

add_shortcode(
	'yat_raf',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'no' => '§ 02' ), $atts, 'yat_raf' );
		yat_js( 'shelf' );
		$kitaplar = '';
		foreach ( yat_alan_kitaplari() as $i => $k ) {
			$kitaplar .= yat_kitap_html( $k, $i );
		}
		return '<section class="raf-bolum alignfull" aria-labelledby="raf-baslik" data-raf><div class="kap">'
			. '<div data-anim="reveal">' . yat_folio( $atts['no'], 'Çalışma Alanları' ) . '</div>'
			. '<h2 class="bolum-baslik" id="raf-baslik" data-anim="reveal" style="--i:1">Her alanda yeterli kaynak ve tecrübe</h2>'
			. '<div class="raf-izgara"><div class="dolap"><div class="kitaplar" data-kitaplar>' . $kitaplar . '</div><div class="tahta" aria-hidden="true"></div></div>'
			. yat_fis_karti( 'Fihrist · Çalışma alanları', 'Bir cilt seçin', 'Raftaki ciltlerin her biri bir çalışma alanı. Üzerine gelince kısa açıklaması bu kartta görünür.' )
			. '</div><p class="raf-alt"><a class="bag" href="' . esc_url( home_url( '/calisma-alanlari/' ) ) . '">Tüm çalışma alanları →</a></p></div></section>';
	}
);

/* ===========================================================================
 * Çalışma alanları — fihrist + izleyen fiş
 * ========================================================================= */
add_shortcode(
	'yat_fihrist',
	function () {
		$satirlar = '';
		foreach ( yat_alan_kitaplari() as $i => $k ) {
			$satirlar .= '<li><a href="' . esc_url( $k['url'] ) . '" style="view-transition-name:alan-' . esc_attr( sanitize_html_class( $k['slug'] ) ) . '">'
				. '<span class="no">§ ' . str_pad( (string) $k['no'], 2, '0', STR_PAD_LEFT ) . '</span><span class="ad">' . esc_html( $k['ad'] ) . '</span><span class="ok" aria-hidden="true">→</span>'
				. '<svg class="el" aria-hidden="true" preserveAspectRatio="none" viewBox="0 0 1000 8" data-ciz="cizgi" data-tohum="' . ( 40 + $i ) . '"></svg></a></li>';
		}
		return '<div class="fihrist-kap alignwide"><ol class="fihrist">' . $satirlar . '</ol></div>';
	}
);

/* ===========================================================================
 * Ana sayfa — arabuluculuk kartı
 * ========================================================================= */
add_shortcode(
	'yat_arabuluculuk_karti',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'no' => '§ 02' ), $atts, 'yat_arabuluculuk_karti' );
		ob_start();
		?>
<section class="arabulucu-kart alignfull" aria-labelledby="arabulucu-kart-baslik">
	<div class="kap arabulucu-kart-ic">
		<div class="arabulucu-kart-metin" data-anim="reveal">
			<?php echo yat_folio( $atts['no'], 'Arabuluculuk' ); // phpcs:ignore ?>
			<h2 class="bolum-baslik" id="arabulucu-kart-baslik">Uyuşmazlıkta konuşarak çözüm</h2>
			<p>Arabuluculuk, tarafların tarafsız bir arabulucu eşliğinde bir araya gelerek uyuşmazlıklarına kendi iradeleriyle çözüm aradıkları bir yöntemdir. Av. Yücel Ayten 2025'ten bu yana arabulucu olarak görev yapıyor.</p>
			<ol class="mini-adimlar"><li><b>01</b> Başvuru</li><li><b>02</b> Davet ve ilk toplantı</li><li><b>03</b> Görüşmeler</li><li><b>04</b> Son tutanak</li></ol>
			<a class="muhur" href="<?php echo esc_url( home_url( '/arabuluculuk/' ) ); ?>">Arabuluculuk süreci <span class="ok" aria-hidden="true">→</span></a>
		</div>
		<figure class="arabulucu-kart-gorsel ya-sepia-kap" data-anim="reveal" style="--i:1">
			<?php echo yat_picture( 'banner-arabuluculuk.jpg', 'Karşılıklı iki deri koltuk ve yuvarlak masa bulunan sakin bir görüşme odası', array( 'sizes' => '(max-width: 900px) 100vw, 45vw', 'class' => 'cerceveli' ) ); // phpcs:ignore ?>
		</figure>
	</div>
</section>
		<?php
		return ob_get_clean();
	}
);

/* ===========================================================================
 * Ekip — kartlar ve büyüyen portre
 * ========================================================================= */
function yat_uye_gorseli( $p, $sinif = '', $lazy = true ) {
	$ekip   = yat_ekip();
	$veri   = $ekip[ $p->post_name ] ?? array();
	$dosya  = $veri['gorsel'] ?? ( 'ekip-' . $p->post_name . '.jpg' );
	$alt    = $veri['alt'] ?? get_the_title( $p );
	return yat_sayfa_gorseli(
		$p->ID,
		$dosya,
		$alt,
		array(
			'class' => $sinif,
			'sizes' => '(max-width: 900px) 90vw, 30vw',
			'lazy'  => $lazy,
			'yedek' => 'ekip-yer-tutucu.jpg',
		)
	);
}

function yat_uye_bos_mu( $p ) {
	return 'yeni-uye' === $p->post_name || 0 === strpos( get_the_title( $p ), '[' );
}

add_shortcode(
	'yat_ekip_kartlari',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'sayi' => 0, 'no' => '', 'baslik' => '' ), $atts, 'yat_ekip_kartlari' );
		$uyeler = yat_alt_sayfalar( 'ekip' );
		if ( $atts['sayi'] ) {
			$uyeler = array_slice( $uyeler, 0, (int) $atts['sayi'] );
		}
		$kartlar = '';
		foreach ( $uyeler as $i => $p ) {
			$unvan    = has_excerpt( $p ) ? get_the_excerpt( $p ) : '';
			$bos      = yat_uye_bos_mu( $p );
			$kartlar .= '<a class="uye' . ( $bos ? ' bos' : '' ) . '" href="' . esc_url( get_permalink( $p ) ) . '" data-anim="reveal" style="--i:' . $i . '">'
				. '<figure style="view-transition-name:portre-' . esc_attr( $p->post_name ) . '">' . yat_uye_gorseli( $p ) . '</figure>'
				. '<h3>' . esc_html( get_the_title( $p ) ) . '</h3><p class="unvan">' . esc_html( $unvan ) . '</p><span class="profil">Profili oku <i aria-hidden="true">→</i></span></a>';
		}
		if ( ! $kartlar ) {
			return '';
		}
		$ust = '';
		if ( $atts['baslik'] ) {
			$ust = '<div data-anim="reveal">' . yat_folio( $atts['no'], 'Ekip' ) . '</div><h2 class="bolum-baslik" data-anim="reveal" style="--i:1">' . esc_html( $atts['baslik'] ) . '</h2>';
		}
		return '<section class="ekip-bolum alignfull"><div class="kap">' . $ust . '<div class="kartlar">' . $kartlar . '</div>'
			. ( $atts['sayi'] ? '<p class="raf-alt"><a class="bag" href="' . esc_url( home_url( '/ekip/' ) ) . '">Tüm ekip →</a></p>' : '' ) . '</div></section>';
	}
);

add_shortcode(
	'yat_portre_sahnesi',
	function () {
		$p     = get_page_by_path( 'ekip/yucel-ayten' );
		$ekip  = yat_ekip();
		$dosya = $ekip['yucel-ayten']['buyuk'] ?? 'yucel-ayten-portre-kutuphane.jpg';
		if ( $p && has_post_thumbnail( $p ) ) {
			$resim = get_the_post_thumbnail( $p, 'full', array( 'alt' => 'Av. Yücel Ayten' ) );
		} else {
			$resim = yat_picture( $dosya, 'Av. Yücel Ayten, kütüphanesinin önünde', array( 'sizes' => '100vw', 'yedek' => 'ekip-yer-tutucu.jpg' ) );
		}
		$url = $p ? get_permalink( $p ) : home_url( '/ekip/yucel-ayten/' );
		return '<section class="portre-sahne alignfull" data-portre-sahne><div class="portre-yapis"><div class="portre-buyuyen" data-portre>' . $resim . '</div>'
			. '<div class="portre-yazi"><div class="kap"><h2>Av. Yücel Ayten</h2><p>Kurucu avukat · Arabulucu<br>1990\'dan bu yana · <a href="' . esc_url( $url ) . '">Profili oku →</a></p></div></div></div></section>';
	}
);

/** Kişi sayfası başı: portre + ad + unvan + içerik. */
add_shortcode(
	'yat_kisi_profili',
	function () {
		$p = get_queried_object();
		if ( ! $p instanceof WP_Post ) {
			return '';
		}
		yat_js( 'reveal' );
		$unvan  = has_excerpt( $p ) ? get_the_excerpt( $p ) : '';
		$icerik = apply_filters( 'the_content', $p->post_content ); // phpcs:ignore
		return '<article class="kisi alignfull"><div class="kap kisi-ic">'
			. '<figure class="kisi-foto' . ( yat_uye_bos_mu( $p ) ? ' bos' : '' ) . '" style="view-transition-name:portre-' . esc_attr( $p->post_name ) . '">' . yat_uye_gorseli( $p, '', false ) . '</figure>'
			. '<div class="kisi-metin">' . yat_folio( '§ 03', 'Ekip', '<a class="bag" href="' . esc_url( home_url( '/ekip/' ) ) . '">← Tüm ekip</a>' )
			. '<h1>' . esc_html( get_the_title( $p ) ) . '</h1><p class="unvan">' . esc_html( $unvan ) . '</p>'
			. '<div class="kisi-icerik">' . $icerik . '</div></div></div></article>';
	}
);

/* ===========================================================================
 * Makaleler
 * ========================================================================= */
function yat_yazi_karti( $post, $i = 0 ) {
	$kat   = get_the_category( $post->ID );
	$kat   = $kat ? $kat[0] : null;
	$tarih = get_the_date( 'd.m.Y', $post );
	return '<a class="yazi" href="' . esc_url( get_permalink( $post ) ) . '" data-kat="' . esc_attr( $kat ? $kat->slug : '' ) . '" data-anim="reveal" style="--i:' . ( $i % 3 ) . '">'
		. '<span class="kat">' . esc_html( $kat ? $kat->name : 'Makale' ) . '</span>'
		. '<h3>' . esc_html( get_the_title( $post ) ) . '</h3>'
		. '<p>' . esc_html( wp_trim_words( get_the_excerpt( $post ), 20, '…' ) ) . '</p>'
		. '<span class="tarih">' . esc_html( $tarih ) . '</span></a>';
}

add_shortcode(
	'yat_son_makaleler',
	function ( $atts ) {
		$atts   = shortcode_atts( array( 'no' => '§ 04', 'sayi' => 3 ), $atts, 'yat_son_makaleler' );
		$yazilar = get_posts( array( 'numberposts' => (int) $atts['sayi'], 'post_status' => 'publish' ) );
		if ( ! $yazilar ) {
			return '';
		}
		$kartlar = '';
		foreach ( $yazilar as $i => $y ) {
			$kartlar .= yat_yazi_karti( $y, $i );
		}
		$makaleler = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/makaleler/' );
		return '<section class="makale-bolum alignfull"><div class="kap"><div data-anim="reveal">' . yat_folio( $atts['no'], 'Makaleler' ) . '</div>'
			. '<h2 class="bolum-baslik" data-anim="reveal" style="--i:1">Bilgilendirme yazıları</h2><div class="yazilar">' . $kartlar . '</div>'
			. '<p class="raf-alt"><a class="bag" href="' . esc_url( $makaleler ) . '">Tüm makaleler →</a></p></div></section>';
	}
);

/** Makaleler sayfası ve kategori arşivleri: ana sorgu + filtre. */
add_shortcode(
	'yat_makale_listesi',
	function () {
		global $wp_query;
		yat_js( 'filter-flip' );
		$kartlar = '';
		$katlar  = array();
		$i       = 0;
		if ( $wp_query instanceof WP_Query ) {
			foreach ( $wp_query->posts as $y ) {
				$kartlar .= yat_yazi_karti( $y, $i++ );
				foreach ( get_the_category( $y->ID ) as $k ) {
					$katlar[ $k->slug ] = $k;
				}
			}
		}
		if ( ! $kartlar ) {
			return '<div class="kap"><p class="bos-mesaj">Henüz yayımlanmış yazı yok.</p></div>';
		}
		$filtre = '';
		if ( count( $katlar ) > 1 && ! is_category() ) {
			$filtre = '<div class="filtre" role="group" aria-label="Kategoriye göre süz"><button type="button" aria-pressed="true" data-kat="hepsi">Tümü</button>';
			foreach ( $katlar as $k ) {
				$filtre .= '<button type="button" aria-pressed="false" data-kat="' . esc_attr( $k->slug ) . '" data-url="' . esc_url( get_category_link( $k ) ) . '">' . esc_html( $k->name ) . '</button>';
			}
			$filtre .= '</div>';
		}
		$sayfalama = paginate_links( array( 'type' => 'list', 'prev_text' => '← Önceki', 'next_text' => 'Sonraki →' ) );
		return '<div class="makale-liste alignfull"><div class="kap">' . $filtre . '<div class="yazilar" data-yazilar>' . $kartlar . '</div>'
			. ( $sayfalama ? '<nav class="sayfalama" aria-label="Sayfalar">' . $sayfalama . '</nav>' : '' ) . '</div></div>';
	}
);

/* ===========================================================================
 * İletişim
 * ========================================================================= */
function yat_harita_cizimi() {
	return '<div class="harita" data-harita><svg viewBox="0 0 400 400" role="img" aria-labelledby="harita-baslik"><title id="harita-baslik">Büronun Şişli\'deki konumunu gösteren şematik çizim</title>'
		. '<g class="el ciz sokak" style="--d:1200ms"><path pathLength="1" d="M20 300 C110 292 190 286 380 268"/><path pathLength="1" d="M60 40 C70 140 80 230 92 380"/><path pathLength="1" d="M250 30 C262 120 270 210 276 380" style="--g:150ms"/><path pathLength="1" d="M20 120 C120 128 260 132 380 140" style="--g:300ms"/></g>'
		. '<g class="el ciz ana" style="--d:1500ms"><path pathLength="1" d="M168 392 C172 300 178 200 196 108 C204 70 214 40 226 12"/></g>'
		. '<text class="ad-cadde" transform="translate(150 258) rotate(-84)">ABİDE-İ HÜRRİYET CAD.</text>'
		. '<g transform="translate(206 318)"><rect x="-9" y="-9" width="18" height="18" class="metro"/><text x="0" y="4" text-anchor="middle" class="metro-m">M</text></g>'
		. '<text x="222" y="340">ŞİŞLİ–MECİDİYEKÖY</text><text x="222" y="354">M2 · M7</text>'
		. '<circle class="leke" cx="190" cy="196" r="34"/>'
		. '<g class="pin"><path d="M190 202 C180 188 176 180 176 172 C176 163 182 157 190 157 C198 157 204 163 204 172 C204 180 200 188 190 202 Z"/><circle cx="190" cy="171" r="4.5" class="pin-ic"/></g>'
		. '<text x="212" y="176" class="pin-yazi">BÜRO · NO 177</text></svg></div>'
		. '<div class="harita-alt"><p class="not">Şematik çizim, ölçekli değildir.</p><a class="bag" href="' . esc_url( yat_bilgi( 'harita_url' ) ) . '" rel="noopener" target="_blank">Haritada aç ↗<span class="gorunmez"> (yeni sekmede)</span></a></div>';
}

function yat_iletisim_bilgileri_html() {
	$satirlar = array(
		'Adres'   => esc_html( yat_bilgi( 'adres_1' ) . ', ' . yat_bilgi( 'adres_2' ) . ', ' . yat_bilgi( 'adres_3' ) ),
		'Telefon' => '<a class="bag" href="tel:' . esc_attr( yat_bilgi( 'telefon_link' ) ) . '">' . esc_html( yat_bilgi( 'telefon' ) ) . '</a>',
		'Cep'     => '<a class="bag" href="tel:' . esc_attr( yat_bilgi( 'cep_link' ) ) . '">' . esc_html( yat_bilgi( 'cep' ) ) . '</a>',
		'Faks'    => esc_html( yat_bilgi( 'faks' ) ),
		'Saatler' => yat_bilgi_html( 'calisma_saatleri' ),
		'Ulaşım'  => esc_html( yat_bilgi( 'ulasim' ) ),
	);
	if ( yat_bilgi( 'eposta' ) ) {
		$satirlar['E-posta'] = '<a class="bag" href="mailto:' . esc_attr( yat_bilgi( 'eposta' ) ) . '">' . esc_html( yat_bilgi( 'eposta' ) ) . '</a><br><a class="bag" href="mailto:' . esc_attr( yat_bilgi( 'eposta_2' ) ) . '">' . esc_html( yat_bilgi( 'eposta_2' ) ) . '</a>';
	}
	if ( yat_bilgi( 'kep' ) ) {
		$satirlar['KEP'] = yat_bilgi_html( 'kep' );
	}
	$cikti = '<dl class="bilgi-satir">';
	foreach ( $satirlar as $dt => $dd ) {
		$cikti .= '<div><dt>' . esc_html( $dt ) . '</dt><dd>' . $dd . '</dd></div>';
	}
	return $cikti . '</dl>';
}

add_shortcode(
	'yat_iletisim',
	function () {
		yat_js( 'form' );
		yat_js( 'reveal' );
		return '<section class="iletisim alignwide"><div class="iletisim-izgara">' . yat_iletisim_formu_html()
			. '<div class="iletisim-yan">' . yat_harita_cizimi() . yat_iletisim_bilgileri_html() . '</div></div></section>';
	}
);

add_shortcode(
	'yat_iletisim_seridi',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'no' => '§ 05' ), $atts, 'yat_iletisim_seridi' );
		return '<section class="iletisim-seridi alignfull"><div class="kap"><div data-anim="reveal">' . yat_folio( $atts['no'], 'İletişim' ) . '</div>'
			. '<div class="serit-izgara" data-anim="reveal" style="--i:1">'
			. '<div><span class="serit-etiket">Adres</span><p>' . esc_html( yat_bilgi( 'adres_1' ) ) . '<br>' . esc_html( yat_bilgi( 'adres_2' ) ) . '<br>' . esc_html( yat_bilgi( 'adres_3' ) ) . '</p><a class="bag" href="' . esc_url( yat_bilgi( 'harita_url' ) ) . '" rel="noopener" target="_blank">Haritada aç ↗<span class="gorunmez"> (yeni sekmede)</span></a></div>'
			. '<div><span class="serit-etiket">Telefon</span><p><a class="serit-tel" href="tel:' . esc_attr( yat_bilgi( 'telefon_link' ) ) . '">' . esc_html( yat_bilgi( 'telefon' ) ) . '</a></p><p class="not">' . yat_bilgi_html( 'calisma_saatleri' ) . '</p></div>'
			. '<div><span class="serit-etiket">Ulaşım</span><p>' . esc_html( yat_bilgi( 'ulasim' ) ) . '</p><a class="muhur" href="' . esc_url( home_url( '/iletisim/' ) ) . '">İletişim formu <span class="ok" aria-hidden="true">→</span></a></div>'
			. '</div></div></section>';
	}
);

/* ===========================================================================
 * Hakkımızda — zaman çizelgesi ve ofis galerisi
 * ========================================================================= */
add_shortcode(
	'yat_zaman_cizelgesi',
	function () {
		yat_js( 'timeline' );
		$duraklar = array(
			array( '1989', 'Mezuniyet', 'Av. Yücel Ayten, Marmara Üniversitesi Hukuk Fakültesi\'nden mezun oldu.' ),
			array( '1990', 'Büro', 'İstanbul Barosu\'na kaydoldu ve İstanbul\'da serbest avukat olarak çalışmaya başladı.' ),
			array( '2020', 'Ekip', 'Stajını büroda tamamlayan Av. Tuğba avukatlık ruhsatını aldı.' ),
			array( '2025', 'Arabuluculuk', 'Av. Yücel Ayten, 9 Ocak 2025\'te arabulucular siciline kaydoldu.' ),
		);
		$li = '';
		foreach ( $duraklar as $d ) {
			$li .= '<li class="durak"><span class="nokta" aria-hidden="true"></span><span class="yil-yaz" data-yil="' . esc_attr( $d[0] ) . '">' . esc_html( $d[0] ) . '</span>'
				. '<div class="kart-fis"><h3>' . esc_html( $d[1] ) . '</h3><p>' . esc_html( $d[2] ) . '</p></div></li>';
		}
		return '<div class="zaman alignwide" data-zaman><svg class="el zaman-cizgi" data-ciz="dikey" data-tohum="8" aria-hidden="true" preserveAspectRatio="none"></svg><ol>' . $li . '</ol></div>';
	}
);

add_shortcode(
	'yat_ofis_galerisi',
	function () {
		yat_js( 'reveal' );
		$yedek = array( 'banner-calisma-alanlari.jpg', 'banner-makaleler.jpg', 'banner-arabuluculuk.jpg', 'hero-kutuphane.jpg' );
		$altlar = array( 'Raftaki deri ciltli kitapların sırtları', 'Ahşap masada eski bir kitap, mühürlü mektup ve dolma kalem', 'Karşılıklı iki deri koltuk ve yuvarlak masa bulunan görüşme odası', 'Ceviz raflı kütüphane' );
		$cikti = '';
		$gercek = false;
		for ( $i = 1; $i <= 4; $i++ ) {
			if ( yat_gorsel_yolu( 'ofis-' . $i . '.jpg' ) ) {
				$gercek = true;
			}
			$cikti .= '<figure data-paralaks>' . yat_picture( 'ofis-' . $i . '.jpg', $altlar[ $i - 1 ], array( 'sizes' => '(max-width: 900px) 100vw, 33vw', 'yedek' => $yedek[ $i - 1 ] ) ) . '</figure>';
		}
		$not = ( ! $gercek && is_user_logged_in() ) ? '<p class="not">Yalnız yöneticiye görünür: gerçek ofis fotoğrafları (ofis-1…4.jpg) gelene kadar atmosfer görselleri gösteriliyor.</p>' : '';
		return '<div class="galeri alignwide">' . $cikti . '</div>' . $not;
	}
);

/* ===========================================================================
 * Arabuluculuk — süreç sahnesi ve arabulucu bilgileri
 * ========================================================================= */
add_shortcode(
	'yat_surec',
	function () {
		yat_js( 'mediation' );
		yat_js( 'faq' );
		return '<section class="surec alignfull" data-surec aria-label="Arabuluculuk süreci"><div class="surec-yapis"><div class="kap surec-ic"><ol class="adimlar" data-adimlar>'
			. '<li><b>01</b><span>Başvuru<small>Taraflardan biri arabuluculuk bürosuna ya da doğrudan bir arabulucuya başvurur.</small></span></li>'
			. '<li><b>02</b><span>Davet ve ilk toplantı<small>Arabulucu tarafları davet eder; süreci ve gizlilik kurallarını anlatır.</small></span></li>'
			. '<li><b>03</b><span>Görüşmeler<small>Ortak ve ayrı oturumlarda taraflar kendi çözümlerini arar.</small></span></li>'
			. '<li><b>04</b><span>Son tutanak<small>Anlaşma ya da anlaşamama, son tutanakla kayda geçer.</small></span></li></ol>'
			. '<svg class="sahne-svg" viewBox="0 0 800 340" aria-hidden="true" data-sahne><line class="kesik" x1="150" y1="170" x2="650" y2="170" data-kesik/>'
			. '<g class="halka" data-halka><path pathLength="1"/></g>'
			. '<g class="taraf" data-taraf="a" transform="translate(110 170)"><path/><text>A</text></g>'
			. '<g class="taraf" data-taraf="b" transform="translate(690 170)"><path/><text>B</text></g>'
			. '<text class="etiket" x="400" y="300" data-etiket>TARAFLAR</text><text class="tutanak" x="400" y="60" data-tutanak>SON TUTANAK</text></svg>'
			. '</div></div></section>';
	}
);

add_shortcode(
	'yat_arabulucu_bilgileri',
	function () {
		return '<dl class="arabulucu-bilgi bilgi-satir">'
			. '<div><dt>Arabulucu</dt><dd>Av. Yücel Ayten</dd></div>'
			. '<div><dt>Büro</dt><dd>' . esc_html( yat_bilgi( 'arabuluculuk_adi' ) ) . '</dd></div>'
			. '<div><dt>Sicil No</dt><dd>' . yat_bilgi_html( 'arabulucu_sicil' ) . '</dd></div>'
			. '<div><dt>Sicile kayıt</dt><dd>' . esc_html( yat_bilgi( 'arabulucu_kayit' ) ) . '</dd></div>'
			. '<div><dt>Kurum</dt><dd>' . esc_html( yat_bilgi( 'arabulucu_kurum' ) ) . '</dd></div>'
			. '<div><dt>Adres</dt><dd>' . esc_html( yat_bilgi( 'adres_1' ) . ', ' . yat_bilgi( 'adres_3' ) ) . '</dd></div>'
			. '<div><dt>Telefon</dt><dd><a class="bag" href="tel:' . esc_attr( yat_bilgi( 'telefon_link' ) ) . '">' . esc_html( yat_bilgi( 'telefon' ) ) . '</a></dd></div>'
			. '</dl>';
	}
);

/* ===========================================================================
 * Sayfa başlıkları
 * ========================================================================= */
add_shortcode(
	'yat_sayfa_basligi',
	function () {
		yat_js( 'reveal' );
		$no     = '§';
		$etiket = 'Yücel Ayten Hukuk Bürosu';
		$baslik = '';
		$giris  = '';
		$gorsel = '';
		$ek     = '';

		if ( is_page() ) {
			$p      = get_queried_object();
			$ust    = $p->post_parent ? get_post( $p->post_parent ) : null;
			$kok    = $ust ? $ust->post_name : $p->post_name;
			$no     = yat_sayfa_no( $kok );
			$etiket = $ust ? get_the_title( $ust ) : ( '§' === $no ? 'Yücel Ayten Hukuk Bürosu' : get_the_title( $p ) );
			$baslik = get_the_title( $p );
			$giris  = ( has_excerpt( $p ) && ! $ust ) ? get_the_excerpt( $p ) : '';
			if ( yat_gorsel_yolu( 'banner-' . $p->post_name . '.jpg' ) ) {
				$gorsel = yat_picture( 'banner-' . $p->post_name . '.jpg', '', array( 'lazy' => false, 'sizes' => '100vw' ) );
			}
		} elseif ( is_home() || is_category() || is_singular( 'post' ) || is_search() || is_archive() ) {
			$no     = yat_sayfa_no( 'makaleler' );
			$etiket = 'Makaleler';
			if ( is_home() ) {
				$baslik = 'Makaleler';
				$giris  = 'Hukuki bilgilendirme yazıları.';
				$gorsel = yat_picture( 'banner-makaleler.jpg', '', array( 'lazy' => false, 'sizes' => '100vw' ) );
			} elseif ( is_category() ) {
				$baslik = single_cat_title( '', false );
				$ek     = '<a class="bag" href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ) . '">← Tüm makaleler</a>';
			} elseif ( is_singular( 'post' ) ) {
				yat_js( 'reading' );
				$p      = get_queried_object();
				$kat    = get_the_category( $p->ID );
				$baslik = get_the_title( $p );
				$etiket = $kat ? $kat[0]->name : 'Makaleler';
				$ek     = '<time datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( 'd.m.Y', $p ) ) . '</time>';
				return '<div class="ilerleme" aria-hidden="true" data-ilerleme></div>' . yat_baslik_html( $no, $etiket, $baslik, '', '', $ek, true );
			} elseif ( is_search() ) {
				$baslik = 'Arama: ' . get_search_query();
			} else {
				$baslik = wp_strip_all_tags( get_the_archive_title() );
			}
		} elseif ( is_404() ) {
			$baslik = 'Aradığınız sayfa rafta yok';
			$giris  = 'Bağlantı değişmiş ya da sayfa kaldırılmış olabilir.';
		}
		return yat_baslik_html( $no, $etiket, $baslik, $giris, $gorsel, $ek );
	}
);

function yat_baslik_html( $no, $etiket, $baslik, $giris, $gorsel, $ek = '', $yazi = false ) {
	return '<header class="sayfa-basi alignfull' . ( $yazi ? ' yazi-basi' : '' ) . '"><div class="kap">'
		. '<div data-anim="reveal">' . yat_folio( $no, $etiket, $ek ) . '</div>'
		. '<h1 class="sayfa-baslik ya-lines" data-satirlar>' . esc_html( $baslik ) . '</h1>'
		. ( $giris ? '<p class="sayfa-giris" data-anim="reveal" style="--i:2">' . esc_html( $giris ) . '</p>' : '' )
		. '</div>' . ( $gorsel ? '<div class="kap sayfa-gorsel" data-paralaks>' . $gorsel . '</div>' : '' )
		. '</header><div class="ebru-ayrac ince" role="presentation"></div>';
}

/** Alan sayfası başlık bandı: raftaki cildin derisi, A1 geçişiyle sırttan dönüşür. */
add_shortcode(
	'yat_alan_bandi',
	function () {
		$p = get_queried_object();
		if ( ! $p instanceof WP_Post ) {
			return '';
		}
		yat_js( 'reveal' );
		$kitap = null;
		foreach ( yat_alan_kitaplari() as $k ) {
			if ( $k['slug'] === $p->post_name ) {
				$kitap = $k;
			}
		}
		$deri   = $kitap ? $kitap['deri'] : 'lacivert';
		$etiket = $kitap ? $kitap['etiket'] : 'bordo';
		$roma   = $kitap ? $kitap['roma'] : '';
		return '<header class="alan-bant alignfull" style="--deri:url(' . esc_url( yat_deri( $deri ) ) . ');--etiket-deri:url(' . esc_url( yat_deri( $etiket ) ) . ');view-transition-name:alan-' . esc_attr( sanitize_html_class( $p->post_name ) ) . '">'
			. '<div class="kap"><p class="folio"><span class="folio-no">' . esc_html( yat_sayfa_no( 'calisma-alanlari' ) ) . '</span><a class="ust-baslik" href="' . esc_url( home_url( '/calisma-alanlari/' ) ) . '">Çalışma Alanları</a>'
			. ( $roma ? '<span class="folio-ek">' . esc_html( $roma ) . '. cilt</span>' : '' ) . '</p>'
			. '<h1 class="alan-baslik"><span class="yaldiz">' . esc_html( get_the_title( $p ) ) . '</span></h1></div></header>';
	}
);

/** Alan sayfası altı: bu alandaki yazılar + diğer ciltler. */
add_shortcode(
	'yat_alan_yazilari',
	function () {
		$p = get_queried_object();
		if ( ! $p instanceof WP_Post ) {
			return '';
		}
		$kat     = get_category_by_slug( $p->post_name );
		$yazilar = $kat ? get_posts( array( 'category' => $kat->term_id, 'numberposts' => 3 ) ) : array();
		$kartlar = '';
		foreach ( $yazilar as $i => $y ) {
			$kartlar .= yat_yazi_karti( $y, $i );
		}
		$diger = '';
		foreach ( yat_alan_kitaplari() as $k ) {
			if ( $k['slug'] !== $p->post_name ) {
				$diger .= '<li><a class="bag" href="' . esc_url( $k['url'] ) . '">' . esc_html( $k['ad'] ) . '</a></li>';
			}
		}
		return '<section class="alan-alt alignfull"><div class="kap">'
			. ( $kartlar ? '<h2 class="bolum-baslik">Bu alandaki yazılar</h2><div class="yazilar">' . $kartlar . '</div>' : '' )
			. '<div class="diger-ciltler"><h2 class="ust-baslik">Diğer ciltler</h2><ul>' . $diger . '</ul></div>'
			. '<p><a class="muhur" href="' . esc_url( home_url( '/iletisim/' ) ) . '">Görüşme için iletişim <span class="ok" aria-hidden="true">→</span></a></p>'
			. '</div></section>';
	}
);
