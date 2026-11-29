<?php
/**
 * Reusable template components.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site logo: uploaded custom logo, otherwise the brand mark + wordmark.
 */
function sm_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="sm-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<img class="sm-logo__mark" src="<?php echo esc_url( SM_THEME_URI . '/assets/img/brand/logo-mark.svg' ); ?>" width="48" height="48" alt="">
		<span class="sm-logo__text">
			<span class="sm-logo__name"><?php bloginfo( 'name' ); ?></span>
			<span class="sm-logo__tagline"><?php esc_html_e( 'Read it. Cut it. Fold it. Build it!', 'sigharal-mubdiin' ); ?></span>
		</span>
	</a>
	<?php
}

/**
 * Social icons from Customizer.
 */
function sm_social_links() {
	$nets = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
		'x'         => 'X',
	);
	$out  = '';
	foreach ( $nets as $key => $label ) {
		$url = sm_opt( 'sm_' . $key );
		if ( $url ) {
			$out .= sprintf( '<li><a href="%s" target="_blank" rel="noopener me">%s</a></li>', esc_url( $url ), sm_get_icon( $key, array( 'label' => $label, 'size' => 20 ) ) );
		}
	}
	$wa = preg_replace( '/\D+/', '', sm_opt( 'sm_whatsapp' ) );
	if ( $wa ) {
		$out .= sprintf( '<li><a href="%s" target="_blank" rel="noopener">%s</a></li>', esc_url( 'https://wa.me/' . $wa ), sm_get_icon( 'whatsapp', array( 'label' => 'WhatsApp', 'size' => 20 ) ) );
	}
	if ( $out ) {
		echo '<ul class="sm-social">' . $out . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
}

/**
 * Contact list (footer / contact page).
 */
function sm_contact_list() {
	$items = array();
	if ( sm_opt( 'sm_phone' ) ) {
		$items[] = array( 'phone', '<a href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', sm_opt( 'sm_phone' ) ) ) . '" dir="ltr">' . esc_html( sm_opt( 'sm_phone' ) ) . '</a>' );
	}
	if ( sm_opt( 'sm_email' ) ) {
		$items[] = array( 'mail', '<a href="mailto:' . esc_attr( antispambot( sm_opt( 'sm_email' ) ) ) . '">' . esc_html( antispambot( sm_opt( 'sm_email' ) ) ) . '</a>' );
	}
	if ( sm_opt( 'sm_address' ) ) {
		$items[] = array( 'pin', esc_html( sm_opt( 'sm_address' ) ) );
	}
	if ( sm_opt( 'sm_hours' ) ) {
		$items[] = array( 'clock', esc_html( sm_opt( 'sm_hours' ) ) );
	}
	$contact_page = get_page_by_path( 'contact' );
	if ( $contact_page ) {
		$items[] = array( 'mail', '<a href="' . esc_url( get_permalink( $contact_page ) ) . '">' . esc_html__( 'Send us a message', 'sigharal-mubdiin' ) . '</a>' );
	}
	if ( ! $items ) {
		return;
	}
	echo '<ul class="sm-contact-list">';
	foreach ( $items as $it ) {
		echo '<li>' . sm_get_icon( $it[0], array( 'size' => 18 ) ) . '<span>' . $it[1] . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	echo '</ul>';
}

/**
 * Page hero/title band used on inner pages.
 *
 * @param string $title    Title.
 * @param string $subtitle Optional subtitle.
 */
function sm_page_header( $title, $subtitle = '' ) {
	?>
	<header class="sm-page-header">
		<div class="sm-container">
			<?php sm_breadcrumbs(); ?>
			<h1 class="sm-page-header__title"><?php echo wp_kses_post( $title ); ?></h1>
			<?php if ( $subtitle ) : ?>
				<p class="sm-page-header__sub"><?php echo wp_kses_post( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
	</header>
	<?php
}

/**
 * Breadcrumbs (WooCommerce's on shop pages, a light version elsewhere).
 */
function sm_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	if ( function_exists( 'woocommerce_breadcrumb' ) ) {
		woocommerce_breadcrumb(
			array(
				'delimiter'   => '<span class="sep" aria-hidden="true">' . ( is_rtl() ? '‹' : '›' ) . '</span>',
				'wrap_before' => '<nav class="sm-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'sigharal-mubdiin' ) . '">',
				'wrap_after'  => '</nav>',
				'home'        => __( 'Home', 'sigharal-mubdiin' ),
			)
		);
		return;
	}
	echo '<nav class="sm-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'sigharal-mubdiin' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'sigharal-mubdiin' ) . '</a></nav>';
}

/**
 * Post meta line.
 */
function sm_post_meta() {
	printf(
		'<p class="sm-post-meta">%1$s <time datetime="%2$s">%3$s</time> · %4$s</p>',
		sm_get_icon( 'clock', array( 'size' => 16 ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_html( get_the_author() )
	);
}

/**
 * Numbered pagination.
 */
function sm_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => __( 'Previous', 'sigharal-mubdiin' ),
			'next_text' => __( 'Next', 'sigharal-mubdiin' ),
		)
	);
}

/**
 * Primary menu fallback when no menu is assigned.
 */
function sm_menu_fallback() {
	echo '<ul class="sm-menu">';
	wp_list_pages( array( 'title_li' => '', 'depth' => 1, 'number' => 6 ) );
	echo '</ul>';
}
