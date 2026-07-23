<?php

declare( strict_types = 1 );

namespace KMDAuth\Admin;

use KMDAuth\Config\Fields;
use KMDAuth\Core\Registrable;
use KMDAuth\Settings\SettingsManager;
use KMDAuth\Views\View;

/**
 * One settings page, one rendering path, one tab per Config\Fields
 * section. Every section still gets its own real, bookmarkable admin
 * page/slug — but none of them clutter WordPress's own hover flyout menu.
 * Navigation between them happens inside the page itself (see
 * templates/admin/partials/sidebar.php), the way a premium plugin's own
 * app shell would do it, with a single clean "KMD Auth" entry in the
 * WordPress admin menu.
 */
final class SettingsPage implements Registrable {

	public const MENU_SLUG = 'kmd-auth';

	private const NON_FORM_TABS = [ 'pages', 'import_export', 'system_status', 'documentation', 'about' ];

	public const NAV_ICONS = [
		'dashboard'      => 'dashicons-analytics',
		'templates'      => 'dashicons-art',
		'general'        => 'dashicons-lock',
		'routing'        => 'dashicons-admin-links',
		'appearance'     => 'dashicons-admin-appearance',
		'branding'       => 'dashicons-star-filled',
		'wording'        => 'dashicons-editor-textcolor',
		'marketing'      => 'dashicons-megaphone',
		'oauth'          => 'dashicons-share',
		'email'          => 'dashicons-email',
		'pages'          => 'dashicons-admin-page',
		'redirects'      => 'dashicons-randomize',
		'frontend'       => 'dashicons-layout',
		'security'       => 'dashicons-shield',
		'advanced'       => 'dashicons-admin-settings',
		'import_export'  => 'dashicons-migrate',
		'system_status'  => 'dashicons-heart',
		'documentation'  => 'dashicons-book',
		'about'          => 'dashicons-info-outline',
	];

	public function register(): void {
		add_action( 'admin_menu', [ $this, 'add_menu' ] );
		add_action( 'admin_head', [ $this, 'hide_submenu_clutter' ] );
	}

	public function add_menu(): void {
		add_menu_page(
			__( 'KMD Auth', 'kmd-auth' ),
			__( 'KMD Auth', 'kmd-auth' ),
			'manage_options',
			self::MENU_SLUG,
			[ $this, 'render_dashboard' ],
			$this->menu_icon(),
			65
		);

		add_submenu_page(
			self::MENU_SLUG,
			__( 'Dashboard', 'kmd-auth' ),
			__( 'Dashboard', 'kmd-auth' ),
			'manage_options',
			self::MENU_SLUG,
			[ $this, 'render_dashboard' ]
		);

		foreach ( Fields::sections() as $key => $section ) {
			add_submenu_page(
				self::MENU_SLUG,
				$section['label'],
				$section['label'],
				'manage_options',
				self::MENU_SLUG . '-' . $key,
				[ $this, 'render_page' ]
			);
		}
	}

	/**
	 * Every page above is a real, directly linkable admin page (needed
	 * for the in-app sidebar and for bookmarking) — but WordPress's own
	 * hover flyout only needs to show the one top-level entry.
	 */
	/**
	 * Every page is still fully registered (WordPress's own capability
	 * check for a page relies on it being present in $submenu — actually
	 * removing entries there 403s the page, it doesn't just hide it), so
	 * this only visually collapses the hover flyout down to the single
	 * top-level "KMD Auth" link. Real navigation between sections lives
	 * inside the page itself (see templates/admin/partials/sidebar.php).
	 */
	public function hide_submenu_clutter(): void {
		// Applies everywhere in wp-admin — the flyout should collapse to a
		// single link whether you're hovering it from the Dashboard, Posts,
		// or a KMD Auth screen itself.
		?>
		<style>
			#toplevel_page_kmd-auth .wp-submenu { display: none !important; }
		</style>
		<?php
	}

	/**
	 * A neutral shield glyph, encoded inline so the menu icon needs no
	 * extra HTTP request or bundled image file.
	 */
	private function menu_icon(): string {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#a7aaad" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg>';

		return 'data:image/svg+xml;base64,' . base64_encode( $svg );
	}

	public function render_dashboard(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		echo View::render( // phpcs:ignore -- view escapes its own output
			KMD_AUTH_PATH . 'templates/admin/dashboard.php',
			[
				'values'       => SettingsManager::all(),
				'sections'     => Fields::sections(),
				'active_tab'   => 'dashboard',
			]
		);
	}

	public function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$sections   = Fields::sections();
		$page_slug  = sanitize_key( (string) ( $_GET['page'] ?? '' ) );
		$active_tab = str_starts_with( $page_slug, self::MENU_SLUG . '-' )
			? substr( $page_slug, strlen( self::MENU_SLUG . '-' ) )
			: 'templates';

		if ( ! isset( $sections[ $active_tab ] ) ) {
			$active_tab = array_key_first( $sections );
		}

		echo View::render( // phpcs:ignore -- view escapes its own output
			KMD_AUTH_PATH . 'templates/admin/settings.php',
			[
				'sections'      => $sections,
				'values'        => SettingsManager::all(),
				'active_tab'    => $active_tab,
				'is_custom_tab' => in_array( $active_tab, self::NON_FORM_TABS, true ),
			]
		);
	}
}
