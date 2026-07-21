/**
 * KMD Auth — settings page behaviour. Tabs are plain links (no JS
 * required to navigate them); this file also wires the Google
 * "Test Configuration" button.
 */
( function () {
	'use strict';

	function initGoogleConfigTest() {
		var button = document.getElementById( 'kmd-auth-test-google-config' );
		var result = document.getElementById( 'kmd-auth-test-google-config-result' );

		if ( ! button || ! result || ! window.KMDAuthAdminConfig ) {
			return;
		}

		button.addEventListener( 'click', function () {
			button.disabled = true;
			result.textContent = 'Testing…';
			result.style.color = '';

			var formData = new FormData();
			formData.append( 'action', 'kmd_auth_test_google_config' );
			formData.append( 'nonce', button.getAttribute( 'data-nonce' ) );

			window.fetch( window.KMDAuthAdminConfig.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( json ) {
					button.disabled = false;
					var data = json.data || {};
					result.textContent = data.message || '';
					result.style.color = json.success ? '#16a34a' : '#dc2626';
				} )
				.catch( function () {
					button.disabled = false;
					result.textContent = 'Network error.';
					result.style.color = '#dc2626';
				} );
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', initGoogleConfigTest );
	} else {
		initGoogleConfigTest();
	}
} )();
