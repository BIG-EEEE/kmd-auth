<?php

declare( strict_types = 1 );

namespace KMDAuth\Frontend;

use KMDAuth\Core\Registrable;
use KMDAuth\Core\ThemeIsolation;
use KMDAuth\Middleware\RedirectManager;
use KMDAuth\Routing\Router;

/**
 * Public-facing composition: wires isolation, routing, and redirects into
 * a single entry point the Plugin composition root can register.
 */
final class AuthApp implements Registrable {

	public function __construct(
		private readonly ThemeIsolation $isolation,
		private readonly Router $router,
		private readonly RedirectManager $redirects
	) {}

	public function register(): void {
		$this->isolation->register();
		$this->router->register();
		$this->redirects->register();
	}
}
