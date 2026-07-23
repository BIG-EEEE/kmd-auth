<?php

declare( strict_types = 1 );

namespace KMDAuth\Core;

use KMDAuth\Settings\SettingsManager;

/**
 * Reads the `wording` settings section — the site-configurable copy
 * templates use instead of hardcoded English strings. Every getter falls
 * back to the same default an admin would see in Config\Defaults, so an
 * empty setting never renders blank text.
 */
final class Wording {

	private const HEADINGS = [
		'login'           => [ 'heading' => 'login_heading', 'subheading' => 'login_subheading' ],
		'register'        => [ 'heading' => 'register_heading', 'subheading' => 'register_subheading' ],
		'forgot-password' => [ 'heading' => 'forgot_heading', 'subheading' => 'forgot_subheading' ],
		'reset-password'  => [ 'heading' => 'reset_heading', 'subheading' => 'reset_subheading' ],
	];

	/**
	 * @return array{heading:string, subheading:string}
	 */
	public function for_form( string $form ): array {
		$keys = self::HEADINGS[ $form ] ?? self::HEADINGS['login'];

		return [
			'heading'    => (string) SettingsManager::get( 'wording', $keys['heading'], '' ),
			'subheading' => (string) SettingsManager::get( 'wording', $keys['subheading'], '' ),
		];
	}

	public function button( string $key ): string {
		return (string) SettingsManager::get( 'wording', $key, '' );
	}
}
