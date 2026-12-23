<?php
/**
 * Template Name: No title (full width)
 * Template Post Type: page
 *
 * A page without title or featured image, using the full column width:
 * for pages built entirely with the block editor.
 *
 * @package DS_Nice_Chronicles
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/entry', null, array( 'hide_title' => true ) );
endwhile;

get_footer();
