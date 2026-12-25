<?php

declare( strict_types = 1 );

namespace KMDAuth\Routing;

use KMDAuth\Models\Route;
use KMDAuth\Settings\SettingsManager;

/**
 * Builds and resolves the virtual auth URLs from the configured slugs.
 * No rewrite rules or WordPress pages are involved — slugs are matched
 * directly against the request path.
 */
final class UrlManager {

	private const FORMS = [
		'login'           => 'login_slug',
		'register'        => 'register_slug',
		'forgot-password' => 'forgot_password_slug',
		'reset-password'  => 'reset_password_slug',
		'logout'          => 'logout_slug',
	];

	/**
	 * @return array<string, Route> keyed by slug
	 */
	public function routes(): array {
		$routing = SettingsManager::all()['routing'];
		$routes  = [];

		foreach ( self::FORMS as $form => $option_key ) {
			$slug = trim( (string) ( $routing[ $option_key ] ?? $form ), '/' );

			if ( '' === $slug ) {
				continue;
			}

			$routes[ $slug ] = new Route( $form, $slug );
		}

		return $routes;
	}

	public function match( string $path ): ?Route {
		return $this->routes()[ trim( $path, '/' ) ] ?? null;
	}

	/**
	 * The auth route the current request is for, if any.
	 */
	public function match_current(): ?Route {
		return $this->match( $this->current_path() );
	}

	/**
	 * Whether a URL on this site points at one of the auth routes.
	 */
	public function is_auth_url( string $url ): bool {
		$host = wp_parse_url( $url, PHP_URL_HOST );

		if ( is_string( $host ) && $host !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
			return false;
		}

		return null !== $this->match( $this->relative_path( $url ) );
	}

	/**
	 * The request path relative to the site's home URL, so routes also
	 * match when WordPress is installed in a subdirectory.
	 */
	public function current_path(): string {
		return $this->relative_path( (string) ( $_SERVER['REQUEST_URI'] ?? '/' ) );
	}

	private function relative_path( string $url ): string {
		$path      = (string) wp_parse_url( $url, PHP_URL_PATH );
		$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );

		if ( '' !== $home_path && '/' !== $home_path && str_starts_with( $path, $home_path ) ) {
			$path = substr( $path, strlen( $home_path ) );
		}

		return '/' . ltrim( $path, '/' );
	}

	public function url( string $form ): string {
		foreach ( $this->routes() as $route ) {
			if ( $route->form === $form ) {
				return home_url( '/' . $route->slug . '/' );
			}
		}

		return home_url( '/' );
	}

	public function login_url(): string {
		return $this->url( 'login' );
	}

	public function register_url(): string {
		return $this->url( 'register' );
	}

	public function forgot_password_url(): string {
		return $this->url( 'forgot-password' );
	}

	public function reset_password_url(): string {
		return $this->url( 'reset-password' );
	}

	public function logout_url(): string {
		return add_query_arg( '_wpnonce', wp_create_nonce( 'kmd_auth_logout' ), $this->url( 'logout' ) );
	}
}
