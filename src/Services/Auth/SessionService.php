<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use WP_User;

/**
 * Establishes and ends sessions. `wp_signon()` sets its own login cookie;
 * the flows that never go through it (auto-login after registration,
 * Google) use `sign_in()` instead.
 */
final class SessionService {

	/**
	 * Signs in a user whose identity has already been proven, mirroring
	 * what `wp_signon()` does after checking a password.
	 */
	public function sign_in( WP_User $user, bool $remember = false ): void {
		wp_set_auth_cookie( $user->ID, $remember );
		wp_set_current_user( $user->ID );

		/** This action is documented in wp-includes/user.php */
		do_action( 'wp_login', $user->user_login, $user );
	}

	/**
	 * Makes the user current for the rest of this request only.
	 */
	public function establish( WP_User $user ): void {
		wp_set_current_user( $user->ID );
	}

	public function logout(): void {
		$user = $this->current();

		/**
		 * Fires before the current user is logged out.
		 *
		 * @param WP_User|null $user The user being logged out, if any.
		 */
		do_action( 'kmd_auth_before_logout', $user );

		wp_logout();

		/**
		 * Fires after logout.
		 *
		 * @param WP_User|null $user The user who was just logged out, if any.
		 */
		do_action( 'kmd_auth_after_logout', $user );
	}

	public function current(): ?WP_User {
		$user = wp_get_current_user();

		return ( $user instanceof WP_User && $user->ID > 0 ) ? $user : null;
	}
}
