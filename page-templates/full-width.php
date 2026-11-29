<?php
/**
 * Template Name: Full width
 * Template Post Type: page
 *
 * Title band + content at full site width (shop listings, galleries).
 *
 * @package Sigharal_Mubdiin
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	sm_page_header( get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
	echo '<div class="sm-container sm-container--wide sm-section entry-content sm-content sm-content--wide">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
