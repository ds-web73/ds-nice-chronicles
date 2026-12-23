<?php
/**
 * Sidebar menu walker.
 *
 * Parent items get a real <button> that opens their submenu:
 * - a parent that links to a page keeps its link, with a small toggle button
 *   next to it;
 * - a parent with no real link ("#" or empty) becomes the toggle button itself.
 *
 * Submenus that contain the current page start open.
 *
 * @package DS_Nice_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Walker for the "primary" menu location.
 */
class DS_Nice_Chronicles_Menu_Walker extends Walker_Nav_Menu {

	/**
	 * Starts a submenu list.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="sub-menu">';
	}

	/**
	 * Ends a submenu list.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * Starts a menu item.
	 *
	 * @param string   $output            Output.
	 * @param WP_Post  $data_object       Menu item.
	 * @param int      $depth             Depth.
	 * @param stdClass $args              Arguments.
	 * @param int      $current_object_id Current object ID.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item    = $data_object;
		$classes = empty( $item->classes ) ? array() : array_filter( (array) $item->classes, 'is_string' );
		$title   = apply_filters( 'the_title', $item->title, $item->ID );
		$title   = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		// A submenu is only printed when the depth limit allows it.
		$max_depth    = ( $args && isset( $args->depth ) ) ? (int) $args->depth : 0;
		$has_children = in_array( 'menu-item-has-children', $classes, true ) && ( 0 === $max_depth || $max_depth > $depth + 1 );
		$is_ancestor  = (bool) array_intersect( array( 'current-menu-ancestor', 'current-menu-parent' ), $classes );

		if ( $has_children && $is_ancestor ) {
			$classes[] = 'is-open';
		}

		$output .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';

		$link = $this->link_html( $item, $title, $args, $depth );

		if ( ! $has_children ) {
			$output .= $link;
			return;
		}

		$expanded = $is_ancestor ? 'true' : 'false';
		$url      = trim( (string) $item->url );

		$output .= '<div class="menu-item__row">';
		if ( '' === $url || '#' === $url ) {
			$output .= sprintf(
				'<button type="button" class="submenu-toggle submenu-toggle--label" aria-expanded="%1$s">%2$s<span class="submenu-toggle__icon" aria-hidden="true"></span></button>',
				esc_attr( $expanded ),
				wp_kses_post( $title )
			);
		} else {
			$output .= $link;
			$output .= sprintf(
				'<button type="button" class="submenu-toggle" aria-expanded="%1$s"><span class="submenu-toggle__icon" aria-hidden="true"></span><span class="screen-reader-text">%2$s</span></button>',
				esc_attr( $expanded ),
				/* translators: %s: menu item title. */
				esc_html( sprintf( __( 'Submenu: %s', 'ds-nice-chronicles' ), wp_strip_all_tags( $title ) ) )
			);
		}
		$output .= '</div>';
	}

	/**
	 * Ends a menu item.
	 *
	 * @param string   $output      Output.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth       Depth.
	 * @param stdClass $args        Arguments.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}

	/**
	 * Builds the <a> element of a menu item.
	 *
	 * @param WP_Post  $item  Menu item.
	 * @param string   $title Item title.
	 * @param stdClass $args  Arguments.
	 * @param int      $depth Depth.
	 * @return string
	 */
	private function link_html( $item, $title, $args, $depth ) {
		$atts = array(
			'href'         => ! empty( $item->url ) ? $item->url : '',
			'target'       => ! empty( $item->target ) ? $item->target : '',
			'rel'          => ! empty( $item->xfn ) ? $item->xfn : ( '_blank' === $item->target ? 'noopener' : '' ),
			'title'        => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'aria-current' => $item->current ? 'page' : '',
		);
		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		return '<a' . $attributes . '>' . wp_kses_post( $title ) . '</a>';
	}
}
