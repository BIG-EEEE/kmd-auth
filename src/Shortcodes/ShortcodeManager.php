<?php

declare( strict_types = 1 );

namespace KMDAuth\Shortcodes;

use KMDAuth\Core\AppearanceAttributes;
use KMDAuth\Core\Registrable;
use KMDAuth\Renderer\TemplateRenderer;

/**
 * `[kmd_auth]`, `[kmd_auth form="register"]`, etc. Renders the same
 * layout template as the virtual routes, wrapped in a fixed, full-viewport
 * container so it visually takes over the screen regardless of theme
 * layout, header, or footer. Uses the same AppearanceAttributes as
 * AuthShell so dark mode, animations, accent color, radius, and button
 * style all match the virtual-route rendering exactly.
 */
final class ShortcodeManager implements Registrable {

	private const FORMS = [ 'login', 'register', 'forgot-password', 'reset-password' ];

	public function __construct(
		private readonly TemplateRenderer $renderer,
		private readonly AppearanceAttributes $appearance
	) {}

	public function register(): void {
		add_shortcode( 'kmd_auth', [ $this, 'render' ] );
	}

	/**
	 * @param array<string, mixed>|string $atts
	 */
	public function render( $atts ): string {
		$atts = shortcode_atts( [ 'form' => 'login' ], (array) $atts, 'kmd_auth' );
		$form = in_array( $atts['form'], self::FORMS, true ) ? $atts['form'] : 'login';

		$content = $this->renderer->render( $form );
		$class   = 'kmd-auth kmd-auth--embedded kmd-auth--' . $form . ( $this->appearance->animations_enabled() ? '' : ' kmd-auth--no-animations' );

		return sprintf(
			'<div class="%1$s" data-kmd-theme="%2$s" data-kmd-button-style="%3$s" style="%4$s">%5$s</div>',
			esc_attr( $class ),
			esc_attr( $this->appearance->theme() ),
			esc_attr( $this->appearance->button_style() ),
			esc_attr( $this->appearance->inline_style() ),
			$content
		);
	}
}
