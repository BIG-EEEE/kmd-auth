<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;
use KMDAuth\Models\NavigationLink;

final class FooterLinks implements Component {

	public function render( array $props = [] ): string {
		$links = $props['links'] ?? [];

		if ( empty( $links ) ) {
			return '';
		}

		$items = '';

		foreach ( $links as $link ) {
			$label = $link instanceof NavigationLink ? $link->label : (string) ( $link['label'] ?? '' );
			$url   = $link instanceof NavigationLink ? $link->url : (string) ( $link['url'] ?? '#' );

			$items .= sprintf(
				'<a class="kmd-footer-links__item" href="%s">%s</a>',
				esc_url( $url ),
				esc_html( $label )
			);
		}

		return sprintf( '<nav class="kmd-footer-links">%s</nav>', $items );
	}
}
