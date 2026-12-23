<?php
/**
 * Header: opens the page layout and the main column.
 *
 * @package DS_Nice_Chronicles
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'ds-nice-chronicles' ); ?></a>

<div class="site">
	<div class="site-column">
		<div class="site-column__inner">

			<header class="site-header">
				<button type="button" class="menu-toggle" aria-controls="site-sidebar" aria-expanded="false">
					<span class="menu-toggle__bars" aria-hidden="true"></span>
					<?php esc_html_e( 'Menu', 'ds-nice-chronicles' ); ?>
				</button>

				<div class="site-branding">
					<?php the_custom_logo(); ?>
					<div class="site-branding__text">
						<?php if ( is_front_page() && is_home() ) : ?>
							<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
						<?php else : ?>
							<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
						<?php endif; ?>
						<?php
						$ds_nice_chronicles_description = get_bloginfo( 'description', 'display' );
						if ( $ds_nice_chronicles_description || is_customize_preview() ) :
							?>
							<p class="site-description"><?php echo $ds_nice_chronicles_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by bloginfo 'display'. ?></p>
						<?php endif; ?>
					</div>
				</div>

				<?php ds_nice_chronicles_social_links(); ?>
			</header>

			<main id="content" class="site-main" tabindex="-1">
