/**
 * Slow slide-in for the photos in the 50/50 rows.
 *
 * Each photo waits off to its own side, then glides in once its blue panel is
 * on screen, at the same calm speed however fast someone scrolls. The speed is
 * --fvg-slide-time in theme.css. If this file never loads, or someone has asked
 * their device for less motion, the photos are simply in place from the start.
 */
( function () {
	'use strict';

	if ( ! window.IntersectionObserver || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var observer = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					observer.unobserve( entry.target );
					entry.target.classList.remove( 'is-waiting' );
				}
			} );
		},
		{ threshold: 0.3 }
	);

	document.querySelectorAll( '.fvg-story .fvg-story__media' ).forEach( function ( media ) {
		// Leave photos that are already on screen, or scrolled past, where they are.
		if ( media.getBoundingClientRect().top < window.innerHeight ) {
			return;
		}
		media.classList.add( 'is-waiting' );
		observer.observe( media );
	} );
} )();
