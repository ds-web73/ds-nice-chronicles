<?php
/**
 * DS Nice Chronicles functions and definitions.
 *
 * @package DS_Nice_Chronicles
 * @author  dsweb73
 * @link    https://github.com/ds-web73/ds-nice-chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DS_NICE_CHRONICLES_VERSION', '1.0.2' );

require get_template_directory() . '/inc/class-ds-nice-chronicles-menu-walker.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/template-tags.php';

/**
 * Theme setup.
 */
function ds_nice_chronicles_setup() {
	load_theme_textdomain( 'ds-nice-chronicles', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 120,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => __( 'Accent', 'ds-nice-chronicles' ),
				'slug'  => 'accent',
				'color' => ds_nice_chronicles_accent(),
			),
			array(
				'name'  => __( 'Ink', 'ds-nice-chronicles' ),
				'slug'  => 'ink',
				'color' => '#1f2933',
			),
			array(
				'name'  => __( 'Muted', 'ds-nice-chronicles' ),
				'slug'  => 'muted',
				'color' => '#5b6670',
			),
			array(
				'name'  => __( 'Paper', 'ds-nice-chronicles' ),
				'slug'  => 'paper',
				'color' => '#f2eee6',
			),
			array(
				'name'  => __( 'White', 'ds-nice-chronicles' ),
				'slug'  => 'white',
				'color' => '#ffffff',
			),
		)
	);

	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'fbfaf7',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Sidebar menu', 'ds-nice-chronicles' ),
		)
	);

	// Post grid and sidebar thumbnails. The banner uses WordPress's standard
	// sizes, which are never cropped.
	add_image_size( 'ds-nice-chronicles-card', 800, 500, true );
}
add_action( 'after_setup_theme', 'ds_nice_chronicles_setup' );

/**
 * Block styles and pattern.
 */
function ds_nice_chronicles_register_blocks() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'ds-nice-chronicles-card',
			'label' => __( 'Card', 'ds-nice-chronicles' ),
		)
	);
	register_block_style(
		'core/heading',
		array(
			'name'  => 'ds-nice-chronicles-kicker',
			'label' => __( 'Kicker', 'ds-nice-chronicles' ),
		)
	);

	register_block_pattern_category(
		'ds-nice-chronicles',
		array( 'label' => __( 'DS Nice Chronicles', 'ds-nice-chronicles' ) )
	);
	register_block_pattern(
		'ds-nice-chronicles/call-to-action',
		array(
			'title'       => __( 'Call to action', 'ds-nice-chronicles' ),
			'description' => __( 'A card with a short title, a sentence and a button.', 'ds-nice-chronicles' ),
			'categories'  => array( 'ds-nice-chronicles', 'call-to-action' ),
			'content'     => '<!-- wp:group {"className":"is-style-ds-nice-chronicles-card"} --><div class="wp-block-group is-style-ds-nice-chronicles-card">'
				. '<!-- wp:heading {"level":6,"className":"is-style-ds-nice-chronicles-kicker"} --><h6 class="wp-block-heading is-style-ds-nice-chronicles-kicker">' . esc_html__( 'Newsletter', 'ds-nice-chronicles' ) . '</h6><!-- /wp:heading -->'
				. '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html__( 'One calm letter a month', 'ds-nice-chronicles' ) . '</h2><!-- /wp:heading -->'
				. '<!-- wp:paragraph --><p>' . esc_html__( 'New stories, a few links worth reading and nothing else.', 'ds-nice-chronicles' ) . '</p><!-- /wp:paragraph -->'
				. '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Subscribe', 'ds-nice-chronicles' ) . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->'
				. '</div><!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'ds_nice_chronicles_register_blocks' );

/**
 * Content width.
 */
function ds_nice_chronicles_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ds_nice_chronicles_content_width', 736 );
}
add_action( 'after_setup_theme', 'ds_nice_chronicles_content_width', 0 );

/**
 * Widget area.
 */
function ds_nice_chronicles_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'ds-nice-chronicles' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Widgets shown in the sidebar, below the menu. If empty, recent posts and contact details are displayed.', 'ds-nice-chronicles' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'ds_nice_chronicles_widgets_init' );

/**
 * Accent colour from the Customizer.
 *
 * @return string Hex colour.
 */
function ds_nice_chronicles_accent() {
	$accent = sanitize_hex_color( get_theme_mod( 'ds_nice_chronicles_accent', '#1d6b73' ) );
	return $accent ? $accent : '#1d6b73';
}

/**
 * Front-end styles and scripts.
 */
function ds_nice_chronicles_scripts() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'ds-nice-chronicles-icons', $uri . '/assets/vendor/fontawesome/css/all.css', array(), '5.15.4' );
	wp_enqueue_style( 'ds-nice-chronicles-style', get_stylesheet_uri(), array( 'ds-nice-chronicles-icons' ), DS_NICE_CHRONICLES_VERSION );

	$accent = ds_nice_chronicles_accent();
	if ( '#1d6b73' !== $accent ) {
		wp_add_inline_style( 'ds-nice-chronicles-style', ':root{--dsnc-accent:' . $accent . ';}' );
	}

	wp_enqueue_script(
		'ds-nice-chronicles-navigation',
		$uri . '/assets/js/navigation.js',
		array(),
		DS_NICE_CHRONICLES_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ds_nice_chronicles_scripts' );

/**
 * Swaps the "no-js" class for "js" as early as possible, so that submenus
 * and the slide-in sidebar never flash open while the page loads.
 */
function ds_nice_chronicles_js_class() {
	echo "<script>document.documentElement.className=document.documentElement.className.replace(/\\bno-js\\b/,'js');</script>\n";
}
add_action( 'wp_head', 'ds_nice_chronicles_js_class', 0 );

/**
 * Preloads the two main fonts.
 */
function ds_nice_chronicles_preload_fonts() {
	$uri = get_template_directory_uri() . '/assets/fonts/';
	foreach ( array( 'public-sans-latin-400-normal.woff2', 'source-serif-4-latin-700-normal.woff2' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $uri . $font ) );
	}
}
add_action( 'wp_head', 'ds_nice_chronicles_preload_fonts', 1 );

/**
 * Body classes: sidebar side.
 *
 * @param array $classes Body classes.
 * @return array
 */
function ds_nice_chronicles_body_classes( $classes ) {
	$classes[] = 'right' === get_theme_mod( 'ds_nice_chronicles_sidebar_side', 'left' ) ? 'sidebar-right' : 'sidebar-left';
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}
	return $classes;
}
add_filter( 'body_class', 'ds_nice_chronicles_body_classes' );

/**
 * Shorter excerpts with an ellipsis.
 *
 * @param int $length Number of words.
 * @return int
 */
function ds_nice_chronicles_excerpt_length( $length ) {
	return is_admin() ? $length : 26;
}
add_filter( 'excerpt_length', 'ds_nice_chronicles_excerpt_length' );

/**
 * Excerpt "more" string.
 *
 * @param string $more Default string.
 * @return string
 */
function ds_nice_chronicles_excerpt_more( $more ) {
	return is_admin() ? $more : '&hellip;';
}
add_filter( 'excerpt_more', 'ds_nice_chronicles_excerpt_more' );
