<?php

declare( strict_types = 1 );

namespace KMDAuth\Settings;

use KMDAuth\Config\Defaults;
use KMDAuth\Core\Registrable;

/**
 * Registers and reads the single `kmd_auth_options` option. Sections are
 * saved independently (one settings-page tab at a time), so sanitization
 * merges onto the currently stored value, not onto the bare defaults —
 * otherwise saving one tab would blank out every other tab.
 */
final class SettingsManager implements Registrable {

	public const OPTION_KEY = 'kmd_auth_options';

	public const GROUP = 'kmd_auth';

	public function register(): void {
		add_action( 'admin_init', [ $this, 'register_setting' ] );
	}

	public function register_setting(): void {
		register_setting(
			self::GROUP,
			self::OPTION_KEY,
			[
				'type'              => 'array',
				'sanitize_callback' => [ $this, 'sanitize' ],
				'default'           => Defaults::all(),
			]
		);
	}

	/**
	 * @param mixed $value
	 * @return array<string, mixed>
	 */
	public function sanitize( mixed $value ): array {
		$existing = get_option( self::OPTION_KEY, [] );
		$base     = array_replace_recursive( Defaults::all(), is_array( $existing ) ? $existing : [] );

		return array_replace_recursive( $base, is_array( $value ) ? $value : [] );
	}

	/**
	 * Merges, sanitizes, and persists a submitted section — the same
	 * merge-onto-existing logic `sanitize()` uses for the classic
	 * options.php flow, exposed directly for the AJAX save path so both
	 * ways of saving settings share one implementation.
	 *
	 * @param array<string, mixed> $submitted Only the section(s) being saved.
	 * @return array<string, mixed> The full, merged settings.
	 */
	public function save( array $submitted ): array {
		$merged = $this->sanitize( $submitted );

		update_option( self::OPTION_KEY, $merged );

		return $merged;
	}

	/**
	 * @return array<string, mixed>
	 */
	public static function all(): array {
		$stored = get_option( self::OPTION_KEY, [] );

		return array_replace_recursive( Defaults::all(), is_array( $stored ) ? $stored : [] );
	}

	public static function get( string $section, string $key, mixed $default = null ): mixed {
		$all = self::all();

		return $all[ $section ][ $key ] ?? $default;
	}
}
