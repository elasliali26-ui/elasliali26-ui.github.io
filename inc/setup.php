<?php
/**
 * Theme setup: supports, menus, image sizes, sidebars, RTL safety net.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'sm_theme_setup' );
/**
 * Register theme features.
 */
function sm_theme_setup() {
	load_theme_textdomain( 'sigharal-mubdiin', SM_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 96,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );

	// WooCommerce.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 480,
			'single_image_width'    => 800,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'       => __( 'Primary menu', 'sigharal-mubdiin' ),
			'footer-shop'   => __( 'Footer: Shop', 'sigharal-mubdiin' ),
			'footer-help'   => __( 'Footer: Help', 'sigharal-mubdiin' ),
			'footer-legal'  => __( 'Footer: Legal', 'sigharal-mubdiin' ),
		)
	);

	add_image_size( 'sm-card', 640, 480, true );
	add_image_size( 'sm-hero', 1600, 900, true );
}

add_action( 'widgets_init', 'sm_widgets_init' );
/**
 * Sidebars.
 */
function sm_widgets_init() {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);
	register_sidebar( array_merge( $common, array( 'id' => 'shop', 'name' => __( 'Shop filters', 'sigharal-mubdiin' ), 'description' => __( 'Shown beside the shop and category pages.', 'sigharal-mubdiin' ) ) ) );
	register_sidebar( array_merge( $common, array( 'id' => 'blog', 'name' => __( 'Blog sidebar', 'sigharal-mubdiin' ) ) ) );
}

add_action( 'init', 'sm_rtl_safety_net', 1 );
/**
 * If the site is set to Arabic but the WordPress Arabic language pack is not
 * installed yet, still render right-to-left.
 */
function sm_rtl_safety_net() {
	global $wp_locale;
	$rtl_locales = array( 'ar', 'he_IL', 'fa_IR', 'ur', 'ckb' );
	$locale      = determine_locale();
	foreach ( $rtl_locales as $rtl ) {
		if ( 0 === strpos( $locale, $rtl ) && $wp_locale instanceof WP_Locale && 'rtl' !== $wp_locale->text_direction ) {
			$wp_locale->text_direction = 'rtl';
			break;
		}
	}
}

add_filter( 'excerpt_length', static fn() => 26 );
add_filter( 'excerpt_more', static fn() => '…' );

// Lean <head>: no emoji script or generator tag.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

add_filter( 'body_class', 'sm_body_classes' );
/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function sm_body_classes( $classes ) {
	if ( is_page_template( 'page-templates/landing.php' ) || is_front_page() ) {
		$classes[] = 'sm-landing';
	}
	if ( is_active_sidebar( 'shop' ) && function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_taxonomy() ) ) {
		$classes[] = 'sm-has-shop-sidebar';
	}
	return $classes;
}
