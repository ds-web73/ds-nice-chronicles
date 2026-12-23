<?php
/**
 * Archives: categories, tags, authors, dates.
 *
 * @package DS_Nice_Chronicles
 */

get_header();

if ( have_posts() ) :
	?>
	<header class="page-header">
		<?php
		the_archive_title( '<h1 class="page-title">', '</h1>' );
		the_archive_description( '<div class="archive-description">', '</div>' );
		?>
	</header>
	<?php
	get_template_part( 'template-parts/post-grid' );
else :
	get_template_part( 'template-parts/content', 'none' );
endif;

get_footer();
