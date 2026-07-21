<?php

declare( strict_types = 1 );

namespace KMDAuth\Admin;

use KMDAuth\Config\Fields;
use KMDAuth\Core\Registrable;
use KMDAuth\Settings\SettingsManager;
use KMDAuth\Views\View;

final class SettingsPage implements Registrable {

	public function register(): void {
		add_action( 'admin_menu', [ $this, 'add_menu' ] );
	}

	public function add_menu(): void {
		add_options_page(
			__( 'KMD Auth', 'kmd-auth' ),
			__( 'KMD Auth', 'kmd-auth' ),
			'manage_options',
			'kmd-auth',
			[ $this, 'render_page' ]
		);
	}

	public function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$sections   = Fields::sections();
		$active_tab = sanitize_key( (string) ( $_GET['tab'] ?? 'general' ) );

		if ( ! isset( $sections[ $active_tab ] ) ) {
			$active_tab = 'general';
		}

		echo View::render( // phpcs:ignore -- view escapes its own output
			KMD_AUTH_PATH . 'templates/admin/settings.php',
			[
				'sections'   => $sections,
				'values'     => SettingsManager::all(),
				'active_tab' => $active_tab,
			]
		);
	}
}
