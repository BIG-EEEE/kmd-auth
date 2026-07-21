<?php

declare( strict_types = 1 );

namespace KMDAuth\Config;

/**
 * Default values for every settings section. This is the single source of
 * truth for the shape of the `kmd_auth_options` option.
 */
final class Defaults {

	/**
	 * @return array<string, array<string, mixed>>
	 */
	public static function all(): array {
		return [
			'general'   => [
				'brand_name'                  => get_bloginfo( 'name' ),
				'registration_enabled'        => true,
				'default_role'                => 'subscriber',
				'auto_login_after_register'   => true,
				'allow_username_login'        => true,
				'generate_username_from_email' => false,
			],
			'routing'   => [
				'login_slug'           => 'login',
				'register_slug'        => 'register',
				'forgot_password_slug' => 'forgot-password',
				'reset_password_slug'  => 'reset-password',
				'logout_slug'          => 'logout',
			],
			'appearance' => [
				'template'      => 'split-screen',
				'accent_color'  => '#6366f1',
				'border_radius' => 'lg',
				'button_style'  => 'solid',
				'dark_mode'     => false,
				'animations'    => true,
			],
			'branding'  => [
				'logo_url' => '',
			],
			'oauth'     => [
				'google'   => [
					'enabled'       => false,
					'client_id'     => '',
					'client_secret' => '',
				],
				'facebook' => [
					'enabled'       => false,
					'client_id'     => '',
					'client_secret' => '',
				],
				'apple'    => [
					'enabled'       => false,
					'client_id'     => '',
					'client_secret' => '',
				],
			],
			'redirects' => [
				'redirect_wp_login'   => false,
				'redirect_wp_admin'   => true,
				'login_redirect_url'  => admin_url(),
				'logout_redirect_url' => home_url( '/' ),
			],
			'security'  => [
				'rate_limit_enabled'         => true,
				'max_attempts'               => 5,
				'password_min_length'        => 8,
				'password_require_number'    => true,
				'password_require_uppercase' => false,
			],
			'advanced'  => [
				'debug_mode' => false,
			],
		];
	}
}
