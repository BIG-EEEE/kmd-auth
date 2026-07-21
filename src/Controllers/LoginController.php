<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Core\Registrable;
use KMDAuth\Services\Auth\LoginService;
use KMDAuth\Services\Auth\SecurityService;
use KMDAuth\Services\Auth\ValidationService;
use KMDAuth\Settings\SettingsManager;

final class LoginController extends AjaxController implements Registrable {

	public function __construct(
		SecurityService $security,
		private readonly LoginService $login,
		private readonly ValidationService $validation
	) {
		parent::__construct( $security );
	}

	public function register(): void {
		add_action( 'wp_ajax_kmd_auth_login', [ $this, 'handle' ] );
		add_action( 'wp_ajax_nopriv_kmd_auth_login', [ $this, 'handle' ] );
	}

	public function handle(): void {
		$this->guard( 'login' );

		$login    = sanitize_text_field( (string) ( $_POST['email'] ?? '' ) );
		$password = (string) ( $_POST['password'] ?? '' );
		$remember = ! empty( $_POST['remember'] );

		$result = $this->login->attempt( $login, $password, $remember );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( [ 'message' => $this->validation->describe_wp_error( $result ) ] );
		}

		$this->security->clear_attempts( 'login' );

		wp_send_json_success(
			[
				'message'  => __( 'Welcome back!', 'kmd-auth' ),
				'redirect' => $this->redirect_url(),
			]
		);
	}

	private function redirect_url(): string {
		$requested = (string) ( $_POST['redirect_to'] ?? '' );
		$default   = (string) SettingsManager::get( 'redirects', 'login_redirect_url', admin_url() );

		return $this->safe_redirect( $requested, $default );
	}
}
