<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class Button implements Component {

	public function render( array $props = [] ): string {
		$variant    = (string) ( $props['variant'] ?? 'primary' );
		$type       = (string) ( $props['type'] ?? 'button' );
		$label      = (string) ( $props['label'] ?? '' );
		$full_width = ! empty( $props['full_width'] ) ? ' kmd-btn--block' : '';

		return sprintf(
			'<button type="%1$s" class="kmd-btn kmd-btn--%2$s%3$s">%4$s</button>',
			esc_attr( $type ),
			esc_attr( $variant ),
			$full_width,
			esc_html( $label )
		);
	}
}
