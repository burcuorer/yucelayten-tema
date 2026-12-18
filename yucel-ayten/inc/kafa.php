<?php
/**
 * <head>, fontlar, stil ve hareket modüllerinin yüklenmesi.
 *
 * Fontlar: assets/fonts/ altına woff2 dosyaları konunca kendiliğinden yüklenir
 * (Google'a dış istek yok). Beklenen dosya adları $yat_fontlar dizisinde.
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

/**
 * Yerel font dosyaları: [aile, dosya kökü, ağırlık, stil].
 * Her kök için iki dosya: kok-latin.woff2 ve kok-latin-ext.woff2 (Türkçe ğ ş İ latin-ext'te).
 */
function yat_fontlar() {
	return array(
		array( 'Cormorant Garamond', 'cormorant-garamond-500', '500', 'normal' ),
		array( 'Cormorant Garamond', 'cormorant-garamond-500-italic', '500', 'italic' ),
		array( 'Marcellus', 'marcellus-400', '400', 'normal' ),
		array( 'Source Serif 4', 'source-serif-4-400', '400', 'normal' ),
		array( 'Source Serif 4', 'source-serif-4-400-italic', '400', 'italic' ),
		array( 'Source Serif 4', 'source-serif-4-600', '600', 'normal' ),
		array( 'IBM Plex Mono', 'ibm-plex-mono-500', '500', 'normal' ),
	);
}

/** Alt küme → unicode-range (Fontsource ile aynı). */
function yat_font_altkumeler() {
	return array(
		'latin'     => 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD',
		'latin-ext' => 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF',
	);
}

function yat_font_css() {
	$css = '';
	foreach ( yat_fontlar() as $f ) {
		foreach ( yat_font_altkumeler() as $alt => $aralik ) {
			$dosya = $f[1] . '-' . $alt . '.woff2';
			if ( ! file_exists( YAT_DIZIN . '/assets/fonts/' . $dosya ) ) {
				continue;
			}
			$css .= sprintf(
				"@font-face{font-family:'%s';src:url('%s') format('woff2');font-weight:%s;font-style:%s;font-display:swap;unicode-range:%s}\n",
				$f[0],
				esc_url( YAT_URL . '/assets/fonts/' . $dosya ),
				$f[2],
				$f[3],
				$aralik
			);
		}
	}
	return $css;
}

/** Hareket modülleri (assets/js/motion/). Bağımlılık: el-cizimi + cekirdek. */
function yat_moduller() {
	return array(
		'cekirdek'    => array(),
		'el-cizimi'   => array( 'cekirdek' ),
		'header'      => array( 'cekirdek' ),
		'menu'        => array( 'cekirdek' ),
		'reveal'      => array( 'el-cizimi' ),
		'hero'        => array( 'reveal' ),
		'seal'        => array( 'reveal' ),
		'shelf'       => array( 'reveal' ),
		'timeline'    => array( 'reveal' ),
		'mediation'   => array( 'reveal' ),
		'team'        => array( 'reveal' ),
		'index-peek'  => array( 'reveal' ),
		'form'        => array( 'reveal' ),
		'reading'     => array( 'cekirdek' ),
		'faq'         => array( 'cekirdek' ),
		'filter-flip' => array( 'reveal' ),
	);
}

/*
 * Modüller 'init'te kaydedilir: blok temalarında şablon (ve içindeki kısa kodlar)
 * wp_head'den ÖNCE işlendiği için bölümler kendi modüllerini erken kuyruğa ekler.
 */
