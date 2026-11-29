<?php
/**
 * Plugin Name:       Sigharal Core — صغار المبدعين
 * Description:       Store features for the Sigharal Mubdiin paper-engineering book shop: structured book data, printed/PDF editions, buy now, shop filters (age, difficulty, construction, price), analytics readiness, age & difficulty attributes, FAQ, testimonials, newsletter, contact form, SEO/schema, security hardening and one-click store setup.
 * Version:           1.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.0
 * Requires Plugins:  woocommerce
 * Author:            Sigharal Mubdiin
 * License:           GPL-2.0-or-later
 * Text Domain:       sigharal-core
 * Domain Path:       /languages
 * WC requires at least: 9.0
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'SMC_VERSION', '1.1.0' );
define( 'SMC_FILE', __FILE__ );
define( 'SMC_DIR', plugin_dir_path( __FILE__ ) );
define( 'SMC_URL', plugin_dir_url( __FILE__ ) );

require SMC_DIR . 'includes/helpers.php';
require SMC_DIR . 'includes/class-smc-product-fields.php';
require SMC_DIR . 'includes/class-smc-content-types.php';
require SMC_DIR . 'includes/class-smc-shortcodes.php';
require SMC_DIR . 'includes/class-smc-newsletter.php';
require SMC_DIR . 'includes/class-smc-contact.php';
require SMC_DIR . 'includes/class-smc-seo.php';
require SMC_DIR . 'includes/class-smc-security.php';
require SMC_DIR . 'includes/class-smc-setup.php';
require SMC_DIR . 'includes/class-smc-store.php';
require SMC_DIR . 'includes/class-smc-analytics.php';

// Declare compatibility with WooCommerce High-Performance Order Storage and cart/checkout blocks.
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', SMC_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', SMC_FILE, true );
		}
	}
);

add_action(
	'init',
	static function () {
		load_plugin_textdomain( 'sigharal-core', false, dirname( plugin_basename( SMC_FILE ) ) . '/languages' );
	},
	1
);

register_activation_hook( SMC_FILE, array( 'SMC_Newsletter', 'install' ) );
register_activation_hook( SMC_FILE, array( 'SMC_Content_Types', 'activate' ) );
register_activation_hook( SMC_FILE, array( 'SMC_Setup', 'maybe_autorun' ) );

add_action(
	'plugins_loaded',
	static function () {
		SMC_Content_Types::init();
		SMC_Newsletter::init();
		SMC_Contact::init();
		SMC_Security::init();
		SMC_SEO::init();
		SMC_Setup::init();
		SMC_Analytics::init();
		if ( class_exists( 'WooCommerce' ) ) {
			SMC_Product_Fields::init();
			SMC_Shortcodes::init();
			SMC_Store::init();
		}
	}
);
