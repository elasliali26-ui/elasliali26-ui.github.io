<?php
/**
 * Icon system: 24×24 line icons, 2px stroke, rounded caps. Drawn for this theme.
 * Usage: sm_icon( 'scissors' ) or sm_icon( 'cart', array( 'class' => 'x', 'size' => 20 ) ).
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icon path data (inner SVG markup).
 *
 * @return array<string,string>
 */
function sm_icon_paths() {
	return array(
		'book'      => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20v-5"/><path d="M9 7h7M9 11h5"/>',
		'eye'       => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
		'scissors'  => '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.1 15.9M14.5 14.5 20 20M8.1 8.1 12 12"/>',
		'fold'      => '<path d="M3 4h12l6 6v10H3z"/><path d="M15 4v6h6"/><path d="M7 14h6M7 17h9" stroke-dasharray="2 2.5"/>',
		'star'      => '<path d="m12 2.8 2.8 5.8 6.4.9-4.6 4.5 1.1 6.3L12 17.3l-5.7 3 1.1-6.3-4.6-4.5 6.4-.9z"/>',
		'bulb'      => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2V16h5v-.1c0-.8.4-1.5 1-2A6 6 0 0 0 12 3z"/>',
		'compass'   => '<path d="M12 3v3M12 6 6 21M12 6l6 15M8.3 15h7.4"/><circle cx="12" cy="5" r="2"/>',
		'hand'      => '<path d="M8 13V5.5a1.5 1.5 0 0 1 3 0V12M11 11V4.5a1.5 1.5 0 0 1 3 0V12M14 11.5V6.5a1.5 1.5 0 0 1 3 0V15a6 6 0 0 1-6 6h-.6a6 6 0 0 1-4.6-2.2L3.4 15.6a1.6 1.6 0 0 1 2.3-2.2L8 15.5"/>',
		'puzzle'    => '<path d="M4 8h3.5a2 2 0 1 1 4 0H15v3.5a2 2 0 1 0 0 4V20H11.5a2 2 0 1 0-4 0H4v-4.5a2 2 0 1 0 0-4z"/>',
		'cube'      => '<path d="m12 2 9 5v10l-9 5-9-5V7z"/><path d="m3 7 9 5 9-5M12 12v10"/>',
		'cart'      => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a1.5 1.5 0 0 0 1.5 1.1h8.7a1.5 1.5 0 0 0 1.5-1.1L21 7H6"/>',
		'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'truck'     => '<path d="M2 6h12v10H2zM14 9h4l3 3v4h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
		'shield'    => '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
		'download'  => '<path d="M12 3v12M7 10l5 5 5-5M4 20h16"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'phone'     => '<path d="M5 3h3.5l1.5 4.5-2.2 1.4a11 11 0 0 0 5.3 5.3l1.4-2.2L19 13.5V17a2 2 0 0 1-2 2A15 15 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
		'pin'       => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'layers'    => '<path d="m12 3 9 5-9 5-9-5z"/><path d="m3 13 9 5 9-5"/>',
		'child'     => '<circle cx="12" cy="5" r="2.5"/><path d="M12 8v7M8 10.5l4-1.5 4 1.5M9.5 21l2.5-6 2.5 6"/>',
		'level'     => '<path d="M5 20v-5M12 20V10M19 20V4"/>',
		'filter'    => '<path d="M3 5h18l-7 8v6l-4 2v-8z"/>',
		'cash'      => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 10v4M18 10v4"/>',
		'ruler'     => '<path d="m3 17 14-14 4 4L7 21z"/><path d="m7 13 2 2M10 10l2 2M13 7l2 2"/>',
		'printer'   => '<path d="M6 9V3h12v6"/><rect x="3" y="9" width="18" height="8" rx="2"/><path d="M6 14h12v7H6z"/>',
		'check'     => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'quote'     => '<path d="M10 7H6a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3v1a3 3 0 0 1-3 3M20 7h-4a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3v1a3 3 0 0 1-3 3"/>',
		'arrow'     => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'chevron'   => '<path d="m9 6 6 6-6 6"/>',
		'gift'      => '<rect x="3" y="8" width="18" height="5" rx="1"/><path d="M5 13v8h14v-8M12 8v13M12 8S10.5 3 8 3.5 7 8 12 8zM12 8s1.5-5 4-4.5S17 8 12 8z"/>',
		'school'    => '<path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c3 2.5 9 2.5 12 0v-5M22 9v6"/>',
		'heart'     => '<path d="M12 20s-8-4.8-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 9c0 6.2-8 11-8 11z"/>',
		'facebook'  => '<path d="M14 21v-8h3l.5-3.5H14V7.6c0-1 .4-1.6 1.7-1.6H18V3a20 20 0 0 0-2.8-.2C12.6 2.8 11 4.4 11 7.2v2.3H8V13h3v8"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>',
		'youtube'   => '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3z"/>',
		'tiktok'    => '<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5M14 3c.5 2.8 2.3 4.5 5 4.8"/>',
		'whatsapp'  => '<path d="M3.5 20.5 5 16a8.5 8.5 0 1 1 3.2 3.1z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.5-2-1-1 1c-1.2-.5-2.5-1.8-3-3l1-1-1-2z"/>',
		'x'         => '<path d="M4 4l16 16M20 4 4 20" stroke-width="1.6"/>',
	);
}

/**
 * Return an inline SVG icon.
 *
 * @param string $name Icon key.
 * @param array  $args size, class, label.
 * @return string
 */
function sm_get_icon( $name, $args = array() ) {
	$paths = sm_icon_paths();
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	$args  = wp_parse_args( $args, array( 'size' => 24, 'class' => '', 'label' => '' ) );
	$aria  = $args['label'] ? 'role="img" aria-label="' . esc_attr( $args['label'] ) . '"' : 'aria-hidden="true" focusable="false"';
	$class = trim( 'sm-icon sm-icon--' . $name . ' ' . $args['class'] );
	return sprintf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" %3$s>%4$s</svg>',
		esc_attr( $class ),
		(int) $args['size'],
		$aria,
		$paths[ $name ] // Static, theme-authored markup.
	);
}

/**
 * Echo an icon.
 *
 * @param string $name Icon key.
 * @param array  $args Args.
 */
function sm_icon( $name, $args = array() ) {
	echo sm_get_icon( $name, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from static markup + escaped attributes.
}
