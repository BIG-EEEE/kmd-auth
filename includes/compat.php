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

if ( ! function_exists( 'kmd_is_logged_in' ) ) {
	/**
	 * Thin, branded wrapper for template authors and (future) Elementor
	 * dynamic conditions — intentionally just a pass-through to core.
	 */
	function kmd_is_logged_in(): bool {
		return is_user_logged_in();
	}
}

if ( ! function_exists( 'kmd_current_user' ) ) {
	function kmd_current_user(): ?\WP_User {
		$user = wp_get_current_user();

		return ( $user instanceof \WP_User && $user->ID > 0 ) ? $user : null;
	}
}

if ( ! function_exists( 'kmd_user_can' ) ) {
	function kmd_user_can( string $capability ): bool {
		return current_user_can( $capability );
	}
}
