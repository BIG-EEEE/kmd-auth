<?php

declare( strict_types = 1 );

namespace KMDAuth\Core;

/**
 * Contract for a renderable UI component.
 */
interface Component {
	/**
	 * @param array<string, mixed> $props
	 */
	public function render( array $props = [] ): string;
}
