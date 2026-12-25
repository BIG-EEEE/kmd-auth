<?php

declare( strict_types = 1 );

namespace KMDAuth\Settings;

use KMDAuth\Config\Defaults;
use KMDAuth\Config\Fields;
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

	private string $error = '';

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
	 * Merges a (partial) submission onto the stored settings, field by
	 * field. Anything unknown is dropped, and anything invalid keeps its
	 * current value — `kmd_auth_options` is read on every request, so a
	 * malformed value in there could take the whole site down.
	 *
	 * @param mixed $value
	 * @return array<string, mixed>
	 */
	public function sanitize( mixed $value ): array {
		$settings = self::all();
		$sections = Fields::sections();

		$this->error = '';

		if ( ! is_array( $value ) ) {
			return $settings;
		}

		foreach ( Defaults::all() as $section => $defaults ) {
			if ( ! is_array( $value[ $section ] ?? null ) ) {
				continue;
			}

			foreach ( $defaults as $key => $default ) {
				if ( array_key_exists( $key, $value[ $section ] ) ) {
					$settings[ $section ][ $key ] = $this->sanitize_field(
						$sections[ $section ]['fields'][ $key ] ?? [],
						$value[ $section ][ $key ],
						$settings[ $section ][ $key ],
						$default
					);
				}
			}
		}

		if ( count( array_unique( $settings['routing'] ) ) !== count( $settings['routing'] ) ) {
			$settings['routing'] = self::all()['routing'];
			$this->error         = __( 'Each route needs its own slug — the slugs were not changed.', 'kmd-auth' );

			if ( function_exists( 'add_settings_error' ) ) {
				add_settings_error( self::OPTION_KEY, 'duplicate_slug', $this->error );
			}
		}

		return $settings;
	}

	/**
	 * @param array<string, mixed> $field   Its Config\Fields definition; empty for values with no UI.
	 * @param mixed                $value   The submitted value.
	 * @param mixed                $current The stored value, kept when `$value` is invalid.
	 * @param mixed                $default
	 */
	private function sanitize_field( array $field, mixed $value, mixed $current, mixed $default ): mixed {
		$type = (string) ( $field['type'] ?? gettype( $default ) );

		if ( 'oauth_group' === $type ) {
			return $this->sanitize_oauth_group( $value, $current );
		}

		if ( ! is_scalar( $value ) ) {
			return $current;
		}

		$text = trim( (string) $value );

		switch ( $type ) {
			case 'checkbox':
			case 'boolean':
				return filter_var( $value, FILTER_VALIDATE_BOOLEAN );

			case 'number':
			case 'integer':
				return is_numeric( $value ) ? max( (int) ( $field['min'] ?? 0 ), (int) $value ) : $current;

			case 'select':
				return array_key_exists( $text, $field['options'] ) ? $text : $current;

			case 'color':
				return sanitize_hex_color( $text ) ?: $current;

			case 'slug':
				$parts = array_filter( array_map( 'sanitize_title', explode( '/', $text ) ), 'strlen' );

				return $parts ? implode( '/', $parts ) : $default;

			case 'url':
			case 'media':
				return esc_url_raw( $text );

			case 'email':
				return '' === $text || is_email( $text ) ? $text : $current;

			case 'url_map':
				return $this->sanitize_url_map( $text );

			case 'textarea':
				return sanitize_textarea_field( $text );

			default:
				return sanitize_text_field( $text );
		}
	}

	/**
	 * `name=url` lines. The generic text sanitizers would strip the
	 * percent-encoding out of the URLs.
	 */
	private function sanitize_url_map( string $text ): string {
		$lines = [];

		foreach ( preg_split( '/\R/', $text ) as $line ) {
			[ $name, $url ] = array_map( 'trim', array_pad( explode( '=', $line, 2 ), 2, '' ) );

			if ( '' !== $name || '' !== $url ) {
				$lines[] = sanitize_text_field( $name ) . '=' . esc_url_raw( $url );
			}
		}

		return implode( "\n", $lines );
	}

	/**
	 * @return array<string, mixed>
	 */
	private function sanitize_oauth_group( mixed $value, mixed $current ): array {
		$current = (array) $current;

		if ( ! is_array( $value ) ) {
			return $current;
		}

		$types = [
			'enabled'       => 'checkbox',
			'client_id'     => 'text',
			'client_secret' => 'text',
			'order'         => 'number',
			'button_label'  => 'text',
		];

		foreach ( $types as $key => $type ) {
			if ( array_key_exists( $key, $value ) ) {
				$current[ $key ] = $this->sanitize_field( [ 'type' => $type, 'min' => 1 ], $value[ $key ], $current[ $key ] ?? '', '' );
			}
		}

		return $current;
	}

	/**
	 * Sanitizes and persists a submitted section — the AJAX counterpart of
	 * the classic options.php flow.
	 *
	 * @param array<string, mixed> $submitted Only the section(s) being saved.
	 * @return string What was wrong with the submission; empty if nothing.
	 */
	public function save( array $submitted ): string {
		$settings = $this->sanitize( $submitted );
		$error    = $this->error;

		update_option( self::OPTION_KEY, $settings );

		return $error;
	}

	/**
	 * Restores every setting to its default.
	 */
	public function reset(): void {
		update_option( self::OPTION_KEY, Defaults::all() );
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
