<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Core\Registrable;
use KMDAuth\Routing\UrlManager;
use KMDAuth\Services\Auth\PasswordService;
use KMDAuth\Services\Auth\SecurityService;
use KMDAuth\Services\Auth\ValidationService;
use KMDAuth\Settings\SettingsManager;

final class ResetPasswordController extends AjaxController implements Registrable {

	public function __construct(
		SecurityService $security,
		private readonly PasswordService $passwords,
		private readonly ValidationService $validation,
		private readonly UrlManager $urls
	) {
		parent::__construct( $security );
	}

	public function register(): void {
		add_action( 'wp_ajax_kmd_auth_reset_password', [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_kmd_auth_reset_password', [ $this, 'handle' ] );
	}

	public function handle(): void {
		$this->guard( 'reset_password' );

		$key      = sanitize_text_field( (string) ( $_POST['key'] ?? '' ) );
		$login    = sanitize_text_field( (string) ( $_POST['login'] ?? '' ) );
		$password = (string) ( $_POST['password'] ?? '' );
		$confirm  = (string) ( $_POST['password_confirm'] ?? '' );

		if ( '' === $key || '' === $login ) {
			wp_send_json_error( [ 'message' => __( 'This reset link is invalid or has expired.', 'kmd-auth' ) ] );
		}

		$user = $this->passwords->validate_reset_key( $key, $login );

		if ( is_wp_error( $user ) ) {
			wp_send_json_error( [ 'message' => $this->validation->describe_wp_error( $user ) ] );
		}

		if ( $password !== $confirm ) {
			wp_send_json_error(
				[
					'message' => __( 'Passwords do not match.', 'kmd-auth' ),
					'errors'  => [ 'password_confirm' => __( 'Passwords do not match.', 'kmd-auth' ) ],
				]
			);
		}

		$strength_errors = $this->validation->password_strength_errors( $password, SettingsManager::all()['security'] );

		if ( ! empty( $strength_errors ) ) {
			wp_send_json_error( [ 'message' => $strength_errors[0] ] );
		}

		$this->passwords->reset( $user, $password );
		$this->security->clear_attempts( 'reset_password' );

		wp_send_json_success(
			[
				'message'  => __( 'Your password has been updated. You can now sign in.', 'kmd-auth' ),
				'redirect' => $this->urls->login_url(),
			]
		);
	}
}
