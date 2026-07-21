<?php

declare( strict_types = 1 );

namespace KMDAuth\Core;

/**
 * Contract for any service that hooks itself into WordPress.
 */
interface Registrable {
	public function register(): void;
}
