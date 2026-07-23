<?php
/**
 * Plugin Name:       KMD Auth
 * Plugin URI:        https://kwesimooredigital.com/kmd-auth
 * Description:       A premium, SaaS-grade authentication experience for WordPress — replaces login, register, and password recovery with a beautiful, modular UI.
 * Version:           1.0.0
 * Requires at least: 6.7
 * Requires PHP:      8.1
 * Author:            KMD
 * Author URI:        https://kwesimooredigital.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kmd-auth
 * Domain Path:       /languages
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KMD_AUTH_VERSION', '1.0.0' );
define( 'KMD_AUTH_FILE', __FILE__ );
define( 'KMD_AUTH_PATH', plugin_dir_path( __FILE__ ) );
define( 'KMD_AUTH_URL', plugin_dir_url( __FILE__ ) );
define( 'KMD_AUTH_BASENAME', plugin_basename( __FILE__ ) );

$kmd_auth_autoloader = KMD_AUTH_PATH . 'vendor/autoload.php';

if ( ! file_exists( $kmd_auth_autoloader ) ) {
	add_action(
		'admin_notices',
		static function (): void {
			printf(
				'<div class="notice notice-error"><p>%s</p></div>',
				esc_html__( 'KMD Auth cannot start: run "composer install" inside the plugin folder.', 'kmd-auth' )
			);
		}
	);
	return;
}

require_once KMD_AUTH_PATH . 'autoload.php';

register_activation_hook( __FILE__, [ \KMDAuth\Database\Installer::class, 'activate' ] );
register_deactivation_hook( __FILE__, [ \KMDAuth\Database\Installer::class, 'deactivate' ] );

\KMDAuth\Plugin::instance()->boot();
