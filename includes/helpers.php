<?php
/**
 * Shared helpers.
 *
 * @package Sigharal_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hash of the visitor IP (for rate limiting without storing raw IPs).
 *
 * @return string
 */
function smc_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) );
}

/**
 * Simple per-IP rate limit. Returns true when the action is allowed.
 *
 * @param string $action Action key.
 * @param int    $max    Max attempts in the window.
 * @param int    $window Window in seconds.
 * @return bool
 */
function smc_rate_limit( $action, $max = 5, $window = HOUR_IN_SECONDS ) {
	$key   = 'smc_rl_' . $action . '_' . substr( smc_ip_hash(), 0, 20 );
	$count = (int) get_transient( $key );
	if ( $count >= $max ) {
		return false;
	}
	set_transient( $key, $count + 1, $window );
	return true;
}

/**
 * Inline SVG icon from the theme if available, empty otherwise.
 *
 * @param string $name Icon.
 * @param int    $size Size.
 * @return string
 */
function smc_icon( $name, $size = 18 ) {
	return function_exists( 'sm_get_icon' ) ? sm_get_icon( $name, array( 'size' => $size ) ) : '';
}

/**
 * Split a textarea value into trimmed non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function smc_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}
