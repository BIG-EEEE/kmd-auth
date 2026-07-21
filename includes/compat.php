<?php
/**
 * Procedural helpers that don't belong on a PSR-4 class.
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kmd_auth' ) ) {
	/**
	 * Global accessor for the plugin's composition root.
	 */
	function kmd_auth(): \KMDAuth\Plugin {
		return \KMDAuth\Plugin::instance();
	}
}
