<?php
/**
 * Site header.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'sigharal-mubdiin' ); ?></a>

<?php
$sm_announcement = sm_opt( 'sm_announcement' );
if ( $sm_announcement ) :
	$sm_ann_link = sm_opt( 'sm_announcement_link' );
	?>
	<div class="sm-announcement">
		<div class="sm-container">
			<?php sm_icon( 'download', array( 'size' => 16 ) ); ?>
			<?php if ( $sm_ann_link ) : ?>
				<a href="<?php echo esc_url( $sm_ann_link ); ?>"><?php echo esc_html( $sm_announcement ); ?></a>
			<?php else : ?>
				<span><?php echo esc_html( $sm_announcement ); ?></span>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>

<header class="sm-header" id="top">
	<div class="sm-container sm-header__inner">
		<button class="sm-icon-btn sm-header__toggle" type="button" aria-expanded="false" aria-controls="sm-nav" aria-label="<?php esc_attr_e( 'Open menu', 'sigharal-mubdiin' ); ?>">
			<?php sm_icon( 'menu' ); ?>
		</button>

		<div class="sm-header__brand"><?php sm_logo(); ?></div>

		<nav class="sm-nav" id="sm-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'sigharal-mubdiin' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'sm-menu',
					'depth'          => 2,
					'fallback_cb'    => 'sm_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="sm-header__actions">
			<button class="sm-icon-btn sm-search-toggle" type="button" aria-expanded="false" aria-controls="sm-search" aria-label="<?php esc_attr_e( 'Search', 'sigharal-mubdiin' ); ?>">
				<?php sm_icon( 'search' ); ?>
			</button>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="sm-icon-btn" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'My account', 'sigharal-mubdiin' ); ?>">
					<?php sm_icon( 'user' ); ?>
				</a>
				<?php sm_header_cart_link(); ?>
			<?php endif; ?>
		</div>
	</div>

	<div class="sm-search-panel" id="sm-search" hidden>
		<div class="sm-container">
			<?php
			if ( class_exists( 'WooCommerce' ) ) {
				get_product_search_form();
			} else {
				get_search_form();
			}
			?>
		</div>
	</div>
</header>

<main id="main" class="sm-main">
