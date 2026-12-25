<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Core\Registrable;
use KMDAuth\Services\Auth\RedirectResolver;
use KMDAuth\Services\Auth\RegistrationService;
use KMDAuth\Services\Auth\SecurityService;
use KMDAuth\Services\Auth\ValidationService;

final class RegisterController extends AjaxController implements Registrable {

	public function __construct(
		SecurityService $security,
		private readonly RegistrationService $registration,
		private readonly ValidationService $validation,
		private readonly RedirectResolver $redirects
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
			'name'             => $this->input( 'name' ),
			'email'            => $this->input( 'email' ),
			'username'         => $this->input( 'username' ),
			'password'         => $this->password( 'password' ),
			'password_confirm' => $this->password( 'password_confirm' ),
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

		wp_send_json_success(
			[
				'message'  => __( 'Your account has been created.', 'kmd-auth' ),
				'redirect' => $this->redirects->resolve( $user, $this->input_url( 'redirect_to' ), '', 'register' ),
			]
		);
	}
}
