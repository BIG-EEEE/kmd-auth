<?php

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Composer's autoloader when it has been generated, otherwise a minimal
// PSR-4 equivalent — the plugin has no third-party dependencies, so a
// plain copy or a GitHub ZIP works without running `composer install`.
if ( is_file( __DIR__ . '/vendor/autoload.php' ) ) {
	require_once __DIR__ . '/vendor/autoload.php';
} else {
	spl_autoload_register(
		static function ( string $class ): void {
			if ( ! str_starts_with( $class, 'KMDAuth\\' ) ) {
				return;
			}

			$file = __DIR__ . '/src/' . str_replace( '\\', '/', substr( $class, strlen( 'KMDAuth\\' ) ) ) . '.php';

			if ( is_file( $file ) ) {
				require_once $file;
			}
		}
	);
}

require_once __DIR__ . '/includes/compat.php';
require_once __DIR__ . '/includes/class-kmd-auth-api.php';
