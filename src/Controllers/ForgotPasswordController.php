<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Core\Registrable;
use KMDAuth\Services\Auth\PasswordService;
use KMDAuth\Services\Auth\SecurityService;

/**
 * Deliberately always responds with the same success message regardless
 * of whether the email matches an account — see the M2 brief's
 * "no user enumeration" requirement.
 */
final class ForgotPasswordController extends AjaxController implements Registrable {

	public function __construct(
		SecurityService $security,
		private readonly PasswordService $passwords
	) {
		parent::__construct( $security );
	}

	public function register(): void {
		add_action( 'wp_ajax_kmd_auth_forgot_password', [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_kmd_auth_forgot_password', [ $this, 'handle' ] );
	}

	public function handle(): void {
		$this->guard( 'forgot_password' );

		$login = sanitize_text_field( (string) ( $_POST['email'] ?? '' ) );

		if ( '' === $login ) {
			wp_send_json_error( [ 'message' => __( 'Please enter your email address.', 'kmd-auth' ) ] );
		}

		$this->passwords->send_reset_email( $login );

		wp_send_json_success(
			[
				'message' => __( 'If an account exists for that email, a password reset link has been sent.', 'kmd-auth' ),
			]
		);
	}
}
