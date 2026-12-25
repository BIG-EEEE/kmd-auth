<?php

declare( strict_types = 1 );

namespace KMDAuth\Assets;

use KMDAuth\Core\Registrable;
use KMDAuth\Routing\UrlManager;
use KMDAuth\Settings\SettingsManager;

/**
 * Registers the design-system CSS/JS and loads it only where an auth
 * screen is actually rendered — a matched virtual route, a shortcode, a
 * Gutenberg block, or an Elementor widget. Nothing is enqueued anywhere
 * else. The popup assets are the one exception: they load sitewide, but
 * only when the site owner has explicitly turned the popup on.
 */
final class AssetLoader implements Registrable {

	private const SHORTCODE_TAGS = [ 'kmd_auth', 'kmd_login', 'kmd_register', 'kmd_forgot_password', 'kmd_reset_password', 'kmd_logout' ];

	private const STYLES = [
		'kmd-auth-variables' => [ 'variables.css', [] ],
		'kmd-auth-base'      => [ 'base.css', [ 'kmd-auth-variables' ] ],
		'kmd-auth-components' => [ 'components.css', [ 'kmd-auth-base' ] ],
		'kmd-auth-layouts'   => [ 'layouts.css', [ 'kmd-auth-components' ] ],
		'kmd-auth-utilities' => [ 'utilities.css', [ 'kmd-auth-layouts' ] ],
		'kmd-auth-animations' => [ 'animations.css', [ 'kmd-auth-utilities' ] ],
	];

	private const SCRIPTS = [
		'kmd-auth-forms' => [ 'auth-forms.js', [] ],
	];

	/**
	 * Both templates were adapted from reference designs that specify
	 * particular typefaces as part of their visual identity — loaded only
	 * when that template is actually the active one.
	 */
	private const TEMPLATE_FONTS = [
		'split-testimonial' => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		'split-aurora'      => 'https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,500;8..60,600&family=Work+Sans:wght@400;500;600&display=swap',
	];

	public function __construct( private readonly UrlManager $urls ) {}

	public function register(): void {
		add_action( 'init', [ $this, 'register_styles' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'maybe_enqueue' ] );
	}

	/**
	 * @return string[] Handles of the design-system stylesheets.
	 */
	public function style_handles(): array {
		return array_keys( self::STYLES );
	}

	public function register_styles(): void {
		foreach ( self::STYLES as $handle => [ $file, $deps ] ) {
			wp_register_style( $handle, KMD_AUTH_URL . 'assets/css/' . $file, $deps, KMD_AUTH_VERSION );
		}
	}

	public function maybe_enqueue(): void {
		$popup_enabled = (bool) SettingsManager::get( 'frontend', 'popup_enabled', false );

		if ( $this->is_auth_context() ) {
			$this->enqueue();

			if ( $popup_enabled ) {
				$this->enqueue_popup();
			}

			return;
		}

		// The popup can be triggered from any button on any page, so its
		// assets load sitewide — but only once the feature is turned on.
		if ( $popup_enabled ) {
			$this->enqueue();
			$this->enqueue_popup();
		}
	}

	private function is_auth_context(): bool {
		global $post;

		if ( $post instanceof \WP_Post ) {
			foreach ( self::SHORTCODE_TAGS as $tag ) {
				if ( has_shortcode( $post->post_content, $tag ) ) {
					return true;
				}
			}

			if ( str_contains( $post->post_content, 'wp:kmd-auth/' ) ) {
				return true;
			}

			$elementor_data = get_post_meta( $post->ID, '_elementor_data', true );

			if ( is_string( $elementor_data ) && str_contains( $elementor_data, '"widgetType":"kmd-' ) ) {
				return true;
			}
		}

		return null !== $this->urls->match_current();
	}

	/**
	 * Safe to call more than once. Forms call it while they render, which
	 * covers the places `is_auth_context()` can't see from the page itself
	 * (widgets, block-theme template parts, `KMD_Auth::render()`) — by then
	 * the assets land in the footer.
	 */
	public function enqueue(): void {
		if ( wp_script_is( 'kmd-auth-forms' ) ) {
			return;
		}

		foreach ( $this->style_handles() as $handle ) {
			wp_enqueue_style( $handle );
		}

		if ( is_rtl() ) {
			wp_enqueue_style( 'kmd-auth-rtl', KMD_AUTH_URL . 'assets/css/rtl.css', [ 'kmd-auth-animations' ], KMD_AUTH_VERSION );
		}

		$font_url = $this->template_font_url();

		if ( '' !== $font_url ) {
			wp_enqueue_style( 'kmd-auth-template-font', $font_url, [], null );
		}

		foreach ( self::SCRIPTS as $handle => [ $file, $deps ] ) {
			wp_enqueue_script( $handle, KMD_AUTH_URL . 'assets/js/' . $file, $deps, KMD_AUTH_VERSION, true );
		}

		wp_localize_script(
			'kmd-auth-forms',
			'KMDAuthConfig',
			[
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'i18n'    => [
					'showPassword' => __( 'Show password', 'kmd-auth' ),
					'hidePassword' => __( 'Hide password', 'kmd-auth' ),
					'genericError' => __( 'Something went wrong. Please try again.', 'kmd-auth' ),
					'networkError' => __( 'A network error occurred. Please try again.', 'kmd-auth' ),
				],
			]
		);
	}

	private function template_font_url(): string {
		$active = (string) SettingsManager::get( 'templates', 'active_template', 'split-testimonial' );

		return self::TEMPLATE_FONTS[ $active ] ?? '';
	}

	public function enqueue_popup(): void {
		wp_enqueue_style( 'kmd-auth-popup', KMD_AUTH_URL . 'assets/css/popup.css', [ 'kmd-auth-animations' ], KMD_AUTH_VERSION );
		wp_enqueue_script( 'kmd-auth-popup', KMD_AUTH_URL . 'assets/js/popup.js', [ 'kmd-auth-forms' ], KMD_AUTH_VERSION, true );
	}

	/**
	 * Used by the Authentication Shell for full-document virtual routes,
	 * where `wp_head()` never runs — styles have to be printed directly.
	 */
	public function head_markup(): string {
		$this->enqueue();

		$handles = array_keys( self::STYLES );

		if ( is_rtl() ) {
			$handles[] = 'kmd-auth-rtl';
		}

		if ( '' !== $this->template_font_url() ) {
			$handles[] = 'kmd-auth-template-font';
		}

		ob_start();
		wp_print_styles( $handles );

		return (string) ob_get_clean();
	}

	public function footer_markup(): string {
		ob_start();
		wp_print_scripts( array_keys( self::SCRIPTS ) );

		return (string) ob_get_clean();
	}
}
