<?php
/**
 * Görsel yardımcıları.
 *
 * Görseller temada assets/images/ altında, proje dosyasındaki adlarla durur.
 * Dosya yoksa nötr bir yer tutucu gösterilir; dosya eklenince kendiliğinden görünür.
 *
 * Duyarlı yükleme: "ad.jpg" için varsa "ad-800.jpg", "ad-1600.jpg" ve
 * "ad.webp", "ad-800.webp", "ad-1600.webp" dosyaları srcset'e eklenir
 * (bkz. araclar/gorselleri-hazirla.sh).
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param string $ad Dosya adı (ör. "hero-kutuphane.jpg").
 * @return string Dosya yolu ya da ''.
 */
function yat_gorsel_yolu( $ad ) {
	$yol = YAT_DIZIN . '/assets/images/' . $ad;
	return file_exists( $yol ) ? $yol : '';
}

/**
 * @param string $ad Dosya adı.
 * @return string URL ya da ''.
 */
function yat_gorsel_url( $ad ) {
	if ( ! yat_gorsel_yolu( $ad ) ) {
		return '';
	}
	$yol = implode( '/', array_map( 'rawurlencode', explode( '/', $ad ) ) );
	return YAT_URL . '/assets/images/' . $yol . '?v=' . filemtime( yat_gorsel_yolu( $ad ) );
}

/**
 * Bir görsel için srcset dizesi (yalnızca var olan varyantlar).
 *
 * @param string $ad  Ana dosya adı.
 * @param string $uzanti Hedef uzantı ('jpg' veya 'webp').
 * @return string
 */
function yat_srcset( $ad, $uzanti ) {
	$govde  = preg_replace( '/\.[a-z0-9]+$/i', '', $ad );
	$parcalar = array();
	foreach ( array( 800, 1600 ) as $genislik ) {
		$dosya = $govde . '-' . $genislik . '.' . $uzanti;
		if ( yat_gorsel_yolu( $dosya ) ) {
			$parcalar[] = esc_url( yat_gorsel_url( $dosya ) ) . ' ' . $genislik . 'w';
		}
	}
	$asil = 'webp' === $uzanti ? $govde . '.webp' : $ad;
	if ( yat_gorsel_yolu( $asil ) ) {
		$boyut = @getimagesize( yat_gorsel_yolu( $ad ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		$w     = $boyut ? (int) $boyut[0] : 2400;
		$parcalar[] = esc_url( yat_gorsel_url( $asil ) ) . ' ' . $w . 'w';
	}
	return implode( ', ', $parcalar );
}

/**
 * <picture> çıktısı; dosya yoksa yer tutucu kutu.
 *
 * @param string $ad   Dosya adı.
 * @param string $alt  Türkçe alternatif metin.
 * @param array  $secenek class, sizes, lazy (bool), yedek (alternatif dosya adı), mobil (mobil dosya adı).
 * @return string
 */
function yat_picture( $ad, $alt, $secenek = array() ) {
	$secenek = wp_parse_args(
		$secenek,
		array(
			'class' => '',
			'sizes' => '100vw',
			'lazy'  => true,
			'yedek' => '',
			'mobil' => '',
		)
	);

	if ( ! yat_gorsel_yolu( $ad ) && $secenek['yedek'] && yat_gorsel_yolu( $secenek['yedek'] ) ) {
		$ad = $secenek['yedek'];
	}

	if ( ! yat_gorsel_yolu( $ad ) ) {
		return sprintf(
			'<div class="gorsel-yer-tutucu %1$s" role="img" aria-label="%2$s"><span>%3$s</span></div>',
			esc_attr( $secenek['class'] ),
			esc_attr( $alt ),
			is_user_logged_in() ? esc_html( 'Görsel bekleniyor: ' . $ad ) : ''
		);
	}

	$boyut  = @getimagesize( yat_gorsel_yolu( $ad ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	$kaynak = '';

	// Mobil için ayrı kadraj (ör. hero-kutuphane-mobil.jpg).
	if ( $secenek['mobil'] && yat_gorsel_yolu( $secenek['mobil'] ) ) {
		$kaynak .= sprintf( '<source media="(max-width: 700px)" srcset="%s">', esc_url( yat_gorsel_url( $secenek['mobil'] ) ) );
	}

	$webp = yat_srcset( $ad, 'webp' );
	if ( $webp ) {
		$kaynak .= sprintf( '<source type="image/webp" srcset="%1$s" sizes="%2$s">', $webp, esc_attr( $secenek['sizes'] ) );
	}

	$jpg = yat_srcset( $ad, 'jpg' );

	return sprintf(
		'<picture class="%1$s">%2$s<img src="%3$s"%4$s alt="%5$s"%6$s%7$s decoding="async"></picture>',
		esc_attr( $secenek['class'] ),
		$kaynak,
		esc_url( yat_gorsel_url( $ad ) ),
		$jpg ? ' srcset="' . $jpg . '" sizes="' . esc_attr( $secenek['sizes'] ) . '"' : '',
		esc_attr( $alt ),
		$boyut ? sprintf( ' width="%d" height="%d"', $boyut[0], $boyut[1] ) : '',
		$secenek['lazy'] ? ' loading="lazy"' : ' fetchpriority="high"'
	);
}

/**
 * Bir sayfanın (ekip üyesi / çalışma alanı) görseli:
 * 1) Panelden eklenen öne çıkan görsel, 2) temadaki dosya, 3) yer tutucu.
 *
 * @param int    $sayfa_id Sayfa ID.
 * @param string $dosya    Temadaki dosya adı.
 * @param string $alt      Alternatif metin.
 * @param array  $secenek  yat_picture seçenekleri.
 * @return string
 */
function yat_sayfa_gorseli( $sayfa_id, $dosya, $alt, $secenek = array() ) {
	if ( has_post_thumbnail( $sayfa_id ) ) {
		$secenek = wp_parse_args( $secenek, array( 'class' => '', 'sizes' => '100vw', 'lazy' => true ) );
		return '<picture class="' . esc_attr( $secenek['class'] ) . '">' . get_the_post_thumbnail(
			$sayfa_id,
			'large',
			array(
				'alt'     => $alt,
				'sizes'   => $secenek['sizes'],
				'loading' => $secenek['lazy'] ? 'lazy' : 'eager',
			)
		) . '</picture>';
	}
	return yat_picture( $dosya, $alt, $secenek );
}
