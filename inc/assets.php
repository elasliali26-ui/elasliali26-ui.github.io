<?php
/**
 * Styles, scripts and font loading.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'sm_enqueue_assets' );
/**
 * Front-end assets. One stylesheet, one small vanilla script (no jQuery).
 */
function sm_enqueue_assets() {
	$ver = SM_THEME_VERSION;
	wp_enqueue_style( 'sm-fonts', SM_THEME_URI . '/assets/css/fonts.css', array(), $ver );
	wp_enqueue_style( 'sm-main', SM_THEME_URI . '/assets/css/main.css', array( 'sm-fonts' ), $ver );
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'sm-woocommerce', SM_THEME_URI . '/assets/css/woocommerce.css', array( 'sm-main' ), $ver );
	}
	wp_enqueue_script( 'sm-main', SM_THEME_URI . '/assets/js/main.js', array(), $ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'sm-main',
		'smTheme',
		array(
			'menuOpen'  => __( 'Open menu', 'sigharal-mubdiin' ),
			'menuClose' => __( 'Close menu', 'sigharal-mubdiin' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

add_action( 'wp_head', 'sm_preload_fonts', 2 );
/**
 * Preload the variable font used everywhere.
 */
function sm_preload_fonts() {
	foreach ( array( 'cairo-variable' ) as $file ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( SM_THEME_URI . '/assets/fonts/' . $file . '.woff2' )
		);
	}
	printf( '<meta name="theme-color" content="#1D3557">' . "\n" );
}

add_filter( 'woocommerce_enqueue_styles', 'sm_trim_wc_styles' );
/**
 * Keep WooCommerce layout + base styles, drop the small-screen sheet (our CSS handles it).
 *
 * @param array $styles Styles.
 * @return array
 */
function sm_trim_wc_styles( $styles ) {
	unset( $styles['woocommerce-smallscreen'] );
	return $styles;
}
