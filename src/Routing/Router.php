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
		$route = $this->urls->match_current();

		if ( null !== $route ) {
			if ( 'logout' === $route->form ) {
				$this->logout->handle(); // exits internally after redirecting
			}

			// wp-admin's "session expired" dialog loads the login URL in an
			// iframe and needs core's own interim screen to close itself.
			if ( 'login' === $route->form && isset( $_GET['interim-login'] ) ) {
				wp_safe_redirect( add_query_arg( 'interim-login', '1', site_url( 'wp-login.php', 'login' ) ) );
				exit;
			}

			$this->controller->handle( $route );
			exit;
		}

		$oauth_match = $this->oauth->match_path( $this->urls->current_path() );

		if ( null !== $oauth_match ) {
			$this->oauth->dispatch( $oauth_match['id'], $oauth_match['type'] ); // exits internally
			exit;
		}
	}
}
