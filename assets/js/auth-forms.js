/**
 * KMD Auth — auth screen interactions: password visibility toggle, and
 * AJAX submission for the four auth forms (login/register/forgot/reset).
 * No page reloads; every response is JSON from src/Controllers/*.
 */
( function () {
	'use strict';

	var ACTION_MAP = {
		'login': 'kmd_auth_login',
		'register': 'kmd_auth_register',
		'forgot-password': 'kmd_auth_forgot_password',
		'reset-password': 'kmd_auth_reset_password'
	};

	function initPasswordToggles( scope ) {
		scope.querySelectorAll( '[data-kmd-toggle-password]' ).forEach( function ( toggle ) {
			toggle.addEventListener( 'click', function () {
				var targetId = toggle.getAttribute( 'data-kmd-toggle-password' );
				var input = targetId ? document.getElementById( targetId ) : null;

				if ( ! input ) {
					return;
				}

				var showing = 'text' === input.type;
				input.type = showing ? 'password' : 'text';
				toggle.setAttribute( 'aria-label', showing ? 'Show password' : 'Hide password' );
				toggle.classList.toggle( 'is-visible', ! showing );
			} );
		} );
	}

	function setLoading( form, loading ) {
		var button = form.querySelector( 'button[type="submit"]' );

		if ( ! button ) {
			return;
		}

		button.disabled = loading;
		button.classList.toggle( 'is-loading', loading );
	}

	function clearFieldErrors( form ) {
		form.querySelectorAll( '.kmd-field--error' ).forEach( function ( field ) {
			field.classList.remove( 'kmd-field--error' );
		} );
		form.querySelectorAll( '.kmd-field__error' ).forEach( function ( el ) {
			el.remove();
		} );
	}

	function applyFieldErrors( form, errors ) {
		Object.keys( errors ).forEach( function ( name ) {
			var input = form.querySelector( '[name="' + name + '"]' );

			if ( ! input ) {
				return;
			}

			var field = input.closest( '.kmd-field' );

			if ( ! field ) {
				return;
			}

			field.classList.add( 'kmd-field--error' );

			var message = document.createElement( 'p' );
			message.className = 'kmd-field__error';
			message.textContent = errors[ name ];
			field.appendChild( message );
		} );
	}

	function showAlert( form, type, message ) {
		var container = form.querySelector( '[data-kmd-auth-alert]' );

		if ( ! container || ! message ) {
			return;
		}

		var alert = document.createElement( 'div' );
		alert.className = 'kmd-alert kmd-alert--' + type;
		alert.setAttribute( 'role', 'alert' );
		alert.textContent = message;

		container.innerHTML = '';
		container.appendChild( alert );
	}

	function bindForm( form ) {
		var formType = form.getAttribute( 'data-kmd-auth-form' );
		var action = ACTION_MAP[ formType ];

		if ( ! action ) {
			return;
		}

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			if ( ! window.KMDAuthConfig || ! window.KMDAuthConfig.ajaxUrl ) {
				return;
			}

			clearFieldErrors( form );
			setLoading( form, true );

			var formData = new FormData( form );
			formData.append( 'action', action );

			window.fetch( window.KMDAuthConfig.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( json ) {
					setLoading( form, false );

					var data = json.data || {};

					if ( json.success ) {
						showAlert( form, 'success', data.message );

						if ( data.redirect ) {
							window.location.assign( data.redirect );
						}

						return;
					}

					showAlert( form, 'error', data.message || 'Something went wrong. Please try again.' );

					if ( data.errors ) {
						applyFieldErrors( form, data.errors );
					}
				} )
				.catch( function () {
					setLoading( form, false );
					showAlert( form, 'error', 'A network error occurred. Please try again.' );
				} );
		} );
	}

	function initOAuthButtons( scope ) {
		scope.querySelectorAll( 'a[data-kmd-oauth-provider]' ).forEach( function ( link ) {
			link.addEventListener( 'click', function () {
				link.classList.add( 'is-loading' );
				link.setAttribute( 'aria-disabled', 'true' );
			} );
		} );
	}

	/**
	 * Generic tab switcher for any "auth container" — a wrapper with
	 * [data-kmd-auth-container] holding [data-kmd-auth-switch] buttons and
	 * matching [data-kmd-auth-panel] panels. Used by the Elementor "KMD
	 * Auth Container" widget; reusable anywhere the same markup appears.
	 */
	function initAuthContainers( scope ) {
		scope.querySelectorAll( '[data-kmd-auth-container]' ).forEach( function ( container ) {
			container.querySelectorAll( '[data-kmd-auth-switch]' ).forEach( function ( tab ) {
				tab.addEventListener( 'click', function () {
					var target = tab.getAttribute( 'data-kmd-auth-switch' );

					container.querySelectorAll( '[data-kmd-auth-switch]' ).forEach( function ( t ) {
						t.classList.toggle( 'is-active', t === tab );
					} );

					container.querySelectorAll( '[data-kmd-auth-panel]' ).forEach( function ( panel ) {
						panel.hidden = panel.getAttribute( 'data-kmd-auth-panel' ) !== target;
					} );
				} );
			} );
		} );
	}

	function init() {
		initPasswordToggles( document );
		initOAuthButtons( document );
		initAuthContainers( document );
		document.querySelectorAll( '.kmd-form[data-kmd-auth-form]' ).forEach( bindForm );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
