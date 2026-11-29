<?php
/**
 * Post card used in blog grids.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'sm-card sm-post-card' ); ?>>
	<a class="sm-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'sm-card', array( 'loading' => 'lazy' ) );
		} else {
			echo '<img src="' . esc_url( SM_THEME_URI . '/assets/img/categories/stem-engineering.svg' ) . '" alt="" loading="lazy" class="sm-post-card__placeholder">';
		}
		?>
	</a>
	<div class="sm-post-card__body">
		<?php
		$sm_cats = get_the_category();
		if ( $sm_cats ) {
			echo '<span class="sm-chip">' . esc_html( $sm_cats[0]->name ) . '</span>';
		}
		?>
		<h2 class="sm-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="sm-post-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php sm_post_meta(); ?>
	</div>
</article>
