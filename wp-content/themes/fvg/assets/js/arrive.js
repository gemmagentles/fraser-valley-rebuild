/**
 * Brings words and groups in as they come on screen: they rise gently into place once, then stay.
 *
 * theme.css hides what hasn't arrived yet, but only once this file has marked the page with
 * .fvg-arrivals. So if it never loads, or someone has asked their device for less motion,
 * everything is simply there. It runs in the head, so nothing flashes up before it arrives.
 */
( function () {
	'use strict';

	// Keep this list the same as the one in theme.css.
	var ITEMS = '.is-style-reveal, .fvg-reveal > :not(.fvg-story, .fvg-pillars, .fvg-logos, .fvg-faqs), .fvg-reveal > :is(.fvg-pillars, .fvg-logos, .fvg-faqs) > *, .fvg-story > .wp-block-column:not(.fvg-story__media), .fvg-history-top > :is(h1, .fvg-divider, p), .fvg-honours__strip li';
	// These sit side by side, so each row arrives when you reach it. Anything else with the same parent arrives together.
	var ROWS = '.fvg-pillars, .fvg-logos, .fvg-cards';
	var root = document.documentElement;

	if ( ! window.IntersectionObserver || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	root.classList.add( 'fvg-arrivals' );

	document.addEventListener( 'DOMContentLoaded', function () {
		var groups = new Map(); // The first item in each group, and everything that arrives with it.
		var lead = null;

		document.querySelectorAll( ITEMS ).forEach( function ( item ) {
			var sameRow = ! item.parentElement.matches( ROWS ) || ( lead && Math.abs( item.offsetTop - lead.offsetTop ) < 8 );
			if ( ! lead || lead.parentElement !== item.parentElement || ! sameRow ) {
				lead = item;
				groups.set( lead, [] );
			}
			// Each one starts a moment after the one before it.
			item.style.setProperty( '--fvg-turn', groups.get( lead ).length );
			groups.get( lead ).push( item );
		} );

		var watch = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				// Anything above the screen, after a jump down the page, is simply there.
				if ( entry.isIntersecting || entry.boundingClientRect.top < 0 ) {
					groups.get( entry.target ).forEach( function ( item ) {
						item.classList.add( 'has-arrived' );
					} );
					watch.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -10% 0px' } );

		groups.forEach( function ( items, first ) {
			watch.observe( first );
		} );
	} );
} )();
