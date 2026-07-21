<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;
use KMDAuth\UI\Icons;

final class PasswordVisibilityToggle implements Component {

	public function render( array $props = [] ): string {
		$target = (string) ( $props['target'] ?? '' );

		return sprintf(
			'<button type="button" class="kmd-password-toggle" data-kmd-toggle-password="%1$s" aria-label="%2$s">
				<span class="kmd-password-toggle__icon kmd-password-toggle__icon--eye" aria-hidden="true">%3$s</span>
				<span class="kmd-password-toggle__icon kmd-password-toggle__icon--eye-off" aria-hidden="true">%4$s</span>
			</button>',
			esc_attr( $target ),
			esc_attr__( 'Show password', 'kmd-auth' ),
			Icons::get( 'eye' ),
			Icons::get( 'eye-off' )
		);
	}
}
