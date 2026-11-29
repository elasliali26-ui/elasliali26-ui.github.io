<?php
/**
 * Analytics readiness: Google Analytics 4, Google Search Console verification
 * and Meta Pixel. Nothing is printed until the owner enters an ID under
 * Settings → Analytics. Purchase events fire once per order on the
 * "order received" page.
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Analytics.
 */
class SMC_Analytics {

	const OPTION = 'smc_analytics';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'wp_head', array( __CLASS__, 'head' ), 1 );
		add_action( 'woocommerce_thankyou', array( __CLASS__, 'purchase' ), 20 );
	}

	/**
	 * Saved settings.
	 *
	 * @return array{ga4:string,gsc:string,pixel:string}
	 */
	public static function settings() {
		return wp_parse_args(
			(array) get_option( self::OPTION, array() ),
			array(
				'ga4'   => '',
				'gsc'   => '',
				'pixel' => '',
			)
		);
	}

	/**
	 * Settings page.
	 */
	public static function menu() {
		add_options_page( __( 'Analytics', 'sigharal-core' ), __( 'Analytics', 'sigharal-core' ), 'manage_options', 'smc-analytics', array( __CLASS__, 'page' ) );
	}

	/**
	 * Register setting.
	 */
	public static function register() {
		register_setting(
			'smc_analytics',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
			)
		);
	}

	/**
	 * Keep only well-formed IDs.
	 *
	 * @param mixed $in Input.
	 * @return array
	 */
	public static function sanitize( $in ) {
		$in  = is_array( $in ) ? $in : array();
		$ga4 = strtoupper( trim( (string) ( $in['ga4'] ?? '' ) ) );
		$gsc = trim( (string) ( $in['gsc'] ?? '' ) );
		// Accept the whole <meta> tag pasted from Search Console too.
		if ( preg_match( '/content=["\']([^"\']+)["\']/', $gsc, $m ) ) {
			$gsc = $m[1];
		}
		$pixel = trim( (string) ( $in['pixel'] ?? '' ) );
		return array(
			'ga4'   => preg_match( '/^G-[A-Z0-9]{4,20}$/', $ga4 ) ? $ga4 : '',
			'gsc'   => preg_match( '/^[A-Za-z0-9_\-]{10,100}$/', $gsc ) ? $gsc : '',
			'pixel' => preg_match( '/^\d{8,20}$/', $pixel ) ? $pixel : '',
		);
	}

	/**
	 * Render settings page.
	 */
	public static function page() {
		$s = self::settings();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Analytics', 'sigharal-core' ); ?></h1>
			<p><?php esc_html_e( 'Paste your IDs to switch tracking on. Leave a field empty to keep it off. Mention any tool you enable in your privacy policy.', 'sigharal-core' ); ?></p>
			<form method="post" action="options.php">
				<?php settings_fields( 'smc_analytics' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="smc_ga4"><?php esc_html_e( 'Google Analytics 4 measurement ID', 'sigharal-core' ); ?></label></th>
						<td><input id="smc_ga4" class="regular-text" dir="ltr" name="<?php echo esc_attr( self::OPTION ); ?>[ga4]" value="<?php echo esc_attr( $s['ga4'] ); ?>" placeholder="G-XXXXXXXXXX"></td>
					</tr>
					<tr>
						<th scope="row"><label for="smc_gsc"><?php esc_html_e( 'Google Search Console verification code', 'sigharal-core' ); ?></label></th>
						<td><input id="smc_gsc" class="regular-text" dir="ltr" name="<?php echo esc_attr( self::OPTION ); ?>[gsc]" value="<?php echo esc_attr( $s['gsc'] ); ?>">
							<p class="description"><?php esc_html_e( 'The HTML-tag method: paste the whole tag or only its content value. Submit /wp-sitemap.xml in Search Console afterwards.', 'sigharal-core' ); ?></p></td>
					</tr>
					<tr>
						<th scope="row"><label for="smc_pixel"><?php esc_html_e( 'Meta Pixel ID', 'sigharal-core' ); ?></label></th>
						<td><input id="smc_pixel" class="regular-text" dir="ltr" name="<?php echo esc_attr( self::OPTION ); ?>[pixel]" value="<?php echo esc_attr( $s['pixel'] ); ?>" inputmode="numeric"></td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Head tags.
	 */
	public static function head() {
		$s = self::settings();
		if ( $s['gsc'] && is_front_page() ) {
			echo '<meta name="google-site-verification" content="' . esc_attr( $s['gsc'] ) . '">' . "\n";
		}
		if ( current_user_can( 'manage_woocommerce' ) ) {
			return; // Do not count the shop team's own visits.
		}
		if ( $s['ga4'] ) {
			printf(
				"<script async src=\"https://www.googletagmanager.com/gtag/js?id=%1\$s\"></script>\n<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',%2\$s);</script>\n",
				esc_attr( $s['ga4'] ),
				wp_json_encode( $s['ga4'] )
			);
		}
		if ( $s['pixel'] ) {
			printf(
				"<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init',%s);fbq('track','PageView');</script>\n",
				wp_json_encode( $s['pixel'] )
			);
		}
	}

	/**
	 * Purchase event, once per order.
	 *
	 * @param int $order_id Order ID.
	 */
	public static function purchase( $order_id ) {
		$s     = self::settings();
		$order = $order_id ? wc_get_order( $order_id ) : false;
		if ( ! $order || ( ! $s['ga4'] && ! $s['pixel'] ) || $order->get_meta( '_smc_tracked' ) || current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$order->update_meta_data( '_smc_tracked', 1 );
		$order->save_meta_data();
		$items = array();
		foreach ( $order->get_items() as $item ) {
			$product = $item->get_product();
			$items[] = array(
				'item_id'   => $product ? ( $product->get_sku() ? $product->get_sku() : (string) $product->get_id() ) : '',
				'item_name' => $item->get_name(),
				'quantity'  => (int) $item->get_quantity(),
				'price'     => (float) $order->get_item_subtotal( $item ),
			);
		}
		$payload = array(
			'transaction_id' => (string) $order->get_order_number(),
			'value'          => (float) $order->get_total(),
			'currency'       => $order->get_currency(),
			'shipping'       => (float) $order->get_shipping_total(),
			'items'          => $items,
		);
		echo '<script>';
		if ( $s['ga4'] ) {
			echo 'if(window.gtag){gtag("event","purchase",' . wp_json_encode( $payload ) . ');}';
		}
		if ( $s['pixel'] ) {
			echo 'if(window.fbq){fbq("track","Purchase",' . wp_json_encode(
				array(
					'value'    => $payload['value'],
					'currency' => $payload['currency'],
				)
			) . ');}';
		}
		echo '</script>';
	}
}
