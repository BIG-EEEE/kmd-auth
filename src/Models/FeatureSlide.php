<?php

declare( strict_types = 1 );

namespace KMDAuth\Models;

final class FeatureSlide {
	public function __construct(
		public readonly string $title,
		public readonly string $description,
		public readonly string $icon = 'sparkles'
	) {}
}
