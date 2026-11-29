<?php
/**
 * Store features: printed / PDF editions, "Buy now", shop filters
 * (category, age, difficulty, construction type, price), product FAQ tab and
 * the "What's included" list.
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Store.
 */
class SMC_Store {

	const EDITION_TAX = 'pa_edition';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'woocommerce_after_shop_loop_item_title', array( __CLASS__, 'loop_formats' ), 8 );
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'included' ), 26 );
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'editions_box' ), 28 );
		add_action( 'woocommerce_after_add_to_cart_button', array( __CLASS__, 'buy_now_button' ) );
		add_filter( 'woocommerce_add_to_cart_redirect', array( __CLASS__, 'buy_now_redirect' ), 20 );
		add_filter( 'woocommerce_product_tabs', array( __CLASS__, 'faq_tab' ), 30 );
		add_action( 'woocommerce_before_shop_loop', array( __CLASS__, 'filters' ), 5 );
		add_action( 'woocommerce_no_products_found', array( __CLASS__, 'filters' ), 5 );
		add_shortcode( 'sm_shop_filters', array( __CLASS__, 'filters_shortcode' ) );
		add_filter( 'woocommerce_available_payment_gateways', array( __CLASS__, 'cod_only_for_print' ) );
		add_filter( 'woocommerce_package_rates', array( __CLASS__, 'prefer_free_shipping' ), 20 );
	}

	/**
	 * Which formats a product is actually sold in (only purchasable, visible
	 * variations count, so a PDF edition without a file is never advertised).
	 *
	 * @param WC_Product $product Product.
	 * @return array{digital:bool,physical:bool}
	 */
	public static function formats( $product ) {
		$out = array(
			'digital'  => false,
			'physical' => false,
		);
		if ( ! $product ) {
			return $out;
		}
		$items = $product->is_type( 'variable' ) ? array_filter( array_map( 'wc_get_product', $product->get_visible_children() ) ) : array( $product );
		foreach ( $items as $p ) {
			if ( ! $p->is_purchasable() ) {
				continue;
			}
			if ( $p->is_downloadable() && $p->get_downloads() ) {
				$out['digital'] = true;
			}
			if ( ! $p->is_virtual() ) {
				$out['physical'] = true;
			}
		}
		return $out;
	}

	/**
	 * Is cash on delivery switched on?
	 *
	 * @return bool
	 */
	public static function cod_enabled() {
		$s = get_option( 'woocommerce_cod_settings', array() );
		return is_array( $s ) && 'yes' === ( $s['enabled'] ?? 'no' );
	}

	/**
	 * Format chips on product cards.
	 */
	public static function loop_formats() {
		global $product;
		$f = self::formats( $product );
		if ( ! $f['digital'] && ! $f['physical'] ) {
			return;
		}
		echo '<div class="sm-chips sm-chips--formats">';
		if ( $f['physical'] ) {
			echo '<span class="sm-chip sm-chip--format">' . smc_icon( 'book', 14 ) . esc_html__( 'Printed book', 'sigharal-core' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( $f['digital'] ) {
			echo '<span class="sm-chip sm-chip--format">' . smc_icon( 'download', 14 ) . esc_html__( 'PDF', 'sigharal-core' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
	}

	/**
	 * "What's included" list in the product summary.
	 */
	public static function included() {
		global $product;
		$lines = $product ? smc_lines( SMC_Product_Fields::get( $product, '_sm_included' ) ) : array();
		if ( ! $lines ) {
			return;
		}
		echo '<div class="sm-included"><h2 class="sm-included__title">' . esc_html__( 'What’s included', 'sigharal-core' ) . '</h2><ul>';
		foreach ( $lines as $l ) {
			echo '<li>' . smc_icon( 'check', 16 ) . '<span>' . esc_html( $l ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</ul></div>';
	}

	/**
	 * Explain each edition above the variation picker.
	 */
	public static function editions_box() {
		global $product;
		$f = self::formats( $product );
		if ( ! $f['digital'] && ! $f['physical'] ) {
			return;
		}
		$cards = array();
		if ( $f['physical'] ) {
			$lines = array( __( 'Shipped to your address', 'sigharal-core' ) );
			if ( self::cod_enabled() ) {
				$lines[] = __( 'Pay by card, or cash on delivery in Morocco', 'sigharal-core' );
			}
			$cards[] = array( 'truck', __( 'Printed book', 'sigharal-core' ), $lines );
		}
		if ( $f['digital'] ) {
			$cards[] = array(
				'download',
				__( 'PDF download', 'sigharal-core' ),
				array( __( 'Download links right after card payment', 'sigharal-core' ), __( 'Nothing is shipped', 'sigharal-core' ) ),
			);
		}
		echo '<div class="sm-editions" role="note"><p class="sm-editions__title">' . esc_html__( 'Choose your edition', 'sigharal-core' ) . '</p><ul>';
		foreach ( $cards as $c ) {
			echo '<li>' . smc_icon( $c[0], 22 ) . '<div><strong>' . esc_html( $c[1] ) . '</strong><span>' . esc_html( implode( ' · ', $c[2] ) ) . '</span></div></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</ul></div>';
	}

	/**
	 * "Buy now" next to "Add to cart": adds the item and goes straight to checkout.
	 */
	public static function buy_now_button() {
		global $product;
		if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
			return;
		}
		$classes = 'button alt sm-buy-now' . ( $product->is_type( 'variable' ) ? ' sm-buy-now--variable' : '' );
		echo '<button type="submit" name="sm_buy_now" value="1" class="' . esc_attr( $classes ) . '">' . esc_html__( 'Buy now', 'sigharal-core' ) . '</button>';
		if ( $product->is_type( 'variable' ) ) {
			// Mirror the disabled state WooCommerce gives the add-to-cart button.
			wp_add_inline_script(
				'wc-add-to-cart-variation',
				"jQuery('form.variations_form').on('show_variation hide_variation reset_data', function(e, v, ok){var b=jQuery(this).find('.sm-buy-now');b.toggleClass('disabled', e.type!=='show_variation' || ok===false);});"
			);
		}
	}

	/**
	 * Redirect "Buy now" to checkout.
	 *
	 * @param string $url URL.
	 * @return string
	 */
	public static function buy_now_redirect( $url ) {
		if ( ! empty( $_REQUEST['sm_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verifies the add-to-cart request.
			return wc_get_checkout_url();
		}
		return $url;
	}

	/**
	 * Product FAQ tab, from FAQ entries in the "product" group.
	 *
	 * @param array $tabs Tabs.
	 * @return array
	 */
	public static function faq_tab( $tabs ) {
		$term = get_term_by( 'slug', 'product', 'sm_faq_group' );
		if ( $term && $term->count > 0 ) {
			$tabs['sm_faq'] = array(
				'title'    => __( 'FAQ', 'sigharal-core' ),
				'priority' => 40,
				'callback' => static function () {
					echo '<h2>' . esc_html__( 'Frequently asked questions', 'sigharal-core' ) . '</h2>';
					echo do_shortcode( '[sm_faq group="product" limit="8"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				},
			);
		}
		return $tabs;
	}

	/**
	 * Attribute filters shown on the shop.
	 *
	 * @return array taxonomy => label
	 */
	private static function filter_taxonomies() {
		return array(
			'pa_age'          => __( 'Age', 'sigharal-core' ),
			'pa_difficulty'   => __( 'Difficulty', 'sigharal-core' ),
			'pa_construction' => __( 'Construction type', 'sigharal-core' ),
			'pa_edition'      => __( 'Edition', 'sigharal-core' ),
		);
	}

	/**
	 * Print the filter panel on shop and product-taxonomy archives.
	 */
	public static function filters() {
		static $done = false;
		if ( $done || ! ( is_shop() || is_product_taxonomy() ) || is_search() ) {
			return;
		}
		$done = true;
		echo self::filters_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Shortcode.
	 *
	 * @return string
	 */
	public static function filters_shortcode() {
		return self::filters_html();
	}

	/**
	 * Filter form. Plain GET form understood by WooCommerce's own query
	 * (filter_*, min_price, max_price), so it needs no extra plugin or JS.
	 *
	 * @return string
	 */
	public static function filters_html() {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only filters.
		$action = is_product_taxonomy() ? get_term_link( get_queried_object() ) : wc_get_page_permalink( 'shop' );
		if ( is_wp_error( $action ) ) {
			$action = wc_get_page_permalink( 'shop' );
		}
		$active = 0;
		ob_start();
		echo '<form class="sm-filters__form" method="get" action="' . esc_url( $action ) . '">';

		if ( ! is_product_taxonomy() ) {
			$cats = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => true,
					'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				)
			);
			$cur  = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : '';
			$active += $cur ? 1 : 0;
			echo '<label class="sm-filters__field"><span>' . esc_html__( 'Category', 'sigharal-core' ) . '</span><select name="product_cat"><option value="">' . esc_html__( 'All', 'sigharal-core' ) . '</option>';
			foreach ( is_array( $cats ) ? $cats : array() as $t ) {
				echo '<option value="' . esc_attr( $t->slug ) . '"' . selected( $cur, $t->slug, false ) . '>' . esc_html( $t->name ) . '</option>';
			}
			echo '</select></label>';
		}

		foreach ( self::filter_taxonomies() as $tax => $label ) {
			if ( ! taxonomy_exists( $tax ) ) {
				continue;
			}
			$terms = get_terms(
				array(
					'taxonomy'   => $tax,
					'hide_empty' => true,
					'orderby'    => 'menu_order',
				)
			);
			if ( ! $terms || is_wp_error( $terms ) ) {
				continue;
			}
			$key     = 'filter_' . substr( $tax, 3 );
			$cur     = isset( $_GET[ $key ] ) ? sanitize_title( wp_unslash( $_GET[ $key ] ) ) : '';
			$active += $cur ? 1 : 0;
			echo '<label class="sm-filters__field"><span>' . esc_html( $label ) . '</span><select name="' . esc_attr( $key ) . '"><option value="">' . esc_html__( 'All', 'sigharal-core' ) . '</option>';
			foreach ( $terms as $t ) {
				echo '<option value="' . esc_attr( $t->slug ) . '"' . selected( $cur, $t->slug, false ) . '>' . esc_html( $t->name ) . '</option>';
			}
			echo '</select></label>';
		}

		$min     = isset( $_GET['min_price'] ) ? wc_format_decimal( sanitize_text_field( wp_unslash( $_GET['min_price'] ) ) ) : '';
		$max     = isset( $_GET['max_price'] ) ? wc_format_decimal( sanitize_text_field( wp_unslash( $_GET['max_price'] ) ) ) : '';
		$active += ( '' !== $min || '' !== $max ) ? 1 : 0;
		/* translators: %s: currency symbol. */
		echo '<fieldset class="sm-filters__field sm-filters__price"><legend>' . esc_html( sprintf( __( 'Price (%s)', 'sigharal-core' ), html_entity_decode( get_woocommerce_currency_symbol() ) ) ) . '</legend>';
		echo '<input type="number" inputmode="numeric" min="0" step="1" name="min_price" value="' . esc_attr( $min ) . '" placeholder="' . esc_attr__( 'From', 'sigharal-core' ) . '" aria-label="' . esc_attr__( 'Minimum price', 'sigharal-core' ) . '">';
		echo '<input type="number" inputmode="numeric" min="0" step="1" name="max_price" value="' . esc_attr( $max ) . '" placeholder="' . esc_attr__( 'To', 'sigharal-core' ) . '" aria-label="' . esc_attr__( 'Maximum price', 'sigharal-core' ) . '"></fieldset>';

		if ( isset( $_GET['orderby'] ) ) {
			echo '<input type="hidden" name="orderby" value="' . esc_attr( sanitize_key( wp_unslash( $_GET['orderby'] ) ) ) . '">';
		}
		echo '<div class="sm-filters__actions"><button type="submit" class="button sm-btn">' . esc_html__( 'Apply', 'sigharal-core' ) . '</button>';
		if ( $active ) {
			echo '<a class="sm-filters__clear" href="' . esc_url( $action ) . '">' . esc_html__( 'Clear filters', 'sigharal-core' ) . '</a>';
		}
		echo '</div></form>';
		$form = ob_get_clean();
		// phpcs:enable

		$summary = esc_html__( 'Filter products', 'sigharal-core' );
		if ( $active ) {
			$summary .= ' <span class="sm-filters__count">' . esc_html( number_format_i18n( $active ) ) . '</span>';
		}
		return '<details class="sm-filters"' . ( $active ? ' open' : '' ) . '><summary>' . smc_icon( 'filter', 18 ) . '<span>' . $summary . '</span></summary>' . $form . '</details>';
	}

	/**
	 * Cash on delivery only for carts of printed books: a PDF would otherwise
	 * be unlocked before the cash is collected.
	 *
	 * @param array $gateways Gateways.
	 * @return array
	 */
	public static function cod_only_for_print( $gateways ) {
		if ( isset( $gateways['cod'] ) && function_exists( 'WC' ) && WC()->cart && ! is_admin() ) {
			foreach ( WC()->cart->get_cart() as $item ) {
				if ( ! empty( $item['data'] ) && $item['data']->is_downloadable() ) {
					unset( $gateways['cod'] );
					break;
				}
			}
		}
		return $gateways;
	}

	/**
	 * When free shipping applies, hide the paid flat rate of the same zone.
	 *
	 * @param array $rates Rates.
	 * @return array
	 */
	public static function prefer_free_shipping( $rates ) {
		$free = array_filter( $rates, static fn( $r ) => 'free_shipping' === $r->get_method_id() );
		return $free ? $free + array_filter( $rates, static fn( $r ) => ! in_array( $r->get_method_id(), array( 'flat_rate', 'free_shipping' ), true ) ) : $rates;
	}

}
