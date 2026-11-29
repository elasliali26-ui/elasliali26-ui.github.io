<?php
/**
 * Sigharal Mubdiin (صغار المبدعين) theme bootstrap.
 *
 * Arabic-first, RTL-native WooCommerce theme. Layout uses CSS logical
 * properties, so English/French/Spanish (LTR) work with the same stylesheet.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;

define( 'SM_THEME_VERSION', '1.0.0' );
define( 'SM_THEME_DIR', get_template_directory() );
define( 'SM_THEME_URI', get_template_directory_uri() );

require SM_THEME_DIR . '/inc/icons.php';
require SM_THEME_DIR . '/inc/setup.php';
require SM_THEME_DIR . '/inc/assets.php';
require SM_THEME_DIR . '/inc/customizer.php';
require SM_THEME_DIR . '/inc/template-tags.php';
require SM_THEME_DIR . '/inc/patterns.php';

if ( class_exists( 'WooCommerce' ) ) {
	require SM_THEME_DIR . '/inc/woocommerce.php';
}
