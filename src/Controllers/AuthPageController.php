<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Core\AuthShell;
use KMDAuth\Models\Route;
use KMDAuth\Renderer\TemplateRenderer;

/**
 * Turns a matched route into a full HTML response. Submissions go to the
 * AJAX controllers, never back to the route itself.
 */
final class AuthPageController {

	public function __construct(
		private readonly TemplateRenderer $renderer,
		private readonly AuthShell $shell
	) {}

	public function handle( Route $route ): void {
		$this->send_headers();

		$content = $this->renderer->render( $route->form );

		echo $this->shell->document( $route->form, $content ); // phpcs:ignore -- pre-escaped document markup
	}

	/**
	 * No post or page backs a virtual route, so WordPress has already
	 * flagged the request as a 404 by now. The forms carry nonces (and the
	 * reset screen a key), so the response must never be cached or framed.
	 */
	private function send_headers(): void {
		global $wp_query;

		$wp_query->is_404 = false;

		status_header( 200 );
		nocache_headers();
		send_frame_options_header();

		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
	}
}
