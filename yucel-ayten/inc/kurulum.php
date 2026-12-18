<?php
/**
 * Kurulum: tema etkinleştirilince sayfa ağacı, kategoriler ve yer tutucu yazılar.
 *
 * - Var olan sayfalara, yazılara ve ayarlara DOKUNMAZ; yalnız eksikleri ekler.
 * - Görünüm → Tema Kurulumu ekranından tekrar çalıştırılabilir.
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

/**
 * @return array<int,string> Yapılanların listesi.
 */
function yat_kurulum_calistir() {
	$rapor = array();

	// 1) Kategoriler = çalışma alanları.
	foreach ( yat_alanlar() as $slug => $a ) {
		if ( ! term_exists( $slug, 'category' ) ) {
			$t = wp_insert_term( $a['ad'], 'category', array( 'slug' => $slug ) );
			if ( ! is_wp_error( $t ) ) {
				$rapor[] = 'Kategori eklendi: ' . $a['ad'];
			}
		}
	}

	// 2) Sayfalar (üst sayfalar önce gelecek şekilde sıralı).
	foreach ( yat_sayfalar() as $yol => $s ) {
		if ( get_page_by_path( $yol ) ) {
			continue;
		}
		$parca  = explode( '/', $yol );
		$slug   = end( $parca );
		$ust_id = 0;
		if ( ! empty( $s['ust'] ) ) {
			$ust    = get_page_by_path( $s['ust'] );
			$ust_id = $ust ? $ust->ID : 0;
		}
		$id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $s['baslik'],
					'post_name'    => $slug,
					'post_parent'  => $ust_id,
					'post_content' => $s['icerik'],
					'post_excerpt' => $s['ozet'] ?? '',
					'menu_order'   => $s['sira'] ?? 0,
					'meta_input'   => array( '_yat_kurulum' => YAT_SURUM ),
				)
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$rapor[] = 'HATA: ' . $s['baslik'] . ' — ' . $id->get_error_message();
			continue;
		}
		if ( ! empty( $s['sablon'] ) ) {
			update_post_meta( $id, '_wp_page_template', $s['sablon'] );
		}
		$rapor[] = 'Sayfa eklendi: /' . $yol . '/';
	}

	// 3) Ana sayfa ve yazılar sayfası (yalnız ayarlanmamışsa).
	$on       = get_page_by_path( 'ana-sayfa' );
	$yazilar  = get_page_by_path( 'makaleler' );
	if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
		if ( $on ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $on->ID );
			$rapor[] = 'Ana sayfa ayarlandı.';
		}
	}
	if ( ! get_option( 'page_for_posts' ) && $yazilar ) {
		update_option( 'page_for_posts', $yazilar->ID );
		$rapor[] = 'Makaleler sayfası yazılar sayfası olarak ayarlandı.';
	}
	if ( $yazilar ) {
		update_option( 'posts_per_page', max( 9, (int) get_option( 'posts_per_page' ) ) );
	}

	// 4) Kalıcı bağlantılar: /sayfa-adi/
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$rapor[] = 'Kalıcı bağlantılar /%postname%/ yapıldı.';
	}

	// 5) Yer tutucu yazılar (bir kez).
	if ( ! get_option( 'yat_ornek_yazilar' ) ) {
		foreach ( yat_ornek_yazilar() as $y ) {
			$kat = get_category_by_slug( $y[1] );
			$id  = wp_insert_post(
				wp_slash(
					array(
						'post_type'     => 'post',
						'post_status'   => 'publish',
						'post_title'    => $y[0],
						'post_content'  => $y[2],
						'post_excerpt'  => 'Makale düzenini göstermek için eklenmiş geçici yazı.',
						'post_category' => $kat ? array( $kat->term_id ) : array(),
						'meta_input'    => array( '_yat_yer_tutucu' => 1 ),
					)
				),
				true
			);
			if ( ! is_wp_error( $id ) ) {
				$rapor[] = 'Yer tutucu yazı eklendi: ' . $y[0];
			}
		}
		update_option( 'yat_ornek_yazilar', 1, false );
	}

	// Sert yenileme: .htaccess'e de yazar (yoksa /sayfa-adi/ adresleri 404 verir).
	flush_rewrite_rules( true );
	update_option( 'yat_kurulum_surum', YAT_SURUM, false );
	return $rapor ? $rapor : array( 'Eksik bir şey yok; tüm sayfalar zaten kurulu.' );
}

add_action(
	'after_switch_theme',
	function () {
		if ( ! current_user_can( 'edit_pages' ) ) {
			return;
		}
		set_transient( 'yat_kurulum_rapor', yat_kurulum_calistir(), 300 );
	}
);

/* --- Görünüm → Tema Kurulumu --- */
add_action(
	'admin_menu',
	function () {
		add_theme_page( 'Tema Kurulumu', 'Tema Kurulumu', 'edit_theme_options', 'yat-kurulum', 'yat_kurulum_ekrani' );
	}
);

function yat_kurulum_ekrani() {
	$rapor = get_transient( 'yat_kurulum_rapor' );
	delete_transient( 'yat_kurulum_rapor' );
	if ( isset( $_POST['yat_kur'] ) && check_admin_referer( 'yat_kurulum' ) && current_user_can( 'edit_theme_options' ) ) {
		$rapor = yat_kurulum_calistir();
	}
	echo '<div class="wrap"><h1>Yücel Ayten — Tema Kurulumu</h1>';
	if ( function_exists( 'yat_onizleme_paneli' ) ) {
		yat_onizleme_paneli();
		echo '<hr>';
	}
	echo '<h2>Sayfa kurulumu</h2><p>Bu düğme eksik sayfaları, kategorileri ve ayarları ekler. Var olan sayfalara ve metinlere dokunmaz.</p>';
	if ( $rapor ) {
		echo '<div class="notice notice-success"><ul>';
		foreach ( (array) $rapor as $satir ) {
			echo '<li>' . esc_html( $satir ) . '</li>';
		}
		echo '</ul></div>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'yat_kurulum' );
	echo '<p><button class="button button-primary" name="yat_kur" value="1">Eksikleri kur</button></p></form>';
	echo '<h2>Yer tutucular</h2><p>Eksik bilgiler (sicil numaraları, çalışma saatleri vb.) tema dosyasında tek yerde toplanır: <code>inc/yer-tutucular.php</code>. Sayfa metinlerinde <code>[bilgi anahtar="..."]</code> kısa koduyla çağrılır.</p>';
	echo '<h2>Durum</h2><ul>';
	foreach ( yat_fontlar() as $f ) {
		foreach ( array_keys( yat_font_altkumeler() ) as $alt ) {
			$dosya = $f[1] . '-' . $alt . '.woff2';
			$var   = file_exists( YAT_DIZIN . '/assets/fonts/' . $dosya );
			echo '<li>' . ( $var ? '✓' : '✗' ) . ' Font: ' . esc_html( $dosya ) . '</li>';
		}
	}
	echo '</ul></div>';
}

/** Kurulumdan hemen sonra yöneticiye kısa bilgi. */
add_action(
	'admin_notices',
	function () {
		if ( get_transient( 'yat_kurulum_rapor' ) && current_user_can( 'edit_theme_options' ) ) {
			echo '<div class="notice notice-info is-dismissible"><p>Yücel Ayten teması sayfa ağacını kurdu. Ayrıntılar: <a href="' . esc_url( admin_url( 'themes.php?page=yat-kurulum' ) ) . '">Görünüm → Tema Kurulumu</a></p></div>';
		}
	}
);
