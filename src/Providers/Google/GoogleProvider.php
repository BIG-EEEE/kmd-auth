<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Google;

use KMDAuth\Services\OAuth\OAuthProviderInterface;
use KMDAuth\Settings\SettingsManager;

/**
 * Protocol/config concerns for Google sign-in: builds the consent-screen
 * URL, owns the CSRF state transient, and reports configuration status.
 * The actual callback orchestration (token exchange, user handling,
 * session, redirect) lives in GoogleAuthController — this class hands
 * off to it rather than duplicating that logic.
 */
final class GoogleProvider implements OAuthProviderInterface {

	private const STATE_TTL    = 10 * MINUTE_IN_SECONDS;
	private const STATE_COOKIE = 'kmd_oauth_state';

	public function __construct( private readonly GoogleAuthController $controller ) {}

	public function id(): string {
		return 'google';
	}

	public function label(): string {
		return __( 'Google', 'kmd-auth' );
	}

	public function client_id(): string {
		return (string) ( $this->config()['client_id'] ?? '' );
	}

	public function client_secret(): string {
		return (string) ( $this->config()['client_secret'] ?? '' );
	}

	public function is_configured(): bool {
		return '' !== $this->client_id() && '' !== $this->client_secret();
	}

	public function is_enabled(): bool {
		return ! empty( $this->config()['enabled'] ) && $this->is_configured();
	}

	public function start_path(): string {
		return 'auth/google';
	}

	public function callback_path(): string {
		return 'auth/google/callback';
	}

	public function callback_url(): string {
		return home_url( '/' . $this->callback_path() . '/' );
	}

	public function start(): void {
		$state       = wp_generate_password( 32, false );
		$redirect_to = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : '';

		set_transient( 'kmd_oauth_state_' . $state, [ 'redirect_to' => $redirect_to ], self::STATE_TTL );
		$this->set_state_cookie( $state, time() + self::STATE_TTL );

		nocache_headers();
		wp_redirect( $this->authorize_url( $state ) );
		exit;
	}

	public function handle_callback(): void {
		$this->controller->handle( $this );
	}

	public function authorize_url( string $state ): string {
		return GoogleClient::AUTHORIZE_ENDPOINT . '?' . http_build_query(
			[
				'client_id'     => $this->client_id(),
				'redirect_uri'  => $this->callback_url(),
				'response_type' => 'code',
				'scope'         => 'openid email profile',
				'state'         => $state,
				'access_type'   => 'online',
				'prompt'        => 'select_account',
			],
			'',
			'&',
			PHP_QUERY_RFC3986
		);
	}

	/**
	 * One-time state verification: valid states are deleted on first use.
	 * The state must also match the cookie set when this browser started
	 * the flow — otherwise an attacker could send someone a callback link
	 * of their own and sign them in to the attacker's account.
	 *
	 * @return array{redirect_to:string}|false
	 */
	public function verify_state( string $state ) {
		$cookie = $_COOKIE[ self::STATE_COOKIE ] ?? '';

		if ( ! is_string( $cookie ) || ! hash_equals( $cookie, $state ) ) {
			return false;
		}

		$this->set_state_cookie( '', 1 );

		$key  = 'kmd_oauth_state_' . $state;
		$data = get_transient( $key );

		if ( false === $data ) {
			return false;
		}

		delete_transient( $key );

		return is_array( $data ) ? $data : [ 'redirect_to' => '' ];
	}

	private function set_state_cookie( string $value, int $expires ): void {
		setcookie(
			self::STATE_COOKIE,
			$value,
			[
				'expires'  => $expires,
				'path'     => COOKIEPATH ?: '/',
				'domain'   => (string) COOKIE_DOMAIN,
				'secure'   => is_ssl(),
				'httponly' => true,
				'samesite' => 'Lax', // Sent on Google's top-level redirect back.
			]
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	private function config(): array {
		$config = SettingsManager::get( 'oauth', 'google', [] );

		return is_array( $config ) ? $config : [];
	}
}
