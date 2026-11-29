<?php
/**
 * Fallback template: blog index, archives, search.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
get_header();

if ( is_home() && ! is_front_page() ) {
	sm_page_header( single_post_title( '', false ), __( 'Ideas, projects and guides for young inventors, parents and teachers.', 'sigharal-mubdiin' ) );
} elseif ( is_search() ) {
	/* translators: %s: search query. */
	sm_page_header( sprintf( __( 'Search results for “%s”', 'sigharal-mubdiin' ), esc_html( get_search_query() ) ) );
} elseif ( is_archive() ) {
	sm_page_header( get_the_archive_title(), get_the_archive_description() );
} else {
	sm_page_header( __( 'Blog', 'sigharal-mubdiin' ) );
}
?>
<div class="sm-container sm-section">
	<?php if ( have_posts() ) : ?>
		<div class="sm-post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			?>
		</div>
		<?php sm_pagination(); ?>
	<?php else : ?>
		<div class="sm-empty">
			<p><?php esc_html_e( 'Nothing here yet.', 'sigharal-mubdiin' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
