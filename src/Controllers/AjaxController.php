<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Services\Auth\SecurityService;

/**
 * Shared nonce + rate-limit guard for the AJAX auth endpoints. Holds no
 * authentication logic itself — each concrete controller delegates that
 * to its own service.
 */
abstract class AjaxController {

	public function __construct( protected readonly SecurityService $security ) {}

	/**
	 * Ends the request with a JSON error if the nonce is missing/invalid
	 * or the client has been rate limited for this action.
	 */
	protected function guard( string $action ): void {
		$nonce = sanitize_text_field( (string) ( $_POST['kmd_auth_nonce'] ?? '' ) );

		if ( ! $this->security->verify_nonce( $nonce ) ) {
			wp_send_json_error( [ 'message' => __( 'Your session has expired. Please refresh the page and try again.', 'kmd-auth' ) ], 403 );
		}

		if ( $this->security->is_rate_limited( $action ) ) {
			wp_send_json_error( [ 'message' => __( 'Too many attempts. Please wait a few minutes and try again.', 'kmd-auth' ) ], 429 );
		}

		$this->security->register_attempt( $action );
	}

	/**
	 * `wp_validate_redirect()` only substitutes `$default` for a malformed
	 * or disallowed-host location — an empty location is returned as-is,
	 * so the empty-string case is handled here before deferring to it.
	 */
	protected function safe_redirect( string $requested, string $default ): string {
		if ( '' === $requested ) {
			return $default;
		}

		return wp_validate_redirect( $requested, $default );
	}
}
