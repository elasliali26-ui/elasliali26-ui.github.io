<?php
/**
 * Customizer: store contact details, social links, announcement bar, footer text.
 * Everything a store owner changes often is editable from Appearance → Customize.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings definitions: id => [label, type, default, section].
 *
 * @return array
 */
function sm_customizer_fields() {
	return array(
		'sm_announcement'   => array( __( 'Announcement bar text', 'sigharal-mubdiin' ), 'text', __( 'Printed book delivered to your home, or an instant PDF · Cash on delivery in Morocco', 'sigharal-mubdiin' ), 'sm_header' ),
		'sm_announcement_link' => array( __( 'Announcement bar link', 'sigharal-mubdiin' ), 'url', '', 'sm_header' ),
		'sm_phone'          => array( __( 'Phone', 'sigharal-mubdiin' ), 'text', '', 'sm_contact' ),
		'sm_whatsapp'       => array( __( 'WhatsApp number (international, digits only)', 'sigharal-mubdiin' ), 'text', '', 'sm_contact' ),
		'sm_email'          => array( __( 'Email', 'sigharal-mubdiin' ), 'email', '', 'sm_contact' ),
		'sm_address'        => array( __( 'Address / city', 'sigharal-mubdiin' ), 'text', '', 'sm_contact' ),
		'sm_hours'          => array( __( 'Support hours', 'sigharal-mubdiin' ), 'text', '', 'sm_contact' ),
		'sm_facebook'       => array( 'Facebook', 'url', '', 'sm_social' ),
		'sm_instagram'      => array( 'Instagram', 'url', '', 'sm_social' ),
		'sm_youtube'        => array( 'YouTube', 'url', '', 'sm_social' ),
		'sm_tiktok'         => array( 'TikTok', 'url', '', 'sm_social' ),
		'sm_x'              => array( 'X', 'url', '', 'sm_social' ),
		'sm_footer_about'   => array( __( 'Footer: about text', 'sigharal-mubdiin' ), 'textarea', __( 'Educational books that teach children aged 6–12 to build real models from paper and card: robots, vehicles, buildings and more. Read it. Cut it. Fold it. Build it!', 'sigharal-mubdiin' ), 'sm_footer' ),
		'sm_payment_note'   => array( __( 'Footer: payment methods note', 'sigharal-mubdiin' ), 'text', __( 'Secure, encrypted checkout', 'sigharal-mubdiin' ), 'sm_footer' ),
	);
}

/**
 * Read a theme setting with its default.
 *
 * @param string $key Key.
 * @return string
 */
function sm_opt( $key ) {
	$fields  = sm_customizer_fields();
	$default = isset( $fields[ $key ] ) ? $fields[ $key ][2] : '';
	return (string) get_theme_mod( $key, $default );
}

add_action( 'customize_register', 'sm_customize_register' );
/**
 * Register panels, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function sm_customize_register( $wp_customize ) {
	$wp_customize->add_panel( 'sm_panel', array( 'title' => __( 'Sigharal Mubdiin store', 'sigharal-mubdiin' ), 'priority' => 30 ) );
	$sections = array(
		'sm_header'  => __( 'Announcement bar', 'sigharal-mubdiin' ),
		'sm_contact' => __( 'Contact details', 'sigharal-mubdiin' ),
		'sm_social'  => __( 'Social links', 'sigharal-mubdiin' ),
		'sm_footer'  => __( 'Footer', 'sigharal-mubdiin' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'sm_panel' ) );
	}
	$sanitizers = array(
		'text'     => 'sanitize_text_field',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
		'textarea' => 'sanitize_textarea_field',
	);
	foreach ( sm_customizer_fields() as $key => $f ) {
		list( $label, $type, $default, $section ) = $f;
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $default,
				'sanitize_callback' => $sanitizers[ $type ],
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control( $key, array( 'label' => $label, 'section' => $section, 'type' => $type ) );
	}
}
