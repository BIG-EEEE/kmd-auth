<?php

declare( strict_types = 1 );

namespace KMDAuth\Database;

use KMDAuth\Settings\SettingsManager;

/**
 * Opt-in creation of real WordPress pages containing KMD Auth Gutenberg
 * blocks — needed only so a page builder (Elementor, etc.) has an actual
 * page to attach to. The plugin's own /login, /register, etc. routes are
 * virtual and never require these pages to exist.
 */
final class PageInstaller {

	private const PAGES = [
		'login_page_id'    => [ 'title' => 'Login', 'slug' => 'kmd-login', 'block' => 'kmd-auth/login' ],
		'register_page_id' => [ 'title' => 'Register', 'slug' => 'kmd-register', 'block' => 'kmd-auth/register' ],
		'forgot_page_id'   => [ 'title' => 'Forgot Password', 'slug' => 'kmd-forgot-password', 'block' => 'kmd-auth/auth' ],
	];

	/**
	 * @return array<string, int> the same keys as Config\Defaults's 'pages' section
	 */
	public function create_pages(): array {
		$stored = SettingsManager::all()['pages'];
		$result = [];

		foreach ( self::PAGES as $option_key => $page ) {
			$existing_id = (int) ( $stored[ $option_key ] ?? 0 );

			if ( $existing_id > 0 && ! in_array( get_post_status( $existing_id ), [ false, 'trash' ], true ) ) {
				$result[ $option_key ] = $existing_id;
				continue;
			}

			$content = 'kmd-auth/auth' === $page['block']
				? '<!-- wp:kmd-auth/auth {"mode":"forgot"} /-->'
				: '<!-- wp:' . $page['block'] . ' /-->';

			$post_id = wp_insert_post(
				[
					'post_title'   => $page['title'],
					'post_name'    => $page['slug'],
					'post_content' => $content,
					'post_status'  => 'publish',
					'post_type'    => 'page',
				]
			);

			$result[ $option_key ] = is_wp_error( $post_id ) ? 0 : $post_id;
		}

		$options           = get_option( SettingsManager::OPTION_KEY, [] );
		$options           = is_array( $options ) ? $options : [];
		$options['pages']  = array_merge( $stored, $result );
		update_option( SettingsManager::OPTION_KEY, $options );

		return $result;
	}
}
