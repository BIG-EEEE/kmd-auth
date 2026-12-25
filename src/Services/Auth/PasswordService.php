<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use KMDAuth\Core\Registrable;
use KMDAuth\Routing\UrlManager;
use KMDAuth\Settings\SettingsManager;
use WP_Error;
use WP_User;

/**
 * Wraps WordPress's native password-reset primitives
 * (`retrieve_password()`, `check_password_reset_key()`, `reset_password()`)
 * and redirects the reset email's link to our own `/reset-password` route
 * instead of `wp-login.php`.
 */
final class PasswordService implements Registrable {

	public function __construct( private readonly UrlManager $urls ) {}

	public function register(): void {
		add_filter( 'retrieve_password_message', [ $this, 'filter_message' ], 10, 4 );
	}

	public function filter_message( string $message, string $key, string $user_login, WP_User $user_data ): string {
		$reset_url = add_query_arg(
			[
				'key'   => $key,
				'login' => rawurlencode( $user_login ),
			],
			$this->urls->reset_password_url()
		);

		$message = sprintf(
			/* translators: 1: username, 2: site name, 3: reset URL. */
			__( "Someone has requested a password reset for the account \"%1\$s\" on %2\$s.\n\nIf this was you, click the link below to choose a new password:\n%3\$s\n\nIf you didn't request this, you can safely ignore this email.", 'kmd-auth' ),
			$user_login,
			$this->plain_brand_name(),
			$reset_url
		);

		return $message . $this->footer();
	}

	/**
	 * Site names are stored HTML-escaped, but this is a plain-text email.
	 */
	private function plain_brand_name(): string {
		$brand = (string) SettingsManager::get( 'general', 'brand_name', '' );

		return wp_specialchars_decode( '' !== $brand ? $brand : get_bloginfo( 'name' ), ENT_QUOTES );
	}

	/**
	 * The "Email Footer" settings. Links are stored one per line as
	 * `Label=URL`.
	 */
	private function footer(): string {
		$text  = (string) SettingsManager::get( 'email', 'footer_text', '' );
		$lines = '' !== $text ? [ $text ] : [];

		foreach ( preg_split( '/\R/', (string) SettingsManager::get( 'email', 'footer_links', '' ) ) as $line ) {
			[ $label, $url ] = array_map( 'trim', array_pad( explode( '=', $line, 2 ), 2, '' ) );

			if ( '' !== $label && '' !== $url ) {
				$lines[] = $label . ': ' . $url;
			}
		}

		return $lines ? "\n\n-- \n" . implode( "\n", $lines ) : '';
	}

	/**
	 * @return true|WP_Error
	 */
	public function send_reset_email( string $login ) {
		return retrieve_password( $login );
	}

	/**
	 * @return WP_User|WP_Error
	 */
	public function validate_reset_key( string $key, string $login ) {
		return check_password_reset_key( $key, $login );
	}

	public function reset( WP_User $user, string $new_password ): void {
		reset_password( $user, $new_password );
	}
}
