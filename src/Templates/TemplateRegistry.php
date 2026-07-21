<?php

declare( strict_types = 1 );

namespace KMDAuth\Templates;

use KMDAuth\Settings\SettingsManager;

/**
 * The three built-in authentication templates and the currently active one.
 */
final class TemplateRegistry {

	/**
	 * @return array<string, array{label:string, path:string}>
	 */
	public function all(): array {
		return [
			'split-screen'   => [
				'label' => __( 'Split Screen (SocietyHub style)', 'kmd-auth' ),
				'path'  => KMD_AUTH_PATH . 'templates/layouts/split-screen.php',
			],
			'glass-card'     => [
				'label' => __( 'Centered Glass Card', 'kmd-auth' ),
				'path'  => KMD_AUTH_PATH . 'templates/layouts/glass-card.php',
			],
			'minimal-mobile' => [
				'label' => __( 'Minimal Mobile App', 'kmd-auth' ),
				'path'  => KMD_AUTH_PATH . 'templates/layouts/minimal-mobile.php',
			],
		];
	}

	/**
	 * @return array{label:string, path:string}
	 */
	public function active(): array {
		$templates = $this->all();
		$key       = (string) SettingsManager::get( 'appearance', 'template', 'split-screen' );

		return $templates[ $key ] ?? $templates['split-screen'];
	}
}
