<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class Heading implements Component {

	public function render( array $props = [] ): string {
		$text  = (string) ( $props['text'] ?? '' );
		$level = max( 1, min( 6, (int) ( $props['level'] ?? 1 ) ) );

		return sprintf( '<h%1$d class="kmd-heading">%2$s</h%1$d>', $level, esc_html( $text ) );
	}
}
