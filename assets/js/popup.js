/**
 * KMD Auth — popup/modal framework. Opens from any element on the page
 * carrying `data-kmd-auth="login|register|forgot"`. The panels themselves
 * are the same server-rendered auth forms used everywhere else; this file
 * only handles show/hide, focus trapping, and ESC/backdrop close.
 */
( function () {
	'use strict';

	var PANEL_ALIASES = {
		login: 'login',
		register: 'register',
		forgot: 'forgot-password',
		'forgot-password': 'forgot-password'
	};

	var popup = null;
	var lastFocused = null;

	function getFocusable( container ) {
		return Array.prototype.slice.call(
			container.querySelectorAll( 'a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])' )
		).filter( function ( el ) {
			return el.offsetParent !== null;
		} );
	}

	function showPanel( mode ) {
		var target = PANEL_ALIASES[ mode ] || 'login';

		popup.querySelectorAll( '[data-kmd-auth-panel]' ).forEach( function ( panel ) {
			panel.hidden = panel.getAttribute( 'data-kmd-auth-panel' ) !== target;
		} );
	}

	function open( mode ) {
		if ( ! popup ) {
			return;
		}

		lastFocused = document.activeElement;
		showPanel( mode );
		popup.hidden = false;

		// Next frame, so the animation actually plays.
		window.requestAnimationFrame( function () {
			popup.classList.add( 'is-open' );
		} );

		var focusable = getFocusable( popup.querySelector( '.kmd-auth-popup__dialog' ) );

		if ( focusable.length ) {
			focusable[ 0 ].focus();
		}

		document.addEventListener( 'keydown', onKeydown );
	}

	function close() {
		if ( ! popup ) {
			return;
		}

		popup.classList.remove( 'is-open' );
		popup.hidden = true;
		document.removeEventListener( 'keydown', onKeydown );

		if ( lastFocused && 'function' === typeof lastFocused.focus ) {
			lastFocused.focus();
		}
	}

	function onKeydown( event ) {
		if ( 'Escape' === event.key ) {
			close();
			return;
		}

		if ( 'Tab' !== event.key ) {
			return;
		}

		var dialog = popup.querySelector( '.kmd-auth-popup__dialog' );
		var focusable = getFocusable( dialog );

		if ( ! focusable.length ) {
			return;
		}

		var first = focusable[ 0 ];
		var last = focusable[ focusable.length - 1 ];

		if ( event.shiftKey && document.activeElement === first ) {
			event.preventDefault();
			last.focus();
		} else if ( ! event.shiftKey && document.activeElement === last ) {
			event.preventDefault();
			first.focus();
		}
	}

	function init() {
		popup = document.getElementById( 'kmd-auth-popup' );

		if ( ! popup ) {
			return;
		}

		document.addEventListener( 'click', function ( event ) {
			var trigger = event.target.closest( '[data-kmd-auth]' );

			if ( trigger ) {
				event.preventDefault();
				open( trigger.getAttribute( 'data-kmd-auth' ) );
				return;
			}

			if ( event.target.closest( '[data-kmd-popup-close]' ) ) {
				close();
			}
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
