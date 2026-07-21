<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use WP_User;

/**
 * Current-user state. Login cookies themselves are set by `wp_signon()`;
 * this establishes the request-local current-user context and handles
 * logout.
 */
final class SessionService {

	public function establish( WP_User $user ): void {
		wp_set_current_user( $user->ID );
	}

	public function logout(): void {
		wp_logout();
	}

	public function current(): ?WP_User {
		$user = wp_get_current_user();

		return ( $user instanceof WP_User && $user->ID > 0 ) ? $user : null;
	}
}
