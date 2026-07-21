<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Core\Registrable;
use KMDAuth\Services\Auth\RegistrationService;
use KMDAuth\Services\Auth\SecurityService;
use KMDAuth\Services\Auth\ValidationService;
use KMDAuth\Settings\SettingsManager;

final class RegisterController extends AjaxController implements Registrable {

	public function __construct(
		SecurityService $security,
		private readonly RegistrationService $registration,
		private readonly ValidationService $validation
	) {
		parent::__construct( $security );
	}

	public function register(): void {
		add_action( 'wp_ajax_kmd_auth_register', [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_kmd_auth_register', [ $this, 'handle' ] );
	}

	public function handle(): void {
		$this->guard( 'register' );

		$data = [
			'name'             => sanitize_text_field( (string) ( $_POST['name'] ?? '' ) ),
			'email'            => sanitize_email( (string) ( $_POST['email'] ?? '' ) ),
			'username'         => sanitize_user( (string) ( $_POST['username'] ?? '' ), true ),
			'password'         => (string) ( $_POST['password'] ?? '' ),
			'password_confirm' => (string) ( $_POST['password_confirm'] ?? '' ),
		];

		$user = $this->registration->register( $data );

		if ( is_wp_error( $user ) ) {
			$field_errors = $user->get_error_data();

			wp_send_json_error(
				[
					'message' => $this->validation->describe_wp_error( $user ),
					'errors'  => is_array( $field_errors ) ? $field_errors : [],
				]
			);
		}

		$this->security->clear_attempts( 'register' );

		$default = (string) SettingsManager::get( 'redirects', 'login_redirect_url', admin_url() );

		wp_send_json_success(
			[
				'message'  => __( 'Your account has been created.', 'kmd-auth' ),
				'redirect' => $this->safe_redirect( (string) ( $_POST['redirect_to'] ?? '' ), $default ),
			]
		);
	}
}
