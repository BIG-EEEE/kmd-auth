<?php

declare( strict_types = 1 );

namespace KMDAuth\Views;

/**
 * Renders a PHP template file into a string, with `$data` extracted into
 * local scope.
 */
final class View {

	/**
	 * @param array<string, mixed> $data
	 */
	public static function render( string $path, array $data = [] ): string {
		if ( ! is_file( $path ) ) {
			return '';
		}

		extract( $data, EXTR_SKIP );

		ob_start();
		include $path;

		return (string) ob_get_clean();
	}
}
