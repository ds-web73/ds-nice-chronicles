<?php
/**
 * Page.
 *
 * @package DS_Nice_Chronicles
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/entry' );

	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
endwhile;

get_footer();
