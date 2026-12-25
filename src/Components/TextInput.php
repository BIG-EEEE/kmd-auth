<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class TextInput implements Component {

	public function render( array $props = [] ): string {
		$name        = (string) ( $props['name'] ?? '' );
		$id          = (string) ( $props['id'] ?? wp_unique_id( 'kmd-' . $name . '-' ) );
		$type        = (string) ( $props['type'] ?? 'text' );
		$label       = (string) ( $props['label'] ?? '' );
		$placeholder = (string) ( $props['placeholder'] ?? '' );
		$required    = ! empty( $props['required'] ) ? ' required' : '';
		$auto        = (string) ( $props['autocomplete'] ?? 'on' );

		return sprintf(
			'<div class="kmd-field">
				<label class="kmd-field__label" for="%1$s">%2$s</label>
				<input class="kmd-field__input" type="%3$s" id="%1$s" name="%4$s" placeholder="%5$s" autocomplete="%7$s"%6$s>
			</div>',
			esc_attr( $id ),
			esc_html( $label ),
			esc_attr( $type ),
			esc_attr( $name ),
			esc_attr( $placeholder ),
			$required,
			esc_attr( $auto )
		);
	}
}
