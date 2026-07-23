<?php

declare( strict_types = 1 );

namespace KMDAuth\Config;

/**
 * Field schema used by the admin settings page to render each section.
 * Purely descriptive — rendering and persistence live elsewhere. Adding a
 * section here automatically gets a submenu item (see Admin\SettingsPage)
 * and a tab in the shared settings template — there is deliberately only
 * one settings-rendering code path for every section.
 */
final class Fields {

	/**
	 * @return array<string, array{label:string, menu_label?:string, fields:array<string, array<string, mixed>>}>
	 */
	public static function sections(): array {
		return [
			'templates'  => [
				'label'  => __( 'Templates', 'kmd-auth' ),
				'fields' => [
					'active_template' => [
						'type'    => 'select',
						'label'   => __( 'Authentication Template', 'kmd-auth' ),
						'options' => [
							'split-screen'      => __( 'Template 1 — Modern Split Screen', 'kmd-auth' ),
							'split-testimonial' => __( 'Template 2 — Split Testimonial', 'kmd-auth' ),
							'split-aurora'      => __( 'Template 3 — Aurora Serif', 'kmd-auth' ),
						],
					],
				],
			],
			'general'    => [
				'label'  => __( 'Authentication', 'kmd-auth' ),
				'fields' => [
					'brand_name'                    => [ 'type' => 'text', 'label' => __( 'Brand Name', 'kmd-auth' ) ],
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
					'logo_url'       => [ 'type' => 'media', 'label' => __( 'Logo (default)', 'kmd-auth' ) ],
					'light_logo_url' => [ 'type' => 'media', 'label' => __( 'Light-Background Logo', 'kmd-auth' ) ],
					'dark_logo_url'  => [ 'type' => 'media', 'label' => __( 'Dark-Background Logo', 'kmd-auth' ) ],
					'favicon_url'    => [ 'type' => 'media', 'label' => __( 'Favicon', 'kmd-auth' ) ],
					'support_email'  => [ 'type' => 'email', 'label' => __( 'Support Email', 'kmd-auth' ) ],
					'support_url'    => [ 'type' => 'url', 'label' => __( 'Support URL', 'kmd-auth' ) ],
					'docs_url'       => [ 'type' => 'url', 'label' => __( 'Documentation URL', 'kmd-auth' ) ],
					'footer_text'    => [ 'type' => 'text', 'label' => __( 'Footer Text', 'kmd-auth' ) ],
					'copyright_text' => [ 'type' => 'text', 'label' => __( 'Copyright Text', 'kmd-auth' ) ],
				],
			],
			'wording'    => [
				'label'  => __( 'Wording', 'kmd-auth' ),
				'fields' => [
					'login_heading'          => [ 'type' => 'text', 'label' => __( 'Login Heading', 'kmd-auth' ) ],
					'login_subheading'       => [ 'type' => 'text', 'label' => __( 'Login Subheading', 'kmd-auth' ) ],
					'register_heading'       => [ 'type' => 'text', 'label' => __( 'Register Heading', 'kmd-auth' ) ],
					'register_subheading'    => [ 'type' => 'text', 'label' => __( 'Register Subheading', 'kmd-auth' ) ],
					'forgot_heading'         => [ 'type' => 'text', 'label' => __( 'Forgot Password Heading', 'kmd-auth' ) ],
					'forgot_subheading'      => [ 'type' => 'text', 'label' => __( 'Forgot Password Subheading', 'kmd-auth' ) ],
					'reset_heading'          => [ 'type' => 'text', 'label' => __( 'Reset Password Heading', 'kmd-auth' ) ],
					'reset_subheading'       => [ 'type' => 'text', 'label' => __( 'Reset Password Subheading', 'kmd-auth' ) ],
					'sign_in_button'         => [ 'type' => 'text', 'label' => __( 'Sign In Button Label', 'kmd-auth' ) ],
					'create_account_button'  => [ 'type' => 'text', 'label' => __( 'Create Account Button Label', 'kmd-auth' ) ],
					'send_reset_link_button' => [ 'type' => 'text', 'label' => __( 'Send Reset Link Button Label', 'kmd-auth' ) ],
					'reset_password_button'  => [ 'type' => 'text', 'label' => __( 'Reset Password Button Label', 'kmd-auth' ) ],
				],
			],
			'marketing'  => [
				'label'  => __( 'Marketing Panel', 'kmd-auth' ),
				'fields' => [
					'heading'            => [ 'type' => 'text', 'label' => __( 'Heading', 'kmd-auth' ) ],
					'subheading'         => [ 'type' => 'text', 'label' => __( 'Subheading', 'kmd-auth' ) ],
					'description'        => [ 'type' => 'textarea', 'label' => __( 'Description', 'kmd-auth' ) ],
					'background_image'   => [ 'type' => 'media', 'label' => __( 'Background Image', 'kmd-auth' ) ],
					'background_color'   => [ 'type' => 'color', 'label' => __( 'Background Color', 'kmd-auth' ) ],
					'gradient_start'     => [ 'type' => 'color', 'label' => __( 'Gradient Start', 'kmd-auth' ) ],
					'gradient_end'       => [ 'type' => 'color', 'label' => __( 'Gradient End', 'kmd-auth' ) ],
					'overlay_opacity'    => [ 'type' => 'number', 'label' => __( 'Overlay Opacity (0-100)', 'kmd-auth' ) ],
					'illustration_image' => [ 'type' => 'media', 'label' => __( 'Illustration Image', 'kmd-auth' ) ],
					'hero_image'         => [ 'type' => 'media', 'label' => __( 'Hero Image', 'kmd-auth' ) ],
					'testimonial_quote'  => [ 'type' => 'textarea', 'label' => __( 'Testimonial Quote', 'kmd-auth' ) ],
					'testimonial_name'   => [ 'type' => 'text', 'label' => __( 'Testimonial Name', 'kmd-auth' ) ],
					'testimonial_role'   => [ 'type' => 'text', 'label' => __( 'Testimonial Role', 'kmd-auth' ) ],
					'testimonial_avatar' => [ 'type' => 'media', 'label' => __( 'Testimonial Avatar', 'kmd-auth' ) ],
					'logos_label'        => [ 'type' => 'text', 'label' => __( 'Logo Strip Label', 'kmd-auth' ) ],
					'logos'              => [ 'type' => 'textarea', 'label' => __( 'Logo Strip (one per line)', 'kmd-auth' ) ],
					'cta_title'          => [ 'type' => 'text', 'label' => __( 'CTA Title', 'kmd-auth' ) ],
					'cta_description'    => [ 'type' => 'textarea', 'label' => __( 'CTA Description', 'kmd-auth' ) ],
					'cta_button_text'    => [ 'type' => 'text', 'label' => __( 'CTA Button Text', 'kmd-auth' ) ],
					'cta_button_link'    => [ 'type' => 'url', 'label' => __( 'CTA Button Link', 'kmd-auth' ) ],
					'slides'             => [
						'type'        => 'textarea',
						'label'       => __( 'Slides', 'kmd-auth' ),
						'description' => __( 'One per line: Title::Description::icon — icon is one of users, shield, sparkles.', 'kmd-auth' ),
					],
					'footer_text'        => [ 'type' => 'text', 'label' => __( 'Footer Text', 'kmd-auth' ) ],
				],
			],
			'oauth'      => [
				'label'  => __( 'Social Login', 'kmd-auth' ),
				'fields' => [
					'google'   => [ 'type' => 'oauth_group', 'label' => __( 'Google', 'kmd-auth' ) ],
					'facebook' => [ 'type' => 'oauth_group', 'label' => __( 'Facebook', 'kmd-auth' ) ],
					'apple'    => [ 'type' => 'oauth_group', 'label' => __( 'Apple', 'kmd-auth' ) ],
				],
			],
			'email'      => [
				'label'  => __( 'Emails', 'kmd-auth' ),
				'fields' => [
					'sender_name'  => [ 'type' => 'text', 'label' => __( 'Sender Name', 'kmd-auth' ) ],
					'sender_email' => [ 'type' => 'email', 'label' => __( 'Sender Email', 'kmd-auth' ) ],
					'footer_text'  => [ 'type' => 'text', 'label' => __( 'Email Footer Text', 'kmd-auth' ) ],
					'footer_links' => [
						'type'        => 'textarea',
						'label'       => __( 'Email Footer Links', 'kmd-auth' ),
						'description' => __( 'One per line: Label=URL', 'kmd-auth' ),
					],
				],
			],
			'pages'      => [
				'label'  => __( 'Pages', 'kmd-auth' ),
				'fields' => [],
			],
			'redirects'  => [
				'label'  => __( 'Redirects', 'kmd-auth' ),
				'fields' => [
					'redirect_wp_login'     => [ 'type' => 'checkbox', 'label' => __( 'Redirect wp-login.php', 'kmd-auth' ) ],
					'redirect_wp_admin'     => [ 'type' => 'checkbox', 'label' => __( 'Redirect wp-admin', 'kmd-auth' ) ],
					'admin_bypass_enabled'  => [
						'type'        => 'checkbox',
						'label'       => __( 'Administrator Emergency Bypass', 'kmd-auth' ),
						'description' => __( 'Keeps wp-login.php reachable for administrators even when the redirects above are on — prevents a misconfiguration from locking everyone out.', 'kmd-auth' ),
					],
					'login_redirect_url'    => [ 'type' => 'url', 'label' => __( 'Login Redirect URL', 'kmd-auth' ) ],
					'logout_redirect_url'   => [ 'type' => 'url', 'label' => __( 'Logout Redirect URL', 'kmd-auth' ) ],
					'previous_page_enabled' => [ 'type' => 'checkbox', 'label' => __( 'Return To Previous Page After Login', 'kmd-auth' ) ],
					'role_redirects'        => [
						'type'        => 'textarea',
						'label'       => __( 'Redirect By Role', 'kmd-auth' ),
						'description' => __( 'One per line: role=url — e.g. administrator=/wp-admin/, subscriber=/dashboard/. Takes priority over the Login Redirect URL above.', 'kmd-auth' ),
					],
				],
			],
			'frontend'   => [
				'label'  => __( 'Frontend Integration', 'kmd-auth' ),
				'fields' => [
					'popup_enabled'   => [ 'type' => 'checkbox', 'label' => __( 'Enable Auth Popup', 'kmd-auth' ) ],
					'popup_animation' => [
						'type'    => 'select',
						'label'   => __( 'Popup Animation', 'kmd-auth' ),
						'options' => [
							'fade'  => __( 'Fade', 'kmd-auth' ),
							'scale' => __( 'Scale', 'kmd-auth' ),
							'slide' => __( 'Slide', 'kmd-auth' ),
						],
					],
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
					'debug_mode'    => [ 'type' => 'checkbox', 'label' => __( 'Debug Mode', 'kmd-auth' ) ],
					'hide_branding' => [ 'type' => 'checkbox', 'label' => __( 'Hide KMD Branding (White Label)', 'kmd-auth' ) ],
				],
			],
			'import_export' => [
				'label'  => __( 'Import / Export', 'kmd-auth' ),
				'fields' => [],
			],
			'system_status' => [
				'label'  => __( 'System Status', 'kmd-auth' ),
				'fields' => [],
			],
			'documentation' => [
				'label'  => __( 'Documentation', 'kmd-auth' ),
				'fields' => [],
			],
			'about'         => [
				'label'  => __( 'About', 'kmd-auth' ),
				'fields' => [],
			],
		];
	}
}
