<?php

declare( strict_types = 1 );

namespace KMDAuth\Admin;

use KMDAuth\Core\Registrable;

/**
 * Admin assets are lazy-loaded onto KMD Auth's own admin screens only —
 * every one of our page hook suffixes contains "kmd-auth" (the top-level
 * menu slug), whether it's the dashboard, a settings tab, or a submenu.
 */
final class Assets implements Registrable {

	public function register(): void {
		add_action( 'admin_enqueue_scripts', [ $this, 'maybe_enqueue' ] );
	}

	public function maybe_enqueue( string $hook ): void {
		if ( ! str_contains( $hook, SettingsPage::MENU_SLUG ) ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'kmd-auth-admin', KMD_AUTH_URL . 'assets/css/admin.css', [], KMD_AUTH_VERSION );
		wp_enqueue_script( 'kmd-auth-admin', KMD_AUTH_URL . 'assets/js/admin.js', [ 'jquery' ], KMD_AUTH_VERSION, true );

		wp_localize_script(
			'kmd-auth-admin',
			'KMDAuthAdminConfig',
			[
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'navNonce' => wp_create_nonce( 'kmd_auth_admin_nav' ),
			]
		);
	}
}
