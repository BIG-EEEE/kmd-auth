<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use KMDAuth\Settings\SettingsManager;

/**
 * Nonce verification and a lightweight, transient-backed rate limiter:
 * at most `max_attempts` per action and client IP in a fixed window.
 */
final class SecurityService {

	private const WINDOW_SECONDS = 15 * MINUTE_IN_SECONDS;

	public function verify_nonce( string $nonce, string $action = 'kmd_auth' ): bool {
		return (bool) wp_verify_nonce( $nonce, $action );
	}

	public function is_rate_limited( string $action ): bool {
		if ( ! $this->enabled() ) {
			return false;
		}

		$max = max( 1, (int) SettingsManager::get( 'security', 'max_attempts', 5 ) );

		return $this->window( $action )['count'] >= $max;
	}

	public function register_attempt( string $action ): void {
		$this->adjust( $action, 1 );
	}

	/**
	 * Takes back the attempt `register_attempt()` just counted, because it
	 * succeeded. Earlier failures stay counted: wiping them would let an
	 * attacker reset the limit by signing in to an account of their own
	 * between guesses.
	 */
	public function release_attempt( string $action ): void {
		$this->adjust( $action, -1 );
	}

	private function adjust( string $action, int $by ): void {
		if ( ! $this->enabled() ) {
			return;
		}

		$window          = $this->window( $action );
		$window['count'] = max( 0, $window['count'] + $by );

		set_transient( $this->transient_key( $action ), $window, max( 1, $window['expires'] - time() ) );
	}

	/**
	 * @return array{count:int, expires:int}
	 */
	private function window( string $action ): array {
		$stored = get_transient( $this->transient_key( $action ) );

		if ( is_array( $stored ) && isset( $stored['count'], $stored['expires'] ) && $stored['expires'] > time() ) {
			return [
				'count'   => (int) $stored['count'],
				'expires' => (int) $stored['expires'],
			];
		}

		return [
			'count'   => 0,
			'expires' => time() + self::WINDOW_SECONDS,
		];
	}

	private function enabled(): bool {
		return (bool) SettingsManager::get( 'security', 'rate_limit_enabled', true );
	}

	private function transient_key( string $action ): string {
		return 'kmd_auth_rl_' . $action . '_' . md5( $this->client_ip() );
	}

	private function client_ip(): string {
		$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

		/**
		 * Filters the client IP used for rate limiting. Behind a reverse
		 * proxy or CDN, `REMOTE_ADDR` can be the proxy's own address, which
		 * makes every visitor share one limit — return the real client IP
		 * here, but only from a header your proxy is known to overwrite.
		 *
		 * @param string $ip The value of `REMOTE_ADDR`.
		 */
		return (string) apply_filters( 'kmd_auth_client_ip', is_string( $ip ) ? $ip : '0.0.0.0' );
	}
}
