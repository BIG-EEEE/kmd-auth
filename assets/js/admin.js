/**
 * KMD Auth — admin app shell behaviour: toast notifications, AJAX
 * sidebar navigation (no full page reload), AJAX settings save, the
 * media picker, and the Google "Test Configuration" button. Every AJAX
 * call still requires the same nonce + `manage_options` check the
 * classic (non-JS) flow uses.
 */
( function () {
	'use strict';

	/* ---------------------------------------------------------------- *
	 * Toast notifications — the one confirmation UI for every save,
	 * import/export, and config-test outcome across the admin.
	 * ---------------------------------------------------------------- */

	function ensureToastContainer() {
		var container = document.querySelector( '.kmd-toast-container' );

		if ( ! container ) {
			container = document.createElement( 'div' );
			container.className = 'kmd-toast-container';
			container.setAttribute( 'aria-live', 'polite' );
			document.body.appendChild( container );
		}

		return container;
	}

	function showToast( type, message ) {
		if ( ! message ) {
			return;
		}

		var container = ensureToastContainer();
		var toast = document.createElement( 'div' );
		toast.className = 'kmd-toast kmd-toast--' + ( type || 'success' );
		toast.setAttribute( 'role', 'status' );
		toast.textContent = message;
		container.appendChild( toast );

		window.requestAnimationFrame( function () {
			toast.classList.add( 'is-visible' );
		} );

		window.setTimeout( function () {
			toast.classList.remove( 'is-visible' );
			window.setTimeout( function () {
				toast.remove();
			}, 200 );
		}, 4000 );
	}

	/**
	 * Classic (non-AJAX) admin-post actions — Import/Export, Create Pages
	 * — still redirect back with a query param. Show the same toast UI
	 * for those instead of a bare wp-admin notice, then clean the URL.
	 */
	function toastFromQueryString() {
		var params = new URLSearchParams( window.location.search );
		var toasted = false;

		if ( params.has( 'settings-updated' ) ) {
			showToast( 'success', 'Settings saved.' );
			toasted = true;
		}

		if ( params.has( 'kmd_pages_created' ) ) {
			showToast( 'success', 'Pages created.' );
			toasted = true;
		}

		if ( params.has( 'kmd_import_result' ) ) {
			var ok = 'success' === params.get( 'kmd_import_result' );
			showToast( ok ? 'success' : 'error', ok ? 'Settings imported successfully.' : 'That file could not be imported.' );
			toasted = true;
		}

		if ( params.has( 'kmd_reset' ) ) {
			showToast( 'success', 'Settings reset to defaults.' );
			toasted = true;
		}

		if ( toasted ) {
			[ 'settings-updated', 'kmd_pages_created', 'kmd_import_result', 'kmd_reset' ].forEach( function ( key ) {
				params.delete( key );
			} );

			var clean = window.location.pathname + ( params.toString() ? '?' + params.toString() : '' );
			window.history.replaceState( {}, '', clean );
		}
	}

	/* ---------------------------------------------------------------- *
	 * Google "Test Configuration"
	 * ---------------------------------------------------------------- */

	function initGoogleConfigTest() {
		var button = document.getElementById( 'kmd-auth-test-google-config' );
		var result = document.getElementById( 'kmd-auth-test-google-config-result' );

		if ( ! button || ! result || ! window.KMDAuthAdminConfig ) {
			return;
		}

		button.addEventListener( 'click', function () {
			button.disabled = true;
			result.textContent = 'Testing…';

			var formData = new FormData();
			formData.append( 'action', 'kmd_auth_test_google_config' );
			formData.append( 'nonce', button.getAttribute( 'data-nonce' ) );

			window.fetch( window.KMDAuthAdminConfig.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData
			} )
				.then( function ( response ) { return response.json(); } )
				.then( function ( json ) {
					button.disabled = false;
					var data = json.data || {};
					result.textContent = '';
					showToast( json.success ? 'success' : 'error', data.message || '' );
				} )
				.catch( function () {
					button.disabled = false;
					showToast( 'error', 'Network error.' );
				} );
		} );
	}

	/* ---------------------------------------------------------------- *
	 * Media library picker
	 * ---------------------------------------------------------------- */

	function initMediaFields() {
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}

		document.querySelectorAll( '.kmd-media-field' ).forEach( function ( field ) {
			var input = field.querySelector( '.kmd-media-field__input' );
			var preview = field.querySelector( '.kmd-media-field__preview' );
			var previewImg = preview ? preview.querySelector( 'img' ) : null;
			var chooseButton = field.querySelector( '.kmd-media-field__choose' );
			var removeButton = field.querySelector( '.kmd-media-field__remove' );
			var frame = null;

			if ( chooseButton ) {
				chooseButton.addEventListener( 'click', function ( event ) {
					event.preventDefault();

					if ( ! frame ) {
						frame = window.wp.media( { title: 'Select Image', multiple: false } );

						frame.on( 'select', function () {
							var attachment = frame.state().get( 'selection' ).first().toJSON();
							input.value = attachment.url;

							if ( previewImg ) {
								previewImg.src = attachment.url;
							}

							preview.hidden = false;
							removeButton.hidden = false;
						} );
					}

					frame.open();
				} );
			}

			if ( removeButton ) {
				removeButton.addEventListener( 'click', function ( event ) {
					event.preventDefault();
					input.value = '';
					preview.hidden = true;
					removeButton.hidden = true;
				} );
			}
		} );
	}

	/* ---------------------------------------------------------------- *
	 * AJAX settings save — no page reload, toast on success/failure.
	 * ---------------------------------------------------------------- */

	function initSettingsForm() {
		var form = document.querySelector( '[data-kmd-settings-form]' );

		if ( ! form || ! window.KMDAuthAdminConfig ) {
			return;
		}

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			var submitButton = form.querySelector( 'button[type="submit"]' );
			var formData = new FormData( form );
			formData.set( 'action', 'kmd_auth_save_settings' );

			if ( submitButton ) {
				submitButton.disabled = true;
				submitButton.classList.add( 'is-loading' );
			}

			window.fetch( window.KMDAuthAdminConfig.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData
			} )
				.then( function ( response ) { return response.json(); } )
				.then( function ( json ) {
					if ( submitButton ) {
						submitButton.disabled = false;
						submitButton.classList.remove( 'is-loading' );
					}

					var data = json.data || {};
					showToast( json.success ? 'success' : 'error', data.message || ( json.success ? 'Saved.' : 'Something went wrong.' ) );

					// Show what was actually stored: slugs get normalised,
					// invalid values are ignored, and so on.
					if ( json.success ) {
						loadPanel( form.getAttribute( 'data-kmd-settings-tab' ), window.location.href, false );
					}
				} )
				.catch( function () {
					if ( submitButton ) {
						submitButton.disabled = false;
						submitButton.classList.remove( 'is-loading' );
					}

					showToast( 'error', 'Network error — settings were not saved.' );
				} );
		} );
	}

	/* ---------------------------------------------------------------- *
	 * AJAX sidebar navigation — swaps the content panel in place instead
	 * of a full wp-admin page reload, while keeping the URL bookmarkable
	 * and back/forward working via history.pushState.
	 * ---------------------------------------------------------------- */

	function setActiveNav( tab ) {
		document.querySelectorAll( '[data-kmd-nav]' ).forEach( function ( link ) {
			link.classList.toggle( 'is-active', link.getAttribute( 'data-kmd-tab' ) === tab );
		} );
	}

	function loadPanel( tab, url, pushState ) {
		var content = document.querySelector( '[data-kmd-admin-content]' );

		if ( ! content || ! window.KMDAuthAdminConfig ) {
			window.location.href = url;
			return;
		}

		content.classList.add( 'is-loading' );

		var formData = new FormData();
		formData.append( 'action', 'kmd_auth_load_panel' );
		formData.append( 'nonce', window.KMDAuthAdminConfig.navNonce );
		formData.append( 'tab', tab );

		window.fetch( window.KMDAuthAdminConfig.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData
		} )
			.then( function ( response ) { return response.json(); } )
			.then( function ( json ) {
				content.classList.remove( 'is-loading' );

				if ( ! json.success ) {
					window.location.href = url;
					return;
				}

				var data = json.data;
				content.innerHTML = data.html;

				var titleEl = document.querySelector( '.kmd-admin-topbar__title' );
				if ( titleEl ) {
					titleEl.textContent = data.title;
				}

				document.title = data.title + ' ‹ KMD Auth';
				setActiveNav( data.tab );

				if ( pushState ) {
					window.history.pushState( { kmdTab: data.tab }, '', data.url );
				}

				initSettingsForm();
				initMediaFields();
				initGoogleConfigTest();
			} )
			.catch( function () {
				window.location.href = url;
			} );
	}

	function initNav() {
		document.body.addEventListener( 'click', function ( event ) {
			var link = event.target.closest( '[data-kmd-nav]' );

			// Leave "open in new tab/window" clicks to the browser.
			if ( ! link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey ) {
				return;
			}

			event.preventDefault();
			loadPanel( link.getAttribute( 'data-kmd-tab' ), link.getAttribute( 'href' ), true );
		} );

		// So that going back to the panel the page was opened on finds it.
		var current = document.querySelector( '.kmd-admin-sidebar__link.is-active' );
		window.history.replaceState( { kmdTab: current ? current.getAttribute( 'data-kmd-tab' ) : 'dashboard' }, '' );

		window.addEventListener( 'popstate', function ( event ) {
			if ( event.state && event.state.kmdTab ) {
				loadPanel( event.state.kmdTab, window.location.href, false );
			}
		} );
	}

	function init() {
		toastFromQueryString();
		initGoogleConfigTest();
		initMediaFields();
		initSettingsForm();
		initNav();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
