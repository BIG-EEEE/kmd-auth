<?php
/**
 * Developer-facing API facade. Deliberately global (not namespaced) so
 * `KMD_Auth::login(...)` reads the same way whether the calling code is
 * a theme's functions.php or another plugin — every method is a thin
 * pass-through to the same services the plugin's own controllers use,
 * so nothing here duplicates authentication logic.
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'KMD_Auth' ) ) {

	final class KMD_Auth {

		/**
		 * @return \WP_User|\WP_Error
		 */
		public static function login( string $login, string $password, bool $remember = false ) {
			return kmd_auth()->container()->get( \KMDAuth\Services\Auth\LoginService::class )->attempt( $login, $password, $remember );
		}

		public static function logout(): void {
			kmd_auth()->container()->get( \KMDAuth\Services\Auth\SessionService::class )->logout();
		}

		/**
		 * @param array<string, mixed> $data
		 * @return \WP_User|\WP_Error
		 */
		public static function register( array $data ) {
			return kmd_auth()->container()->get( \KMDAuth\Services\Auth\RegistrationService::class )->register( $data );
		}

		public static function is_logged_in(): bool {
			return kmd_is_logged_in();
		}

		public static function current_user(): ?\WP_User {
			return kmd_current_user();
		}

		/**
		 * Safe, validated redirect — thin wrapper around `wp_safe_redirect()`
		 * that also exits, matching every other redirect in the plugin.
		 */
		public static function redirect( string $url ): void {
			wp_safe_redirect( $url );
			exit;
		}

		/**
		 * Renders any auth form outside of a shortcode/widget/block —
		 * the same engine those surfaces use.
		 *
		 * @param array<string, mixed> $args template, redirect, class
		 */
		public static function render( string $mode, array $args = [] ): string {
			return kmd_auth()->container()->get( \KMDAuth\Shortcodes\ShortcodeManager::class )
				->render_instance( array_merge( [ 'mode' => $mode ], $args ) );
		}

		/**
		 * Markup for a button that opens the auth popup — requires
		 * "Enable Auth Popup" to be on in Frontend Integration settings.
		 */
		public static function popup( string $mode = 'login', string $label = '' ): string {
			$label = '' !== $label ? $label : ucfirst( $mode );

			return sprintf(
				'<button type="button" class="kmd-btn kmd-btn--primary" data-kmd-auth="%s">%s</button>',
				esc_attr( $mode ),
				esc_html( $label )
			);
		}
	}
}
