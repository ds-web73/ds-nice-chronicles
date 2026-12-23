<?php
/**
 * No content found.
 *
 * @package DS_Nice_Chronicles
 */

?>
<section class="no-results">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Nothing found', 'ds-nice-chronicles' ); ?></h1>
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( 'Sorry, nothing matched your search. Try again with other words.', 'ds-nice-chronicles' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'There is no content here yet. A search may help.', 'ds-nice-chronicles' ); ?></p>
		<?php endif; ?>
	</header>
	<?php get_search_form( array( 'aria_label' => __( 'Search again', 'ds-nice-chronicles' ) ) ); ?>
</section>
