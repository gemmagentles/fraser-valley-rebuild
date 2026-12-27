/**
 * Smooth open and close for the frequently asked questions.
 *
 * The questions are native <details> blocks, so they still open and close if
 * this file never loads. This only animates the height, and it steps aside for
 * anyone who has asked their device for less motion.
 */
( function () {
	'use strict';

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	document.querySelectorAll( '.fvg-faqs > details' ).forEach( function ( box ) {
		var summary = box.querySelector( 'summary' );
		var running = null;

		if ( ! summary || ! box.animate ) {
			return;
		}

		summary.addEventListener( 'click', function ( event ) {
			if ( reduce.matches ) {
				return;
			}
			event.preventDefault();

			// Start from the height on screen now, so a second click part-way turns around smoothly.
			var from = box.offsetHeight;
			var opening = ! box.open || box.classList.contains( 'is-closing' );
			if ( running ) {
				running.cancel();
			}
			box.open = true;
			box.classList.toggle( 'is-closing', ! opening );
			box.style.overflow = 'hidden';

			running = box.animate(
				{ height: [ from + 'px', ( opening ? box.offsetHeight : summary.offsetHeight ) + 'px' ] },
				{ duration: 280, easing: 'ease-in-out' }
			);
			running.onfinish = function () {
				running = null;
				box.open = opening;
				box.classList.remove( 'is-closing' );
				box.style.overflow = '';
			};
		} );
	} );
} )();
