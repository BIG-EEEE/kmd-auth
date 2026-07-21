<?php

declare( strict_types = 1 );

namespace KMDAuth\Routing;

use KMDAuth\Controllers\AuthPageController;
use KMDAuth\Controllers\LogoutController;
use KMDAuth\Core\Registrable;
use KMDAuth\Services\OAuth\OAuthManager;

/**
 * Intercepts the request as early as possible (`template_redirect`,
 * priority 0 — before the theme's `template_include` ever runs) and hands
 * matched auth routes to the controller. Everything else passes through
 * untouched.
 */
final class Router implements Registrable {

	public function __construct(
		private readonly UrlManager $urls,
		private readonly AuthPageController $controller,
		private readonly LogoutController $logout,
		private readonly OAuthManager $oauth
	) {}

	public function register(): void {
		add_action( 'template_redirect', [ $this, 'dispatch' ], 0 );
	}

	public function dispatch(): void {
		$path  = $this->current_path();
		$route = $this->urls->match( $path );

		if ( null !== $route ) {
			if ( 'logout' === $route->form ) {
				$this->logout->handle(); // exits internally after redirecting
			}

			$this->controller->handle( $route );
			exit;
		}

		$oauth_match = $this->oauth->match_path( $path );

		if ( null !== $oauth_match ) {
			$this->oauth->dispatch( $oauth_match['id'], $oauth_match['type'] ); // exits internally
			exit;
		}
	}

	private function current_path(): string {
		$request   = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH );
		$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );

		if ( '' !== $home_path && '/' !== $home_path && str_starts_with( $request, $home_path ) ) {
			$request = substr( $request, strlen( $home_path ) );
		}

		return '/' . ltrim( $request, '/' );
	}
}
