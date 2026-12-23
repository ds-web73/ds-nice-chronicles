<?php
/**
 * Post card in a grid.
 *
 * @package DS_Nice_Chronicles
 */

$ds_nice_chronicles_heading = ( isset( $args['heading'] ) && 'h3' === $args['heading'] ) ? 'h3' : 'h2';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'ds-nice-chronicles-card', array( 'alt' => '' ) ); ?>
		</a>
	<?php endif; ?>

	<?php ds_nice_chronicles_card_meta(); ?>

	<<?php echo esc_attr( $ds_nice_chronicles_heading ); ?> class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_attr( $ds_nice_chronicles_heading ); ?>>

	<?php if ( ! post_password_required() ) : ?>
		<p class="card__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
	<?php endif; ?>

	<a class="card__more" href="<?php the_permalink(); ?>">
		<?php esc_html_e( 'Read more', 'ds-nice-chronicles' ); ?><span class="screen-reader-text"> <?php the_title(); ?></span>
		<span aria-hidden="true">&rarr;</span>
	</a>
</article>
