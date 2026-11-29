<?php
/**
 * Site footer.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<section class="sm-trust" aria-label="<?php esc_attr_e( 'Why shop with us', 'sigharal-mubdiin' ); ?>">
	<div class="sm-container sm-trust__grid">
		<div class="sm-trust__item"><?php sm_icon( 'book' ); ?><div><strong><?php esc_html_e( 'Printed or PDF', 'sigharal-mubdiin' ); ?></strong><span><?php esc_html_e( 'Home delivery, or download right after payment', 'sigharal-mubdiin' ); ?></span></div></div>
		<?php if ( ! class_exists( 'SMC_Store' ) || SMC_Store::cod_enabled() ) : ?>
		<div class="sm-trust__item"><?php sm_icon( 'cash' ); ?><div><strong><?php esc_html_e( 'Cash on delivery', 'sigharal-mubdiin' ); ?></strong><span><?php esc_html_e( 'For printed books inside Morocco', 'sigharal-mubdiin' ); ?></span></div></div>
		<?php else : ?>
		<div class="sm-trust__item"><?php sm_icon( 'printer' ); ?><div><strong><?php esc_html_e( 'Print at home', 'sigharal-mubdiin' ); ?></strong><span><?php esc_html_e( 'Templates sized for standard A4 paper', 'sigharal-mubdiin' ); ?></span></div></div>
		<?php endif; ?>
		<div class="sm-trust__item"><?php sm_icon( 'shield' ); ?><div><strong><?php esc_html_e( 'Secure checkout', 'sigharal-mubdiin' ); ?></strong><span><?php echo esc_html( sm_opt( 'sm_payment_note' ) ); ?></span></div></div>
		<div class="sm-trust__item"><?php sm_icon( 'school' ); ?><div><strong><?php esc_html_e( 'For home and school', 'sigharal-mubdiin' ); ?></strong><span><?php esc_html_e( 'STEM projects for families and teachers', 'sigharal-mubdiin' ); ?></span></div></div>
	</div>
</section>

<footer class="sm-footer">
	<div class="sm-container sm-footer__grid">
		<div class="sm-footer__about">
			<?php sm_logo(); ?>
			<p><?php echo esc_html( sm_opt( 'sm_footer_about' ) ); ?></p>
			<?php sm_social_links(); ?>
		</div>

		<?php
		$sm_cols = array(
			'footer-shop'  => __( 'Shop', 'sigharal-mubdiin' ),
			'footer-help'  => __( 'Help', 'sigharal-mubdiin' ),
			'footer-legal' => __( 'Policies', 'sigharal-mubdiin' ),
		);
		foreach ( $sm_cols as $sm_loc => $sm_title ) :
			if ( ! has_nav_menu( $sm_loc ) ) {
				continue;
			}
			?>
			<nav class="sm-footer__col" aria-label="<?php echo esc_attr( $sm_title ); ?>">
				<h2 class="sm-footer__title"><?php echo esc_html( $sm_title ); ?></h2>
				<?php wp_nav_menu( array( 'theme_location' => $sm_loc, 'container' => false, 'menu_class' => 'sm-footer__menu', 'depth' => 1 ) ); ?>
			</nav>
		<?php endforeach; ?>

		<div class="sm-footer__col">
			<h2 class="sm-footer__title"><?php esc_html_e( 'Contact us', 'sigharal-mubdiin' ); ?></h2>
			<?php sm_contact_list(); ?>
		</div>
	</div>

	<div class="sm-footer__bottom">
		<div class="sm-container">
			<p>
				<?php
				/* translators: 1: year, 2: site name. */
				printf( esc_html__( '© %1$s %2$s. All rights reserved.', 'sigharal-mubdiin' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
				?>
			</p>
			<a class="sm-to-top" href="#top"><?php esc_html_e( 'Back to top', 'sigharal-mubdiin' ); ?> ↑</a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