add_action(
	'init',
	function () {
		foreach ( yat_moduller() as $ad => $bagli ) {
			$dosya = YAT_DIZIN . '/assets/js/motion/' . $ad . '.js';
			wp_register_script(
				'yat-' . $ad,
				YAT_URL . '/assets/js/motion/' . $ad . '.js',
				array_map( fn( $b ) => 'yat-' . $b, $bagli ),
				file_exists( $dosya ) ? (string) filemtime( $dosya ) : YAT_SURUM,
				array( 'strategy' => 'defer', 'in_footer' => true )
			);
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = YAT_DIZIN . '/assets/css/tema.css';
		wp_enqueue_style( 'yat-tema', YAT_URL . '/assets/css/tema.css', array(), file_exists( $css ) ? (string) filemtime( $css ) : YAT_SURUM );
		$fontlar = yat_font_css();
		$doku    = yat_gorsel_url( 'doku/kagit-parsomen.jpg' );
		$ek      = $fontlar . ':root{--doku-kagit:url(' . esc_url( $doku ) . ');--doku-ceviz:url(' . esc_url( yat_gorsel_url( 'doku/ahsap-ceviz.jpg' ) ) . ');--doku-ebru:url(' . esc_url( yat_gorsel_url( 'doku/ebru.jpg' ) ) . ');--doku-lacivert:url(' . esc_url( yat_gorsel_url( 'doku/deri-lacivert.jpg' ) ) . ')}';
		wp_add_inline_style( 'yat-tema', $ek );

		// Her sayfada: başlık, menü, belirme.
		yat_js( 'header' );
		yat_js( 'menu' );
		yat_js( 'reveal' );
	}
);

/** Editörde de doku ve fontlar. */
add_action(
	'enqueue_block_editor_assets',
	function () {
		wp_add_inline_style( 'wp-block-library', yat_font_css() . ':root{--doku-kagit:url(' . esc_url( yat_gorsel_url( 'doku/kagit-parsomen.jpg' ) ) . ')}' );
	}
);

/** <head> başı: JS sınıfı, hareket tercihi, font önyükleme. */
add_action(
	'wp_head',
	function () {
		echo "<script>(function(h){h.classList.add('js');try{if(localStorage.getItem('ya-hareket')==='azalt')h.setAttribute('data-motion','reduced')}catch(e){}if(matchMedia('(prefers-reduced-motion: reduce)').matches)h.setAttribute('data-motion','reduced')})(document.documentElement)</script>\n";
		$on = YAT_DIZIN . '/assets/fonts/cormorant-garamond-500-latin.woff2';
		if ( file_exists( $on ) ) {
			echo '<link rel="preload" href="' . esc_url( YAT_URL . '/assets/fonts/cormorant-garamond-500-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
		echo '<meta name="theme-color" content="#efe5d0">' . "\n";
	},
	1
);

/** Sekme simgesi (panelde site simgesi ayarlanmamışsa). */
add_action(
	'wp_head',
	function () {
		if ( has_site_icon() ) {
			return;
		}
		$f = YAT_URL . '/assets/images/favicon/';
		echo '<link rel="icon" href="' . esc_url( $f . 'favicon.ico' ) . '" sizes="any">' . "\n";
		echo '<link rel="icon" href="' . esc_url( $f . 'favicon.svg' ) . '" type="image/svg+xml">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $f . 'apple-touch-icon.png' ) . '">' . "\n";
	},
	2
);

/** Paylaşım görseli (Rank Math / Yoast yoksa). */
add_action(
	'wp_head',
	function () {
		if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) ) {
			return;
		}
		$gorsel = yat_gorsel_url( 'paylasim-gorseli-1200x630.jpg' );
		$baslik = wp_get_document_title();
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:locale" content="tr_TR">' . "\n";
		echo '<meta property="og:site_name" content="Yücel Ayten Hukuk Bürosu">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $baslik ) . '">' . "\n";
		if ( $gorsel ) {
			echo '<meta property="og:image" content="' . esc_url( $gorsel ) . '">' . "\n";
			echo '<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">' . "\n";
			echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		}
	},
	5
);

/** Yasal sayfalar ve 404 arama motorlarına kapalı değil; yalnız arama sonuçları. */
add_filter(
	'wp_robots',
	function ( $robotlar ) {
		if ( is_search() ) {
			$robotlar['noindex'] = true;
		}
		return $robotlar;
	}
);
