<?php

declare( strict_types = 1 );

namespace KMDAuth\Templates;

use KMDAuth\Settings\SettingsManager;

/**
 * The three built-in authentication templates and the currently active
 * one. All three render through the exact same authentication engine —
 * only the markup in templates/layouts/*.php differs.
 */
final class TemplateRegistry {

	/**
	 * Numeric aliases so `[kmd_auth template="2"]` works as documented,
	 * without hardcoding the numbers into the slugs themselves.
	 */
	private const NUMERIC_ALIASES = [
		'1' => 'split-screen',
		'2' => 'split-testimonial',
		'3' => 'split-aurora',
	];

	/**
	 * @return array<string, array{label:string, path:string}>
	 */
	public function all(): array {
		return [
			'split-screen'      => [
				'label' => __( 'Template 1 — Modern Split Screen', 'kmd-auth' ),
				'path'  => KMD_AUTH_PATH . 'templates/layouts/split-screen.php',
			],
			'split-testimonial' => [
				'label' => __( 'Template 2 — Split Testimonial', 'kmd-auth' ),
				'path'  => KMD_AUTH_PATH . 'templates/layouts/split-testimonial.php',
			],
			'split-aurora'      => [
				'label' => __( 'Template 3 — Aurora Serif', 'kmd-auth' ),
				'path'  => KMD_AUTH_PATH . 'templates/layouts/split-aurora.php',
			],
		];
	}

	/**
	 * @return array{label:string, path:string}
	 */
	public function active(): array {
		return $this->get( (string) SettingsManager::get( 'templates', 'active_template', 'split-screen' ) );
	}

	/**
	 * @return array{label:string, path:string}
	 */
	public function get( string $key ): array {
		$key = self::NUMERIC_ALIASES[ $key ] ?? $key;

		/**
		 * Filters which template key is used to resolve the layout —
		 * lets a theme or another plugin force a specific template
		 * regardless of the site/instance setting.
		 *
		 * @param string $key     The requested template key.
		 * @param string $context Unused placeholder for future context (e.g. form).
		 */
		$key = (string) apply_filters( 'kmd_auth_template', $key, '' );

		$templates = $this->all();

		return $templates[ $key ] ?? $templates['split-screen'];
	}
}
