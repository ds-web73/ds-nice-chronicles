/**
 * DS Nice Chronicles — sidebar and menu behaviour.
 *
 * - Tablets and phones: the sidebar is a slide-in panel opened by the
 *   "Menu" button (Escape, overlay click and the close button close it,
 *   focus stays inside while it is open and returns to the button after).
 * - Submenus: each parent item has a real <button> with aria-expanded.
 *   Opening a submenu closes its siblings, never its parents.
 *
 * No dependency. Loaded in the footer with "defer".
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var body = document.body;
	var sidebar = document.getElementById( 'site-sidebar' );
	var toggle = document.querySelector( '.menu-toggle' );
	var closeButton = document.querySelector( '.sidebar-close' );
	var overlay = document.querySelector( '.sidebar-overlay' );
	var panelQuery = window.matchMedia( '(max-width: 1280px)' );
	var lastFocus = null;

	root.classList.remove( 'no-js' );
	root.classList.add( 'js' );

	/* ---------- Slide-in sidebar ---------- */

	function focusables() {
		return Array.prototype.filter.call(
			sidebar.querySelectorAll( 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select, textarea, [tabindex]:not([tabindex="-1"])' ),
			function ( el ) {
				return el.offsetParent !== null;
			}
		);
	}

	function isOpen() {
		return body.classList.contains( 'sidebar-open' );
	}

	function openSidebar() {
		lastFocus = document.activeElement;
		body.classList.add( 'sidebar-open' );
		toggle.setAttribute( 'aria-expanded', 'true' );
		sidebar.setAttribute( 'role', 'dialog' );
		sidebar.setAttribute( 'aria-modal', 'true' );
		window.setTimeout( function () {
			var first = closeButton || focusables()[ 0 ];
			if ( first ) {
				first.focus();
			}
		}, 50 );
	}

	function closeSidebar( restoreFocus ) {
		body.classList.remove( 'sidebar-open' );
		if ( toggle ) {
			toggle.setAttribute( 'aria-expanded', 'false' );
		}
		sidebar.removeAttribute( 'role' );
		sidebar.removeAttribute( 'aria-modal' );
		if ( restoreFocus !== false && toggle && panelQuery.matches ) {
			( lastFocus && document.body.contains( lastFocus ) ? lastFocus : toggle ).focus();
		}
	}

	if ( sidebar && toggle ) {
		toggle.addEventListener( 'click', function () {
			if ( isOpen() ) {
				closeSidebar();
			} else {
				openSidebar();
			}
		} );

		if ( closeButton ) {
			closeButton.addEventListener( 'click', function () {
				closeSidebar();
			} );
		}
		if ( overlay ) {
			overlay.addEventListener( 'click', function () {
				closeSidebar();
			} );
		}

		document.addEventListener( 'keydown', function ( event ) {
			if ( ! isOpen() ) {
				return;
			}
			if ( 'Escape' === event.key ) {
				event.preventDefault();
				closeSidebar();
				return;
			}
			// Keep keyboard focus inside the open panel.
			if ( 'Tab' === event.key ) {
				var items = focusables();
				if ( ! items.length ) {
					return;
				}
				var first = items[ 0 ];
				var last = items[ items.length - 1 ];
				if ( event.shiftKey && document.activeElement === first ) {
					event.preventDefault();
					last.focus();
				} else if ( ! event.shiftKey && document.activeElement === last ) {
					event.preventDefault();
					first.focus();
				}
			}
		} );

		// Back to a wide screen: the sidebar is always visible again.
		var onChange = function ( e ) {
			if ( ! e.matches && isOpen() ) {
				closeSidebar( false );
			}
		};
		if ( panelQuery.addEventListener ) {
			panelQuery.addEventListener( 'change', onChange );
		} else if ( panelQuery.addListener ) {
			panelQuery.addListener( onChange );
		}
	}

	/* ---------- Submenus ---------- */

	function setOpen( item, open ) {
		var button = item.querySelector( ':scope > .menu-item__row > .submenu-toggle' );
		item.classList.toggle( 'is-open', open );
		if ( button ) {
			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
		if ( ! open ) {
			// Closing a submenu also closes everything inside it.
			Array.prototype.forEach.call( item.querySelectorAll( 'li.is-open' ), function ( child ) {
				setOpen( child, false );
			} );
		}
	}

	Array.prototype.forEach.call( document.querySelectorAll( '.site-nav .submenu-toggle' ), function ( button ) {
		button.addEventListener( 'click', function () {
			var item = button.closest( 'li' );
			var open = ! item.classList.contains( 'is-open' );

			if ( open && item.parentElement ) {
				Array.prototype.forEach.call( item.parentElement.children, function ( sibling ) {
					if ( sibling !== item && sibling.classList.contains( 'is-open' ) ) {
						setOpen( sibling, false );
					}
				} );
			}
			setOpen( item, open );
		} );
	} );
}() );
