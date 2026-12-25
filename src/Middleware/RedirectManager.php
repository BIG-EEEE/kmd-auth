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
 *   to the matching route, except for actions core still needs to serve
 *   and the emergency bypass.
 */
final class RedirectManager implements Registrable {

	/** `wp-login.php?kmd_bypass=1` always reaches core's own login form. */
	public const BYPASS_PARAM = 'kmd_bypass';

	private const PASSTHROUGH_ACTIONS = [ 'logout', 'postpass', 'confirmaction', 'rp', 'resetpass', 'confirm_admin_email', 'entered_recovery_mode' ];

	public function __construct( private readonly UrlManager $urls ) {}

	public function register(): void {
		add_filter( 'login_url', [ $this, 'filter_login_url' ], 10, 2 );
		add_action( 'login_init', [ $this, 'maybe_redirect_wp_login' ] );
		add_action( 'login_form', [ $this, 'print_bypass_field' ] );
	}

	public function filter_login_url( string $login_url, string $redirect ): string {
		// Without pretty permalinks the web server may never hand /login to
		// WordPress, so leave wp-login.php alone rather than lock admins out.
		if ( ! SettingsManager::get( 'redirects', 'redirect_wp_admin', true ) || ! get_option( 'permalink_structure' ) ) {
			return $login_url;
		}

		return $this->with_redirect( $this->urls->login_url(), $redirect );
	}

	public function maybe_redirect_wp_login(): void {
		if ( ! SettingsManager::get( 'redirects', 'redirect_wp_login', false ) ) {
			return;
		}

		// `interim-login` is wp-admin's "session expired" dialog.
		if ( $this->is_bypassed() || isset( $_REQUEST['interim-login'] ) ) {
			return;
		}

		$action = $_GET['action'] ?? 'login';
		$action = is_string( $action ) ? sanitize_key( $action ) : 'login';

		if ( in_array( $action, self::PASSTHROUGH_ACTIONS, true ) ) {
			return;
		}

		$url = match ( $action ) {
			'register'                         => $this->urls->register_url(),
			'lostpassword', 'retrievepassword' => $this->urls->forgot_password_url(),
			default                            => $this->urls->login_url(),
		};

		$redirect = $_GET['redirect_to'] ?? '';

		wp_safe_redirect( $this->with_redirect( $url, is_string( $redirect ) ? wp_unslash( $redirect ) : '' ) );
		exit;
	}

	/**
	 * Carries the bypass through core's form, which posts back to a bare
	 * wp-login.php.
	 */
	public function print_bypass_field(): void {
		if ( $this->is_bypassed() ) {
			printf( '<input type="hidden" name="%s" value="1">', esc_attr( self::BYPASS_PARAM ) );
		}
	}

	private function is_bypassed(): bool {
		return isset( $_REQUEST[ self::BYPASS_PARAM ] ) && SettingsManager::get( 'redirects', 'admin_bypass_enabled', true );
	}

	private function with_redirect( string $url, string $redirect ): string {
		return '' !== $redirect ? add_query_arg( 'redirect_to', rawurlencode( $redirect ), $url ) : $url;
	}
}
