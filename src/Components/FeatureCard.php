<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;
use KMDAuth\UI\Icons;

final class FeatureCard implements Component {

	public function render( array $props = [] ): string {
		return sprintf(
			'<div class="kmd-feature-card">
				<div class="kmd-feature-card__icon" aria-hidden="true">%s</div>
				<h3 class="kmd-feature-card__title">%s</h3>
				<p class="kmd-feature-card__description">%s</p>
			</div>',
			Icons::get( (string) ( $props['icon'] ?? 'sparkles' ) ),
			esc_html( (string) ( $props['title'] ?? '' ) ),
			esc_html( (string) ( $props['description'] ?? '' ) )
		);
	}
}
