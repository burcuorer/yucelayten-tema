<?php
/**
 * Yücel Ayten teması — giriş noktası.
 *
 * inc/yer-tutucular.php  Eksik bilgiler (TEK YER)
 * inc/icerik.php         Çalışma alanları, ekip ve sayfa içerikleri
 * inc/gorseller.php      Görsel yardımcıları (yer tutucu, srcset, WebP)
 * inc/bolumler.php       Şablonlardaki bölümler (kısa kodlar)
 * inc/iletisim-formu.php KVKK onaylı iletişim formu
 * inc/kafa.php           <head>, fontlar, stil ve betik yükleme
 * inc/editor.php         Editör blok stilleri (animasyon sınıfları)
 * inc/kurulum.php        Etkinleştirmede sayfa ağacı kurulumu
 * inc/onizleme.php       Önizleme modu (gizli bağlantıyla önizleme)
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

define( 'YAT_SURUM', '1.0.0' );
define( 'YAT_DIZIN', get_template_directory() );
define( 'YAT_URL', get_template_directory_uri() );

foreach ( array( 'yer-tutucular', 'gorseller', 'icerik', 'bolumler', 'iletisim-formu', 'kafa', 'editor', 'kurulum', 'onizleme' ) as $yat_dosya ) {
	require_once YAT_DIZIN . '/inc/' . $yat_dosya . '.php';
}
unset( $yat_dosya );

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		add_editor_style( 'assets/css/tema.css' );
		add_post_type_support( 'page', 'excerpt' ); // Ekip unvanı ve alan özeti için.
		remove_theme_support( 'core-block-patterns' );
	}
);
