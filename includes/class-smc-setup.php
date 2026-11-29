<?php
/**
 * One-click store setup (Tools → Store setup).
 *
 * Creates — without duplicating on re-run — the categories with artwork,
 * the Age / Difficulty / Edition attributes, all pages with starter content,
 * menus, homepage, FAQ, starter blog posts, WooCommerce settings and Book 1
 * (the paper robot) as a downloadable product with two licences.
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Setup.
 */
class SMC_Setup {

	/**
	 * Log lines for the current run.
	 *
	 * @var string[]
	 */
	private static $log = array();

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_smc_run_setup', array( __CLASS__, 'handle' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notice' ) );
	}

	/**
	 * Menu.
	 */
	public static function menu() {
		add_management_page( __( 'Store setup', 'sigharal-core' ), __( 'Store setup', 'sigharal-core' ), 'manage_options', 'smc-setup', array( __CLASS__, 'page' ) );
	}

	/**
	 * Nudge to run setup.
	 */
	public static function notice() {
		if ( get_option( 'smc_setup_done' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && 'tools_page_smc-setup' === $screen->id ) {
			return;
		}
		echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'Sigharal Mubdiin:', 'sigharal-core' ) . '</strong> ' . esc_html__( 'Run the one-click store setup to create categories, pages, menus and the first book.', 'sigharal-core' ) . ' <a class="button button-primary" href="' . esc_url( admin_url( 'tools.php?page=smc-setup' ) ) . '">' . esc_html__( 'Open store setup', 'sigharal-core' ) . '</a></p></div>';
	}

	/**
	 * Currencies offered in the form.
	 *
	 * @return array
	 */
	private static function currencies() {
		return array( 'USD', 'SAR', 'AED', 'KWD', 'QAR', 'BHD', 'OMR', 'JOD', 'EGP', 'MAD', 'TND', 'DZD', 'IQD', 'EUR' );
	}

	/**
	 * Admin page.
	 */
	public static function page() {
		$last = get_option( 'smc_setup_log', array() );
		$cur  = get_option( 'smc_setup_done' ) ? get_option( 'woocommerce_currency', 'MAD' ) : 'MAD';
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Sigharal Mubdiin — store setup', 'sigharal-core' ); ?></h1>
			<p><?php esc_html_e( 'Safe to run more than once: existing pages, categories and products are kept and only missing items are created.', 'sigharal-core' ); ?></p>
			<?php if ( ! wp_get_theme( 'sigharal-mubdiin' )->exists() ) : ?>
				<div class="notice notice-warning inline"><p><?php esc_html_e( 'The Sigharal Mubdiin theme is not installed. The homepage sections come from that theme.', 'sigharal-core' ); ?></p></div>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
				<input type="hidden" name="action" value="smc_run_setup">
				<?php wp_nonce_field( 'smc_run_setup' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="smc_currency"><?php esc_html_e( 'Store currency', 'sigharal-core' ); ?></label></th>
						<td><select id="smc_currency" name="smc_currency">
							<?php foreach ( self::currencies() as $c ) : ?>
								<option value="<?php echo esc_attr( $c ); ?>" <?php selected( $cur, $c ); ?>><?php echo esc_html( $c ); ?></option>
							<?php endforeach; ?>
						</select></td>
					</tr>
					<tr>
						<th scope="row"><label for="smc_price_print"><?php esc_html_e( 'Book 1 price — printed book (shipped)', 'sigharal-core' ); ?></label></th>
						<td><input id="smc_price_print" name="smc_price_print" type="number" step="0.01" min="0" value="149"> <span class="description"><?php esc_html_e( 'Placeholder, confirm against your printing cost.', 'sigharal-core' ); ?></span></td>
					</tr>
					<tr>
						<th scope="row"><label for="smc_price_pdf"><?php esc_html_e( 'Book 1 price — PDF download', 'sigharal-core' ); ?></label></th>
						<td><input id="smc_price_pdf" name="smc_price_pdf" type="number" step="0.01" min="0" value="79"></td>
					</tr>
					<tr>
						<th scope="row"><label for="smc_stock_print"><?php esc_html_e( 'Printed copies in stock', 'sigharal-core' ); ?></label></th>
						<td><input id="smc_stock_print" name="smc_stock_print" type="number" step="1" min="0" value=""> <span class="description"><?php esc_html_e( 'Leave empty if you print on demand (no stock limit).', 'sigharal-core' ); ?></span></td>
					</tr>
					<tr>
						<th scope="row"><label for="smc_book_pdf"><?php esc_html_e( 'Book 1 PDF (the file customers download)', 'sigharal-core' ); ?></label></th>
						<td><input id="smc_book_pdf" name="smc_book_pdf" type="file" accept="application/pdf">
							<p class="description"><?php esc_html_e( 'Stored in WooCommerce’s protected downloads folder, never in a public folder. You can also add it later under Products → Variations → Downloadable files.', 'sigharal-core' ); ?></p></td>
					</tr>
					<tr>
						<th scope="row"><label for="smc_book_zip"><?php esc_html_e( 'Optional extra download (ZIP of SVG templates)', 'sigharal-core' ); ?></label></th>
						<td><input id="smc_book_zip" name="smc_book_zip" type="file" accept=".zip,application/zip"></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Visibility', 'sigharal-core' ); ?></th>
						<td><label><input type="checkbox" name="smc_coming_soon" value="1"> <?php esc_html_e( 'Keep the store in “Coming soon” mode (only logged-in admins see it) until you launch.', 'sigharal-core' ); ?></label></td>
					</tr>
				</table>
				<?php submit_button( __( 'Run store setup', 'sigharal-core' ) ); ?>
			</form>
			<?php if ( $last ) : ?>
				<h2><?php esc_html_e( 'Last run', 'sigharal-core' ); ?></h2>
				<ol>
					<?php foreach ( $last as $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Form handler.
	 */
	public static function handle() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'sigharal-core' ) );
		}
		check_admin_referer( 'smc_run_setup' );
		$opts  = array(
			'currency'    => in_array( $_POST['smc_currency'] ?? '', self::currencies(), true ) ? sanitize_text_field( wp_unslash( $_POST['smc_currency'] ) ) : 'MAD',
			'price_print' => wc_format_decimal( sanitize_text_field( wp_unslash( $_POST['smc_price_print'] ?? '149' ) ) ),
			'price_pdf'   => wc_format_decimal( sanitize_text_field( wp_unslash( $_POST['smc_price_pdf'] ?? '79' ) ) ),
			'stock_print' => isset( $_POST['smc_stock_print'] ) && '' !== $_POST['smc_stock_print'] ? absint( $_POST['smc_stock_print'] ) : null,
			'coming_soon' => ! empty( $_POST['smc_coming_soon'] ),
			'files'       => array(),
		);
		foreach ( array( 'smc_book_pdf' => array( 'pdf', 'application/pdf' ), 'smc_book_zip' => array( 'zip', 'application/zip' ) ) as $field => $type ) {
			if ( empty( $_FILES[ $field ]['name'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
				continue;
			}
			$saved = self::store_protected_upload( $_FILES[ $field ], $type ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			if ( is_wp_error( $saved ) ) {
				self::$log[] = $saved->get_error_message();
			} else {
				$opts['files'][] = $saved;
			}
		}
		self::run( $opts );
		wp_safe_redirect( admin_url( 'tools.php?page=smc-setup' ) );
		exit;
	}

	/**
	 * Move an uploaded file into wp-content/uploads/woocommerce_uploads/.
	 *
	 * @param array $file  $_FILES entry.
	 * @param array $type  [ext, mime].
	 * @return array|WP_Error [name, url]
	 */
	private static function store_protected_upload( $file, $type ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		$dir_filter = static function ( $dirs ) {
			$dirs['subdir'] = '/woocommerce_uploads' . $dirs['subdir'];
			$dirs['path']   = $dirs['basedir'] . $dirs['subdir'];
			$dirs['url']    = $dirs['baseurl'] . $dirs['subdir'];
			return $dirs;
		};
		add_filter( 'upload_dir', $dir_filter );
		$res = wp_handle_upload(
			$file,
			array(
				'test_form' => false,
				'mimes'     => array( $type[0] => $type[1] ),
			)
		);
		remove_filter( 'upload_dir', $dir_filter );
		if ( isset( $res['error'] ) ) {
			return new WP_Error( 'smc_upload', $res['error'] );
		}
		return array( 'name' => self::download_name( $res['file'] ), 'url' => $res['url'] );
	}

	/**
	 * Friendly download name.
	 *
	 * @param string $path File path.
	 * @return string
	 */
	private static function download_name( $path ) {
		return str_ends_with( strtolower( $path ), '.zip' ) ? 'قوالب SVG بالأبيض والأسود للتلوين' : 'كتاب الروبوت الورقي (PDF)';
	}

	/**
	 * Make sure uploads/woocommerce_uploads is not browsable or directly downloadable
	 * (WooCommerce does the same on install; this repeats it in case the folder was removed).
	 */
	private static function protect_downloads_dir() {
		$up  = wp_upload_dir();
		$dir = trailingslashit( $up['basedir'] ) . 'woocommerce_uploads';
		wp_mkdir_p( $dir );
		if ( ! file_exists( $dir . '/.htaccess' ) ) {
			file_put_contents( $dir . '/.htaccess', "deny from all\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
		if ( ! file_exists( $dir . '/index.html' ) ) {
			file_put_contents( $dir . '/index.html', '' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
	}

	/**
	 * Copy local files into the protected folder (used by WP-CLI / scripted setup).
	 *
	 * @param string[] $paths Absolute paths.
	 * @return array
	 */
	public static function protect_local_files( $paths ) {
		self::protect_downloads_dir();
		$up   = wp_upload_dir();
		$dest = trailingslashit( $up['basedir'] ) . 'woocommerce_uploads/' . gmdate( 'Y/m' );
		wp_mkdir_p( $dest );
		$out = array();
		foreach ( $paths as $p ) {
			if ( ! is_readable( $p ) ) {
				continue;
			}
			$name = wp_unique_filename( $dest, basename( $p ) );
			copy( $p, $dest . '/' . $name );
			$out[] = array( 'name' => self::download_name( $p ), 'url' => $up['baseurl'] . '/woocommerce_uploads/' . gmdate( 'Y/m' ) . '/' . $name );
		}
		return $out;
	}

	/**
	 * Run everything.
	 *
	 * @param array $opts Options.
	 * @return string[] Log.
	 */
	public static function run( $opts = array() ) {
		$opts    = wp_parse_args(
			$opts,
			array(
				'currency'    => 'MAD',
				'price_print' => '149',
				'price_pdf'   => '79',
				'stock_print' => null,
				'coming_soon' => true,
				'files'       => array(),
			)
		);
		$content = require SMC_DIR . 'setup-data/content.php';

		self::step_site_settings( $opts );
		if ( class_exists( 'WooCommerce' ) ) {
			self::step_woocommerce_settings( $opts );
			self::step_shipping();
			self::step_payments();
			$attr = self::step_attributes( $content['attributes'] );
			$cats = self::step_categories( $content['categories'] );
		}
		$pages = self::step_pages( $content['pages'] );
		self::step_homepage( $pages );
		self::step_faq( $content['faq'], $content['faq_groups'] );
		self::step_posts( $content['posts'], $content['post_categories'] );
		if ( class_exists( 'WooCommerce' ) ) {
			self::step_product( $opts );
		}
		self::step_menus( $pages );

		flush_rewrite_rules( false );
		update_option( 'smc_setup_done', time() );
		update_option( 'smc_setup_log', self::$log, false );
		return self::$log;
	}

	/**
	 * Server deployments only: when setup-data/autorun.json exists (it is not
	 * part of the downloadable plugin), run the setup once on activation with
	 * the options in that file, then remove the file.
	 */
	public static function maybe_autorun() {
		$file = SMC_DIR . 'setup-data/autorun.json';
		if ( ! file_exists( $file ) || get_option( 'smc_setup_done' ) || ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		$opts = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$opts = is_array( $opts ) ? $opts : array();
		if ( ! get_current_user_id() ) {
			$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
			if ( $admins ) {
				wp_set_current_user( $admins[0]->ID );
			}
		}
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 600 );
		}
		self::run(
			array(
				'currency'    => sanitize_text_field( $opts['currency'] ?? 'MAD' ),
				'price_print' => wc_format_decimal( $opts['price_print'] ?? '149' ),
				'price_pdf'   => wc_format_decimal( $opts['price_pdf'] ?? '79' ),
				'stock_print' => isset( $opts['stock_print'] ) ? absint( $opts['stock_print'] ) : null,
				'coming_soon' => ! empty( $opts['coming_soon'] ),
				'files'       => array(),
			)
		);
		wp_delete_file( $file );
	}

	/* ================================================================ steps */

	/**
	 * General WordPress settings.
	 *
	 * @param array $opts Options.
	 */
	private static function step_site_settings( $opts ) {
		update_option( 'blogname', 'صغار المبدعين' );
		update_option( 'blogdescription', 'اقرأ. قُصّ. اطوِ. ابنِ! كتب هندسة ورقية للأطفال من 6 إلى 12 سنة' );
		self::install_arabic();
		if ( ! get_option( 'permalink_structure' ) ) {
			update_option( 'permalink_structure', '/%postname%/' );
		}
		update_option( 'default_comment_status', 'closed' );
		$og = self::import_image( 'og-image.jpg', 'صغار المبدعين: حوّل الورق إلى اختراعات مذهلة' );
		if ( $og ) {
			update_option( 'smc_social_image', wp_get_attachment_image_url( $og, 'full' ) );
		}
		self::$log[] = 'Site title, tagline and permalinks set.';
	}

	/**
	 * Download the Arabic language pack for WordPress (and translations for
	 * WooCommerce) from wordpress.org, then switch the site language to Arabic.
	 */
	private static function install_arabic() {
		require_once ABSPATH . 'wp-admin/includes/translation-install.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		$have = in_array( 'ar', get_available_languages(), true );
		if ( ! $have && wp_can_install_language_pack() ) {
			$have = (bool) wp_download_language_pack( 'ar' );
		}
		if ( $have ) {
			update_option( 'WPLANG', 'ar' );
			wp_clean_update_cache();
			wp_update_plugins();
			wp_update_themes();
			$updates = wp_get_translation_updates();
			if ( $updates ) {
				$upgrader = new Language_Pack_Upgrader( new Automatic_Upgrader_Skin() );
				$upgrader->bulk_upgrade( $updates );
			}
			self::$log[] = 'Arabic language packs installed; site language set to Arabic.';
		} else {
			self::$log[] = 'Could not download the Arabic language pack automatically. Set it under Settings → General → Site Language.';
		}
	}

	/**
	 * WooCommerce settings suited to a digital-first book shop.
	 *
	 * @param array $opts Options.
	 */
	private static function step_woocommerce_settings( $opts ) {
		if ( class_exists( 'WC_Install' ) ) {
			WC_Install::create_pages();
		}
		$settings = array(
			'woocommerce_currency'                             => $opts['currency'],
			'woocommerce_currency_pos'                         => 'right_space',
			'woocommerce_default_country'                      => 'MA',
			'woocommerce_store_city'                           => '',
			'woocommerce_allowed_countries'                    => 'all',
			'woocommerce_ship_to_countries'                    => '',
			'woocommerce_specific_ship_to_countries'           => array(),
			'woocommerce_default_customer_address'             => 'base',
			'woocommerce_calc_taxes'                           => 'no',
			'woocommerce_enable_coupons'                       => 'yes',
			'woocommerce_calc_discounts_sequentially'          => 'no',
			'woocommerce_manage_stock'                         => 'yes',
			'woocommerce_notify_low_stock'                     => 'yes',
			'woocommerce_notify_no_stock'                      => 'yes',
			'woocommerce_notify_low_stock_amount'              => '5',
			'woocommerce_hold_stock_minutes'                   => '60',
			'woocommerce_stock_format'                         => '',
			'woocommerce_enable_shipping_calc'                 => 'yes',
			'woocommerce_shipping_cost_requires_address'       => 'no',
			'woocommerce_ship_to_destination'                  => 'billing',
			'woocommerce_weight_unit'                          => 'kg',
			'woocommerce_dimension_unit'                       => 'cm',
			'woocommerce_email_from_name'                      => 'صغار المبدعين',
			'woocommerce_price_num_decimals'                   => in_array( $opts['currency'], array( 'KWD', 'BHD', 'OMR', 'JOD', 'IQD', 'TND' ), true ) ? '3' : '2',
			'woocommerce_enable_guest_checkout'                => 'yes',
			'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
			'woocommerce_enable_myaccount_registration'        => 'yes',
			'woocommerce_enable_reviews'                       => 'yes',
			'woocommerce_review_rating_verification_label'     => 'yes',
			'woocommerce_review_rating_verification_required'  => 'yes',
			'woocommerce_enable_review_rating'                 => 'yes',
			'woocommerce_review_rating_required'               => 'yes',
			'woocommerce_file_download_method'                 => 'force',
			'woocommerce_downloads_require_login'              => 'no',
			'woocommerce_downloads_grant_access_after_payment' => 'yes',
			'woocommerce_downloads_add_hash_to_filename'       => 'yes',
			'woocommerce_downloads_redirect_fallback_allowed'  => 'no',
			'woocommerce_enable_ajax_add_to_cart'              => 'yes',
			'woocommerce_cart_redirect_after_add'              => 'no',
			'woocommerce_shop_page_display'                    => '',
			'woocommerce_default_catalog_orderby'              => 'popularity',
			'woocommerce_thumbnail_cropping'                   => 'custom',
			'woocommerce_thumbnail_cropping_custom_width'      => '4',
			'woocommerce_thumbnail_cropping_custom_height'     => '5',
			'woocommerce_coming_soon'                          => $opts['coming_soon'] ? 'yes' : 'no',
			'woocommerce_store_pages_only'                     => 'no',
		);
		foreach ( $settings as $k => $v ) {
			update_option( $k, $v );
		}
		self::protect_downloads_dir();
		self::$log[] = sprintf( 'WooCommerce: base country Morocco, coupons and stock management on, taxes off (see the admin manual), currency %s, guest checkout, verified-buyer reviews, protected downloads, %s.', $opts['currency'], $opts['coming_soon'] ? 'coming-soon mode ON' : 'store visible' );
	}

	/**
	 * Shipping zones: Morocco (flat rate + free shipping above a threshold)
	 * and the rest of the world (flat rate). All amounts are placeholders the
	 * owner edits under WooCommerce → Settings → Shipping. Runs once.
	 */
	private static function step_shipping() {
		if ( get_option( 'smc_shipping_done' ) || ! class_exists( 'WC_Shipping_Zone' ) ) {
			return;
		}
		$ma = new WC_Shipping_Zone();
		$ma->set_zone_name( 'المغرب' );
		$ma->set_zone_order( 1 );
		$ma->add_location( 'MA', 'country' );
		$ma->save();
		$flat = $ma->add_shipping_method( 'flat_rate' );
		self::set_method_settings( 'flat_rate', $flat, array( 'title' => 'توصيل داخل المغرب', 'tax_status' => 'none', 'cost' => '35' ) );
		$free = $ma->add_shipping_method( 'free_shipping' );
		self::set_method_settings( 'free_shipping', $free, array( 'title' => 'توصيل مجاني داخل المغرب', 'requires' => 'min_amount', 'min_amount' => '300', 'ignore_discounts' => 'no' ) );

		$world = new WC_Shipping_Zone();
		$world->set_zone_name( 'باقي دول العالم' );
		$world->set_zone_order( 2 );
		$world->save();
		// A zone without locations never matches; use the "Rest of the world" zone (id 0) instead.
		$rest = new WC_Shipping_Zone( 0 );
		$intl = $rest->add_shipping_method( 'flat_rate' );
		self::set_method_settings( 'flat_rate', $intl, array( 'title' => 'شحن دولي', 'tax_status' => 'none', 'cost' => '200' ) );
		$world->delete();

		update_option( 'smc_cod_methods', array( 'flat_rate:' . $flat, 'free_shipping:' . $free ) );
		update_option( 'smc_shipping_done', time() );
		WC_Cache_Helper::get_transient_version( 'shipping', true );
		self::$log[] = 'Shipping: Morocco 35 MAD, free from 300 MAD; rest of world 200 MAD (placeholders, edit before launch).';
	}

	/**
	 * Save a shipping method instance's settings.
	 *
	 * @param string $method   Method id.
	 * @param int    $instance Instance id.
	 * @param array  $settings Settings.
	 */
	private static function set_method_settings( $method, $instance, $settings ) {
		$key = 'woocommerce_' . $method . '_' . $instance . '_settings';
		update_option( $key, array_merge( (array) get_option( $key, array() ), $settings ) );
	}

	/**
	 * Payments: cash on delivery for printed books shipped inside Morocco.
	 * Card payments come from the official Stripe plugin, which the owner
	 * connects to their own Stripe account; nothing is pre-filled here.
	 */
	private static function step_payments() {
		$methods = get_option( 'smc_cod_methods', array() );
		$cod     = (array) get_option( 'woocommerce_cod_settings', array() );
		$cod     = array_merge(
			$cod,
			array(
				'enabled'            => 'yes',
				'title'              => 'الدفع نقدًا عند الاستلام',
				'description'        => 'ادفع نقدًا لموظف التوصيل عند استلام الكتاب المطبوع. متاح داخل المغرب فقط.',
				'instructions'       => 'ادفع المبلغ نقدًا عند استلام الكتاب المطبوع.',
				'enable_for_methods' => $methods,
				'enable_for_virtual' => 'no',
			)
		);
		update_option( 'woocommerce_cod_settings', $cod );
		foreach ( array( 'bacs', 'cheque' ) as $off ) {
			$o            = (array) get_option( 'woocommerce_' . $off . '_settings', array() );
			$o['enabled'] = 'no';
			update_option( 'woocommerce_' . $off . '_settings', $o );
		}
		self::$log[] = class_exists( 'WC_Stripe' ) || defined( 'WC_STRIPE_VERSION' )
			? 'Payments: cash on delivery (Morocco, printed books). Stripe plugin found: connect your Stripe account under WooCommerce → Settings → Payments.'
			: 'Payments: cash on delivery (Morocco, printed books). Install “WooCommerce Stripe Payment Gateway” for card payments.';
	}

	/**
	 * Global attributes + terms.
	 *
	 * @param array $defs Definitions.
	 * @return array slug => attribute id.
	 */
	private static function step_attributes( $defs ) {
		$ids = array();
		foreach ( $defs as $slug => $def ) {
			list( $label, $terms ) = $def;
			$id = wc_attribute_taxonomy_id_by_name( $slug );
			if ( ! $id ) {
				$id = wc_create_attribute(
					array(
						'name'         => $label,
						'slug'         => $slug,
						'type'         => 'select',
						'order_by'     => 'menu_order',
						'has_archives' => true,
					)
				);
				if ( is_wp_error( $id ) ) {
					self::$log[] = 'Attribute ' . $slug . ': ' . $id->get_error_message();
					continue;
				}
			}
			$tax = wc_attribute_taxonomy_name( $slug );
			if ( ! taxonomy_exists( $tax ) ) {
				register_taxonomy( $tax, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
			}
			$order = 0;
			foreach ( $terms as $tslug => $tname ) {
				$t = term_exists( $tslug, $tax );
				if ( ! $t ) {
					$t = wp_insert_term( $tname, $tax, array( 'slug' => $tslug ) );
				}
				if ( ! is_wp_error( $t ) ) {
					update_term_meta( (int) $t['term_id'], 'order', $order++ );
				}
			}
			$ids[ $slug ] = $id;
		}
		delete_transient( 'wc_attribute_taxonomies' );
		self::$log[] = 'Attributes: Age (6–8, 8–10, 10–12), Difficulty (Beginner, Intermediate, Advanced), Edition (printed / PDF), Construction type (cutting, folding, gluing, 3D assembly, mechanical assembly).';
		return $ids;
	}

	/**
	 * Product categories with artwork.
	 *
	 * @param array $defs Definitions.
	 * @return array slug => term id.
	 */
	private static function step_categories( $defs ) {
		$ids   = array();
		$order = 0;
		foreach ( $defs as $slug => $def ) {
			list( $name, $desc, $art ) = $def;
			$t = term_exists( $slug, 'product_cat' );
			if ( ! $t ) {
				$t = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug, 'description' => $desc ) );
			}
			if ( is_wp_error( $t ) ) {
				self::$log[] = 'Category ' . $slug . ': ' . $t->get_error_message();
				continue;
			}
			$tid = (int) $t['term_id'];
			update_term_meta( $tid, 'order', $order++ );
			if ( ! get_term_meta( $tid, 'thumbnail_id', true ) ) {
				$img = self::import_image( 'cat-' . $art . '.png', $name );
				if ( $img ) {
					update_term_meta( $tid, 'thumbnail_id', $img );
				}
			}
			$ids[ $slug ] = $tid;
		}
		// Rename the default "Uncategorized" so it never shows an English label.
		$default = (int) get_option( 'default_product_cat' );
		if ( $default ) {
			wp_update_term( $default, 'product_cat', array( 'name' => 'غير مصنف' ) );
		}
		self::$log[] = sprintf( '%d product categories with illustrations.', count( $ids ) );
		return $ids;
	}

	/**
	 * Pages.
	 *
	 * @param array $defs Definitions.
	 * @return array slug => page id.
	 */
	private static function step_pages( $defs ) {
		$ids     = array();
		$created = 0;
		foreach ( $defs as $slug => $def ) {
			list( $title, $body, $template, $excerpt ) = $def;
			$existing = get_page_by_path( $slug );
			if ( 'privacy-policy' === $slug && ! $existing ) {
				$pid = (int) get_option( 'wp_page_for_privacy_policy' );
				$existing = $pid ? get_post( $pid ) : null;
			}
			if ( $existing && 'trash' !== $existing->post_status ) {
				$ids[ $slug ] = (int) $existing->ID;
				// Fill WordPress's empty draft privacy page once.
				if ( 'privacy-policy' === $slug && 'publish' !== $existing->post_status ) {
					wp_update_post( array( 'ID' => $existing->ID, 'post_title' => $title, 'post_name' => $slug, 'post_content' => self::fix_links( $body ), 'post_status' => 'publish' ) );
					update_post_meta( $existing->ID, '_wp_page_template', $template );
				}
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => self::fix_links( $body ),
					'post_excerpt' => $excerpt,
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				if ( $template ) {
					update_post_meta( $id, '_wp_page_template', $template );
				}
				$ids[ $slug ] = $id;
				++$created;
			}
		}
		if ( isset( $ids['privacy-policy'] ) ) {
			update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
		}
		if ( isset( $ids['terms'] ) ) {
			update_option( 'woocommerce_terms_page_id', $ids['terms'] );
		}
		if ( isset( $ids['blog'] ) ) {
			update_option( 'page_for_posts', $ids['blog'] );
		}
		// WooCommerce core pages.
		foreach ( array( 'shop', 'cart', 'checkout', 'myaccount' ) as $wc ) {
			$pid = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( $wc ) : 0;
			if ( $pid > 0 ) {
				$ids[ $wc ] = $pid;
			}
		}
		if ( isset( $ids['shop'] ) ) {
			wp_update_post( array( 'ID' => $ids['shop'], 'post_title' => 'المتجر' ) );
		}
		$titles = array( 'cart' => 'سلة المشتريات', 'checkout' => 'إتمام الطلب', 'myaccount' => 'حسابي' );
		foreach ( $titles as $k => $t ) {
			if ( isset( $ids[ $k ] ) ) {
				wp_update_post( array( 'ID' => $ids[ $k ], 'post_title' => $t ) );
			}
		}
		self::$log[] = sprintf( 'Pages: %d created, %d total (shop, cart, checkout and account included).', $created, count( $ids ) );
		return $ids;
	}

	/**
	 * Homepage built from the theme's block patterns.
	 *
	 * @param array $pages Pages.
	 */
	private static function step_homepage( &$pages ) {
		$home = get_page_by_path( 'home' );
		if ( ! $home ) {
			$registry = WP_Block_Patterns_Registry::get_instance();
			$slugs    = function_exists( 'sm_homepage_patterns' ) ? sm_homepage_patterns() : array();
			$content  = '';
			foreach ( $slugs as $slug ) {
				$pattern = $registry->get_registered( $slug );
				if ( $pattern ) {
					$content .= $pattern['content'] . "\n\n";
				}
			}
			if ( ! $content ) {
				$content = "<!-- wp:shortcode -->\n[sm_categories]\n<!-- /wp:shortcode -->\n\n<!-- wp:shortcode -->\n[sm_products type=\"best\" limit=\"4\"]\n<!-- /wp:shortcode -->";
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => 'الرئيسية',
					'post_name'    => 'home',
					'post_content' => $content,
				)
			);
			update_post_meta( $id, '_wp_page_template', 'page-templates/landing.php' );
			$pages['home'] = $id;
			self::$log[]   = 'Homepage created from 10 editable block patterns.';
		} else {
			$pages['home'] = $home->ID;
		}
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $pages['home'] );
	}

	/**
	 * FAQ entries.
	 *
	 * @param array $items  Items.
	 * @param array $groups Groups.
	 */
	private static function step_faq( $items, $groups ) {
		foreach ( $groups as $slug => $name ) {
			if ( ! term_exists( $slug, 'sm_faq_group' ) ) {
				wp_insert_term( $name, 'sm_faq_group', array( 'slug' => $slug ) );
			}
		}
		$n = 0;
		foreach ( $items as $i => $item ) {
			list( $q, $a, $g ) = $item;
			$exists = get_posts( array( 'post_type' => 'sm_faq', 'title' => $q, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
			if ( $exists ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'sm_faq',
					'post_status'  => 'publish',
					'post_title'   => $q,
					'post_content' => $a,
					'menu_order'   => $i,
				)
			);
			wp_set_object_terms( $id, $g, 'sm_faq_group' );
			++$n;
		}
		self::$log[] = sprintf( 'FAQ: %d questions added.', $n );
	}

	/**
	 * Starter blog posts.
	 *
	 * @param array $posts Posts.
	 * @param array $cats  Categories.
	 */
	private static function step_posts( $posts, $cats ) {
		$cat_ids = array();
		foreach ( $cats as $slug => $name ) {
			$t = term_exists( $slug, 'category' );
			if ( ! $t ) {
				$t = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			}
			if ( ! is_wp_error( $t ) ) {
				$cat_ids[ $slug ] = (int) $t['term_id'];
			}
		}
		$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
		if ( $hello && 'publish' === $hello->post_status ) {
			wp_trash_post( $hello->ID );
		}
		$images = array( 'printing' => 'robot-template.jpg', 'stem' => 'robot-mechanisms.jpg' );
		$n      = 0;
		foreach ( $posts as $post ) {
			list( $title, $body, $cat ) = $post;
			if ( get_posts( array( 'post_type' => 'post', 'title' => $title, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'     => 'post',
					'post_status'   => 'publish',
					'post_title'    => $title,
					'post_content'  => $body,
					'post_category' => isset( $cat_ids[ $cat ] ) ? array( $cat_ids[ $cat ] ) : array(),
				)
			);
			if ( $id && isset( $images[ $cat ] ) ) {
				$img = self::import_image( $images[ $cat ], $title );
				if ( $img ) {
					set_post_thumbnail( $id, $img );
				}
			}
			++$n;
		}
		self::$log[] = sprintf( 'Blog: %d starter articles.', $n );
	}

	/**
	 * Book 1 as a variable product with two editions: printed (shipped) and PDF (download).
	 *
	 * @param array $opts Options.
	 */
	private static function step_product( $opts ) {
		$d  = require SMC_DIR . 'setup-data/product-robot.php';
		$id = wc_get_product_id_by_sku( $d['sku'] );
		if ( $id ) {
			$product = wc_get_product( $id );
			if ( $opts['files'] && $product ) {
				self::attach_files( $product, $opts['files'] );
			}
			self::$log[] = 'Book 1 already exists (kept as is' . ( $opts['files'] ? ', download files updated' : '' ) . ').';
			return;
		}

		$product = new WC_Product_Variable();
		$product->set_name( $d['name'] );
		$product->set_slug( $d['slug'] );
		$product->set_sku( $d['sku'] );
		$product->set_status( 'publish' );
		$product->set_featured( true );
		$product->set_description( $d['description'] );
		$product->set_short_description( $d['short_description'] );
		$product->set_reviews_allowed( true );

		$cat_ids = array();
		foreach ( $d['categories'] as $slug ) {
			$t = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $t ) {
				$cat_ids[] = $t->term_id;
			}
		}
		$product->set_category_ids( $cat_ids );

		$tag_ids = array();
		foreach ( $d['tags'] as $tag ) {
			$t = term_exists( $tag, 'product_tag' );
			if ( ! $t ) {
				$t = wp_insert_term( $tag, 'product_tag' );
			}
			if ( ! is_wp_error( $t ) ) {
				$tag_ids[] = (int) $t['term_id'];
			}
		}
		$product->set_tag_ids( $tag_ids );

		// Images.
		$main = self::import_image( $d['images']['main'], $d['image_alts'][ $d['images']['main'] ] ?? $d['name'] );
		if ( $main ) {
			$product->set_image_id( $main );
		}
		$gallery = array();
		foreach ( $d['images']['gallery'] as $f ) {
			$img = self::import_image( $f, $d['image_alts'][ $f ] ?? '' );
			if ( $img ) {
				$gallery[ $f ] = $img;
			}
		}
		$product->set_gallery_image_ids( array_values( $gallery ) );

		// Attributes.
		$attrs = array();
		$pos   = 0;
		$attr_terms = array(
			'edition'      => array_keys( $d['editions'] ),
			'age'          => $d['age_terms'],
			'difficulty'   => $d['difficulty_terms'],
			'construction' => $d['construction_terms'],
		);
		foreach ( $attr_terms as $slug => $terms ) {
			$tax  = wc_attribute_taxonomy_name( $slug );
			$a    = new WC_Product_Attribute();
			$tids = array();
			foreach ( $terms as $ts ) {
				$t = get_term_by( 'slug', $ts, $tax );
				if ( $t ) {
					$tids[] = $t->term_id;
				}
			}
			$a->set_id( wc_attribute_taxonomy_id_by_name( $slug ) );
			$a->set_name( $tax );
			$a->set_options( $tids );
			$a->set_position( $pos++ );
			$a->set_visible( true );
			$a->set_variation( 'edition' === $slug );
			$attrs[] = $a;
		}
		$product->set_attributes( $attrs );
		$product->set_default_attributes( array( wc_attribute_taxonomy_name( 'edition' ) => 'print' ) );

		foreach ( $d['meta'] as $k => $v ) {
			$product->update_meta_data( $k, $v );
		}
		$preview = array();
		foreach ( $d['images']['preview'] as $f ) {
			if ( isset( $gallery[ $f ] ) ) {
				$preview[] = $gallery[ $f ];
			}
		}
		$product->update_meta_data( '_sm_preview_ids', implode( ',', $preview ) );
		$product->update_meta_data( '_sm_meta_desc', $d['meta_description'] );
		$product_id = $product->save();
		update_post_meta( $product_id, '_sm_meta_desc', $d['meta_description'] );

		// Variations: one per edition.
		$tax    = wc_attribute_taxonomy_name( 'edition' );
		$prices = array( 'print' => $opts['price_print'], 'pdf' => $opts['price_pdf'] );
		foreach ( $d['editions'] as $term => $ed ) {
			$var = new WC_Product_Variation();
			$var->set_parent_id( $product_id );
			$var->set_attributes( array( $tax => $term ) );
			$var->set_regular_price( (string) $prices[ $term ] );
			$var->set_sku( $ed['sku'] );
			$var->set_description( $ed['description'] );
			$var->set_status( 'publish' );
			if ( 'pdf' === $term ) {
				// Never sell a download that does not exist yet.
				$var->set_status( $opts['files'] ? 'publish' : 'private' );
				$var->set_virtual( true );
				$var->set_downloadable( true );
				$var->set_download_limit( 5 );
				$var->set_download_expiry( 365 );
			} else {
				$var->set_virtual( false );
				$var->set_downloadable( false );
				if ( null !== $opts['stock_print'] ) {
					$var->set_manage_stock( true );
					$var->set_stock_quantity( (int) $opts['stock_print'] );
					$var->set_backorders( 'no' );
				} else {
					$var->set_manage_stock( false );
					$var->set_stock_status( 'instock' );
				}
			}
			$var->save();
		}
		$product = wc_get_product( $product_id );
		if ( $opts['files'] ) {
			self::attach_files( $product, $opts['files'] );
		}
		WC_Product_Variable::sync( $product_id );
		wc_delete_product_transients( $product_id );
		self::$log[] = sprintf(
			'Book 1 created: %1$s (printed %2$s / PDF %3$s). %4$s',
			$d['name'],
			$opts['price_print'],
			$opts['price_pdf'],
			$opts['files'] ? 'Download files attached to the PDF edition.' : 'No PDF file yet: the PDF edition stays hidden until you add it under the product variations.'
		);
	}

	/**
	 * Attach downloadable files to every variation.
	 *
	 * @param WC_Product $product Product.
	 * @param array      $files   [name, url][].
	 */
	private static function attach_files( $product, $files ) {
		$ids = $product->is_type( 'variable' ) ? $product->get_children() : array( $product->get_id() );
		foreach ( $ids as $vid ) {
			$v = wc_get_product( $vid );
			if ( ! $v || ( $product->is_type( 'variable' ) && ! $v->is_downloadable() ) ) {
				continue;
			}
			// Keep files already attached; add or replace by file name.
			$downloads = array();
			$names     = wp_list_pluck( $files, 'name' );
			foreach ( $v->get_downloads() as $existing ) {
				if ( ! in_array( $existing->get_name(), $names, true ) ) {
					$downloads[] = $existing;
				}
			}
			foreach ( $files as $f ) {
				$dl = new WC_Product_Download();
				$dl->set_id( wp_generate_uuid4() );
				$dl->set_name( $f['name'] );
				$dl->set_file( $f['url'] );
				$downloads[] = $dl;
			}
			$v->set_downloads( $downloads );
			$v->set_status( 'publish' );
			$v->save();
		}
	}

	/**
	 * Menus.
	 *
	 * @param array $pages Pages.
	 */
	private static function step_menus( $pages ) {
		$page = static fn( $slug ) => $pages[ $slug ] ?? 0;
		$cat  = static function ( $slug ) {
			$t = get_term_by( 'slug', $slug, 'product_cat' );
			return $t ? $t->term_id : 0;
		};
		$menus = array(
			'primary'      => array(
				'name'  => 'القائمة الرئيسية',
				'items' => array(
					array( 'page', $page( 'home' ), 'الرئيسية' ),
					array( 'page', $page( 'shop' ), 'المتجر', array(
						array( 'page', $page( 'all-products' ) ),
						array( 'page', $page( 'new-arrivals' ) ),
						array( 'page', $page( 'best-sellers' ) ),
						array( 'page', $page( 'offers' ) ),
					) ),
					array( 'custom', '#', 'الأقسام', array(
						array( 'cat', $cat( 'paper-robots' ) ),
						array( 'cat', $cat( 'vehicles' ) ),
						array( 'cat', $cat( 'aircraft-space' ) ),
						array( 'cat', $cat( 'buildings-architecture' ) ),
						array( 'cat', $cat( 'animals-nature' ) ),
						array( 'cat', $cat( 'mechanical-models' ) ),
						array( 'cat', $cat( 'stem-engineering' ) ),
					) ),
					array( 'custom', '#', 'حسب المستوى', array(
						array( 'cat', $cat( 'beginner' ) ),
						array( 'cat', $cat( 'intermediate' ) ),
						array( 'cat', $cat( 'advanced' ) ),
					) ),
					array( 'page', $page( 'blog' ) ),
					array( 'page', $page( 'about' ) ),
					array( 'page', $page( 'contact' ) ),
				),
			),
			'footer-shop'  => array(
				'name'  => 'تذييل: المتجر',
				'items' => array( array( 'page', $page( 'all-products' ) ), array( 'page', $page( 'new-arrivals' ) ), array( 'page', $page( 'best-sellers' ) ), array( 'page', $page( 'offers' ) ), array( 'page', $page( 'reviews' ) ) ),
			),
			'footer-help'  => array(
				'name'  => 'تذييل: المساعدة',
				'items' => array( array( 'page', $page( 'faq' ) ), array( 'page', $page( 'contact' ) ), array( 'page', $page( 'myaccount' ) ), array( 'page', $page( 'order-tracking' ) ), array( 'page', $page( 'payment-methods' ) ), array( 'page', $page( 'shipping-policy' ) ) ),
			),
			'footer-legal' => array(
				'name'  => 'تذييل: السياسات',
				'items' => array( array( 'page', $page( 'privacy-policy' ) ), array( 'page', $page( 'terms' ) ), array( 'page', $page( 'returns-refunds' ) ), array( 'page', $page( 'about' ) ) ),
			),
		);
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		foreach ( $menus as $loc => $def ) {
			$menu = wp_get_nav_menu_object( $def['name'] );
			if ( $menu ) {
				$locations[ $loc ] = $menu->term_id;
				continue;
			}
			$menu_id = wp_create_nav_menu( $def['name'] );
			if ( is_wp_error( $menu_id ) ) {
				continue;
			}
			self::add_menu_items( $menu_id, $def['items'], 0 );
			$locations[ $loc ] = $menu_id;
		}
		set_theme_mod( 'nav_menu_locations', $locations );
		self::$log[] = 'Menus: main menu with dropdowns + 3 footer menus.';
	}

	/**
	 * Recursively add menu items.
	 *
	 * @param int   $menu_id Menu.
	 * @param array $items   Items.
	 * @param int   $parent  Parent item.
	 */
	private static function add_menu_items( $menu_id, $items, $parent ) {
		foreach ( $items as $it ) {
			$type = $it[0];
			$args = array(
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent,
			);
			if ( 'page' === $type ) {
				if ( ! $it[1] ) {
					continue;
				}
				$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $it[1] );
			} elseif ( 'cat' === $type ) {
				if ( ! $it[1] ) {
					continue;
				}
				$args += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $it[1] );
			} else {
				$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => $it[1] );
			}
			if ( ! empty( $it[2] ) ) {
				$args['menu-item-title'] = $it[2];
			}
			$item_id = wp_update_nav_menu_item( $menu_id, 0, $args );
			if ( ! empty( $it[3] ) && ! is_wp_error( $item_id ) ) {
				self::add_menu_items( $menu_id, $it[3], $item_id );
			}
		}
	}

	/* ================================================================ utils */

	/**
	 * Make root-relative links in starter content absolute (works in sub-folder installs).
	 *
	 * @param string $html HTML.
	 * @return string
	 */
	private static function fix_links( $html ) {
		return str_replace( 'href="/', 'href="' . esc_url( home_url( '/' ) ), $html );
	}

	/**
	 * Import a bundled image into the media library once.
	 *
	 * @param string $file File in setup-data/images.
	 * @param string $alt  Alt text.
	 * @return int Attachment ID or 0.
	 */
	private static function import_image( $file, $alt = '' ) {
		$map = get_option( 'smc_setup_media', array() );
		if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
			return (int) $map[ $file ];
		}
		$src = SMC_DIR . 'setup-data/images/' . $file;
		if ( ! file_exists( $src ) ) {
			return 0;
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$tmp = wp_tempnam( $file );
		copy( $src, $tmp );
		$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, $alt );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			self::$log[] = 'Image ' . $file . ': ' . $id->get_error_message();
			return 0;
		}
		if ( $alt ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $alt );
			wp_update_post( array( 'ID' => $id, 'post_excerpt' => $alt ) );
		}
		$map[ $file ] = $id;
		update_option( 'smc_setup_media', $map, false );
		return (int) $id;
	}
}
