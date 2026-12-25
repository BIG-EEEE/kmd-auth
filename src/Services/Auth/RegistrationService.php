<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use KMDAuth\Settings\SettingsManager;
use WP_Error;
use WP_User;

/**
 * Creates native WordPress users via `wp_insert_user()`. Contains the
 * only registration business logic in the plugin.
 */
final class RegistrationService {

	public function __construct(
		private readonly UserService $users,
		private readonly ValidationService $validation,
		private readonly SessionService $sessions
	) {}

	/**
	 * @param array<string, mixed> $data Unslashed, except for the passwords.
	 * @return WP_User|WP_Error
	 */
	public function register( array $data ) {
		/**
		 * Fires before registration data is validated.
		 *
		 * @param array<string, mixed> $data Raw (already-sanitized) submitted fields.
		 */
		do_action( 'kmd_auth_before_register', $data );

		if ( ! (bool) SettingsManager::get( 'general', 'registration_enabled', true ) ) {
			return new WP_Error( 'registration_disabled', __( 'New account registration is currently closed.', 'kmd-auth' ) );
		}

		$requirements = SettingsManager::all()['security'];
		$errors       = $this->validation->validate_registration( $data, $requirements );

		$email = sanitize_email( (string) ( $data['email'] ?? '' ) );

		if ( ! isset( $errors['email'] ) && $this->users->email_exists( $email ) ) {
			$errors['email'] = __( 'That email is already registered.', 'kmd-auth' );
		}

		$generate = (bool) SettingsManager::get( 'general', 'generate_username_from_email', false );
		$username = trim( (string) ( $data['username'] ?? '' ) );

		if ( $generate || '' === $username ) {
			$username = '' !== $email ? $this->users->generate_username_from_email( $email ) : '';
		} elseif ( sanitize_user( $username, true ) !== $username || ! validate_username( $username ) ) {
			// Silently dropping characters would leave people with a
			// username that isn't the one they typed.
			$errors['username'] = __( 'Usernames can only contain letters, numbers, spaces, and . _ - @', 'kmd-auth' );
		} elseif ( ! isset( $errors['email'] ) && $this->users->username_exists( $username ) ) {
			$errors['username'] = __( 'That username is already taken.', 'kmd-auth' );
		}

		if ( ! empty( $errors ) ) {
			return new WP_Error( 'registration_invalid', __( 'Please fix the highlighted fields.', 'kmd-auth' ), $errors );
		}

		$role = (string) SettingsManager::get( 'general', 'default_role', 'subscriber' );

		$user = $this->users->create(
			[
				'username' => $username,
				'email'    => $email,
				'password' => (string) $data['password'],
				'name'     => sanitize_text_field( (string) ( $data['name'] ?? $username ) ),
			],
			$role
		);

		if ( is_wp_error( $user ) ) {
			return $user;
		}

		wp_new_user_notification( $user->ID );

		if ( (bool) SettingsManager::get( 'general', 'auto_login_after_register', true ) ) {
			$this->sessions->sign_in( $user );
		}

		/**
		 * Fires after a new account has been created.
		 *
		 * @param WP_User $user The newly created user.
		 */
		do_action( 'kmd_auth_after_register', $user );

		return $user;
	}
}
