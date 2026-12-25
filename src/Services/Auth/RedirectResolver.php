<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use KMDAuth\Routing\UrlManager;
use KMDAuth\Settings\SettingsManager;
use WP_User;

/**
 * Single place that decides where a user lands after a successful login,
 * registration, or Google sign-in — role-based mapping, then "return to
 * the previous page" (if enabled), then the configured default. Used by
 * every login-success path so none of them duplicate this priority order.
 */
final class RedirectResolver {

	public function __construct( private readonly UrlManager $urls ) {}

	/**
	 * @param string $context 'login' or 'register' — selects which filter
	 *   fires (`kmd_auth_login_redirect` / `kmd_auth_register_redirect`).
	 */
	public function resolve( WP_User $user, string $requested, string $referer = '', string $context = 'login' ): string {
		$default = (string) SettingsManager::get( 'redirects', 'login_redirect_url', '' );
		$default = '' !== $default ? $default : admin_url();
		$url     = $default;

		// Landing back on /login — or worse, /logout — is never useful.
		$requested = $this->urls->is_auth_url( $requested ) ? '' : $requested;
		$referer   = $this->urls->is_auth_url( $referer ) ? '' : $referer;

		if ( '' !== $requested ) {
			$url = wp_validate_redirect( $requested, $default );
		} else {
			$role_redirect = $this->role_redirect_for( $user );

			if ( null !== $role_redirect ) {
				$url = wp_validate_redirect( $role_redirect, $default );
			} elseif ( '' !== $referer && (bool) SettingsManager::get( 'redirects', 'previous_page_enabled', false ) ) {
				$url = wp_validate_redirect( $referer, $default );
			}
		}

		$context = in_array( $context, [ 'login', 'register' ], true ) ? $context : 'login';

		/**
		 * Filters the final redirect URL after a successful login or
		 * registration.
		 *
		 * @param string  $url  The resolved redirect URL.
		 * @param WP_User $user The user who just signed in/registered.
		 */
		return (string) apply_filters( "kmd_auth_{$context}_redirect", $url, $user );
	}

	private function role_redirect_for( WP_User $user ): ?string {
		$map = $this->parse_role_map();

		foreach ( (array) $user->roles as $role ) {
			if ( isset( $map[ $role ] ) ) {
				return $map[ $role ];
			}
		}

		return null;
	}

	/**
	 * @return array<string, string>
	 */
	private function parse_role_map(): array {
		return $this->parse( (string) SettingsManager::get( 'redirects', 'role_redirects', '' ) );
	}

	/**
	 * @return array<string, string>
	 */
	private function parse( string $raw ): array {
		$map = [];

		foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
			$line = trim( $line );

			if ( '' === $line || ! str_contains( $line, '=' ) ) {
				continue;
			}

			[ $role, $url ] = array_map( 'trim', explode( '=', $line, 2 ) );

			if ( '' !== $role && '' !== $url ) {
				$map[ $role ] = $url;
			}
		}

		return $map;
	}
}
