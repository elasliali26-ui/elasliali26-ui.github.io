<?php
/**
 * WooCommerce presentation layer (layout only — store data lives in the
 * Sigharal Core plugin so it survives a theme change).
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;

// Replace WooCommerce's content wrappers with ours.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action( 'woocommerce_before_main_content', 'sm_wc_wrapper_start', 10 );
/**
 * Open wrapper. Archive pages get a title band; single products a breadcrumb row.
 */
function sm_wc_wrapper_start() {
	if ( is_product() ) {
		echo '<div class="sm-container sm-wc sm-wc--single">';
		sm_breadcrumbs();
		return;
	}
	$title = woocommerce_page_title( false );
	$desc  = '';
	if ( is_product_taxonomy() ) {
		$desc = term_description();
	} elseif ( is_shop() ) {
		$desc = __( 'Paper-engineering books, printed or PDF: choose a project, cut, fold and start building.', 'sigharal-mubdiin' );
	}
	sm_page_header( $title, $desc ? wp_strip_all_tags( $desc ) : '' );
	echo '<div class="sm-container sm-section sm-wc sm-wc--archive">';
	if ( is_active_sidebar( 'shop' ) ) {
		echo '<div class="sm-shop-layout"><aside class="sm-shop-sidebar" aria-label="' . esc_attr__( 'Filters', 'sigharal-mubdiin' ) . '">';
		dynamic_sidebar( 'shop' );
		echo '</aside><div class="sm-shop-main">';
	}
}

add_action( 'woocommerce_after_main_content', 'sm_wc_wrapper_end', 10 );
/**
 * Close wrapper.
 */
function sm_wc_wrapper_end() {
	if ( ! is_product() && is_active_sidebar( 'shop' ) ) {
		echo '</div></div>';
	}
	echo '</div>';
}

// The archive title and category description are already in our page header.
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
add_filter( 'woocommerce_show_page_title', '__return_false' );

/**
 * Header cart link with live count.
 */
function sm_header_cart_link() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	?>
	<a class="sm-icon-btn sm-cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'sigharal-mubdiin' ); ?>">
		<?php sm_icon( 'cart' ); ?>
		<span class="sm-cart-count" data-count="<?php echo esc_attr( $count ); ?>"><?php echo esc_html( number_format_i18n( $count ) ); ?></span>
	</a>
	<?php
}

add_filter( 'woocommerce_add_to_cart_fragments', 'sm_cart_fragment' );
/**
 * Refresh the header cart count after AJAX add-to-cart.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function sm_cart_fragment( $fragments ) {
	ob_start();
	sm_header_cart_link();
	$fragments['a.sm-cart-link'] = ob_get_clean();
	return $fragments;
}

add_filter( 'loop_shop_columns', static fn() => 4 );
add_filter( 'loop_shop_per_page', static fn() => 12 );

add_filter( 'woocommerce_output_related_products_args', 'sm_related_args' );
/**
 * Four related products in one row.
 *
 * @param array $args Args.
 * @return array
 */
function sm_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}

add_filter( 'woocommerce_product_thumbnails_columns', static fn() => 5 );

// Product descriptions start with their own heading.
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );

// Sale badge text.
add_filter(
	'woocommerce_sale_flash',
	static function () {
		return '<span class="onsale">' . esc_html__( 'Offer', 'sigharal-mubdiin' ) . '</span>';
	}
);

add_action( 'woocommerce_single_product_summary', 'sm_single_trust_box', 45 );
/**
 * Reassurance under the add-to-cart button (conversion).
 */
function sm_single_trust_box() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$items = array();
	$f     = class_exists( 'SMC_Store' ) ? SMC_Store::formats( $product ) : array( 'digital' => $product->is_downloadable(), 'physical' => ! $product->is_virtual() );
	if ( $f['digital'] ) {
		$items[] = array( 'download', __( 'PDF edition: download links right after payment', 'sigharal-mubdiin' ) );
		$items[] = array( 'printer', __( 'Print the templates as many times as you need', 'sigharal-mubdiin' ) );
	}
	if ( $f['physical'] ) {
		$items[] = array( 'truck', __( 'Printed edition: carefully packed and shipped', 'sigharal-mubdiin' ) );
		if ( class_exists( 'SMC_Store' ) && SMC_Store::cod_enabled() ) {
			$items[] = array( 'cash', __( 'Cash on delivery available in Morocco', 'sigharal-mubdiin' ) );
		}
	}
	$items[] = array( 'shield', __( 'Secure, encrypted checkout', 'sigharal-mubdiin' ) );
	echo '<ul class="sm-trust-box">';
	foreach ( $items as $it ) {
		echo '<li>' . sm_get_icon( $it[0], array( 'size' => 20 ) ) . '<span>' . esc_html( $it[1] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</ul>';
}

add_action( 'wp_footer', 'sm_sticky_add_to_cart' );
/**
 * Mobile sticky "add to cart" bar on product pages.
 */
function sm_sticky_add_to_cart() {
	if ( ! is_product() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product || ! $product->is_purchasable() ) {
		return;
	}
	?>
	<div class="sm-sticky-cart" hidden>
		<span class="sm-sticky-cart__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		<a class="sm-btn sm-btn--small" href="#sm-buy"><?php echo esc_html( $product->is_type( 'variable' ) ? __( 'Choose an option', 'sigharal-mubdiin' ) : __( 'Add to cart', 'sigharal-mubdiin' ) ); ?></a>
	</div>
	<?php
}

add_action( 'woocommerce_before_add_to_cart_form', static fn() => print '<span id="sm-buy"></span>' );
