<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class Divider implements Component {

	public function render( array $props = [] ): string {
		$label = (string) ( $props['label'] ?? __( 'or', 'kmd-auth' ) );

		return sprintf( '<div class="kmd-divider"><span class="kmd-divider__label">%s</span></div>', esc_html( $label ) );
	}
}
