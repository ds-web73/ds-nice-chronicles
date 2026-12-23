<?php
/**
 * Main template: post list.
 *
 * @package DS_Nice_Chronicles
 */

get_header();

if ( have_posts() ) :
	?>
	<section class="section">
		<header class="section-header">
			<h1 class="section-title">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					esc_html_e( 'Latest posts', 'ds-nice-chronicles' );
				}
				?>
			</h1>
		</header>
		<?php get_template_part( 'template-parts/post-grid' ); ?>
	</section>
	<?php
else :
	get_template_part( 'template-parts/content', 'none' );
endif;

get_footer();
