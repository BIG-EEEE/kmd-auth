<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use KMDAuth\Settings\SettingsManager;
use WP_Error;
use WP_User;

/**
 * Authenticates credentials against native WordPress users via
 * `wp_signon()`. Contains the only authentication logic in the plugin —
 * controllers call this, never WordPress APIs directly.
 */
final class LoginService {

	public function __construct( private readonly SessionService $sessions ) {}

	/**
	 * @return WP_User|WP_Error
	 */
	public function attempt( string $login, string $password, bool $remember ) {
		$login = trim( $login );

		/**
		 * Fires before a login attempt is validated.
		 *
		 * @param string $login The submitted username or email.
		 */
		do_action( 'kmd_auth_before_login', $login );

		if ( '' === $login ) {
			return new WP_Error( 'empty_username', __( 'Please enter your email or username.', 'kmd-auth' ) );
		}

		if ( '' === $password ) {
			return new WP_Error( 'empty_password', __( 'Please enter your password.', 'kmd-auth' ) );
		}

		$is_email = is_email( $login );

		if ( ! $is_email && ! (bool) SettingsManager::get( 'general', 'allow_username_login', true ) ) {
			return new WP_Error( 'invalid_username', __( 'Please sign in with your email address.', 'kmd-auth' ) );
		}

		$existing_user = $is_email ? get_user_by( 'email', $login ) : get_user_by( 'login', $login );

		/**
		 * Lets a site owner (or a future milestone) disable a specific
		 * account without deleting it.
		 */
		if ( $existing_user instanceof WP_User && apply_filters( 'kmd_auth_user_is_disabled', false, $existing_user ) ) {
			return new WP_Error( 'account_disabled', __( 'This account has been disabled.', 'kmd-auth' ) );
		}

		$result = wp_signon(
			[
				'user_login'    => $login,
				'user_password' => $password,
				'remember'      => $remember,
			],
			is_ssl()
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		$this->sessions->establish( $result );

		/**
		 * Fires after a successful login, once the session is established.
		 *
		 * @param WP_User $result The user who just signed in.
		 */
		do_action( 'kmd_auth_after_login', $result );

		return $result;
	}
}
