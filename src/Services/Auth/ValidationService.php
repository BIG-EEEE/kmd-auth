<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Auth;

use WP_Error;

/**
 * Field-level validation and friendly error copy. Nothing here talks to
 * WordPress's user tables — see UserService for that.
 */
final class ValidationService {

	private const ERROR_COPY = [
		'invalid_username'      => "We couldn't find an account with those details.",
		'invalid_email'         => "We couldn't find an account with those details.",
		'incorrect_password'    => 'That password is incorrect.',
		'empty_username'        => 'Please enter your email or username.',
		'empty_password'        => 'Please enter your password.',
		'account_disabled'      => 'This account has been disabled.',
		'existing_user_login'   => 'That username is already taken.',
		'existing_user_email'   => 'That email is already registered.',
		'registration_disabled' => 'New account registration is currently closed.',
		'registration_invalid'  => 'Please fix the highlighted fields.',
		'invalidcombo'          => 'This reset link is invalid or has expired.',
		'invalid_key'           => 'This reset link is invalid or has expired.',
		'expiredkey'            => 'This reset link is invalid or has expired.',
	];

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
	 * @param array<string, mixed> $requirements
	 * @return string[]
	 */
	public function password_strength_errors( string $password, array $requirements ): array {
		$errors = [];
		$min    = (int) ( $requirements['password_min_length'] ?? 8 );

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
		$code = $error->get_error_code();

		if ( isset( self::ERROR_COPY[ $code ] ) ) {
			return __( self::ERROR_COPY[ $code ], 'kmd-auth' );
		}

		return wp_strip_all_tags( $error->get_error_message() );
	}
}
