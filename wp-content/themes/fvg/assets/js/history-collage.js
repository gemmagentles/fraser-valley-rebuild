/**
 * Builds the history page's collage as you scroll: the pieces start spread out and slide together,
 * and "History" comes up last. Scrolling back up takes it apart again.
 *
 * This only works out one number, --fvg-collage: 0 is the top of the page and 1 is the collage in the middle of the screen.
 * theme.css moves each piece from it. The number glides after the scroll, like the 50/50 photos on the home page. Lower GLIDE to make it slower.
 *
 * If this file never loads, or someone has asked their device for less motion, the finished collage is simply there.
 */
( function () {
	'use strict';

	var GLIDE = 4.4;
	var root = document.documentElement;
	var art = null;
	var now = 0;
	var speed = 0;
	var frame = 0;
	var last = 0;

	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	// Runs in the head, so the collage never flashes up finished before it comes apart.
	root.style.setProperty( '--fvg-collage', '0' );

	function target() {
		var box = art.getBoundingClientRect();
		var top = box.top + window.scrollY;
		var view = window.innerHeight;
		var start = Math.max( 0, top - view * 0.95 );
		// Very tall screens show the whole collage straight away, so it still gets 300px of scrolling to come together.
		var end = Math.max( start + 300, top + ( box.height - view ) / 2 );
		return Math.min( 1, Math.max( 0, ( window.scrollY - start ) / ( end - start ) ) );
	}

	function step( time ) {
		var t = Math.min( 0.05, ( time - last ) / 1000 );
		var goal = target();
		var gap = now - goal;
		var pull = speed + GLIDE * gap;
		var fade = Math.exp( -GLIDE * t );
		last = time;

		// A soft spring with no bounce: it eases away and eases to a stop.
		now = goal + ( gap + pull * t ) * fade;
		speed = ( speed - GLIDE * pull * t ) * fade;
		frame = 0;
		if ( Math.abs( now - goal ) < 0.0005 && Math.abs( speed ) < 0.0005 ) {
			now = goal;
			speed = 0;
		} else {
			frame = window.requestAnimationFrame( step );
		}
		root.style.setProperty( '--fvg-collage', now.toFixed( 4 ) );
	}

	function wake() {
		if ( ! frame ) {
			last = window.performance.now();
			frame = window.requestAnimationFrame( step );
		}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		art = document.querySelector( '.fvg-collage__art' );
		if ( ! art ) {
			root.style.removeProperty( '--fvg-collage' );
			return;
		}
		// Coming back to the page part way down: start from there instead of playing it again.
		now = target();
		root.style.setProperty( '--fvg-collage', now.toFixed( 4 ) );
		window.addEventListener( 'scroll', wake, { passive: true } );
		window.addEventListener( 'resize', wake );
	} );
} )();
