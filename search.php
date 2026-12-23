<?php
/**
 * Search results.
 *
 * @package DS_Nice_Chronicles
 */

get_header();

if ( have_posts() ) :
	?>
	<header class="page-header">
		<span class="page-kicker"><?php esc_html_e( 'Search results', 'ds-nice-chronicles' ); ?></span>
		<h1 class="page-title">
			<?php
			/* translators: %s: search terms. */
			printf( esc_html__( 'Results for "%s"', 'ds-nice-chronicles' ), esc_html( get_search_query() ) );
			?>
		</h1>
	</header>
	<?php
	get_template_part( 'template-parts/post-grid' );
else :
	get_template_part( 'template-parts/content', 'none' );
endif;

get_footer();
