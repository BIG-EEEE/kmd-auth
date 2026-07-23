<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class Button implements Component {

	public function render( array $props = [] ): string {
		$variant    = (string) ( $props['variant'] ?? 'primary' );
		$type       = (string) ( $props['type'] ?? 'button' );
		$full_width = ! empty( $props['full_width'] ) ? ' kmd-btn--block' : '';

		/**
		 * Filters any button's visible label — lets a theme/plugin adjust
		 * copy without touching template files.
		 *
		 * @param string $label   The label about to be rendered.
		 * @param array  $props   The full prop set passed to this button.
		 */
		$label = (string) apply_filters( 'kmd_auth_button_text', (string) ( $props['label'] ?? '' ), $props );

		return sprintf(
			'<button type="%1$s" class="kmd-btn kmd-btn--%2$s%3$s">%4$s</button>',
			esc_attr( $type ),
			esc_attr( $variant ),
			$full_width,
			esc_html( $label )
		);
	}
}
