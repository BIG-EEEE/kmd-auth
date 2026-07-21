<?php

declare( strict_types = 1 );

namespace KMDAuth\Utils;

final class Utils {

	/**
	 * @param array<string, mixed> $array
	 */
	public static function array_get( array $array, string $key, mixed $default = null ): mixed {
		return array_key_exists( $key, $array ) ? $array[ $key ] : $default;
	}

	public static function slug( string $value ): string {
		return trim( sanitize_title( $value ), '/' );
	}
}
