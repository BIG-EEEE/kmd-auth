<?php

declare( strict_types = 1 );

namespace KMDAuth\Admin;

use KMDAuth\Config\Defaults;
use KMDAuth\Core\Registrable;
use KMDAuth\Settings\SettingsManager;

/**
 * Export/import the entire `kmd_auth_options` option as JSON, plus a
 * reset-to-defaults action. No custom database tables to worry about —
 * everything the plugin stores lives in this one option.
 */
final class ImportExportController implements Registrable {

	public function register(): void {
		add_action( 'admin_post_kmd_auth_export', [ $this, 'handle_export' ] );
		add_action( 'admin_post_kmd_auth_import', [ $this, 'handle_import' ] );
		add_action( 'admin_post_kmd_auth_reset', [ $this, 'handle_reset' ] );
	}

	public function handle_export(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'kmd-auth' ) );
		}

		check_admin_referer( 'kmd_auth_export' );

		$payload = wp_json_encode( [ 'plugin' => 'kmd-auth', 'version' => KMD_AUTH_VERSION, 'settings' => SettingsManager::all() ], JSON_PRETTY_PRINT );

		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="kmd-auth-settings-' . gmdate( 'Y-m-d' ) . '.json"' );
		echo $payload; // phpcs:ignore -- JSON body, not HTML
		exit;
	}

	public function handle_import(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'kmd-auth' ) );
		}

		check_admin_referer( 'kmd_auth_import' );

		$redirect = add_query_arg( [ 'page' => SettingsPage::MENU_SLUG . '-import_export' ], admin_url( 'admin.php' ) );

		if ( empty( $_FILES['kmd_auth_import_file']['tmp_name'] ) || UPLOAD_ERR_OK !== ( $_FILES['kmd_auth_import_file']['error'] ?? UPLOAD_ERR_NO_FILE ) ) {
			wp_safe_redirect( add_query_arg( 'kmd_import_result', 'error', $redirect ) );
			exit;
		}

		$contents = file_get_contents( $_FILES['kmd_auth_import_file']['tmp_name'] );
		$decoded  = is_string( $contents ) ? json_decode( $contents, true ) : null;
		$settings = is_array( $decoded ) ? ( $decoded['settings'] ?? null ) : null;

		if ( ! is_array( $settings ) ) {
			wp_safe_redirect( add_query_arg( 'kmd_import_result', 'error', $redirect ) );
			exit;
		}

		$sanitized = array_replace_recursive( Defaults::all(), $settings );
		update_option( SettingsManager::OPTION_KEY, $sanitized );

		wp_safe_redirect( add_query_arg( 'kmd_import_result', 'success', $redirect ) );
		exit;
	}

	public function handle_reset(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'kmd-auth' ) );
		}

		check_admin_referer( 'kmd_auth_reset' );

		update_option( SettingsManager::OPTION_KEY, Defaults::all() );

		wp_safe_redirect(
			add_query_arg(
				[ 'page' => SettingsPage::MENU_SLUG . '-import_export', 'kmd_reset' => '1' ],
				admin_url( 'admin.php' )
			)
		);
		exit;
	}
}
