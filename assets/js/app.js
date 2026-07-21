/**
 * KMD Auth — core front-end behaviour shared by every template.
 * No network requests, no form submission handling — that lands with
 * the authentication logic milestone.
 */
( function () {
	'use strict';

	function initCarousels() {
		document.querySelectorAll( '[data-kmd-carousel]' ).forEach( function ( carousel ) {
			var slides = carousel.querySelectorAll( '.kmd-carousel__slide' );

			if ( slides.length < 2 ) {
				return;
			}

			var index = 0;

			window.setInterval( function () {
				slides[ index ].classList.remove( 'is-active' );
				index = ( index + 1 ) % slides.length;
				slides[ index ].classList.add( 'is-active' );
			}, 5000 );
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', initCarousels );
	} else {
		initCarousels();
	}
} )();
