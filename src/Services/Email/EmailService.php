<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Email;

use KMDAuth\Core\Registrable;
use KMDAuth\Settings\SettingsManager;

/**
 * Thin `wp_mail()` wrapper plus a branding hook. Reserved for future
 * templated/branded emails — M2 relies on WordPress's own reset and
 * new-user notification emails, which already send through `wp_mail()`.
 */
final class EmailService implements Registrable {

	public function register(): void {
		add_filter( 'wp_mail_from_name', [ $this, 'filter_from_name' ] );
	}

	public function filter_from_name( string $name ): string {
		$brand = (string) SettingsManager::get( 'general', 'brand_name', '' );

		return '' !== $brand ? $brand : $name;
	}

	/**
	 * @param array<int, string> $headers
	 */
	public function send( string $to, string $subject, string $message, array $headers = [] ): bool {
		return wp_mail( $to, $subject, $message, $headers );
	}
}
