<?php

declare( strict_types = 1 );

namespace KMDAuth\Config;

/**
 * Field schema used by the admin settings page to render each section.
 * Purely descriptive — rendering and persistence live elsewhere.
 */
final class Fields {

	/**
	 * @return array<string, array{label:string, fields:array<string, array<string, mixed>>}>
	 */
	public static function sections(): array {
		return [
			'general'    => [
				'label'  => __( 'General', 'kmd-auth' ),
				'fields' => [
					'brand_name'                    => [
						'type'  => 'text',
						'label' => __( 'Brand Name', 'kmd-auth' ),
					],
					'registration_enabled'          => [ 'type' => 'checkbox', 'label' => __( 'Registration Enabled', 'kmd-auth' ) ],
					'allow_username_login'          => [ 'type' => 'checkbox', 'label' => __( 'Allow Username Login', 'kmd-auth' ) ],
					'auto_login_after_register'     => [ 'type' => 'checkbox', 'label' => __( 'Auto Login After Registration', 'kmd-auth' ) ],
					'generate_username_from_email'  => [ 'type' => 'checkbox', 'label' => __( 'Generate Username From Email', 'kmd-auth' ) ],
					'default_role'                  => [
						'type'    => 'select',
						'label'   => __( 'Default Role For New Users', 'kmd-auth' ),
						'options' => [
							'subscriber'    => __( 'Subscriber', 'kmd-auth' ),
							'contributor'   => __( 'Contributor', 'kmd-auth' ),
							'author'        => __( 'Author', 'kmd-auth' ),
							'editor'        => __( 'Editor', 'kmd-auth' ),
							'administrator' => __( 'Administrator', 'kmd-auth' ),
						],
					],
				],
			],
			'routing'    => [
				'label'  => __( 'Routing', 'kmd-auth' ),
				'fields' => [
					'login_slug'           => [ 'type' => 'text', 'label' => __( 'Login Slug', 'kmd-auth' ) ],
					'register_slug'        => [ 'type' => 'text', 'label' => __( 'Register Slug', 'kmd-auth' ) ],
					'forgot_password_slug' => [ 'type' => 'text', 'label' => __( 'Forgot Password Slug', 'kmd-auth' ) ],
					'reset_password_slug'  => [ 'type' => 'text', 'label' => __( 'Reset Password Slug', 'kmd-auth' ) ],
					'logout_slug'          => [ 'type' => 'text', 'label' => __( 'Logout Slug', 'kmd-auth' ) ],
				],
			],
			'appearance' => [
				'label'  => __( 'Appearance', 'kmd-auth' ),
				'fields' => [
					'template'      => [
						'type'    => 'select',
						'label'   => __( 'Authentication Template', 'kmd-auth' ),
						'options' => [
							'split-screen'   => __( 'Split Screen (SocietyHub style)', 'kmd-auth' ),
							'glass-card'     => __( 'Centered Glass Card', 'kmd-auth' ),
							'minimal-mobile' => __( 'Minimal Mobile App', 'kmd-auth' ),
						],
					],
					'accent_color'  => [ 'type' => 'color', 'label' => __( 'Accent Color', 'kmd-auth' ) ],
					'border_radius' => [
						'type'    => 'select',
						'label'   => __( 'Border Radius', 'kmd-auth' ),
						'options' => [
							'sm' => __( 'Small', 'kmd-auth' ),
							'md' => __( 'Medium', 'kmd-auth' ),
							'lg' => __( 'Large', 'kmd-auth' ),
							'xl' => __( 'Extra Large', 'kmd-auth' ),
						],
					],
					'button_style'  => [
						'type'    => 'select',
						'label'   => __( 'Button Style', 'kmd-auth' ),
						'options' => [
							'solid'   => __( 'Solid', 'kmd-auth' ),
							'soft'    => __( 'Soft', 'kmd-auth' ),
							'outline' => __( 'Outline', 'kmd-auth' ),
						],
					],
					'dark_mode'     => [ 'type' => 'checkbox', 'label' => __( 'Dark Mode', 'kmd-auth' ) ],
					'animations'    => [ 'type' => 'checkbox', 'label' => __( 'Enable Animations', 'kmd-auth' ) ],
				],
			],
			'branding'   => [
				'label'  => __( 'Branding', 'kmd-auth' ),
				'fields' => [
					'logo_url' => [ 'type' => 'url', 'label' => __( 'Logo URL', 'kmd-auth' ) ],
				],
			],
			'oauth'      => [
				'label'  => __( 'OAuth', 'kmd-auth' ),
				'fields' => [
					'google'   => [ 'type' => 'oauth_group', 'label' => __( 'Google', 'kmd-auth' ) ],
					'facebook' => [ 'type' => 'oauth_group', 'label' => __( 'Facebook', 'kmd-auth' ) ],
					'apple'    => [ 'type' => 'oauth_group', 'label' => __( 'Apple', 'kmd-auth' ) ],
				],
			],
			'redirects'  => [
				'label'  => __( 'Redirects', 'kmd-auth' ),
				'fields' => [
					'redirect_wp_login'   => [ 'type' => 'checkbox', 'label' => __( 'Redirect wp-login.php', 'kmd-auth' ) ],
					'redirect_wp_admin'   => [ 'type' => 'checkbox', 'label' => __( 'Redirect wp-admin', 'kmd-auth' ) ],
					'login_redirect_url'  => [ 'type' => 'url', 'label' => __( 'Login Redirect URL', 'kmd-auth' ) ],
					'logout_redirect_url' => [ 'type' => 'url', 'label' => __( 'Logout Redirect URL', 'kmd-auth' ) ],
				],
			],
			'security'   => [
				'label'  => __( 'Security', 'kmd-auth' ),
				'fields' => [
					'rate_limit_enabled'         => [ 'type' => 'checkbox', 'label' => __( 'Enable Rate Limiting', 'kmd-auth' ) ],
					'max_attempts'               => [ 'type' => 'number', 'label' => __( 'Max Attempts', 'kmd-auth' ) ],
					'password_min_length'        => [ 'type' => 'number', 'label' => __( 'Minimum Password Length', 'kmd-auth' ) ],
					'password_require_number'    => [ 'type' => 'checkbox', 'label' => __( 'Require A Number', 'kmd-auth' ) ],
					'password_require_uppercase' => [ 'type' => 'checkbox', 'label' => __( 'Require An Uppercase Letter', 'kmd-auth' ) ],
				],
			],
			'advanced'   => [
				'label'  => __( 'Advanced', 'kmd-auth' ),
				'fields' => [
					'debug_mode' => [ 'type' => 'checkbox', 'label' => __( 'Debug Mode', 'kmd-auth' ) ],
				],
			],
		];
	}
}
