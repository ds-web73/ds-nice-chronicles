<?php
/**
 * Single post.
 *
 * @package DS_Nice_Chronicles
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/entry' );

	the_post_navigation(
		array(
			'prev_text' => '<span class="nav-label"><span aria-hidden="true">&larr;</span> ' . esc_html__( 'Previous post', 'ds-nice-chronicles' ) . '</span><span class="nav-title">%title</span>',
			'next_text' => '<span class="nav-label">' . esc_html__( 'Next post', 'ds-nice-chronicles' ) . ' <span aria-hidden="true">&rarr;</span></span><span class="nav-title">%title</span>',
		)
	);

	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
endwhile;

get_footer();
