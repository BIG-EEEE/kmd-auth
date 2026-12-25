<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use WP_Error;
use WP_User;

/**
 * User lookup and creation, entirely through `wp_users`/`wp_usermeta` via
 * native WordPress APIs — no direct database access.
 */
final class UserService {

	public function find_by_login_or_email( string $login ): ?WP_User {
		$user = is_email( $login ) ? get_user_by( 'email', $login ) : get_user_by( 'login', $login );

		return $user instanceof WP_User ? $user : null;
	}

	/**
	 * Generic meta lookup — used by OAuth providers to match an existing
	 * account by e.g. `kmd_google_id`, without any provider-specific code
	 * living in this class.
	 */
	public function find_by_meta( string $meta_key, string $meta_value ): ?WP_User {
		$users = get_users(
			[
				'meta_key'   => $meta_key,
				'meta_value' => $meta_value,
				'number'     => 1,
			]
		);

		return ( $users[0] ?? null ) instanceof WP_User ? $users[0] : null;
	}

	public function username_exists( string $username ): bool {
		return false !== username_exists( $username );
	}

	public function email_exists( string $email ): bool {
		return false !== email_exists( $email );
	}

	public function generate_username_from_email( string $email ): string {
		$local = strstr( $email, '@', true );
		$base  = sanitize_user( $local ?: $email, true );
		$base  = '' !== $base ? $base : 'user';

		$username = $base;
		$suffix   = 1;

		while ( $this->username_exists( $username ) ) {
			$username = $base . $suffix;
			++$suffix;
		}

		return $username;
	}

	/**
	 * @param array{username:string, email:string, password:string, name:string} $data
	 * @return WP_User|WP_Error
	 */
	public function create( array $data, string $role ) {
		$user_id = wp_insert_user(
			[
				'user_login'   => $data['username'],
				'user_email'   => $data['email'],
				'user_pass'    => $data['password'],
				'display_name' => wp_slash( '' !== $data['name'] ? $data['name'] : $data['username'] ),
				'role'         => $role,
			]
		);

		if ( is_wp_error( $user_id ) ) {
			return $user_id;
		}

		return get_user_by( 'id', $user_id );
	}
}
