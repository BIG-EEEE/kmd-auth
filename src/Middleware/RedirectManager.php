<?php

declare( strict_types = 1 );

namespace KMDAuth\Middleware;

use KMDAuth\Core\Registrable;
use KMDAuth\Routing\UrlManager;
use KMDAuth\Settings\SettingsManager;

/**
 * Two independent redirect behaviours, both settings-gated:
 *
 * - Admin login replacement: filters `login_url` (the URL WordPress core
 *   itself builds via `wp_login_url()`, including the `auth_redirect()`
 *   call inside wp-admin for unauthenticated visitors) to point at the
 *   configured `/login` route instead of `wp-login.php`.
 * - wp-login.php replacement: redirects direct hits on `wp-login.php`
 *   to the same route, except for actions core still needs to serve
 *   (logout, postpass, password reset confirmation).
 */
final class RedirectManager implements Registrable {

	private const PASSTHROUGH_ACTIONS = [ 'logout', 'postpass', 'confirmaction', 'rp', 'resetpass' ];

	public function __construct( private readonly UrlManager $urls ) {}

	public function register(): void {
		add_filter( 'login_url', [ $this, 'filter_login_url' ], 10, 2 );
		add_action( 'login_init', [ $this, 'maybe_redirect_wp_login' ] );
	}

	public function filter_login_url( string $login_url, string $redirect ): string {
		if ( ! SettingsManager::get( 'redirects', 'redirect_wp_admin', true ) ) {
			return $login_url;
		}

		$url = $this->urls->login_url();

		if ( '' !== $redirect ) {
			$url = add_query_arg( 'redirect_to', $redirect, $url );
		}

		return $url;
	}

	public function maybe_redirect_wp_login(): void {
		if ( ! SettingsManager::get( 'redirects', 'redirect_wp_login', false ) ) {
			return;
		}

		$action = sanitize_key( (string) ( $_GET['action'] ?? 'login' ) );

		if ( in_array( $action, self::PASSTHROUGH_ACTIONS, true ) ) {
			return;
		}

		wp_safe_redirect( $this->urls->login_url() );
		exit;
	}
}
