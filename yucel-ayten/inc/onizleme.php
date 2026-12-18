<?php
/**
 * Önizleme modu: site hazırlanırken ziyaretçiler "Sitemiz hazırlanıyor" sayfasını görür;
 * gizli önizleme bağlantısını açan kişiler (ör. Yücel Bey) siteyi tam hâliyle gezer.
 *
 * - Bağlantı anahtarı yalnız veritabanında saklanır (tema dosyasına yazılmaz).
 * - Bağlantıyı açan tarayıcıya 30 günlük, yalnız bu iş için bir çerez yazılır.
 * - Giriş yapmış kullanıcılar her zaman siteyi görür.
 * - Anahtar yenilenince eski bağlantı ve çerezler geçersiz olur.
 * - Mod açıkken arama motorlarına 503 + noindex gönderilir.
 * - Ayarlar: Görünüm → Tema Kurulumu → Önizleme modu.
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

const YAT_ONIZLEME_CEREZ = 'yat_onizleme';

function yat_onizleme_acik() {
	return '1' === (string) get_option( 'yat_onizleme_modu', '1' );
}

function yat_onizleme_anahtar() {
	$anahtar = (string) get_option( 'yat_onizleme_anahtar', '' );
	if ( strlen( $anahtar ) < 20 ) {
		$anahtar = wp_generate_password( 32, false, false );
		update_option( 'yat_onizleme_anahtar', $anahtar, false );
	}
	return $anahtar;
}

function yat_onizleme_baglanti() {
	return add_query_arg( 'onizleme', rawurlencode( yat_onizleme_anahtar() ), home_url( '/' ) );
}

/** Çerez değeri: anahtarın özeti (anahtarın kendisi çereze yazılmaz). */
function yat_onizleme_cerez_degeri() {
	return hash_hmac( 'sha256', yat_onizleme_anahtar(), wp_salt( 'auth' ) );
}

function yat_onizleme_izinli_mi() {
	if ( is_user_logged_in() ) {
		return true;
	}
	$cerez = isset( $_COOKIE[ YAT_ONIZLEME_CEREZ ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ YAT_ONIZLEME_CEREZ ] ) ) : '';
	return '' !== $cerez && hash_equals( yat_onizleme_cerez_degeri(), $cerez );
}

