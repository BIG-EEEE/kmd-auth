<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use KMDAuth\Core\Registrable;
use KMDAuth\Settings\SettingsManager;
use WP_Error;
use WP_User;

/**
 * Authenticates credentials against native WordPress users via
 * `wp_signon()`. Contains the only authentication logic in the plugin —
 * controllers call this, never WordPress APIs directly.
 */
final class LoginService implements Registrable {

	public function __construct( private readonly SessionService $sessions ) {}

	public function register(): void {
		// After core's own checks (20–99), so a disabled account is only
		// revealed to someone who knows its password — and is refused on
		// wp-login.php and XML-RPC too, not just on our own form.
		add_filter( 'authenticate', [ $this, 'reject_disabled' ], 100 );
	}

	/**
	 * @param WP_User|WP_Error|null $user
	 * @return WP_User|WP_Error|null
	 */
	public function reject_disabled( $user ) {
		if ( $user instanceof WP_User && $this->is_disabled( $user ) ) {
			return new WP_Error( 'account_disabled', __( 'This account has been disabled.', 'kmd-auth' ) );
		}

		return $user;
	}

	public function is_disabled( WP_User $user ): bool {
		/**
		 * Lets a site owner disable a specific account without deleting it.
		 *
		 * @param bool    $disabled Whether the account may not sign in.
		 * @param WP_User $user     The account being signed in to.
		 */
		return (bool) apply_filters( 'kmd_auth_user_is_disabled', false, $user );
	}

	/**
	 * @param string $password Slashed, like `wp_signon()` itself expects.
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

		if ( ! is_email( $login ) && ! (bool) SettingsManager::get( 'general', 'allow_username_login', true ) ) {
			return new WP_Error( 'username_login_disabled', __( 'Please sign in with your email address.', 'kmd-auth' ) );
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
