<?php
/**
 * Template Name: Policy / information
 * Template Post Type: page
 *
 * Long-form text with an automatic table of contents built from H2 headings.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	sm_page_header( get_the_title() );
	$sm_content = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core hook.
	$sm_toc     = array();
	$sm_content = preg_replace_callback(
		'#<h2([^>]*)>(.*?)</h2>#s',
		static function ( $m ) use ( &$sm_toc ) {
			$id       = 'sec-' . ( count( $sm_toc ) + 1 );
			$sm_toc[] = array( $id, wp_strip_all_tags( $m[2] ) );
			return '<h2 id="' . $id . '"' . $m[1] . '>' . $m[2] . '</h2>';
		},
		$sm_content
	);
	?>
	<div class="sm-container sm-section sm-policy">
		<?php if ( count( $sm_toc ) > 1 ) : ?>
			<aside class="sm-policy__toc">
				<h2><?php esc_html_e( 'On this page', 'sigharal-mubdiin' ); ?></h2>
				<ol>
					<?php foreach ( $sm_toc as $sm_item ) : ?>
						<li><a href="#<?php echo esc_attr( $sm_item[0] ); ?>"><?php echo esc_html( $sm_item[1] ); ?></a></li>
					<?php endforeach; ?>
				</ol>
			</aside>
		<?php endif; ?>
		<div class="sm-policy__body sm-content entry-content">
			<?php echo $sm_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered post content. ?>
			<p class="sm-policy__updated">
				<?php
				/* translators: %s: date. */
				printf( esc_html__( 'Last updated: %s', 'sigharal-mubdiin' ), esc_html( get_the_modified_date() ) );
				?>
			</p>
		</div>
	</div>
	<?php
endwhile;
get_footer();
