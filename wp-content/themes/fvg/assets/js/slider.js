/**
 * Team photo slider for the history page, and the one-line list of titles on phones.
 *
 * The slides are a plain row you can swipe or scroll (CSS scroll-snap), so the
 * photos and titles still work if this file never loads. This adds previous and next
 * buttons, arrow-key support and a "3 of 14" count read out to screen readers.
 */
( function () {
	'use strict';

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var arrow = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 24a12 12 0 1 0 0-24 12 12 0 0 0 0 24Zm0-22a10 10 0 1 1 0 20 10 10 0 0 1 0-20Z"/><path d="M6 13h9.6l-2.3 2.3a1 1 0 1 0 1.4 1.4l4-4a1 1 0 0 0 0-1.4l-4-4a1 1 0 1 0-1.4 1.4l2.3 2.3H6a1 1 0 0 0 0 2Z"/></svg>';

	function setup( slider ) {
		var titles = slider.classList.contains( 'fvg-honours' );
		var item = titles ? 'title' : 'photo';
		var track = slider.querySelector( titles ? 'ul' : '.fvg-slider__track' );
		if ( ! track ) {
			return;
		}
		var slides = Array.prototype.slice.call( track.querySelectorAll( titles ? ':scope > li' : ':scope > .fvg-slide' ) );
		if ( slides.length < 2 ) {
			return;
		}
		var total = slides.length;
		var current = 0;

		track.setAttribute( 'aria-label', ( slider.getAttribute( 'aria-label' ) || 'Photos' ) + '. Use the left and right arrow keys to move.' );
		if ( titles ) {
			// Still a plain list to screen readers. It only slides on phones, so it's only a tab stop there.
			var phone = window.matchMedia( '(max-width: 700px)' );
			var stop = function () {
				if ( phone.matches ) {
					track.setAttribute( 'tabindex', '0' );
				} else {
					track.removeAttribute( 'tabindex' );
				}
			};
			phone.addEventListener( 'change', stop );
			stop();
			slider.classList.add( 'is-sliding' );
		} else {
			slider.setAttribute( 'aria-roledescription', 'carousel' );
			track.setAttribute( 'tabindex', '0' );
			slides.forEach( function ( s, i ) {
				s.setAttribute( 'role', 'group' );
				s.setAttribute( 'aria-roledescription', 'slide' );
				s.setAttribute( 'aria-label', ( i + 1 ) + ' of ' + total );
			} );
		}

		var prev = document.createElement( 'button' );
		prev.type = 'button';
		prev.className = 'fvg-slider__prev';
		prev.setAttribute( 'aria-label', 'Previous ' + item );
		prev.innerHTML = arrow;
		var next = prev.cloneNode( true );
		next.className = 'fvg-slider__next';
		next.setAttribute( 'aria-label', 'Next ' + item );
		var count = document.createElement( 'p' );
		count.className = 'fvg-slider__count';
		count.setAttribute( 'aria-live', 'polite' );
		slider.appendChild( prev );
		slider.appendChild( next );
		slider.appendChild( count );

		// Keep the arrows level with the middle of the photo on screen.
		function place() {
			var media = slides[ current ].querySelector( 'img' ) || slides[ current ];
			var r = media.getBoundingClientRect();
			var h = r.height;
			// The photo is fitted inside its box and sits on the blue bar, so find its real height.
			if ( media.naturalWidth && media.naturalHeight ) {
				h = Math.min( r.height, r.width * media.naturalHeight / media.naturalWidth );
			}
			var top = r.bottom - slider.getBoundingClientRect().top - h / 2;
			if ( r.height > 0 ) {
				slider.style.setProperty( '--fvg-nav-y', Math.round( top ) + 'px' );
			}
		}

		function update( i ) {
			current = i;
			count.textContent = ( i + 1 ) + ' of ' + total;
			prev.disabled = i === 0;
			next.disabled = i === total - 1;
			slides.forEach( function ( s, n ) {
				s.classList.toggle( 'is-current', n === i );
			} );
			place();
		}

		function go( i ) {
			i = Math.max( 0, Math.min( total - 1, i ) );
			var s = slides[ i ];
			var left = s.offsetLeft - ( track.clientWidth - s.offsetWidth ) / 2;
			track.scrollTo( { left: left, behavior: reduce.matches ? 'auto' : 'smooth' } );
			update( i );
		}

		prev.addEventListener( 'click', function () {
			go( current - 1 );
		} );
		next.addEventListener( 'click', function () {
			go( current + 1 );
		} );
		track.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'ArrowRight' ) {
				e.preventDefault();
				go( current + 1 );
			} else if ( e.key === 'ArrowLeft' ) {
				e.preventDefault();
				go( current - 1 );
			}
		} );

		// Keep the count right when people swipe or scroll by hand.
		var timer;
		track.addEventListener( 'scroll', function () {
			clearTimeout( timer );
			timer = setTimeout( function () {
				var mid = track.scrollLeft + track.clientWidth / 2;
				var best = 0;
				var dist = Infinity;
				slides.forEach( function ( s, n ) {
					var d = Math.abs( s.offsetLeft + s.offsetWidth / 2 - mid );
					if ( d < dist ) {
						dist = d;
						best = n;
					}
				} );
				if ( best !== current ) {
					update( best );
				}
			}, 120 );
		}, { passive: true } );

		window.addEventListener( 'resize', place, { passive: true } );
		slides.forEach( function ( s ) {
			var im = s.querySelector( 'img' );
			if ( im && ! im.complete ) {
				im.addEventListener( 'load', place );
			}
		} );
		update( 0 );
	}

	document.querySelectorAll( '.fvg-slider, .fvg-honours' ).forEach( setup );
}() );
