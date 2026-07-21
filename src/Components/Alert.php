<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class Alert implements Component {

	public function render( array $props = [] ): string {
		$message = (string) ( $props['message'] ?? '' );

		if ( '' === $message ) {
			return '';
		}

		$type = (string) ( $props['type'] ?? 'info' );

		return sprintf(
			'<div class="kmd-alert kmd-alert--%1$s" role="alert">%2$s</div>',
			esc_attr( $type ),
			esc_html( $message )
		);
	}
}
