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
			'general'    => [
				'brand_name'                   => get_bloginfo( 'name' ),
				'registration_enabled'         => true,
				'default_role'                 => 'subscriber',
				'auto_login_after_register'    => true,
				'allow_username_login'         => true,
				'generate_username_from_email' => false,
			],
			'routing'    => [
				'login_slug'           => 'login',
				'register_slug'        => 'register',
				'forgot_password_slug' => 'forgot-password',
				'reset_password_slug'  => 'reset-password',
				'logout_slug'          => 'logout',
			],
			'templates'  => [
				'active_template' => 'split-screen',
			],
			'appearance' => [
				'accent_color'  => '#6366f1',
				'border_radius' => 'lg',
				'button_style'  => 'solid',
				'dark_mode'     => false,
				'animations'    => true,
			],
			'branding'   => [
				'logo_url'      => '',
				'light_logo_url' => '',
				'dark_logo_url'  => '',
				'favicon_url'    => '',
				'support_email'  => get_bloginfo( 'admin_email' ),
				'support_url'    => '',
				'docs_url'       => '',
				'footer_text'    => '',
				'copyright_text' => '',
			],
			'wording'    => [
				'login_heading'           => __( 'Welcome back', 'kmd-auth' ),
				'login_subheading'        => __( 'Sign in to continue to your dashboard.', 'kmd-auth' ),
				'register_heading'        => __( 'Create your account', 'kmd-auth' ),
				'register_subheading'     => __( 'Start your journey in a few seconds.', 'kmd-auth' ),
				'forgot_heading'          => __( 'Forgot your password?', 'kmd-auth' ),
				'forgot_subheading'       => __( 'We will send you a reset link.', 'kmd-auth' ),
				'reset_heading'           => __( 'Set a new password', 'kmd-auth' ),
				'reset_subheading'        => __( 'Make it strong and memorable.', 'kmd-auth' ),
				'sign_in_button'          => __( 'Sign in', 'kmd-auth' ),
				'create_account_button'   => __( 'Create account', 'kmd-auth' ),
				'send_reset_link_button'  => __( 'Send reset link', 'kmd-auth' ),
				'reset_password_button'   => __( 'Reset password', 'kmd-auth' ),
			],
			'marketing'  => [
				'heading'            => '',
				'subheading'         => '',
				'description'        => '',
				'background_image'   => '',
				'background_color'   => '#111827',
				'gradient_start'     => '#1f2937',
				'gradient_end'       => '#111827',
				'overlay_opacity'    => 0,
				'illustration_image' => '',
				'hero_image'         => '',
				'testimonial_quote'  => '',
				'testimonial_name'   => '',
				'testimonial_role'   => '',
				'testimonial_avatar' => '',
				'logos_label'        => '',
				'logos'              => '',
				'cta_title'          => '',
				'cta_description'    => '',
				'cta_button_text'    => '',
				'cta_button_link'    => '',
				'slides'             => "Built for teams::Everything your community needs in one place.::users\nSecure by default::Enterprise-grade authentication out of the box.::shield\nBeautiful by design::A premium experience your members will love.::sparkles",
				'footer_text'        => '',
			],
			'oauth'      => [
				'google'   => [
					'enabled'       => false,
					'client_id'     => '',
					'client_secret' => '',
					'order'         => 1,
					'button_label'  => '',
				],
				'facebook' => [
					'enabled'       => false,
					'client_id'     => '',
					'client_secret' => '',
					'order'         => 2,
					'button_label'  => '',
				],
				'apple'    => [
					'enabled'       => false,
					'client_id'     => '',
					'client_secret' => '',
					'order'         => 3,
					'button_label'  => '',
				],
			],
			'email'      => [
				'sender_name'  => get_bloginfo( 'name' ),
				'sender_email' => get_bloginfo( 'admin_email' ),
				'footer_text'  => '',
				'footer_links' => '',
			],
			'redirects'  => [
				'redirect_wp_login'     => false,
				'redirect_wp_admin'     => true,
				'login_redirect_url'    => admin_url(),
				'logout_redirect_url'   => home_url( '/' ),
				'previous_page_enabled' => false,
				'role_redirects'        => '',
				'admin_bypass_enabled'  => true,
			],
			'frontend'   => [
				'popup_enabled'   => false,
				'popup_animation' => 'fade',
			],
			'pages'      => [
				'login_page_id'    => 0,
				'register_page_id' => 0,
				'forgot_page_id'   => 0,
			],
			'security'   => [
				'rate_limit_enabled'         => true,
				'max_attempts'               => 5,
				'password_min_length'        => 8,
				'password_require_number'    => true,
				'password_require_uppercase' => false,
			],
			'advanced'   => [
				'debug_mode'     => false,
				'hide_branding'  => false,
			],
		];
	}
}
