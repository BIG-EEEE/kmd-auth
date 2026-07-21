<?php

declare( strict_types = 1 );

namespace KMDAuth\Providers\Google;

/**
 * Normalized Google user profile — the only shape the rest of the plugin
 * ever sees, regardless of which raw Google endpoint a field came from.
 */
final class GoogleProfile {

	public function __construct(
		public readonly string $id,
		public readonly string $email,
		public readonly bool $email_verified,
		public readonly string $name,
		public readonly string $given_name,
		public readonly string $family_name,
		public readonly string $picture
	) {}

	/**
	 * @param array<string, mixed> $data merged tokeninfo + userinfo claims
	 */
	public static function from_array( array $data ): self {
		return new self(
			(string) ( $data['sub'] ?? $data['id'] ?? '' ),
			sanitize_email( (string) ( $data['email'] ?? '' ) ),
			self::to_bool( $data['email_verified'] ?? false ),
			sanitize_text_field( (string) ( $data['name'] ?? '' ) ),
			sanitize_text_field( (string) ( $data['given_name'] ?? '' ) ),
			sanitize_text_field( (string) ( $data['family_name'] ?? '' ) ),
			esc_url_raw( (string) ( $data['picture'] ?? '' ) )
		);
	}

	private static function to_bool( mixed $value ): bool {
		if ( is_bool( $value ) ) {
			return $value;
		}

		return in_array( strtolower( (string) $value ), [ '1', 'true' ], true );
	}
}
