<?php

declare( strict_types = 1 );

namespace KMDAuth\Admin;

use KMDAuth\Core\Registrable;

/**
 * Admin assets are lazy-loaded onto the KMD Auth settings screen only.
 */
final class Assets implements Registrable {

	public function register(): void {
		add_action( 'admin_enqueue_scripts', [ $this, 'maybe_enqueue' ] );
	}

	public function maybe_enqueue( string $hook ): void {
		if ( 'settings_page_kmd-auth' !== $hook ) {
			return;
		}

		wp_enqueue_style( 'kmd-auth-admin', KMD_AUTH_URL . 'assets/css/admin.css', [], KMD_AUTH_VERSION );
		wp_enqueue_script( 'kmd-auth-admin', KMD_AUTH_URL . 'assets/js/admin.js', [], KMD_AUTH_VERSION, true );

		wp_localize_script(
			'kmd-auth-admin',
			'KMDAuthAdminConfig',
			[ 'ajaxUrl' => admin_url( 'admin-ajax.php' ) ]
		);
	}
}
