<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Core\AuthShell;
use KMDAuth\Models\Route;
use KMDAuth\Renderer\TemplateRenderer;

/**
 * Turns a matched route into a full HTML response. Renders static,
 * non-functional form markup only — wiring `$_POST` up to real
 * authentication is out of scope for this milestone.
 */
final class AuthPageController {

	public function __construct(
		private readonly TemplateRenderer $renderer,
		private readonly AuthShell $shell
	) {}

	public function handle( Route $route ): void {
		$content = $this->renderer->render( $route->form );

		echo $this->shell->document( $route->form, $content ); // phpcs:ignore -- pre-escaped document markup
	}
}
