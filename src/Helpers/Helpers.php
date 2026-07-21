<?php

declare( strict_types = 1 );

namespace KMDAuth\Helpers;

use KMDAuth\Settings\SettingsManager;

final class Helpers {

	public static function asset_url( string $path ): string {
		return KMD_AUTH_URL . ltrim( $path, '/' );
	}

	public static function option( string $section, string $key, mixed $default = null ): mixed {
		return SettingsManager::get( $section, $key, $default );
	}
}
