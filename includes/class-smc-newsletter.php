<?php
/**
 * Newsletter: consent-based sign-up stored in the site's own database.
 * Export to CSV for any email service (Mailchimp, Brevo, MailerLite …).
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Newsletter.
 */
class SMC_Newsletter {

	const DB_VERSION = '1';

	/**
	 * Table name.
	 *
	 * @return string
	 */
	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'sm_subscribers';
	}

	/**
	 * Create table.
	 */
	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$charset = $wpdb->get_charset_collate();
		$table   = self::table();
		dbDelta(
			"CREATE TABLE {$table} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				email varchar(190) NOT NULL,
				name varchar(100) NOT NULL DEFAULT '',
				status varchar(20) NOT NULL DEFAULT 'subscribed',
				source varchar(50) NOT NULL DEFAULT '',
				locale varchar(20) NOT NULL DEFAULT '',
				token char(32) NOT NULL,
				consent_at datetime NOT NULL,
				updated_at datetime NOT NULL,
				PRIMARY KEY  (id),
				UNIQUE KEY email (email),
				KEY token (token)
			) {$charset};"
		);
		update_option( 'smc_newsletter_db', self::DB_VERSION );
	}

	/**
	 * Hooks.
	 */
	public static function init() {
		if ( get_option( 'smc_newsletter_db' ) !== self::DB_VERSION ) {
			self::install();
		}
		add_shortcode( 'sm_newsletter', array( __CLASS__, 'form' ) );
		add_action( 'admin_post_nopriv_sm_subscribe', array( __CLASS__, 'handle' ) );
		add_action( 'admin_post_sm_subscribe', array( __CLASS__, 'handle' ) );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_unsubscribe' ) );
		add_action( 'admin_menu', array( __CLASS__, 'admin_menu' ), 60 );
		add_action( 'admin_post_sm_export_subscribers', array( __CLASS__, 'export' ) );
	}

	/**
	 * Sign-up form.
	 *
	 * @return string
	 */
	public static function form() {
		$status = isset( $_GET['sm_news'] ) ? sanitize_key( $_GET['sm_news'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		$msgs   = array(
			'ok'      => array( 'success', __( 'Thank you! You are now in the Little Inventors club.', 'sigharal-core' ) ),
			'exists'  => array( 'success', __( 'You are already subscribed. Thank you!', 'sigharal-core' ) ),
			'invalid' => array( 'error', __( 'Please enter a valid email address and accept the consent box.', 'sigharal-core' ) ),
			'limit'   => array( 'error', __( 'Too many attempts. Please try again later.', 'sigharal-core' ) ),
			'unsub'   => array( 'success', __( 'You have been unsubscribed. We are sorry to see you go.', 'sigharal-core' ) ),
		);
		$notice = isset( $msgs[ $status ] ) ? '<p class="sm-notice sm-notice--' . $msgs[ $status ][0] . '" role="status">' . esc_html( $msgs[ $status ][1] ) . '</p>' : '';
		$privacy = get_privacy_policy_url();
		ob_start();
		?>
		<form class="sm-newsletter" id="sm-newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
			<input type="hidden" name="action" value="sm_subscribe">
			<input type="hidden" name="sm_back" value="<?php echo esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ); ?>">
			<?php wp_nonce_field( 'sm_subscribe', 'sm_nonce' ); ?>
			<div class="sm-newsletter__row">
				<label class="screen-reader-text" for="sm-news-email"><?php esc_html_e( 'Email address', 'sigharal-core' ); ?></label>
				<input id="sm-news-email" type="email" name="sm_email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Your email address', 'sigharal-core' ); ?>" dir="ltr">
				<button type="submit" class="sm-btn"><?php esc_html_e( 'Subscribe', 'sigharal-core' ); ?></button>
			</div>
			<p class="sm-hp" aria-hidden="true"><label>Website <input type="text" name="sm_website" tabindex="-1" autocomplete="off"></label></p>
			<label class="sm-consent">
				<input type="checkbox" name="sm_consent" value="1" required>
				<span>
					<?php
					if ( $privacy ) {
						/* translators: %s: privacy policy link. */
						printf( wp_kses_post( __( 'I agree to receive emails and accept the <a href="%s">privacy policy</a>.', 'sigharal-core' ) ), esc_url( $privacy ) );
					} else {
						esc_html_e( 'I agree to receive emails from the store.', 'sigharal-core' );
					}
					?>
				</span>
			</label>
		</form>
		<?php
		return ob_get_clean();
	}

	/**
	 * Handle sign-up.
	 */
	public static function handle() {
		$back = isset( $_POST['sm_back'] ) ? esc_url_raw( wp_unslash( $_POST['sm_back'] ) ) : home_url( '/' );
		$back = wp_validate_redirect( $back, home_url( '/' ) );
		$go   = static function ( $code ) use ( $back ) {
			wp_safe_redirect( add_query_arg( 'sm_news', $code, $back ) . '#sm-newsletter' );
			exit;
		};
		if ( ! isset( $_POST['sm_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sm_nonce'] ), 'sm_subscribe' ) ) {
			$go( 'invalid' );
		}
		if ( ! empty( $_POST['sm_website'] ) ) { // Honeypot: pretend success.
			$go( 'ok' );
		}
		if ( ! smc_rate_limit( 'news', 5 ) ) {
			$go( 'limit' );
		}
		$email = sanitize_email( wp_unslash( $_POST['sm_email'] ?? '' ) );
		if ( ! is_email( $email ) || empty( $_POST['sm_consent'] ) ) {
			$go( 'invalid' );
		}
		$code = self::subscribe( $email, '', 'form' );
		$go( $code );
	}

	/**
	 * Add or re-activate a subscriber.
	 *
	 * @param string $email  Email.
	 * @param string $name   Name.
	 * @param string $source Source.
	 * @return string ok|exists
	 */
	public static function subscribe( $email, $name = '', $source = '' ) {
		global $wpdb;
		$table = self::table();
		$now   = current_time( 'mysql', true );
		$row   = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM {$table} WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( $row && 'subscribed' === $row->status ) {
			return 'exists';
		}
		if ( $row ) {
			$wpdb->update( $table, array( 'status' => 'subscribed', 'consent_at' => $now, 'updated_at' => $now ), array( 'id' => $row->id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			return 'ok';
		}
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$table,
			array(
				'email'      => $email,
				'name'       => $name,
				'status'     => 'subscribed',
				'source'     => $source,
				'locale'     => determine_locale(),
				'token'      => wp_generate_password( 32, false ),
				'consent_at' => $now,
				'updated_at' => $now,
			)
		);
		/**
		 * Fires after a new newsletter subscriber is stored (hook for email-service sync).
		 *
		 * @param string $email Email.
		 */
		do_action( 'smc_newsletter_subscribed', $email );
		return 'ok';
	}

	/**
	 * Unsubscribe link handler: /?sm_unsub=TOKEN.
	 */
	public static function maybe_unsubscribe() {
		if ( empty( $_GET['sm_unsub'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		global $wpdb;
		$token = preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['sm_unsub'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( 32 === strlen( $token ) ) {
			$wpdb->update( self::table(), array( 'status' => 'unsubscribed', 'updated_at' => current_time( 'mysql', true ) ), array( 'token' => $token ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
		wp_safe_redirect( add_query_arg( 'sm_news', 'unsub', home_url( '/' ) ) . '#sm-newsletter' );
		exit;
	}

	/**
	 * Unsubscribe URL for a subscriber (use in your email footer).
	 *
	 * @param string $token Token.
	 * @return string
	 */
	public static function unsubscribe_url( $token ) {
		return add_query_arg( 'sm_unsub', rawurlencode( $token ), home_url( '/' ) );
	}

	/**
	 * Admin page under WooCommerce.
	 */
	public static function admin_menu() {
		add_submenu_page( 'woocommerce', __( 'Newsletter subscribers', 'sigharal-core' ), __( 'Subscribers', 'sigharal-core' ), 'manage_woocommerce', 'sm-subscribers', array( __CLASS__, 'admin_page' ) );
	}

	/**
	 * Render admin page.
	 */
	public static function admin_page() {
		global $wpdb;
		$table = self::table();
		$rows  = $wpdb->get_results( "SELECT email, status, source, consent_at FROM {$table} ORDER BY id DESC LIMIT 500" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE status = 'subscribed'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		echo '<div class="wrap"><h1>' . esc_html__( 'Newsletter subscribers', 'sigharal-core' ) . '</h1>';
		/* translators: %s: number. */
		echo '<p>' . esc_html( sprintf( __( 'Active subscribers: %s', 'sigharal-core' ), number_format_i18n( $count ) ) ) . ' — <a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=sm_export_subscribers' ), 'sm_export' ) ) . '">' . esc_html__( 'Export CSV', 'sigharal-core' ) . '</a></p>';
		echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Email', 'sigharal-core' ) . '</th><th>' . esc_html__( 'Status', 'sigharal-core' ) . '</th><th>' . esc_html__( 'Source', 'sigharal-core' ) . '</th><th>' . esc_html__( 'Consent date (UTC)', 'sigharal-core' ) . '</th></tr></thead><tbody>';
		foreach ( $rows as $r ) {
			echo '<tr><td>' . esc_html( $r->email ) . '</td><td>' . esc_html( $r->status ) . '</td><td>' . esc_html( $r->source ) . '</td><td>' . esc_html( $r->consent_at ) . '</td></tr>';
		}
		if ( ! $rows ) {
			echo '<tr><td colspan="4">' . esc_html__( 'No subscribers yet.', 'sigharal-core' ) . '</td></tr>';
		}
		echo '</tbody></table></div>';
	}

	/**
	 * CSV export.
	 */
	public static function export() {
		if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'sm_export' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'sigharal-core' ) );
		}
		global $wpdb;
		$table = self::table();
		$rows  = $wpdb->get_results( "SELECT email, name, status, source, locale, consent_at, token FROM {$table} ORDER BY id", ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- BOM so Excel reads Arabic.
		fputcsv( $out, array( 'email', 'name', 'status', 'source', 'locale', 'consent_at_utc', 'unsubscribe_url' ) );
		foreach ( $rows as $r ) {
			$r['token'] = self::unsubscribe_url( $r['token'] );
			// Neutralise spreadsheet formulas.
			$r = array_map( static fn( $v ) => preg_match( '/^[=+\-@]/', (string) $v ) ? "'" . $v : $v, $r );
			fputcsv( $out, $r );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
}
