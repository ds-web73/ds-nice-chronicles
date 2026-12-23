<?php
/**
 * Grid of posts from the main query, with pagination.
 *
 * @package DS_Nice_Chronicles
 */

?>
<div class="post-grid">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content', 'card' );
	endwhile;
	?>
</div>
<?php
ds_nice_chronicles_pagination();
