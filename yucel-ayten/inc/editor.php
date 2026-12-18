<?php
/**
 * Editör: animasyon blok stilleri (Revizyon 2, bölüm 5).
 * İçerik eklerken blok ayarlarındaki "Stiller" bölümünden kod yazmadan seçilir.
 *
 * @package YucelAyten
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		$stiller = array(
			'ya-reveal'         => array( 'Belirme', array( 'core/paragraph', 'core/heading', 'core/group', 'core/image', 'core/columns', 'core/list', 'core/quote', 'core/buttons' ) ),
			'ya-reveal-stagger' => array( 'Sıralı belirme', array( 'core/group', 'core/columns', 'core/list', 'core/gallery' ) ),
			'ya-lines'          => array( 'Satır maskesi', array( 'core/heading' ) ),
			'ya-ink'            => array( 'Mürekkep çizgisi', array( 'core/heading', 'core/paragraph' ) ),
			'ya-parallax'       => array( 'Paralaks', array( 'core/image', 'core/cover' ) ),
			'ya-sepia'          => array( 'Sepia → renk', array( 'core/image', 'core/gallery', 'core/media-text' ) ),
		);
		foreach ( $stiller as $ad => $s ) {
			foreach ( $s[1] as $blok ) {
				register_block_style( $blok, array( 'name' => $ad, 'label' => $s[0] ) );
			}
		}
	}
);

/** Yönetim panelindeki sayfa listesinde tema bölümü olan sayfalara not. */
add_filter(
	'display_post_states',
	function ( $durumlar, $post ) {
		if ( 'page' === $post->post_type && false !== strpos( $post->post_content, '[yat_' ) ) {
			$durumlar['yat'] = 'Tema bölümü içerir';
		}
		return $durumlar;
	},
	10,
	2
);
