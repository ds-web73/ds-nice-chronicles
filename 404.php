<?php
/**
 * Page not found.
 *
 * @package DS_Nice_Chronicles
 */

get_header();
?>
<section class="error-404">
	<header class="page-header">
		<span class="page-kicker"><?php esc_html_e( 'Error 404', 'ds-nice-chronicles' ); ?></span>
		<h1 class="page-title"><?php esc_html_e( 'Page not found', 'ds-nice-chronicles' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for does not exist or has been moved. Try a search:', 'ds-nice-chronicles' ); ?></p>
	</header>
	<?php get_search_form( array( 'aria_label' => __( 'Search again', 'ds-nice-chronicles' ) ) ); ?>
	<p class="section-footer"><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'ds-nice-chronicles' ); ?></a></p>
</section>
<?php
get_footer();
