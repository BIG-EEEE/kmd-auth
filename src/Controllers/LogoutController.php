<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Routing\UrlManager;
use KMDAuth\Services\Auth\SessionService;
use KMDAuth\Settings\SettingsManager;

/**
 * Handles the `/logout` virtual route. Invoked directly by the Router —
 * unlike the AJAX controllers, this is a plain navigation (GET) request,
 * so requests another site triggered have to be told apart from real ones.
 */
final class LogoutController {

	public function __construct(
		private readonly SessionService $sessions,
		private readonly UrlManager $urls
	) {}

	public function handle(): void {
		if ( is_user_logged_in() && ! $this->is_intentional() ) {
			$this->confirm(); // exits internally
		}

		$this->sessions->logout();

		$redirect = (string) SettingsManager::get( 'redirects', 'logout_redirect_url', '' );

		nocache_headers();
		wp_safe_redirect( '' !== $redirect ? $redirect : home_url( '/' ) );
		exit;
	}

	/**
	 * True for links carrying our nonce, and for plain `/logout` links in
	 * the site's own menus or typed into the address bar.
	 */
	private function is_intentional(): bool {
		$nonce = $_GET['_wpnonce'] ?? '';

		if ( is_string( $nonce ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'kmd_auth_logout' ) ) {
			return true;
		}

		if ( isset( $_SERVER['HTTP_SEC_FETCH_SITE'] ) ) {
			return in_array( $_SERVER['HTTP_SEC_FETCH_SITE'], [ 'same-origin', 'none' ], true );
		}

		// Browsers only send Sec-Fetch-* over HTTPS.
		$referer = wp_parse_url( (string) ( $_SERVER['HTTP_REFERER'] ?? '' ), PHP_URL_HOST );

		return is_string( $referer ) && $referer === wp_parse_url( home_url(), PHP_URL_HOST );
	}

	private function confirm(): never {
		wp_die(
			sprintf(
				'<p>%s</p><p><a class="button" href="%s">%s</a></p>',
				esc_html__( 'Do you really want to log out?', 'kmd-auth' ),
				esc_url( $this->urls->logout_url() ),
				esc_html__( 'Log out', 'kmd-auth' )
			),
			esc_html__( 'Log out', 'kmd-auth' ),
			[ 'response' => 403 ]
		);
	}
}
