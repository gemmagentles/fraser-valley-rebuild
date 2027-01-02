/**
 * Fades the phone menu out when it closes.
 *
 * WordPress fades the menu in but removes it in one go. This leaves a copy of
 * the open menu on top for a moment and fades that instead, so the real menu
 * still closes straight away. If this file never loads, the menu closes as usual.
 */
( function () {
	'use strict';

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	document.querySelectorAll( '.fvg-header .wp-block-navigation__responsive-container' ).forEach( function ( menu ) {
		var copy = null;
		var wasOpen = menu.classList.contains( 'is-menu-open' );

		function clear() {
			if ( copy ) {
				copy.remove();
				copy = null;
			}
		}

		new MutationObserver( function () {
			var isOpen = menu.classList.contains( 'is-menu-open' );
			if ( isOpen === wasOpen ) {
				return;
			}
			wasOpen = isOpen;
			clear();
			if ( isOpen || reduce.matches || ! menu.animate ) {
				return;
			}

			copy = menu.cloneNode( true );
			copy.removeAttribute( 'id' );
			copy.querySelectorAll( '[id]' ).forEach( function ( part ) {
				part.removeAttribute( 'id' );
			} );
			copy.classList.add( 'is-menu-open', 'fvg-menu-closing' );
			copy.setAttribute( 'aria-hidden', 'true' );
			copy.inert = true;
			menu.after( copy );
			copy.animate( { opacity: [ 1, 0 ] }, { duration: 300, easing: 'ease', fill: 'forwards' } ).onfinish = clear;
		} ).observe( menu, { attributes: true, attributeFilter: [ 'class' ] } );
	} );
} )();
