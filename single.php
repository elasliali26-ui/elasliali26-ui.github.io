<?php
/**
 * Single blog post.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'sm-single' ); ?>>
		<header class="sm-page-header sm-page-header--post">
			<div class="sm-container sm-container--narrow">
				<?php sm_breadcrumbs(); ?>
				<h1 class="sm-page-header__title"><?php the_title(); ?></h1>
				<?php sm_post_meta(); ?>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="sm-container sm-container--narrow sm-single__media"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>
		<div class="sm-container sm-container--narrow sm-content entry-content">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
		<footer class="sm-container sm-container--narrow sm-single__footer">
			<?php the_tags( '<div class="sm-tags">', '', '</div>' ); ?>
			<?php the_post_navigation( array( 'prev_text' => '%title', 'next_text' => '%title' ) ); ?>
		</footer>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="sm-container sm-container--narrow">';
		comments_template();
		echo '</div>';
	}
endwhile;

get_footer();
