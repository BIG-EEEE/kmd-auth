<?php

declare( strict_types = 1 );

namespace KMDAuth\Core;

use KMDAuth\Routing\UrlManager;

/**
 * Defensive isolation layer for matched auth routes. The Router already
 * exits before the theme's `template_include` ever runs, but this strips
 * theme hooks defensively on the `wp` action (which fires earlier still),
 * in case anything upstream of the router tries to print theme output.
 */
final class ThemeIsolation implements Registrable {

	public function __construct( private readonly UrlManager $urls ) {}

	public function register(): void {
		add_action( 'wp', [ $this, 'isolate' ] );
	}

	public function isolate(): void {
		if ( ! $this->is_auth_route() ) {
			return;
		}

		show_admin_bar( false );
		remove_all_actions( 'wp_head' );
		remove_all_actions( 'wp_footer' );
		remove_all_actions( 'wp_print_styles' );
		remove_all_actions( 'wp_print_scripts' );
	}

	private function is_auth_route(): bool {
		$path = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );

		return null !== $this->urls->match( $path );
	}
}
