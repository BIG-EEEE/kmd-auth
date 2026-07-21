<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Google;

use KMDAuth\Routing\UrlManager;
use KMDAuth\Services\Auth\SessionService;
use KMDAuth\Services\Auth\UserService;
use KMDAuth\Settings\SettingsManager;
use WP_Error;
use WP_User;

/**
 * Orchestrates the Google callback: validates the response, finds or
 * creates a normal WordPress user via the existing UserService, and
 * establishes a session via the existing SessionService. No cookie or
 * auth logic of its own — it reuses M2's services exactly like the
 * password-based login flow does.
 */
final class GoogleAuthController {

	private const ERROR_COPY = [
		'access_denied'         => 'Google sign-in was cancelled.',
		'invalid_request'       => 'That Google sign-in link is invalid. Please try again.',
		'invalid_state'         => 'Your Google sign-in session expired. Please try again.',
		'token_exchange_failed' => 'Google sign-in could not be completed. Please try again.',
		'invalid_token'         => 'Google sign-in could not be verified. Please try again.',
		'profile_fetch_failed'  => 'Could not retrieve your Google profile. Please try again.',
		'invalid_profile'       => 'Google did not return a usable profile. Please try again.',
		'email_not_verified'    => 'Please verify your email address with Google before continuing.',
		'account_error'         => 'We could not sign you in with Google. Please try again or use your password.',
	];

	public function __construct(
		private readonly GoogleClient $client,
		private readonly UserService $users,
		private readonly SessionService $sessions,
		private readonly UrlManager $urls
	) {}

	public function register(): void {
		add_action( 'wp_ajax_kmd_auth_test_google_config', [ $this, 'handle_test_config' ] );
	}

	public function handle( GoogleProvider $provider ): void {
		if ( isset( $_GET['error'] ) ) {
			$this->fail( 'access_denied' );
		}

		$code  = sanitize_text_field( wp_unslash( $_GET['code'] ?? '' ) );
		$state = sanitize_text_field( wp_unslash( $_GET['state'] ?? '' ) );

		if ( '' === $code || '' === $state ) {
			$this->fail( 'invalid_request' );
		}

		$state_data = $provider->verify_state( $state );

		if ( false === $state_data ) {
			$this->fail( 'invalid_state' );
		}

		$tokens = $this->client->exchange_code( $code, $provider->client_id(), $provider->client_secret(), $provider->callback_url() );

		if ( is_wp_error( $tokens ) || empty( $tokens['id_token'] ) || empty( $tokens['access_token'] ) ) {
			$this->fail( 'token_exchange_failed' );
		}

		$claims = $this->client->verify_id_token( $tokens['id_token'], $provider->client_id() );

		if ( is_wp_error( $claims ) ) {
			$this->fail( 'invalid_token' );
		}

		$raw_profile = $this->client->fetch_profile( $tokens['access_token'] );

		if ( is_wp_error( $raw_profile ) ) {
			$this->fail( 'profile_fetch_failed' );
		}

		$profile = GoogleProfile::from_array( array_merge( $claims, $raw_profile ) );

		if ( '' === $profile->id || '' === $profile->email ) {
			$this->fail( 'invalid_profile' );
		}

		if ( ! $profile->email_verified ) {
			$this->fail( 'email_not_verified' );
		}

		$user = $this->find_or_create_user( $profile );

		if ( is_wp_error( $user ) ) {
			$this->fail( 'account_error' );
		}

		$this->sessions->establish( $user );

		$requested = (string) ( $state_data['redirect_to'] ?? '' );
		$default   = (string) SettingsManager::get( 'redirects', 'login_redirect_url', admin_url() );

		wp_safe_redirect( '' !== $requested ? wp_validate_redirect( $requested, $default ) : $default );
		exit;
	}

	public function handle_test_config(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'You are not allowed to do this.', 'kmd-auth' ) ], 403 );
		}

		check_ajax_referer( 'kmd_auth_test_google_config', 'nonce' );

		$config        = SettingsManager::get( 'oauth', 'google', [] );
		$client_id     = (string) ( is_array( $config ) ? ( $config['client_id'] ?? '' ) : '' );
		$client_secret = (string) ( is_array( $config ) ? ( $config['client_secret'] ?? '' ) : '' );

		if ( '' === $client_id || '' === $client_secret ) {
			wp_send_json_error( [ 'message' => __( 'Client ID and Client Secret are both required.', 'kmd-auth' ) ] );
		}

		if ( ! str_ends_with( $client_id, '.apps.googleusercontent.com' ) ) {
			wp_send_json_error( [ 'message' => __( 'That does not look like a valid Google Client ID.', 'kmd-auth' ) ] );
		}

		$response = wp_remote_get( 'https://accounts.google.com/.well-known/openid-configuration', [ 'timeout' => 10 ] );

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			wp_send_json_error( [ 'message' => __( "Could not reach Google. Check your server's outbound connectivity.", 'kmd-auth' ) ] );
		}

		wp_send_json_success(
			[
				'message' => __( "Configuration looks good — Google's OAuth endpoints are reachable and your Client ID is well-formed. The full round trip is only confirmed on first real sign-in.", 'kmd-auth' ),
			]
		);
	}

	/**
	 * @return WP_User|WP_Error
	 */
	private function find_or_create_user( GoogleProfile $profile ) {
		$existing = $this->users->find_by_meta( 'kmd_google_id', $profile->id );

		if ( $existing instanceof WP_User ) {
			$this->sync_profile_meta( $existing, $profile );

			return $existing;
		}

		$by_email = $this->users->find_by_login_or_email( $profile->email );

		if ( $by_email instanceof WP_User ) {
			$this->sync_profile_meta( $by_email, $profile );

			return $by_email;
		}

		$username = $this->users->generate_username_from_email( $profile->email );
		$role     = (string) SettingsManager::get( 'general', 'default_role', 'subscriber' );

		$created = $this->users->create(
			[
				'username' => $username,
				'email'    => $profile->email,
				'password' => wp_generate_password( 32, true, true ),
				'name'     => '' !== $profile->name ? $profile->name : $username,
			],
			$role
		);

		if ( is_wp_error( $created ) ) {
			return $created;
		}

		if ( '' !== $profile->given_name ) {
			update_user_meta( $created->ID, 'first_name', $profile->given_name );
		}

		if ( '' !== $profile->family_name ) {
			update_user_meta( $created->ID, 'last_name', $profile->family_name );
		}

		$this->sync_profile_meta( $created, $profile );

		// Admin-only: the user has no password to be told about, and
		// core's own notification no longer emails plaintext credentials.
		wp_new_user_notification( $created->ID, null, 'admin' );

		return $created;
	}

	private function sync_profile_meta( WP_User $user, GoogleProfile $profile ): void {
		update_user_meta( $user->ID, 'kmd_google_id', $profile->id );

		if ( '' !== $profile->picture ) {
			update_user_meta( $user->ID, 'kmd_google_avatar', $profile->picture );
		}
	}

	private function fail( string $code ): void {
		wp_safe_redirect( add_query_arg( 'kmd_oauth_error', $code, $this->urls->login_url() ) );
		exit;
	}

	public static function describe_error( string $code ): string {
		if ( ! isset( self::ERROR_COPY[ $code ] ) ) {
			return __( 'Google sign-in failed. Please try again.', 'kmd-auth' );
		}

		return __( self::ERROR_COPY[ $code ], 'kmd-auth' );
	}
}
