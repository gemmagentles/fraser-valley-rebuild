/**
 * Slides the photos in the 50/50 rows in from their own side as you scroll.
 *
 * Where a photo sits depends on how far down the screen its row is: it starts
 * to move as the row comes up from the bottom, and is in place, beside its words,
 * once the top of the row is halfway up the screen. On phones, where the photo sits
 * above its words, it takes until the photo reaches the middle. Scrolling back up slides it out again. The photo glides
 * after the scroll instead of being stuck to it, so a quick flick of the wheel
 * still gives a slow slide. Lower GLIDE to make it slower.
 *
 * If this file never loads, or someone has asked their device for less motion,
 * the photos are simply in place from the start.
 */
( function () {
	'use strict';

	var GLIDE = 4.4;
	var photos = [];
	var frame = 0;
	var last = 0;

	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	// How far out the photo should be for this scroll position: 1 is off to the side, 0 is in place.
	function target( media ) {
		var box = media.getBoundingClientRect();
		var view = window.innerHeight;
		var top = box.top + window.scrollY;
		var start = top - view * 0.95;
		// The last row on a short page may never reach the middle, so it finishes at the end of the page.
		var settled = window.innerWidth > 781 ? top - view * 0.5 : top + ( box.height - view ) / 2;
		var end = Math.min( settled, document.documentElement.scrollHeight - view );

		// Rows on screen before any scrolling stay in place.
		if ( start <= 0 || end <= start ) {
			return 0;
		}
		return 1 - Math.min( 1, Math.max( 0, ( window.scrollY - start ) / ( end - start ) ) );
	}

	function draw( photo ) {
		photo.media.style.setProperty( '--fvg-out', photo.out.toFixed( 4 ) );
	}

	function step( now ) {
		var time = Math.min( 0.05, ( now - last ) / 1000 );
		var moving = false;
		last = now;

		photos.forEach( function ( photo ) {
			var goal = target( photo.media );
			var gap = photo.out - goal;
			var pull = photo.speed + GLIDE * gap;
			var fade = Math.exp( -GLIDE * time );

			// A soft spring with no bounce: it eases away and eases to a stop.
			photo.out = goal + ( gap + pull * time ) * fade;
			photo.speed = ( photo.speed - GLIDE * pull * time ) * fade;

			if ( Math.abs( photo.out - goal ) < 0.0005 && Math.abs( photo.speed ) < 0.0005 ) {
				photo.out = goal;
				photo.speed = 0;
			} else {
				moving = true;
			}
			draw( photo );
		} );
		frame = moving ? window.requestAnimationFrame( step ) : 0;
	}

	function wake() {
		if ( ! frame ) {
			last = window.performance.now();
			frame = window.requestAnimationFrame( step );
		}
	}

	document.querySelectorAll( '.fvg-story .fvg-story__media' ).forEach( function ( media ) {
		var photo = { media: media, out: target( media ), speed: 0 };
		photos.push( photo );
		draw( photo );
	} );

	window.addEventListener( 'scroll', wake, { passive: true } );
	window.addEventListener( 'resize', wake );
	window.addEventListener( 'load', wake );
} )();
