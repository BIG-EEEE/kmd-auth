<?php

declare( strict_types = 1 );

namespace KMDAuth\Controllers;

use KMDAuth\Services\Auth\SessionService;
use KMDAuth\Settings\SettingsManager;

/**
 * Handles the `/logout` virtual route. Invoked directly by the Router —
 * unlike the AJAX controllers, this is a plain navigation (GET) request.
 */
final class LogoutController {

	public function __construct( private readonly SessionService $sessions ) {}

	public function handle(): void {
		$this->sessions->logout();

		wp_safe_redirect( (string) SettingsManager::get( 'redirects', 'logout_redirect_url', home_url( '/' ) ) );
		exit;
	}
}
