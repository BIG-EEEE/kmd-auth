<?php

declare( strict_types = 1 );

namespace KMDAuth\Routing;

use KMDAuth\Models\Route;
use KMDAuth\Settings\SettingsManager;

/**
 * Builds and resolves the four virtual auth URLs from the configured slugs.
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
		return $this->url( 'logout' );
	}
}
