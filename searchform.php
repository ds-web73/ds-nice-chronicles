<?php
/**
 * Search form.
 *
 * @package DS_Nice_Chronicles
 */

$ds_nice_chronicles_search_id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="search-form"<?php echo ! empty( $args['aria_label'] ) ? ' aria-label="' . esc_attr( $args['aria_label'] ) . '"' : ''; ?> action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $ds_nice_chronicles_search_id ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'ds-nice-chronicles' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $ds_nice_chronicles_search_id ); ?>" class="search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search&hellip;', 'ds-nice-chronicles' ); ?>">
	<button type="submit" class="search-submit"><i class="fas fa-search" aria-hidden="true"></i><span class="screen-reader-text"><?php echo esc_html_x( 'Search', 'submit button', 'ds-nice-chronicles' ); ?></span></button>
</form>
