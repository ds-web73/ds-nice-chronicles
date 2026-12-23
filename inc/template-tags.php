<?php
/**
 * Template helpers.
 *
 * @package DS_Nice_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Converts a stored icon value ("solid fa-rocket", "regular fa-gem",
 * "brands fa-github") into Font Awesome classes ("fas fa-rocket").
 *
 * @param string $value Stored value.
 * @return string Classes, or an empty string.
 */
function ds_nice_chronicles_icon_class( $value ) {
	$parts  = preg_split( '/\s+/', trim( (string) $value ) );
	$styles = array(
		'solid'   => 'fas',
		'regular' => 'far',
		'brands'  => 'fab',
	);
	$style  = ( $parts && isset( $styles[ $parts[0] ] ) ) ? $styles[ $parts[0] ] : 'fas';
	$name   = '';
	foreach ( (array) $parts as $part ) {
		if ( 0 === strpos( $part, 'fa-' ) ) {
			$name = sanitize_html_class( $part );
			break;
		}
	}
	return $name ? $style . ' ' . $name : '';
}

/**
 * Prints an icon (decorative, hidden from screen readers).
 *
 * @param string $value Stored icon value.
 * @param string $class Extra class.
 */
function ds_nice_chronicles_icon( $value, $class = '' ) {
	$classes = ds_nice_chronicles_icon_class( $value );
	if ( $classes ) {
		printf( '<i class="%s" aria-hidden="true"></i>', esc_attr( trim( $classes . ' ' . $class ) ) );
	}
}

/**
 * Social links (header).
 */
function ds_nice_chronicles_social_links() {
	$items = '';
	foreach ( ds_nice_chronicles_social_networks() as $key => $network ) {
		$url = get_theme_mod( 'ds_nice_chronicles_social_' . $key, '' );
		if ( ! $url ) {
			continue;
		}
		$items .= sprintf(
			'<li><a href="%1$s" rel="noopener me" target="_blank"><i class="%2$s" aria-hidden="true"></i><span class="screen-reader-text">%3$s</span></a></li>',
			esc_url( $url ),
			esc_attr( ds_nice_chronicles_icon_class( $network[1] ) ),
			/* translators: %s: social network name. */
			esc_html( sprintf( __( '%s (opens in a new tab)', 'ds-nice-chronicles' ), $network[0] ) )
		);
	}
	if ( $items ) {
		printf(
			'<nav class="social-nav" aria-label="%1$s"><ul class="social-links">%2$s</ul></nav>',
			esc_attr__( 'Social links', 'ds-nice-chronicles' ),
			$items // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		);
	}
}

/**
 * Post meta: date, author, categories.
 */
function ds_nice_chronicles_entry_meta() {
	if ( 'post' !== get_post_type() ) {
		return;
	}
	echo '<p class="entry-meta">';

	$time = sprintf(
		'<time class="entry-date published" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
	if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
		$time .= sprintf(
			'<time class="updated screen-reader-text" datetime="%1$s">%2$s</time>',
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);
	}
	echo '<span class="posted-on"><i class="far fa-calendar icon-inline" aria-hidden="true"></i>' . $time . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	$author = get_the_author();
	if ( $author ) {
		printf(
			'<span class="byline"><i class="far fa-user icon-inline" aria-hidden="true"></i><span class="screen-reader-text">%1$s </span><span class="author vcard"><a class="url fn n" href="%2$s">%3$s</a></span></span>',
			esc_html__( 'Author:', 'ds-nice-chronicles' ),
			esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
			esc_html( $author )
		);
	}

	/* translators: used between list items, there is a space after the comma. */
	$categories = get_the_category_list( esc_html__( ', ', 'ds-nice-chronicles' ) );
	if ( $categories ) {
		printf(
			'<span class="cat-links"><i class="far fa-folder icon-inline" aria-hidden="true"></i><span class="screen-reader-text">%1$s </span>%2$s</span>',
			esc_html__( 'Categories:', 'ds-nice-chronicles' ),
			$categories // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}

	if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
		echo '<span class="comments-link"><i class="far fa-comment icon-inline" aria-hidden="true"></i>';
		comments_popup_link(
			esc_html__( 'Leave a comment', 'ds-nice-chronicles' ),
			esc_html__( '1 comment', 'ds-nice-chronicles' ),
			/* translators: %: number of comments. */
			esc_html__( '% comments', 'ds-nice-chronicles' )
		);
		echo '</span>';
	}

	echo '</p>';
}

/**
 * Card meta line: first category, or date.
 */
function ds_nice_chronicles_card_meta() {
	if ( 'post' !== get_post_type() ) {
		return;
	}
	$categories = get_the_category();
	echo '<p class="card__meta">';
	if ( $categories ) {
		echo esc_html( $categories[0]->name ) . ' &middot; ';
	}
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
	echo '</p>';
}

/**
 * Numbered pagination.
 *
 * @param WP_Query|null $query Query (main query by default).
 */
function ds_nice_chronicles_pagination( $query = null ) {
	global $wp_query;
	$query = $query ? $query : $wp_query;
	if ( $query->max_num_pages < 2 ) {
		return;
	}

	$current = max( 1, (int) get_query_var( 'paged' ) );
	$links   = paginate_links(
		array(
			'total'     => $query->max_num_pages,
			'current'   => $current,
			'type'      => 'array',
			'prev_next' => false,
			'mid_size'  => 1,
		)
	);

	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Posts pages', 'ds-nice-chronicles' ) . '"><ul>';

	if ( $current > 1 ) {
		echo '<li><a class="button button--outline" href="' . esc_url( get_pagenum_link( $current - 1 ) ) . '"><span aria-hidden="true">&larr;</span> ' . esc_html__( 'Newer', 'ds-nice-chronicles' ) . '</a></li>';
	}

	foreach ( (array) $links as $link ) {
		if ( false !== strpos( $link, 'current' ) ) {
			$link = str_replace( 'page-numbers current', 'page is-current', $link );
		} elseif ( false !== strpos( $link, 'dots' ) ) {
			$link = str_replace( 'page-numbers dots', 'page is-dots', $link );
		} else {
			$link = str_replace( 'page-numbers', 'page', $link );
		}
		echo '<li>' . $link . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by paginate_links().
	}

	if ( $current < $query->max_num_pages ) {
		echo '<li><a class="button button--outline" href="' . esc_url( get_pagenum_link( $current + 1 ) ) . '">' . esc_html__( 'Older', 'ds-nice-chronicles' ) . ' <span aria-hidden="true">&rarr;</span></a></li>';
	}

	echo '</ul></nav>';
}

/**
 * Footer text and optional theme credit.
 */
function ds_nice_chronicles_footer_credit() {
	$text = ds_nice_chronicles_mod( 'ds_nice_chronicles_footer_text' );
	if ( ! $text ) {
		$text = '&copy; ' . esc_html( wp_date( 'Y' ) ) . ' ' . esc_html( get_bloginfo( 'name' ) );
	}
	echo '<p class="site-info">' . wp_kses_post( $text ) . '</p>';

	if ( ds_nice_chronicles_mod( 'ds_nice_chronicles_show_credit' ) ) {
		printf(
			'<p class="theme-credit">%s</p>',
			sprintf(
				/* translators: 1: WordPress link, 2: theme name. */
				esc_html__( 'Proudly powered by %1$s. Theme: %2$s.', 'ds-nice-chronicles' ),
				'<a href="' . esc_url( __( 'https://wordpress.org/', 'ds-nice-chronicles' ) ) . '">WordPress</a>',
				'DS Nice Chronicles'
			)
		);
	}
}
