/**
 * Brings the menu back when you scroll up.
 *
 * Long pages leave the header far behind. This keeps a slim copy of the blue bar
 * out of sight above the screen, slides it in when you scroll up and puts it away
 * when you scroll down. Near the top of the page the real header is on screen, so
 * the copy stays away. If this file never loads, the header works as usual.
 */
( function () {
	'use strict';

	var header = document.querySelector( '.fvg-header' );
	var bar = header && header.querySelector( '.fvg-header__bar' );
	if ( ! bar ) {
		return;
	}

	var copy = document.createElement( 'div' );
	copy.className = 'fvg-header is-returning';
	copy.append( bar.cloneNode( true ) );
	copy.inert = true;

	// The copy is only links: WordPress's menu code, ids and labels stay with the real header.
	copy.querySelectorAll( '*' ).forEach( function ( part ) {
		Array.from( part.attributes ).forEach( function ( attribute ) {
			if ( 'id' === attribute.name || 0 === attribute.name.indexOf( 'data-wp-' ) ) {
				part.removeAttribute( attribute.name );
			}
		} );
	} );
	copy.querySelectorAll( 'nav' ).forEach( function ( nav ) {
		nav.setAttribute( 'aria-label', 'Main, while scrolling' );
	} );
	header.after( copy );

	// On phones, the copy's menu button opens the real menu. WordPress then hands the keyboard back to the
	// real button, far up the page, so for that one time it goes to the copy's button instead.
	var open = header.querySelector( '.wp-block-navigation__responsive-container-open' );
	var openCopy = copy.querySelector( '.wp-block-navigation__responsive-container-open' );
	if ( open && openCopy ) {
		openCopy.addEventListener( 'click', function () {
			open.focus = function () {
				delete open.focus;
				openCopy.focus( { preventScroll: true } );
			};
			open.click();
		} );
	}

	var last = window.scrollY;
	function show( yes ) {
		copy.classList.toggle( 'is-shown', yes );
		copy.inert = ! yes;
	}
	window.addEventListener( 'scroll', function () {
		var now = window.scrollY;
		// An open phone menu holds the page still.
		if ( document.documentElement.classList.contains( 'has-modal-open' ) ) {
			return;
		}
		if ( now < header.offsetHeight ) {
			show( false );
		} else if ( now < last - 6 ) {
			show( true );
		} else if ( now > last + 6 && ! copy.contains( document.activeElement ) ) {
			show( false );
		}
		// Ignore tiny movements, so a shaky finger doesn't flick it in and out.
		if ( Math.abs( now - last ) > 6 ) {
			last = now;
		}
	}, { passive: true } );

	// Never cover the link or button a keyboard user has just reached.
	document.addEventListener( 'focusin', function ( event ) {
		if ( ! copy.contains( event.target ) && event.target.getBoundingClientRect().top < copy.offsetHeight + 24 ) {
			show( false );
		}
	} );
} )();
