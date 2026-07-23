<?php

declare( strict_types = 1 );

namespace KMDAuth\Shortcodes;

use KMDAuth\Core\AppearanceAttributes;
use KMDAuth\Core\Registrable;
use KMDAuth\Renderer\TemplateRenderer;

/**
 * The single rendering entry point for every "place KMD Auth here"
 * surface — shortcodes, Elementor widgets, and Gutenberg blocks all call
 * `render_instance()` rather than talking to TemplateRenderer directly.
 * This is what keeps M4's builder integrations from re-implementing any
 * authentication or rendering logic of their own.
 */
final class ShortcodeManager implements Registrable {

	public const FORMS = [ 'login', 'register', 'forgot-password', 'reset-password' ];

	private const MODE_ALIASES = [
		'login'    => 'login',
		'register' => 'register',
		'forgot'   => 'forgot-password',
		'reset'    => 'reset-password',
	];

	private const TEMPLATE_ALIASES = [
		'split'       => 'split-screen',
		'testimonial' => 'split-testimonial',
		'aurora'      => 'split-aurora',
		// Numeric aliases ("1"/"2"/"3") are resolved by TemplateRegistry
		// itself, so they intentionally pass through untouched here.
	];

	public function __construct(
		private readonly TemplateRenderer $renderer,
		private readonly AppearanceAttributes $appearance
	) {}

	public function register(): void {
		add_shortcode( 'kmd_auth', [ $this, 'shortcode_auth' ] );
		add_shortcode( 'kmd_login', [ $this, 'shortcode_login' ] );
		add_shortcode( 'kmd_register', [ $this, 'shortcode_register' ] );
		add_shortcode( 'kmd_forgot_password', [ $this, 'shortcode_forgot_password' ] );
		add_shortcode( 'kmd_reset_password', [ $this, 'shortcode_reset_password' ] );
		add_shortcode( 'kmd_logout', [ $this, 'shortcode_logout' ] );
	}

	/**
	 * @param array<string, mixed>|string $atts
	 */
	public function shortcode_auth( $atts ): string {
		$atts = shortcode_atts( [ 'mode' => 'login', 'form' => '', 'template' => '', 'redirect' => '', 'class' => '' ], (array) $atts, 'kmd_auth' );

		// `form` is the pre-M4 attribute name; `mode` is preferred going forward.
		$mode = '' !== $atts['form'] ? $atts['form'] : $atts['mode'];

		return $this->render_instance(
			[
				'mode'     => $mode,
				'template' => $atts['template'],
				'redirect' => $atts['redirect'],
				'class'    => $atts['class'],
			]
		);
	}

	/** @param array<string, mixed>|string $atts */
	public function shortcode_login( $atts ): string {
		return $this->render_alias( 'login', $atts, 'kmd_login' );
	}

	/** @param array<string, mixed>|string $atts */
	public function shortcode_register( $atts ): string {
		return $this->render_alias( 'register', $atts, 'kmd_register' );
	}

	/** @param array<string, mixed>|string $atts */
	public function shortcode_forgot_password( $atts ): string {
		return $this->render_alias( 'forgot', $atts, 'kmd_forgot_password' );
	}

	/** @param array<string, mixed>|string $atts */
	public function shortcode_reset_password( $atts ): string {
		return $this->render_alias( 'reset', $atts, 'kmd_reset_password' );
	}

	/**
	 * `[kmd_logout]` is a plain link to the existing `/logout` virtual
	 * route — logout has no form to render, so it doesn't go through
	 * `render_instance()`.
	 *
	 * @param array<string, mixed>|string $atts
	 */
	public function shortcode_logout( $atts ): string {
		$atts = shortcode_atts( [ 'label' => __( 'Log out', 'kmd-auth' ), 'class' => '' ], (array) $atts, 'kmd_logout' );
		$url  = ( new \KMDAuth\Routing\UrlManager() )->logout_url();

		return sprintf(
			'<a href="%s" class="kmd-logout-link %s">%s</a>',
			esc_url( $url ),
			esc_attr( (string) $atts['class'] ),
			esc_html( (string) $atts['label'] )
		);
	}

	/**
	 * @param array<string, mixed>|string $atts
	 */
	private function render_alias( string $mode, $atts, string $tag ): string {
		$atts = shortcode_atts( [ 'template' => '', 'redirect' => '', 'class' => '' ], (array) $atts, $tag );

		return $this->render_instance(
			[
				'mode'     => $mode,
				'template' => $atts['template'],
				'redirect' => $atts['redirect'],
				'class'    => $atts['class'],
			]
		);
	}

	/**
	 * Canonical renderer. `$args` keys: mode, template, redirect, class —
	 * all optional except `mode`. Called by shortcodes above, and directly
	 * by the Elementor widgets and Gutenberg block render callbacks.
	 *
	 * @param array<string, mixed> $args
	 */
	public function render_instance( array $args ): string {
		$mode         = (string) ( $args['mode'] ?? 'login' );
		$form         = self::MODE_ALIASES[ $mode ] ?? ( in_array( $mode, self::FORMS, true ) ? $mode : 'login' );
		$template_key = (string) ( $args['template'] ?? '' );

		// No explicit override on the shortcode/widget/block itself —
		// fall back to a per-page override, if the current page has one.
		if ( '' === $template_key ) {
			$template_key = $this->page_template_override();
		}

		$template_key = self::TEMPLATE_ALIASES[ $template_key ] ?? $template_key;
		$redirect     = (string) ( $args['redirect'] ?? '' );
		$extra_class  = (string) ( $args['class'] ?? '' );

		$_GET_backup = $_GET['redirect_to'] ?? null;

		if ( '' !== $redirect ) {
			// The shared auth-form partial reads redirect_to from $_GET —
			// a per-instance `redirect` attribute overlays it for this render only.
			$_GET['redirect_to'] = $redirect;
		}

		$content = $this->renderer->render( $form, $template_key );

		if ( null === $_GET_backup ) {
			unset( $_GET['redirect_to'] );
		} else {
			$_GET['redirect_to'] = $_GET_backup;
		}

		$class = trim( 'kmd-auth kmd-auth--embedded kmd-auth--' . $form . ( $this->appearance->animations_enabled() ? '' : ' kmd-auth--no-animations' ) . ( '' !== $extra_class ? ' ' . $extra_class : '' ) );

		return sprintf(
			'<div class="%1$s" data-kmd-theme="%2$s" data-kmd-button-style="%3$s" style="%4$s">%5$s</div>',
			esc_attr( $class ),
			esc_attr( $this->appearance->theme() ),
			esc_attr( $this->appearance->button_style() ),
			esc_attr( $this->appearance->inline_style() ),
			$content
		);
	}

	/**
	 * Per-page template override, set via the meta box the block editor
	 * gets from PageTemplateMetaBox. Empty string when the current page
	 * has no override (or there is no current page — e.g. a virtual route).
	 */
	private function page_template_override(): string {
		$post = get_post();

		if ( ! $post instanceof \WP_Post ) {
			return '';
		}

		return (string) get_post_meta( $post->ID, '_kmd_auth_template', true );
	}
}
