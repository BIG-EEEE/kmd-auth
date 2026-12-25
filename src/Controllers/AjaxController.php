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
		if ( ! $this->security->verify_nonce( $this->input( 'kmd_auth_nonce' ) ) ) {
			wp_send_json_error( [ 'message' => __( 'Your session has expired. Please refresh the page and try again.', 'kmd-auth' ) ], 403 );
		}

		if ( $this->security->is_rate_limited( $action ) ) {
			wp_send_json_error( [ 'message' => __( 'Too many attempts. Please wait a few minutes and try again.', 'kmd-auth' ) ], 429 );
		}

		$this->security->register_attempt( $action );
	}

	/**
	 * A submitted single-line text field, unslashed and sanitized.
	 */
	protected function input( string $key ): string {
		$value = $_POST[ $key ] ?? '';

		return is_string( $value ) ? sanitize_text_field( wp_unslash( $value ) ) : '';
	}

	/**
	 * A submitted URL, unslashed. RedirectResolver validates it.
	 */
	protected function input_url( string $key ): string {
		$value = $_POST[ $key ] ?? '';

		return is_string( $value ) ? esc_url_raw( wp_unslash( $value ) ) : '';
	}

	/**
	 * A submitted password, exactly as received. WordPress slashes `$_POST`,
	 * and core itself hashes and checks passwords in that slashed form
	 * (see `wp_signon()` and `edit_user()`), so unslashing here would lock
	 * out anyone with a quote or backslash in their password.
	 */
	protected function password( string $key ): string {
		$value = $_POST[ $key ] ?? '';

		return is_string( $value ) ? $value : '';
	}
}
