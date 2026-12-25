<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class Checkbox implements Component {

	public function render( array $props = [] ): string {
		$name    = (string) ( $props['name'] ?? '' );
		$id      = (string) ( $props['id'] ?? wp_unique_id( 'kmd-' . $name . '-' ) );
		$label   = (string) ( $props['label'] ?? '' );
		$checked = ! empty( $props['checked'] ) ? ' checked' : '';

		return sprintf(
			'<label class="kmd-checkbox" for="%1$s">
				<input class="kmd-checkbox__input" type="checkbox" id="%1$s" name="%2$s"%3$s>
				<span class="kmd-checkbox__box" aria-hidden="true"></span>
				<span class="kmd-checkbox__label">%4$s</span>
			</label>',
			esc_attr( $id ),
			esc_attr( $name ),
			$checked,
			esc_html( $label )
		);
	}
}
