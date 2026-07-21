<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class Subtitle implements Component {

	public function render( array $props = [] ): string {
		return sprintf( '<p class="kmd-subtitle">%s</p>', esc_html( (string) ( $props['text'] ?? '' ) ) );
	}
}
