<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Core\Registrable;
use KMDAuth\Services\Auth\LoginService;
use KMDAuth\Services\Auth\RedirectResolver;
use KMDAuth\Services\Auth\SecurityService;
use KMDAuth\Services\Auth\ValidationService;

final class LoginController extends AjaxController implements Registrable {

	public function __construct(
		SecurityService $security,
		private readonly LoginService $login,
		private readonly ValidationService $validation,
		private readonly RedirectResolver $redirects
	) {
		parent::__construct( $security );
	}

	public function register(): void {
		add_action( 'wp_ajax_kmd_auth_login', [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_kmd_auth_login', [ $this, 'handle' ] );
	}

	public function handle(): void {
		$this->guard( 'login' );

		$result = $this->login->attempt( $this->input( 'email' ), $this->password( 'password' ), ! empty( $_POST['remember'] ) );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( [ 'message' => $this->validation->describe_wp_error( $result ) ] );
		}

		$this->security->release_attempt( 'login' );

		wp_send_json_success(
			[
				'message'  => __( 'Welcome back!', 'kmd-auth' ),
				'redirect' => $this->redirects->resolve( $result, $this->input_url( 'redirect_to' ), $this->input_url( 'referer' ) ),
			]
		);
	}
}
