<?php

declare( strict_types = 1 );

namespace KMDAuth\Core;

use KMDAuth\Config\Defaults;
use KMDAuth\Settings\SettingsManager;

/**
 * Single source of truth for the appearance settings that must be
 * reflected in *every* rendering surface (virtual routes and the
 * shortcode alike). Read once, applied identically everywhere — the
 * previous inconsistency was AuthShell and ShortcodeManager each
 * building their own wrapper attributes independently.
 */
final class AppearanceAttributes {

	private const RADIUS_SCALE = [
		'sm' => [ 'md' => '6px', 'lg' => '10px' ],
		'md' => [ 'md' => '8px', 'lg' => '12px' ],
		'lg' => [ 'md' => '10px', 'lg' => '16px' ],
		'xl' => [ 'md' => '14px', 'lg' => '22px' ],
	];

	public function animations_enabled(): bool {
		return (bool) SettingsManager::get( 'appearance', 'animations', true );
	}

	public function button_style(): string {
		$style = (string) SettingsManager::get( 'appearance', 'button_style', 'solid' );

		return in_array( $style, [ 'solid', 'soft', 'outline' ], true ) ? $style : 'solid';
	}

	/**
	 * Inline `style` attribute value carrying the accent color and radius
	 * scale as CSS custom properties, so they cascade to every descendant
	 * without touching the static stylesheet.
	 *
	 * Each template has a palette of its own. The `--kmd-custom-*`
	 * properties override it, and are only set once the site owner has
	 * picked something other than the default (see layouts.css).
	 */
	public function inline_style(): string {
		$defaults = Defaults::all()['appearance'];
		$accent   = (string) SettingsManager::get( 'appearance', 'accent_color', $defaults['accent_color'] );
		$radius   = (string) SettingsManager::get( 'appearance', 'border_radius', $defaults['border_radius'] );
		$scale    = self::RADIUS_SCALE[ $radius ] ?? self::RADIUS_SCALE[ $defaults['border_radius'] ];

		$style = sprintf(
			'--kmd-color-accent:%s;--kmd-radius-md:%s;--kmd-radius-lg:%s;',
			$accent,
			$scale['md'],
			$scale['lg']
		);

		if ( strtolower( $accent ) !== $defaults['accent_color'] ) {
			$style .= sprintf( '--kmd-custom-accent:%s;--kmd-custom-accent-contrast:%s;', $accent, $this->contrast_color( $accent ) );
		}

		if ( $radius !== $defaults['border_radius'] ) {
			$style .= sprintf( '--kmd-custom-radius:%s;', $scale['md'] );
		}

		return $style;
	}

	/**
	 * Black or white, whichever is more readable on the given hex color
	 * (WCAG relative luminance; 0.179 is where both contrast equally).
	 */
	private function contrast_color( string $hex ): string {
		$hex = ltrim( $hex, '#' );
		$hex = 3 === strlen( $hex ) ? $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2] : $hex;

		if ( ! preg_match( '/^[0-9a-f]{6}$/i', $hex ) ) {
			return '#ffffff';
		}

		[ $r, $g, $b ] = array_map(
			static function ( string $channel ): float {
				$value = hexdec( $channel ) / 255;

				return $value <= 0.04045 ? $value / 12.92 : ( ( $value + 0.055 ) / 1.055 ) ** 2.4;
			},
			str_split( $hex, 2 )
		);

		return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b > 0.179 ? '#111827' : '#ffffff';
	}

	public function brand_name(): string {
		$brand = (string) SettingsManager::get( 'general', 'brand_name', '' );

		return '' !== $brand ? $brand : get_bloginfo( 'name' );
	}

	public function logo_url(): string {
		return (string) SettingsManager::get( 'branding', 'logo_url', '' );
	}

	public function favicon_url(): string {
		return (string) SettingsManager::get( 'branding', 'favicon_url', '' );
	}
}
