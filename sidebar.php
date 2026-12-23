<?php
/**
 * Sidebar: search, menu, widgets (or default blocks) and footer.
 *
 * @package DS_Nice_Chronicles
 */

?>
<aside id="site-sidebar" class="site-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'ds-nice-chronicles' ); ?>">
	<div class="site-sidebar__inner">

		<div class="sidebar-close__wrap">
			<button type="button" class="sidebar-close">
				<i class="fas fa-times" aria-hidden="true"></i>
				<?php esc_html_e( 'Close', 'ds-nice-chronicles' ); ?>
			</button>
		</div>

		<?php get_search_form( array( 'aria_label' => __( 'Site search', 'ds-nice-chronicles' ) ) ); ?>

		<nav id="site-navigation" class="site-nav sidebar-block" aria-label="<?php esc_attr_e( 'Main menu', 'ds-nice-chronicles' ); ?>">
			<h2 class="sidebar-title"><?php esc_html_e( 'Menu', 'ds-nice-chronicles' ); ?></h2>
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'menu',
						'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						'walker'         => new DS_Nice_Chronicles_Menu_Walker(),
						'depth'          => 3,
					)
				);
			} else {
				echo '<ul class="menu">';
				echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'ds-nice-chronicles' ) . '</a></li>';
				wp_list_pages(
					array(
						'title_li' => '',
						'depth'    => 1,
					)
				);
				echo '</ul>';
			}
			?>
		</nav>

		<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>

			<?php dynamic_sidebar( 'sidebar-1' ); ?>

		<?php else : ?>

			<?php
			if ( ds_nice_chronicles_mod( 'ds_nice_chronicles_sidebar_posts' ) ) :
				$ds_nice_chronicles_recent = new WP_Query(
					array(
						'posts_per_page'      => 3,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
						'post__not_in'        => is_singular( 'post' ) ? array( get_the_ID() ) : array(),
					)
				);
				if ( $ds_nice_chronicles_recent->have_posts() ) :
					?>
					<section class="sidebar-block">
						<h2 class="sidebar-title"><?php echo esc_html( ds_nice_chronicles_mod( 'ds_nice_chronicles_sidebar_posts_title' ) ); ?></h2>
						<ul class="mini-posts">
							<?php
							while ( $ds_nice_chronicles_recent->have_posts() ) :
								$ds_nice_chronicles_recent->the_post();
								?>
								<li class="mini-post<?php echo has_post_thumbnail() ? '' : ' mini-post--no-image'; ?>">
									<?php if ( has_post_thumbnail() ) : ?>
										<a class="mini-post__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'thumbnail', array( 'alt' => '' ) ); ?></a>
									<?php endif; ?>
									<div>
										<h3 class="mini-post__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
										<time class="mini-post__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									</div>
								</li>
								<?php
							endwhile;
							wp_reset_postdata();
							?>
						</ul>
					</section>
					<?php
				endif;
			endif;

			$ds_nice_chronicles_email   = ds_nice_chronicles_mod( 'ds_nice_chronicles_contact_email' );
			$ds_nice_chronicles_phone   = ds_nice_chronicles_mod( 'ds_nice_chronicles_contact_phone' );
			$ds_nice_chronicles_address = ds_nice_chronicles_mod( 'ds_nice_chronicles_contact_address' );
			$ds_nice_chronicles_ctext   = ds_nice_chronicles_mod( 'ds_nice_chronicles_contact_text' );
			if ( $ds_nice_chronicles_email || $ds_nice_chronicles_phone || $ds_nice_chronicles_address || $ds_nice_chronicles_ctext ) :
				?>
				<section class="sidebar-block">
					<h2 class="sidebar-title"><?php echo esc_html( ds_nice_chronicles_mod( 'ds_nice_chronicles_contact_title' ) ); ?></h2>
					<?php if ( $ds_nice_chronicles_ctext ) : ?>
						<p><?php echo wp_kses_post( $ds_nice_chronicles_ctext ); ?></p>
					<?php endif; ?>
					<ul class="contact-list">
						<?php if ( $ds_nice_chronicles_email ) : ?>
							<li><i class="fas fa-envelope contact-list__icon" aria-hidden="true"></i><span><span class="screen-reader-text"><?php esc_html_e( 'Email:', 'ds-nice-chronicles' ); ?> </span><a href="mailto:<?php echo esc_attr( antispambot( $ds_nice_chronicles_email ) ); ?>"><?php echo esc_html( antispambot( $ds_nice_chronicles_email ) ); ?></a></span></li>
						<?php endif; ?>
						<?php if ( $ds_nice_chronicles_phone ) : ?>
							<li><i class="fas fa-phone-alt contact-list__icon" aria-hidden="true"></i><span><span class="screen-reader-text"><?php esc_html_e( 'Phone:', 'ds-nice-chronicles' ); ?> </span><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $ds_nice_chronicles_phone ) ); ?>"><?php echo esc_html( $ds_nice_chronicles_phone ); ?></a></span></li>
						<?php endif; ?>
						<?php if ( $ds_nice_chronicles_address ) : ?>
							<li><i class="fas fa-map-marker-alt contact-list__icon" aria-hidden="true"></i><span><span class="screen-reader-text"><?php esc_html_e( 'Address:', 'ds-nice-chronicles' ); ?> </span><?php echo nl2br( esc_html( $ds_nice_chronicles_address ) ); ?></span></li>
						<?php endif; ?>
					</ul>
				</section>
			<?php endif; ?>

		<?php endif; ?>

		<footer class="site-footer">
			<?php ds_nice_chronicles_footer_credit(); ?>
		</footer>

	</div>
</aside>
