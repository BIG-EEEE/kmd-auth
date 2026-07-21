<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class PasswordInput implements Component {

	public function render( array $props = [] ): string {
		$id       = (string) ( $props['id'] ?? $props['name'] ?? 'password' );
		$name     = (string) ( $props['name'] ?? 'password' );
		$label    = (string) ( $props['label'] ?? __( 'Password', 'kmd-auth' ) );
		$required = ! empty( $props['required'] ) ? ' required' : '';
		$toggle   = ( new PasswordVisibilityToggle() )->render( [ 'target' => $id ] );

		return sprintf(
			'<div class="kmd-field kmd-field--password">
				<label class="kmd-field__label" for="%1$s">%2$s</label>
				<div class="kmd-field__control">
					<input class="kmd-field__input" type="password" id="%1$s" name="%3$s"%4$s>
					%5$s
				</div>
			</div>',
			esc_attr( $id ),
			esc_html( $label ),
			esc_attr( $name ),
			$required,
			$toggle
		);
	}
}
