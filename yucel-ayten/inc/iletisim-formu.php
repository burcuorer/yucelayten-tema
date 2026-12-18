<?php
/**
 * İletişim formu ("dilekçe").
 *
 * - KVKK onay kutusu zorunlu (sunucu tarafında da denetlenir).
 * - Mesaj veritabanına KAYDEDİLMEZ; yalnız e-postayla iletilir (WP Mail SMTP + Gmail).
 * - Alıcı: inc/yer-tutucular.php'deki 'form_alici', boşsa WordPress yönetici e-postası.
 * - Kötüye kullanım önlemleri: nonce, bal küpü alanı, en az 3 sn doldurma süresi,
 *   aynı IP'den saatte en çok 5 gönderim (IP yalnız özetlenmiş hâliyle, 1 saat tutulur).
 * - Kişisel veri URL'ye yazılmaz; yalnız sonuç kodu (?form=alindi / ?form=hata).
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

function yat_iletisim_formu_html() {
	$durum = isset( $_GET['form'] ) ? sanitize_key( wp_unslash( $_GET['form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$tarih = wp_date( 'd.m.Y' );
	$kvkk  = esc_url( home_url( '/kvkk/' ) );
	$mesaj = '';
	if ( 'alindi' === $durum ) {
		$mesaj = 'Mesajınız alındı, ' . $tarih . '. En kısa sürede dönüş yapılacaktır.';
	} elseif ( 'hata' === $durum ) {
		$mesaj = 'Mesaj gönderilemedi. Lütfen alanları kontrol edip tekrar deneyin ya da telefonla ulaşın.';
	} elseif ( 'sinir' === $durum ) {
		$mesaj = 'Kısa sürede çok sayıda gönderim yapıldı. Lütfen bir süre sonra tekrar deneyin ya da telefonla ulaşın.';
	}
	ob_start();
	?>
<form class="dilekce" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>#iletisim-formu" id="iletisim-formu" novalidate data-dilekce>
	<div class="kase<?php echo 'alindi' === $durum ? ' basildi' : ''; ?>" aria-hidden="true" data-kase>ALINDI<small data-kase-tarih><?php echo esc_html( $tarih ); ?></small></div>
	<input type="hidden" name="action" value="yat_iletisim">
	<input type="hidden" name="zaman" value="<?php echo esc_attr( (string) time() ); ?>">
	<?php wp_nonce_field( 'yat_iletisim', 'yat_nonce' ); ?>
	<div class="bal" aria-hidden="true"><label>Web sitesi <input type="text" name="web_sitesi" tabindex="-1" autocomplete="off"></label></div>

	<div class="alan"><input id="f-ad" name="ad" type="text" placeholder=" " autocomplete="name" required maxlength="120" aria-describedby="h-ad"><label for="f-ad">Ad Soyad</label>
		<p class="hata-mesaj" id="h-ad"><span class="simge-hata" aria-hidden="true">!</span>Lütfen adınızı ve soyadınızı yazın.</p></div>
	<div class="alan"><input id="f-eposta" name="eposta" type="email" placeholder=" " autocomplete="email" required maxlength="160" aria-describedby="h-eposta"><label for="f-eposta">E-posta</label>
		<p class="hata-mesaj" id="h-eposta"><span class="simge-hata" aria-hidden="true">!</span>Geçerli bir e-posta adresi yazın (ör. ad@ornek.com).</p></div>
	<div class="alan"><input id="f-tel" name="telefon" type="tel" placeholder=" " autocomplete="tel" maxlength="40"><label for="f-tel">Telefon (isteğe bağlı)</label></div>
	<div class="alan"><textarea id="f-mesaj" name="mesaj" placeholder=" " required maxlength="4000" aria-describedby="h-mesaj"></textarea><label for="f-mesaj">Konu ve kısa açıklama</label>
		<p class="hata-mesaj" id="h-mesaj"><span class="simge-hata" aria-hidden="true">!</span>Lütfen talebinizi kısaca yazın.</p></div>
	<div class="kvkk" data-kvkk>
		<label><input type="checkbox" id="f-kvkk" name="kvkk" value="1" required aria-describedby="h-kvkk"><span class="kutu" aria-hidden="true"><svg viewBox="0 0 20 20"><path pathLength="1" d="M3.5 10.6 C5.2 12.1 6.8 13.9 8.1 15.6 C10.4 10.9 13.6 6.6 17.2 3.4"/></svg></span>
			<span><a class="bag" href="<?php echo $kvkk; // phpcs:ignore ?>" target="_blank" rel="noopener">KVKK Aydınlatma Metni</a>'ni okudum; bilgilerimin bu talebe yanıt verilmesi amacıyla işlenmesini kabul ediyorum.</span></label>
		<p class="hata-mesaj" id="h-kvkk"><span class="simge-hata" aria-hidden="true">!</span>Devam etmek için aydınlatma metnini onaylayın.</p>
	</div>
	<button class="muhur" type="submit">Gönder <span class="ok" aria-hidden="true">→</span></button>
	<p class="durum" role="status" aria-live="polite" data-durum><?php echo esc_html( $mesaj ); ?></p>
	<p class="not">Formdaki bilgiler yalnız talebinize yanıt vermek için kullanılır ve sitede saklanmaz.</p>
</form>
	<?php
	return ob_get_clean();
}

function yat_iletisim_isle() {
	$geri = wp_get_referer() ? wp_get_referer() : home_url( '/iletisim/' );
	$geri = remove_query_arg( 'form', $geri );
	$git  = function ( $kod ) use ( $geri ) {
		wp_safe_redirect( add_query_arg( 'form', $kod, $geri ) . '#iletisim-formu' );
		exit;
	};

	if ( ! isset( $_POST['yat_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['yat_nonce'] ) ), 'yat_iletisim' ) ) {
		$git( 'hata' );
	}
	// Bal küpü ve çok hızlı doldurma: sessizce "alındı" de, gönderme.
	$zaman = isset( $_POST['zaman'] ) ? (int) $_POST['zaman'] : 0;
	if ( ! empty( $_POST['web_sitesi'] ) || ( time() - $zaman ) < 3 ) {
		$git( 'alindi' );
	}
	// Sınır: IP özeti, 1 saat.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$sayac = 'yat_form_' . md5( $ip . wp_salt() );
	$adet  = (int) get_transient( $sayac );
	if ( $adet >= 5 ) {
		$git( 'sinir' );
	}

	$ad     = isset( $_POST['ad'] ) ? sanitize_text_field( wp_unslash( $_POST['ad'] ) ) : '';
	$eposta = isset( $_POST['eposta'] ) ? sanitize_email( wp_unslash( $_POST['eposta'] ) ) : '';
	$tel    = isset( $_POST['telefon'] ) ? sanitize_text_field( wp_unslash( $_POST['telefon'] ) ) : '';
	$mesaj  = isset( $_POST['mesaj'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mesaj'] ) ) : '';
	$kvkk   = ! empty( $_POST['kvkk'] );

	if ( mb_strlen( $ad ) < 3 || ! is_email( $eposta ) || mb_strlen( $mesaj ) < 5 || ! $kvkk ) {
		$git( 'hata' );
	}

	$alici = yat_bilgi( 'form_alici' ) ? yat_bilgi( 'form_alici' ) : get_option( 'admin_email' );
	$konu  = 'Web sitesi iletişim formu: ' . $ad;
	$govde = "Ad Soyad: {$ad}\nE-posta: {$eposta}\nTelefon: " . ( $tel ? $tel : '—' ) . "\n\nMesaj:\n{$mesaj}\n\n"
		. 'KVKK aydınlatma metni onaylandı: Evet (' . wp_date( 'd.m.Y H:i' ) . ")\n"
		. 'Gönderildiği sayfa: ' . $geri . "\n";
	$basliklar = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $ad . ' <' . $eposta . '>' );

	$tamam = wp_mail( $alici, $konu, $govde, $basliklar );
	set_transient( $sayac, $adet + 1, HOUR_IN_SECONDS );
	$git( $tamam ? 'alindi' : 'hata' );
}
add_action( 'admin_post_nopriv_yat_iletisim', 'yat_iletisim_isle' );
add_action( 'admin_post_yat_iletisim', 'yat_iletisim_isle' );
