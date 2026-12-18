<?php
/**
 * Customizer ayarları: bölüm vurgu renkleri ve editör seçenekleri.
 *
 * @package BilgiPort
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Karakter sınırı doğrulama (80–2000, varsayılan 500).
 *
 * @param mixed $value Girdi.
 * @return int Geçerli sınır.
 */
function bilgiport_sanitize_char_limit( $value ): int {
	$value = absint( $value );
	return ( $value < 80 || $value > 2000 ) ? 500 : $value;
}

/**
 * Customizer kayıtları.
 *
 * @param WP_Customize_Manager $wp_customize Customizer nesnesi.
 */
function bilgiport_customize_register( WP_Customize_Manager $wp_customize ): void {

	$wp_customize->add_panel(
		'bilgiport_panel',
		array(
			'title'       => __( 'BilgiPort Ayarları', 'bilgiport' ),
			'description' => __( 'Beş portal bölümünün vurgu renklerini ve yazım editörünü yapılandırın.', 'bilgiport' ),
			'priority'    => 30,
		)
	);

	$wp_customize->add_section(
		'bilgiport_colors',
		array(
			'title' => __( 'Bölüm vurgu renkleri', 'bilgiport' ),
			'panel' => 'bilgiport_panel',
		)
	);

	$colors = array(
		'bilgiport_enc_accent'     => array( '#3366cc', __( 'Ansiklopedi vurgusu', 'bilgiport' ) ),
		'bilgiport_search_accent'  => array( '#fb542b', __( 'Arama vurgusu', 'bilgiport' ) ),
		'bilgiport_video_accent'   => array( '#ff0033', __( 'Video vurgusu', 'bilgiport' ) ),
		'bilgiport_gallery_accent' => array( '#0aa06e', __( 'Galeri vurgusu', 'bilgiport' ) ),
		'bilgiport_social_accent'  => array( '#858afa', __( 'Sosyal vurgusu', 'bilgiport' ) ),
		'bilgiport_editor_accent'  => array( '#1a73e8', __( 'Editör vurgusu', 'bilgiport' ) ),
	);

	foreach ( $colors as $setting => $args ) {
		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => $args[0],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting,
				array(
					'label'   => $args[1],
					'section' => 'bilgiport_colors',
				)
			)
		);
	}

	$wp_customize->add_section(
		'bilgiport_editor',
		array(
			'title'       => __( 'Yazım editörü', 'bilgiport' ),
			'panel'       => 'bilgiport_panel',
			'description' => __( 'Sosyal gönderiler için karakter sınırı (Mastodon varsayılanı 500).', 'bilgiport' ),
		)
	);

	$wp_customize->add_setting(
		'bilgiport_status_limit',
		array(
			'default'           => 500,
			'sanitize_callback' => 'bilgiport_sanitize_char_limit',
		)
	);

	$wp_customize->add_control(
		'bilgiport_status_limit',
		array(
			'label'       => __( 'Sosyal gönderi karakter sınırı', 'bilgiport' ),
			'section'     => 'bilgiport_editor',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 80,
				'max'  => 2000,
				'step' => 10,
			),
		)
	);
}
add_action( 'customize_register', 'bilgiport_customize_register' );

/**
 * Customizer renklerini CSS değişkeni olarak çıktılar.
 *
 * @return string Satır içi CSS.
 */
function bilgiport_customizer_css(): string {
	$map = array(
		'--bp-enc-accent'     => array( 'bilgiport_enc_accent', '#3366cc' ),
		'--bp-search-accent'  => array( 'bilgiport_search_accent', '#fb542b' ),
		'--bp-video-accent'   => array( 'bilgiport_video_accent', '#ff0033' ),
		'--bp-gallery-accent' => array( 'bilgiport_gallery_accent', '#0aa06e' ),
		'--bp-social-accent'  => array( 'bilgiport_social_accent', '#858afa' ),
		'--bp-editor-accent'  => array( 'bilgiport_editor_accent', '#1a73e8' ),
	);

	$css = ':root{';

	foreach ( $map as $var => $args ) {
		$color = sanitize_hex_color( get_theme_mod( $args[0], $args[1] ) );
		$css  .= $var . ':' . ( $color ?: $args[1] ) . ';';
	}

	$css .= '}';

	return $css;
}
