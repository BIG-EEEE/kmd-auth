<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;

final class BackgroundPanel implements Component {

	public function render( array $props = [] ): string {
		$content = (string) ( $props['content'] ?? '' );

		return sprintf( '<div class="kmd-background-panel">%s</div>', $content );
	}
}
