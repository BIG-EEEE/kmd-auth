<?php

declare( strict_types = 1 );

namespace KMDAuth\Admin;

use KMDAuth\Config\Fields;
use KMDAuth\Core\Registrable;
use KMDAuth\Settings\SettingsManager;
use KMDAuth\Views\View;

/**
 * Powers the admin's "no full page reload" experience: switching sidebar
 * sections and saving a settings tab both happen over AJAX. Every action
 * still requires `manage_options` + a nonce, same as the classic
 * options.php flow it sits alongside (that flow still works too, as a
 * no-JS fallback).
 */
final class AdminAjaxController implements Registrable {

	private const NON_FORM_TABS = [ 'pages', 'import_export', 'system_status', 'documentation', 'about' ];

	public function __construct( private readonly SettingsManager $settings ) {}

	public function register(): void {
		add_action( 'wp_ajax_kmd_auth_load_panel', [ $this, 'handle_load_panel' ] );
		add_action( 'wp_ajax_kmd_auth_save_settings', [ $this, 'handle_save_settings' ] );
	}

	public function handle_load_panel(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'You are not allowed to do this.', 'kmd-auth' ) ], 403 );
		}

		check_ajax_referer( 'kmd_auth_admin_nav', 'nonce' );

		$sections = Fields::sections();
		$tab      = sanitize_key( (string) ( $_POST['tab'] ?? 'dashboard' ) );
		$values   = SettingsManager::all();

		if ( 'dashboard' === $tab ) {
			$html = View::render(
				KMD_AUTH_PATH . 'templates/admin/partials/dashboard-content.php',
				[ 'values' => $values ]
			);
			$title = __( 'Dashboard', 'kmd-auth' );
		} else {
			if ( ! isset( $sections[ $tab ] ) ) {
				$tab = array_key_first( $sections );
			}

			$html = View::render(
				KMD_AUTH_PATH . 'templates/admin/partials/settings-content.php',
				[
					'sections'      => $sections,
					'values'        => $values,
					'active_tab'    => $tab,
					'is_custom_tab' => in_array( $tab, self::NON_FORM_TABS, true ),
				]
			);
			$title = $sections[ $tab ]['label'];
		}

		wp_send_json_success(
			[
				'html'  => $html,
				'title' => $title,
				'tab'   => $tab,
				'url'   => admin_url( 'admin.php?page=' . SettingsPage::MENU_SLUG . ( 'dashboard' === $tab ? '' : '-' . $tab ) ),
			]
		);
	}

	public function handle_save_settings(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'You are not allowed to do this.', 'kmd-auth' ) ], 403 );
		}

		check_ajax_referer( 'kmd_auth_save_settings', 'kmd_auth_save_nonce' );

		$submitted = $_POST['kmd_auth_options'] ?? [];

		if ( ! is_array( $submitted ) ) {
			wp_send_json_error( [ 'message' => __( 'Nothing to save.', 'kmd-auth' ) ] );
		}

		$error = $this->settings->save( wp_unslash( $submitted ) ); // phpcs:ignore -- sanitized inside SettingsManager::save()

		if ( '' !== $error ) {
			wp_send_json_error( [ 'message' => $error ] );
		}

		wp_send_json_success( [ 'message' => __( 'Settings saved.', 'kmd-auth' ) ] );
	}
}