add_action(
	'template_redirect',
	function () {
		if ( ! yat_onizleme_acik() || is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}

		// Gizli bağlantı açıldı: çerezi yaz, temiz adrese yönlendir.
		if ( isset( $_GET['onizleme'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$gelen = sanitize_text_field( wp_unslash( $_GET['onizleme'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
			if ( hash_equals( yat_onizleme_anahtar(), $gelen ) ) {
				setcookie(
					YAT_ONIZLEME_CEREZ,
					yat_onizleme_cerez_degeri(),
					array(
						'expires'  => time() + 30 * DAY_IN_SECONDS,
						'path'     => COOKIEPATH ? COOKIEPATH : '/',
						'domain'   => COOKIE_DOMAIN,
						'secure'   => is_ssl(),
						'httponly' => true,
						'samesite' => 'Lax',
					)
				);
				nocache_headers();
				wp_safe_redirect( remove_query_arg( 'onizleme' ) );
				exit;
			}
		}

		if ( yat_onizleme_izinli_mi() ) {
			return;
		}

		yat_onizleme_kapi_sayfasi();
		exit;
	},
	0
);

/** Mod açıkken her sayfaya noindex. */
add_filter(
	'wp_robots',
	function ( $robotlar ) {
		if ( yat_onizleme_acik() ) {
			$robotlar['noindex']  = true;
			$robotlar['nofollow'] = true;
		}
		return $robotlar;
	},
	20
);

function yat_onizleme_kapi_sayfasi() {
	status_header( 503 );
	header( 'Retry-After: 86400' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	nocache_headers();
	$doku = yat_gorsel_url( 'doku/kagit-parsomen.jpg' );
	$tel  = yat_bilgi( 'telefon' );
	?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Yücel Ayten Hukuk Bürosu</title>
<link rel="icon" href="<?php echo esc_url( YAT_URL . '/assets/images/favicon/favicon.svg' ); ?>" type="image/svg+xml">
<style>
<?php echo yat_font_css(); // phpcs:ignore ?>
*{box-sizing:border-box}
html,body{margin:0;height:100%}
body{display:grid;place-items:center;padding:48px 24px;color:#1d2731;font:400 18px/1.6 "Source Serif 4",Georgia,serif;text-align:center;
  background:#efe5d0 url(<?php echo esc_url( $doku ); ?>) 0 0/512px 512px}
body::before{content:"";position:fixed;inset:0;pointer-events:none;background:radial-gradient(120% 90% at 50% 40%,transparent 55%,rgba(120,88,44,.14) 85%,rgba(90,62,30,.24) 100%)}
main{position:relative;max-width:560px}
.logo{width:220px;margin:0 auto 40px;color:#1d2731}
.logo svg{width:100%;height:auto;display:block}
h1{font:500 clamp(34px,6vw,48px)/1.1 "Cormorant Garamond",Georgia,serif;margin:0 0 16px}
p{margin:0 0 10px;color:#5f574a}
.cizgi{width:120px;height:1px;background:#a98952;margin:28px auto}
.etiket{font:400 12px/1 Marcellus,Georgia,serif;letter-spacing:.18em;text-transform:uppercase;color:#7d5e28;margin-bottom:10px}
a{color:#1d2731}
</style>
</head>
<body>
<main>
	<div class="logo"><?php echo yat_svg( 'yucel-ayten-logo.svg', 'kapi' ); // phpcs:ignore ?></div>
	<h1>Sitemiz hazırlanıyor</h1>
	<p>Yücel Ayten Hukuk Bürosu'nun yeni sitesi yakında yayında olacak.</p>
	<div class="cizgi"></div>
	<p class="etiket">İletişim</p>
	<p><?php echo esc_html( yat_bilgi( 'adres_1' ) . ', ' . yat_bilgi( 'adres_3' ) ); ?></p>
	<p><a href="tel:<?php echo esc_attr( yat_bilgi( 'telefon_link' ) ); ?>"><?php echo esc_html( $tel ); ?></a></p>
</main>
</body>
</html>
	<?php
}

/* --- Panel: Görünüm → Tema Kurulumu ekranındaki bölüm --- */

function yat_onizleme_islem() {
	if ( empty( $_POST['yat_onizleme_islem'] ) || ! current_user_can( 'edit_theme_options' ) ) {
		return '';
	}
	check_admin_referer( 'yat_onizleme' );
	$islem = sanitize_key( wp_unslash( $_POST['yat_onizleme_islem'] ) );
	if ( 'ac' === $islem ) {
		update_option( 'yat_onizleme_modu', '1', false );
		return 'Önizleme modu açıldı: ziyaretçiler "Sitemiz hazırlanıyor" sayfasını görür.';
	}
	if ( 'kapat' === $islem ) {
		update_option( 'yat_onizleme_modu', '0', false );
		return 'Önizleme modu kapatıldı: site herkese açık.';
	}
	if ( 'yenile' === $islem ) {
		delete_option( 'yat_onizleme_anahtar' );
		yat_onizleme_anahtar();
		return 'Yeni önizleme bağlantısı oluşturuldu. Eski bağlantı ve önceki ziyaretçilerin erişimi geçersiz.';
	}
	return '';
}

function yat_onizleme_paneli() {
	$mesaj = yat_onizleme_islem();
	$acik  = yat_onizleme_acik();
	echo '<h2>Önizleme modu</h2>';
	if ( $mesaj ) {
		echo '<div class="notice notice-success"><p>' . esc_html( $mesaj ) . '</p></div>';
	}
	echo '<p>Durum: <strong>' . ( $acik ? 'AÇIK — ziyaretçiler "Sitemiz hazırlanıyor" sayfasını görüyor' : 'KAPALI — site herkese açık' ) . '</strong></p>';
	echo '<p>Bu bağlantıyı açan kişi siteyi 30 gün boyunca tam hâliyle görür (hesap gerekmez). Giriş yapmış kullanıcılar her zaman görür.</p>';
	echo '<p><input type="text" readonly class="large-text code" style="max-width:720px" value="' . esc_attr( yat_onizleme_baglanti() ) . '" onclick="this.select()"></p>';
	echo '<form method="post" style="display:flex;gap:8px;flex-wrap:wrap">';
	wp_nonce_field( 'yat_onizleme' );
	if ( $acik ) {
		echo '<button class="button" name="yat_onizleme_islem" value="kapat" onclick="return confirm(\'Site herkese açılacak. Emin misiniz?\')">Önizleme modunu kapat (siteyi yayına aç)</button>';
	} else {
		echo '<button class="button button-primary" name="yat_onizleme_islem" value="ac">Önizleme modunu aç</button>';
	}
	echo '<button class="button" name="yat_onizleme_islem" value="yenile" onclick="return confirm(\'Eski bağlantı çalışmayacak. Devam edilsin mi?\')">Bağlantıyı yenile</button>';
	echo '</form>';
}

/** Panelin üst çubuğunda hatırlatma. */
add_action(
	'admin_bar_menu',
	function ( $cubuk ) {
		if ( yat_onizleme_acik() && current_user_can( 'edit_theme_options' ) ) {
			$cubuk->add_node(
				array(
					'id'    => 'yat-onizleme',
					'title' => 'Önizleme modu açık',
					'href'  => admin_url( 'themes.php?page=yat-kurulum' ),
				)
			);
		}
	},
	100
);
