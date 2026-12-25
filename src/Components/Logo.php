<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\AppearanceAttributes;
use KMDAuth\Core\Component;

final class Logo implements Component {

	public function render( array $props = [] ): string {
		$url       = (string) ( $props['url'] ?? '' );
		$site_name = (string) ( $props['site_name'] ?? ( new AppearanceAttributes() )->brand_name() );

		if ( '' !== $url ) {
			return sprintf(
				'<div class="kmd-logo"><img src="%s" alt="%s" class="kmd-logo__image"></div>',
				esc_url( $url ),
				esc_attr( $site_name )
			);
		}

		$initial = mb_strtoupper( mb_substr( $site_name, 0, 1 ) );

		return sprintf(
			'<div class="kmd-logo kmd-logo--text"><span class="kmd-logo__mark">%s</span><span class="kmd-logo__name">%s</span></div>',
			esc_html( $initial ),
			esc_html( $site_name )
		);
	}
}
