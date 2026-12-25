<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use WP_Error;

/**
 * Field-level validation and friendly error copy. Nothing here talks to
 * WordPress's user tables — see UserService for that.
 */
final class ValidationService {

	/**
	 * @param array<string, mixed> $data
	 * @param array<string, mixed> $requirements
	 * @return array<string, string> field => message; empty if valid
	 */
	public function validate_registration( array $data, array $requirements ): array {
		$errors = [];

		if ( '' === trim( (string) ( $data['name'] ?? '' ) ) ) {
			$errors['name'] = __( 'Please enter your name.', 'kmd-auth' );
		}

		$email = (string) ( $data['email'] ?? '' );

		if ( '' === $email ) {
			$errors['email'] = __( 'Please enter your email.', 'kmd-auth' );
		} elseif ( ! is_email( $email ) ) {
			$errors['email'] = __( 'Please enter a valid email address.', 'kmd-auth' );
		}

		$password = (string) ( $data['password'] ?? '' );
		$confirm  = (string) ( $data['password_confirm'] ?? '' );

		if ( '' === $password ) {
			$errors['password'] = __( 'Please enter a password.', 'kmd-auth' );
		} else {
			$strength_errors = $this->password_strength_errors( $password, $requirements );

			if ( ! empty( $strength_errors ) ) {
				$errors['password'] = $strength_errors[0];
			}
		}

		if ( ! isset( $errors['password'] ) && $password !== $confirm ) {
			$errors['password_confirm'] = __( 'Passwords do not match.', 'kmd-auth' );
		}

		return $errors;
	}

	/**
	 * @param string               $password Slashed, as submitted.
	 * @param array<string, mixed> $requirements
	 * @return string[]
	 */
	public function password_strength_errors( string $password, array $requirements ): array {
		$errors   = [];
		$min      = (int) ( $requirements['password_min_length'] ?? 8 );
		$password = wp_unslash( $password );

		if ( strlen( $password ) < $min ) {
			$errors[] = sprintf(
				/* translators: %d: minimum password length. */
				__( 'Password must be at least %d characters.', 'kmd-auth' ),
				$min
			);
		}

		if ( ! empty( $requirements['password_require_number'] ) && ! preg_match( '/[0-9]/', $password ) ) {
			$errors[] = __( 'Password must include a number.', 'kmd-auth' );
		}

		if ( ! empty( $requirements['password_require_uppercase'] ) && ! preg_match( '/[A-Z]/', $password ) ) {
			$errors[] = __( 'Password must include an uppercase letter.', 'kmd-auth' );
		}

		return $errors;
	}

	public function describe_wp_error( WP_Error $error ): string {
		return match ( $error->get_error_code() ) {
			// One message for all three: telling them apart would reveal
			// which usernames and emails have an account.
			'invalid_username', 'invalid_email', 'incorrect_password' => __( 'Those sign-in details are incorrect.', 'kmd-auth' ),
			'existing_user_login'                                     => __( 'That username is already taken.', 'kmd-auth' ),
			'existing_user_email'                                     => __( 'That email is already registered.', 'kmd-auth' ),
			'invalidcombo', 'invalid_key', 'expired_key'              => __( 'This reset link is invalid or has expired.', 'kmd-auth' ),
			default                                                   => wp_strip_all_tags( $error->get_error_message() ),
		};
	}
}
