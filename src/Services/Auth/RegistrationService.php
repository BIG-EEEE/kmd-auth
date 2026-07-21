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
	 * @param array<string, mixed> $data
	 * @return WP_User|WP_Error
	 */
	public function register( array $data ) {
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
		$username = sanitize_user( (string) ( $data['username'] ?? '' ), true );

		if ( $generate || '' === $username ) {
			$username = '' !== $email ? $this->users->generate_username_from_email( $email ) : '';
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
			$this->sessions->establish( $user );
		}

		return $user;
	}
}
