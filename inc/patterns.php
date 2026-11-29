<?php
/**
 * Block pattern category. Pattern files in /patterns are registered by core.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'sm_register_pattern_category', 9 );
/**
 * Register the "Sigharal Mubdiin" pattern category.
 */
function sm_register_pattern_category() {
	register_block_pattern_category( 'sigharal', array( 'label' => __( 'Sigharal Mubdiin', 'sigharal-mubdiin' ) ) );
}

/**
 * Ordered list of homepage section patterns (used by the store setup).
 *
 * @return string[]
 */
function sm_homepage_patterns() {
	return array(
		'sigharal-mubdiin/home-hero',
		'sigharal-mubdiin/home-categories',
		'sigharal-mubdiin/home-bestsellers',
		'sigharal-mubdiin/home-how-it-works',
		'sigharal-mubdiin/home-benefits',
		'sigharal-mubdiin/home-gallery',
		'sigharal-mubdiin/home-educators',
		'sigharal-mubdiin/home-testimonials',
		'sigharal-mubdiin/home-faq',
		'sigharal-mubdiin/home-newsletter',
	);
}
