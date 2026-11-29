<?php
/**
 * Front page. The homepage is a normal page built from block patterns
 * (Hero, Categories, Best sellers, How it works …), so every section is
 * editable in the block editor. If no static page is set, show the blog.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;

if ( 'page' !== get_option( 'show_on_front' ) ) {
	require __DIR__ . '/index.php';
	return;
}

get_header();
while ( have_posts() ) :
	the_post();
	echo '<div class="sm-landing-content entry-content">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
