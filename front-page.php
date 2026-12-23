<?php
/**
 * Front page: banner, features, optional static page content, latest posts.
 *
 * @package DS_Nice_Chronicles
 */

// Pages 2, 3… of the post list when the front page shows posts.
if ( is_home() && is_paged() ) {
	get_template_part( 'index' );
	return;
}

get_header();

// ---------- Banner ----------
if ( ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_show' ) ) :
	$ds_nice_chronicles_img_id  = absint( ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_image' ) );
	$ds_nice_chronicles_btn_url = ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_btn_url' );
	$ds_nice_chronicles_btn_txt = ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_btn_text' );
	$ds_nice_chronicles_sub     = ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_subtitle' );
	$ds_nice_chronicles_text    = ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_text' );
	$ds_nice_chronicles_fit     = ds_nice_chronicles_sanitize_banner_fit( ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_fit' ) );
	$ds_nice_chronicles_pos     = ds_nice_chronicles_sanitize_banner_position( ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_position' ) );
	$ds_nice_chronicles_title   = is_home() ? 'p' : 'h1';
	?>
	<section class="section hero" aria-label="<?php esc_attr_e( 'Introduction', 'ds-nice-chronicles' ); ?>">
		<div class="hero__content">
			<?php if ( $ds_nice_chronicles_sub ) : ?>
				<p class="hero__subtitle"><?php echo esc_html( $ds_nice_chronicles_sub ); ?></p>
			<?php endif; ?>
			<<?php echo esc_attr( $ds_nice_chronicles_title ); ?> class="hero__title h1"><?php echo nl2br( esc_html( ds_nice_chronicles_mod( 'ds_nice_chronicles_banner_title' ) ) ); ?></<?php echo esc_attr( $ds_nice_chronicles_title ); ?>>
			<?php if ( $ds_nice_chronicles_text ) : ?>
				<div class="hero__text"><?php echo wpautop( wp_kses_post( $ds_nice_chronicles_text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
			<?php if ( $ds_nice_chronicles_btn_url && $ds_nice_chronicles_btn_txt ) : ?>
				<p class="hero__actions"><a class="button button--large" href="<?php echo esc_url( $ds_nice_chronicles_btn_url ); ?>"><?php echo esc_html( $ds_nice_chronicles_btn_txt ); ?></a></p>
			<?php endif; ?>
		</div>
		<figure class="hero__media fit-<?php echo esc_attr( $ds_nice_chronicles_fit ); ?> pos-<?php echo esc_attr( $ds_nice_chronicles_pos ); ?>">
			<?php
			if ( $ds_nice_chronicles_img_id ) {
				// "large" + srcset: standard sizes, never cropped by WordPress.
				echo wp_get_attachment_image(
					$ds_nice_chronicles_img_id,
					'large',
					false,
					array(
						'fetchpriority' => 'high',
						'loading'       => false,
						'sizes'         => '(max-width: 900px) 100vw, 50vw',
					)
				);
			} else {
				printf(
					'<img src="%s" alt="" width="1200" height="900" fetchpriority="high">',
					esc_url( get_template_directory_uri() . '/assets/images/hero.svg' )
				);
			}
			?>
		</figure>
	</section>
	<?php
endif;

// ---------- Features ----------
if ( ds_nice_chronicles_mod( 'ds_nice_chronicles_features_show' ) ) :
	$ds_nice_chronicles_features = array();
	for ( $ds_nice_chronicles_i = 1; $ds_nice_chronicles_i <= 4; $ds_nice_chronicles_i++ ) {
		$ds_nice_chronicles_ftitle = ds_nice_chronicles_mod( "ds_nice_chronicles_feature{$ds_nice_chronicles_i}_title" );
		if ( $ds_nice_chronicles_ftitle ) {
			$ds_nice_chronicles_features[] = array(
				'icon'  => ds_nice_chronicles_mod( "ds_nice_chronicles_feature{$ds_nice_chronicles_i}_icon" ),
				'title' => $ds_nice_chronicles_ftitle,
				'text'  => ds_nice_chronicles_mod( "ds_nice_chronicles_feature{$ds_nice_chronicles_i}_text" ),
				'url'   => ds_nice_chronicles_mod( "ds_nice_chronicles_feature{$ds_nice_chronicles_i}_url" ),
			);
		}
	}
	if ( $ds_nice_chronicles_features ) :
		?>
		<section class="section">
			<header class="section-header">
				<h2 class="section-title"><?php echo esc_html( ds_nice_chronicles_mod( 'ds_nice_chronicles_features_title' ) ); ?></h2>
			</header>
			<ul class="features features--count-<?php echo esc_attr( count( $ds_nice_chronicles_features ) ); ?>">
				<?php foreach ( $ds_nice_chronicles_features as $ds_nice_chronicles_f ) : ?>
					<li class="feature">
						<?php if ( ds_nice_chronicles_icon_class( $ds_nice_chronicles_f['icon'] ) ) : ?>
							<span class="feature__icon"><?php ds_nice_chronicles_icon( $ds_nice_chronicles_f['icon'] ); ?></span>
						<?php endif; ?>
						<div class="feature__body">
							<h3 class="feature__title">
								<?php if ( $ds_nice_chronicles_f['url'] ) : ?>
									<a href="<?php echo esc_url( $ds_nice_chronicles_f['url'] ); ?>"><?php echo esc_html( $ds_nice_chronicles_f['title'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $ds_nice_chronicles_f['title'] ); ?>
								<?php endif; ?>
							</h3>
							<div class="feature__text"><?php echo wpautop( wp_kses_post( $ds_nice_chronicles_f['text'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
		<?php
	endif;
endif;

// ---------- Static front page content ----------
if ( 'page' === get_option( 'show_on_front' ) && ds_nice_chronicles_mod( 'ds_nice_chronicles_home_content' ) ) :
	while ( have_posts() ) :
		the_post();
		if ( '' !== trim( get_the_content() ) ) :
			?>
			<section class="section">
				<div class="entry-content"><?php the_content(); ?></div>
			</section>
			<?php
		endif;
	endwhile;
endif;

// ---------- Latest posts ----------
if ( ds_nice_chronicles_mod( 'ds_nice_chronicles_posts_show' ) ) :
	$ds_nice_chronicles_posts = new WP_Query(
		array(
			'posts_per_page'      => max( 1, absint( ds_nice_chronicles_mod( 'ds_nice_chronicles_posts_count' ) ) ),
			'ignore_sticky_posts' => false,
			'no_found_rows'       => true,
		)
	);
	if ( $ds_nice_chronicles_posts->have_posts() ) :
		?>
		<section class="section">
			<header class="section-header">
				<h2 class="section-title"><?php echo esc_html( ds_nice_chronicles_mod( 'ds_nice_chronicles_posts_title' ) ); ?></h2>
			</header>
			<div class="post-grid">
				<?php
				while ( $ds_nice_chronicles_posts->have_posts() ) :
					$ds_nice_chronicles_posts->the_post();
					get_template_part( 'template-parts/content', 'card', array( 'heading' => 'h3' ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php
			$ds_nice_chronicles_all = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : ( is_home() ? get_pagenum_link( 2 ) : '' );
			if ( $ds_nice_chronicles_all && wp_count_posts()->publish > $ds_nice_chronicles_posts->post_count ) :
				?>
				<p class="section-footer"><a class="button button--outline" href="<?php echo esc_url( $ds_nice_chronicles_all ); ?>"><?php esc_html_e( 'All posts', 'ds-nice-chronicles' ); ?> <span aria-hidden="true">&rarr;</span></a></p>
			<?php endif; ?>
		</section>
		<?php
	endif;
endif;

get_footer();
