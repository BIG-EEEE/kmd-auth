<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use KMDAuth\Settings\SettingsManager;

/**
 * Nonce verification and a lightweight, transient-backed rate limiter.
 * No custom database tables — see the M2 brief's Database section.
 */
final class SecurityService {

	private const WINDOW_SECONDS = 15 * MINUTE_IN_SECONDS;

	public function verify_nonce( string $nonce, string $action = 'kmd_auth' ): bool {
		return (bool) wp_verify_nonce( $nonce, $action );
	}

	public function is_rate_limited( string $action ): bool {
		if ( ! (bool) SettingsManager::get( 'security', 'rate_limit_enabled', true ) ) {
			return false;
		}

		$attempts = (int) get_transient( $this->transient_key( $action ) );
		$max      = (int) SettingsManager::get( 'security', 'max_attempts', 5 );

		return $attempts >= $max;
	}

	public function register_attempt( string $action ): void {
		if ( ! (bool) SettingsManager::get( 'security', 'rate_limit_enabled', true ) ) {
			return;
		}

		$key      = $this->transient_key( $action );
		$attempts = (int) get_transient( $key );

		set_transient( $key, $attempts + 1, self::WINDOW_SECONDS );
	}

	public function clear_attempts( string $action ): void {
		delete_transient( $this->transient_key( $action ) );
	}

	private function transient_key( string $action ): string {
		return 'kmd_auth_rl_' . $action . '_' . md5( $this->client_ip() );
	}

	private function client_ip(): string {
		$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

		return is_string( $ip ) ? $ip : '0.0.0.0';
	}
}
