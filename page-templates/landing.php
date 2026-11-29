<?php
/**
 * Template Name: Landing (full width, no title)
 * Template Post Type: page
 *
 * For pages built entirely from blocks/patterns, like the homepage.
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	echo '<div class="sm-landing-content entry-content">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
