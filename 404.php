<?php
/**
 * Not found.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="sm-container sm-section sm-404">
	<img src="<?php echo esc_url( SM_THEME_URI . '/assets/img/brand/paper-plane.svg' ); ?>" width="220" height="132" alt="">
	<h1><?php esc_html_e( 'This page flew away!', 'sigharal-mubdiin' ); ?></h1>
	<p><?php esc_html_e( 'The page you are looking for does not exist or has moved. Try searching, or go back to the books.', 'sigharal-mubdiin' ); ?></p>
	<?php class_exists( 'WooCommerce' ) ? get_product_search_form() : get_search_form(); ?>
	<p><a class="sm-btn" href="<?php echo esc_url( class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Browse the books', 'sigharal-mubdiin' ); ?></a></p>
</section>
<?php
get_footer();
