/**
 * Lets keyboard users scroll the competition titles.
 *
 * On phones, and on computers zoomed in a long way, the titles sit on one line
 * that scrolls sideways. Safari can't reach a scrolling area by keyboard on its
 * own, so this makes the list a Tab stop, but only while there's something to scroll.
 */
( function () {
	'use strict';

	document.querySelectorAll( '.fvg-honours__strip ul' ).forEach( function ( list ) {
		function update() {
			if ( list.scrollWidth > list.clientWidth + 1 ) {
				list.setAttribute( 'tabindex', '0' );
				list.setAttribute( 'aria-label', 'Competition wins, scrolls sideways' );
			} else {
				list.removeAttribute( 'tabindex' );
				list.removeAttribute( 'aria-label' );
			}
		}
		update();
		window.addEventListener( 'resize', update );
	} );
} )();
