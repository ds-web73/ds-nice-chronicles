<?php
/**
 * Full entry (single post or page).
 *
 * @package DS_Nice_Chronicles
 */

$ds_nice_chronicles_hide_title = ! empty( $args['hide_title'] );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' . ( $ds_nice_chronicles_hide_title ? ' entry--wide' : '' ) ); ?>>
	<?php if ( ! $ds_nice_chronicles_hide_title ) : ?>
		<header class="entry-header">
			<?php
			the_title( '<h1 class="entry-title">', '</h1>' );
			ds_nice_chronicles_entry_meta();
			?>
		</header>

		<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
			<figure class="entry-media"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content(
			sprintf(
				/* translators: %s: post title, only visible to screen readers. */
				esc_html__( 'Continue reading %s', 'ds-nice-chronicles' ),
				'<span class="screen-reader-text">' . esc_html( get_the_title() ) . '</span>'
			)
		);
		wp_link_pages(
			array(
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'ds-nice-chronicles' ) . '"><span class="page-links-title">' . esc_html__( 'Pages:', 'ds-nice-chronicles' ) . '</span>',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<?php
	$ds_nice_chronicles_tags = get_the_tag_list( '', '' );
	if ( $ds_nice_chronicles_tags || get_edit_post_link() ) :
		?>
		<footer class="entry-footer">
			<?php if ( $ds_nice_chronicles_tags ) : ?>
				<p class="tag-links"><span class="screen-reader-text"><?php esc_html_e( 'Tags:', 'ds-nice-chronicles' ); ?> </span><?php echo $ds_nice_chronicles_tags; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
			<?php
			edit_post_link(
				sprintf(
					/* translators: %s: post title, only visible to screen readers. */
					esc_html__( 'Edit %s', 'ds-nice-chronicles' ),
					'<span class="screen-reader-text">' . esc_html( get_the_title() ) . '</span>'
				),
				'<p class="edit-link">',
				'</p>'
			);
			?>
		</footer>
	<?php endif; ?>
</article>
