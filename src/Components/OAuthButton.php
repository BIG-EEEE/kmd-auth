<?php

declare( strict_types = 1 );

namespace KMDAuth\Components;

use KMDAuth\Core\Component;
use KMDAuth\UI\Icons;

/**
 * Renders a real `<a>` when a provider hands in `enabled` + `href`
 * (Google, once configured); otherwise falls back to a disabled
 * placeholder button — used today by any provider not yet implemented.
 */
final class OAuthButton implements Component {

	public function render( array $props = [] ): string {
		$provider = (string) ( $props['provider'] ?? 'google' );
		$label    = (string) ( $props['label'] ?? sprintf(
			/* translators: %s: OAuth provider name. */
			__( 'Continue with %s', 'kmd-auth' ),
			ucfirst( $provider )
		) );
		$icon = Icons::get( $provider );

		if ( ! empty( $props['enabled'] ) && ! empty( $props['href'] ) ) {
			return sprintf(
				'<a href="%1$s" class="kmd-oauth-btn kmd-oauth-btn--%2$s" data-kmd-oauth-provider="%2$s">
					<span class="kmd-oauth-btn__icon kmd-oauth-btn__icon--%2$s" aria-hidden="true">%4$s</span>
					<span class="kmd-oauth-btn__label">%3$s</span>
				</a>',
				esc_url( (string) $props['href'] ),
				esc_attr( $provider ),
				esc_html( $label ),
				$icon
			);
		}

		return sprintf(
			'<button type="button" class="kmd-oauth-btn kmd-oauth-btn--%1$s" data-kmd-oauth-provider="%1$s" disabled>
				<span class="kmd-oauth-btn__icon kmd-oauth-btn__icon--%1$s" aria-hidden="true">%3$s</span>
				<span class="kmd-oauth-btn__label">%2$s</span>
			</button>',
			esc_attr( $provider ),
			esc_html( $label ),
			$icon
		);
	}
}
