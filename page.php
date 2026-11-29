<?php
/**
 * Default page template: title band + readable content column.
 * Other layouts: Page Attributes → Template (Full width, Landing, Policy).
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	sm_page_header( get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
	?>
	<div class="sm-container sm-section sm-content entry-content">
		<?php the_content(); ?>
	</div>
	<?php
	if ( comments_open() ) {
		echo '<div class="sm-container sm-container--narrow">';
		comments_template();
		echo '</div>';
	}
endwhile;

get_footer();
