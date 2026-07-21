<?php

declare( strict_types = 1 );

namespace KMDAuth\Models;

/**
 * A resolved virtual auth route: which form it serves, and the URL slug
 * it currently lives at (slugs are configurable, so this is not a constant).
 */
final class Route {
	public function __construct(
		public readonly string $form,
		public readonly string $slug
	) {}
}
