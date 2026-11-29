<?php
/**
 * Security hardening that is safe for a WooCommerce store.
 * (Server-level items such as DISALLOW_FILE_EDIT live in wp-config.php — see README.)
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Security.
 */
class SMC_Security {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'xmlrpc_enabled', '__return_false' );
		add_filter( 'wp_headers', array( __CLASS__, 'headers' ) );
		add_action( 'template_redirect', array( __CLASS__, 'block_author_enumeration' ), 1 );
		add_filter( 'rest_endpoints', array( __CLASS__, 'hide_rest_users' ) );
		add_filter( 'login_errors', array( __CLASS__, 'generic_login_error' ) );
		add_filter( 'the_generator', '__return_empty_string' );
	}

	/**
	 * Security headers.
	 *
	 * @param array $headers Headers.
	 * @return array
	 */
	public static function headers( $headers ) {
		$headers['X-Content-Type-Options'] = 'nosniff';
		$headers['X-Frame-Options']        = 'SAMEORIGIN';
		$headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
		$headers['Permissions-Policy']     = 'camera=(), microphone=(), geolocation=()';
		return $headers;
	}

	/**
	 * Stop ?author=N user enumeration for visitors.
	 */
	public static function block_author_enumeration() {
		if ( ! is_user_logged_in() && isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}

	/**
	 * Hide the users REST endpoint from visitors.
	 *
	 * @param array $endpoints Endpoints.
	 * @return array
	 */
	public static function hide_rest_users( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}

	/**
	 * Do not reveal whether the username or the password was wrong.
	 *
	 * @return string
	 */
	public static function generic_login_error() {
		return __( 'The login details are incorrect.', 'sigharal-core' );
	}
}
