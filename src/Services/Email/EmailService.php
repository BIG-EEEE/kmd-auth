<?php

declare( strict_types = 1 );

namespace KMDAuth\Services\Email;

use KMDAuth\Core\Registrable;
use KMDAuth\Settings\SettingsManager;

/**
 * Applies the "Emails" sender settings to `wp_mail()`. Only WordPress's
 * own default sender is replaced, so a name or address another plugin
 * chose for its own messages is left alone.
 */
final class EmailService implements Registrable {

	public function register(): void {
		add_filter( 'wp_mail_from_name', [ $this, 'filter_from_name' ] );
		add_filter( 'wp_mail_from', [ $this, 'filter_from_email' ] );
	}

	public function filter_from_name( string $name ): string {
		if ( 'WordPress' !== $name ) {
			return $name;
		}

		$sender = (string) SettingsManager::get( 'email', 'sender_name', '' );
		$sender = '' !== $sender ? $sender : (string) SettingsManager::get( 'general', 'brand_name', '' );

		return '' !== $sender ? wp_specialchars_decode( $sender, ENT_QUOTES ) : $name;
	}

	/**
	 * The admin email is this setting's default and is often a mailbox on
	 * another domain (Gmail etc.) that this server may not send as — mail
	 * "from" it would be rejected as spoofed. It counts as "not set".
	 */
	public function filter_from_email( string $email ): string {
		$sender = (string) SettingsManager::get( 'email', 'sender_email', '' );

		if ( ! str_starts_with( $email, 'wordpress@' ) || ! is_email( $sender ) || get_option( 'admin_email' ) === $sender ) {
			return $email;
		}

		return $sender;
	}

	/**
	 * @param array<int, string> $headers
	 */
	public function send( string $to, string $subject, string $message, array $headers = [] ): bool {
		return wp_mail( $to, $subject, $message, $headers );
	}
}
