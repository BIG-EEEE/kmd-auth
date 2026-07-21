<?php

declare( strict_types = 1 );

namespace KMDAuth\Models;

final class NavigationLink {
	public function __construct(
		public readonly string $label,
		public readonly string $url
	) {}
}
